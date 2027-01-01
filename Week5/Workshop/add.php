<?php

require_once 'auth_check.php';
require_once 'connect.php';
require_once 'functions.php';

$errors = [];

$course = [
    'CourseName' => '',
    'CategoryID' => '',
    'Description' => '',
    'AltText' => '',
    'CourseLevel' => 'Beginner',
    'DurationWeeks' => '',
    'CourseLink' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($course as $field => $value) {
        $course[$field] = trim($_POST[$field] ?? '');
    }

    $errors = validateCourse($course);

    // Upload image only after validating course fields.
    $imageFile = null;

    if (!$errors) {
        $imageFile = uploadCourseImage($errors);
    }

    if (!$errors) {
        try {

            $stmt = $pdo->prepare(
                "INSERT INTO Course
                (
                    CategoryID,
                    CourseName,
                    Description,
                    Image,
                    AltText,
                    CourseLevel,
                    DurationWeeks,
                    CourseLink
                )
                VALUES
                (
                    :category,
                    :name,
                    :description,
                    :image,
                    :alt,
                    :level,
                    :duration,
                    :link
                )"
            );

            $stmt->execute([
                'category' => $course['CategoryID'],
                'name' => $course['CourseName'],
                'description' => $course['Description'],
                'image' => $imageFile,
                'alt' => $course['AltText'],
                'level' => $course['CourseLevel'],
                'duration' => $course['DurationWeeks'],
                'link' => $course['CourseLink']
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            // Remove uploaded file if database insert fails.
            deleteCourseImage($imageFile);

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - BIC Learning Hub</title>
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
    <h2>Add New Course</h2>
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
        <textarea id="Description" name="Description" required><?= escape($course['Description']) ?></textarea>
        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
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
        <button type="submit">Add Course</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
