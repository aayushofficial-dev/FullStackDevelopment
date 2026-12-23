
<?php

function escape($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function validateCourse($data)
{

    $errors = [];

    $courseName = trim($data['CourseName'] ?? '');
    $description = trim($data['Description'] ?? '');
    $image = trim($data['Image'] ?? '');
    $altText = trim($data['AltText'] ?? '');
    $courseLevel = trim($data['CourseLevel'] ?? '');
    $duration = $data['DurationWeeks'] ?? '';
    $courseLink = trim($data['CourseLink'] ?? '');
    $categoryID = $data['CategoryID'] ?? '';

    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must not exceed 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($image !== '' && mb_strlen($image) > 255) {
        $errors[] = 'Image path is too long.';
    }

    if ($altText !== '' && mb_strlen($altText) > 255) {
        $errors[] = 'Alternative text is too long.';
    }

    $allowedLevels = [
        'Beginner',
        'Intermediate',
        'Advanced'
    ];

    if (!in_array($courseLevel, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false || (int) $duration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    if ($courseLink !== '' && filter_var($courseLink, FILTER_VALIDATE_URL) === false) {
        $errors[] = 'Please enter a valid course URL.';
    }

    if (filter_var($categoryID, FILTER_VALIDATE_INT) === false || (int) $categoryID < 1) {
        $errors[] = 'Please enter a valid Category ID.';
    }

    return $errors;
}
