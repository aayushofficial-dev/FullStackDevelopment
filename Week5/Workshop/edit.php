<?php

require 'auth_check.php';
require_once 'connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing course
$stmt = $pdo->prepare(
    "SELECT * FROM Course WHERE CourseID = :id"
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fields = [
        'CourseName',
        'CategoryID',
        'Description',
        'AltText',
        'CourseLevel',
        'DurationWeeks',
        'CourseLink'
    ];

    foreach ($fields as $field) {
        $course[$field] = trim($_POST[$field] ?? '');
    }

    $errors = validateCourse($course);

    $imageFile = null;

    // Upload a new image if selected.
    if (!$errors) {
        $imageFile = uploadCourseImage($errors);
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                "UPDATE Course SET

                    CategoryID = :category,
                    CourseName = :name,
                    Description = :description,
                    Image = COALESCE(:image, Image),
                    AltText = :alt,
                    CourseLevel = :level,
                    DurationWeeks = :duration,
                    CourseLink = :link

                WHERE CourseID = :id"
            );

            $stmt->execute([
                'category' => $course['CategoryID'],
                'name' => $course['CourseName'],
                'description' => $course['Description'],
                'image' => $imageFile,
                'alt' => $course['AltText'],
                'level' => $course['CourseLevel'],
                'duration' => $course['DurationWeeks'],
                'link' => $course['CourseLink'],
                'id' => $id
            ]);

            // Remove old image after successful update.
            if ($imageFile !== null) {
                deleteCourseImage($course['Image']);
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            // Remove newly uploaded image if update fails.
            deleteCourseImage($imageFile);

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - BIC Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<header>
    <h1>BIC Learning Hub</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<main class="container">
    <h2>Edit Course</h2>
    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label for="CourseName">Course Name</label>
        <input type="text" id="CourseName" name="CourseName" value="<?= escape($course['CourseName']) ?>" maxlength="150" required>
        <label for="CategoryID">Category ID</label>
        <input type="number" id="CategoryID" name="CategoryID" value="<?= escape($course['CategoryID']) ?>" min="1" required>
        <label for="Description">Description</label>

        <textarea id="Description" name="Description" require ><?= escape($course['Description']) ?></textarea>


        <?php if (!empty($course['Image'])): ?>
            <p>Current Image:</p>
            <?php
            $currentImage = $course['Image'];
            if (filter_var($currentImage, FILTER_VALIDATE_URL)) {
                $imageUrl = $currentImage;
            } else {
                $imageUrl = 'uploads/' . rawurlencode(basename($currentImage));
            }
            ?>

            <img src="<?= escape($imageUrl) ?>" alt="<?= escape($course['AltText']) ?>" width="150">
        <?php endif; ?>

        <label for="file">
            Upload New Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
        <label for="AltText">Image Alt Text</label>
        <input type="text" id="AltText" name="AltText" value="<?= escape($course['AltText']) ?>" maxlength="255">
        <label for="CourseLevel">Course Level</label>
        <select id="CourseLevel" name="CourseLevel" required>
            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                <option value="<?= escape($level) ?>" <?= $course['CourseLevel'] === $level ? 'selected' : '' ?>>
                    <?= escape($level) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label for="DurationWeeks">Duration (Weeks)</label>
        <input type="number" id="DurationWeeks" name="DurationWeeks" value="<?= escape($course['DurationWeeks']) ?>" min="1" required>
        <label for="CourseLink">Course Link</label>
        <input type="url" id="CourseLink" name="CourseLink" value="<?= escape($course['CourseLink']) ?>">
        <button type="submit">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
