<?php

require 'auth_check.php';
require_once 'connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course details.
$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Image
     FROM Course
     WHERE CourseID = :id"
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            "DELETE FROM Course WHERE CourseID = :id"
        );
        $stmt->execute(['id' => $id]);

        // Delete the uploaded image after deleting the record.
        deleteCourseImage($course['Image']);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - BIC Learning Hub</title>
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
    <h2>Delete Course</h2>
    <?php if ($error): ?>
        <p class="error"><?= escape($error) ?></p>
    <?php endif; ?>
    <p>
        Are you sure you want to delete
        <strong><?= escape($course['CourseName']) ?></strong>?
    </p>
    <form method="post">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
