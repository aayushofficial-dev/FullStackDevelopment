<?php

require 'auth_check.php';

function escape($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function validateCourse($data) {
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
        $errors[] = 'Image filename is too long.';
    }

    if ($altText !== '' && mb_strlen($altText) > 255) {
        $errors[] = 'Alternative text is too long.';
    }

    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

    if (!in_array($courseLevel, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    if (
        filter_var($duration, FILTER_VALIDATE_INT) === false ||
        (int) $duration < 1
    ) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    if (
        $courseLink !== '' &&
        filter_var($courseLink, FILTER_VALIDATE_URL) === false
    ) {
        $errors[] = 'Please enter a valid course URL.';
    }

    if (
        filter_var($categoryID, FILTER_VALIDATE_INT) === false ||
        (int) $categoryID < 1
    ) {
        $errors[] = 'Please enter a valid Category ID.';
    }
    return $errors;
}
// Secure image upload
function uploadCourseImage(&$errors) {

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    if ($file['size'] > $maxSize) {
        $errors[] = 'File is too large. Maximum size is 2 MB.';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid uploaded file.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    // Verify that the uploaded file is actually an image.
    if (@getimagesize($file['tmp_name']) === false) {
        $errors[] = 'The uploaded file is not a valid image.';
        return null;
    }

    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory)) {
        $errors[] = 'Upload directory does not exist.';
        return null;
    }

    $imagePath = $uploadDirectory . $imageFile;

    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $imageFile;
}


// Delete an uploaded image safely

function deleteCourseImage($filename) {

    if (empty($filename)) {
        return;
    }

    // Only delete generated image filenames.
    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
        return;
    }

    $path = __DIR__ . '/uploads/' . $filename;

    if (is_file($path)) {
        unlink($path);
    }
}

function courseImageUrl($image) {

    if (empty($image)) {
        return '';
    }

    // Preserve existing external image URLs.
    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }

    // Uploaded images are stored inside uploads.
    return 'uploads/' . rawurlencode(basename($image));
}