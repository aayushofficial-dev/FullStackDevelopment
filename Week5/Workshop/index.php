<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get search, filter and page values.
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Validate filter.
$allowedLevels = [
    'Beginner',
    'Intermediate',
    'Advanced'
];

if (!in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

// Build WHERE conditions.
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(m.CourseName LIKE :searchName
                 OR m.Description LIKE :searchDescription)';
    $params['searchName'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.CourseLevel = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM Course m';

// Count matching records.
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

// Calculate pages.
$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get current page records.
$sql = "
    SELECT
        m.CourseID,
        m.CategoryID,
        m.CourseName,
        m.Description,
        m.Image,
        m.AltText,
        m.CourseLevel,
        m.DurationWeeks,
        m.CourseLink
    $fromSql
    $whereSql
    ORDER BY m.CourseID DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

// Bind search and filter values.
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

// Bind pagination values as integers.
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Total duration of all courses.
$stmt = $pdo->prepare(
    'SELECT SUM(DurationWeeks) FROM Course'
);

$stmt->execute();
$totalWeeks = $stmt->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIC Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="https://bicnepal.edu.np/images/logo.svg" alt="Biratnagar International College logo">
    <div>
        <h1>BIC Learning Hub</h1>
        <p>Student Learning Resource Platform</p>
    </div>
    <nav>
        <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="add.php">Add Course</a></li>
        </ul>
    </nav>
    <a href="logout.php">Logout</a>
</header>
<div class="container">
<main>

    <!-- About -->
    <section id="about">
        <h2>About</h2>
        <p>
            Biratnagar International College (BIC) is the first UK
            university college in Eastern Nepal. This platform gives
            students quick access to course information, study
            resources and media.
        </p>
        <ul>
            <li>Degrees in partnership with the University of Wolverhampton</li>
            <li>Lecture, Tutorial and Workshop (LTW) teaching</li>
            <li>Programmes in IT, Cybersecurity and Business</li>
        </ul>
    </section>

    <!-- Courses -->
    <section id="courses">
        <h2>Courses</h2>
        <a href="add.php">+ Add New Course</a>
        <!-- Search and Filter -->
        <form method="get" action="index.php">
            <input type="search" name="q" placeholder="Search courses..." value="<?= escape($search) ?>">
            <select name="filter">
                <option value="">All Levels</option>
                <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>
                    Beginner
                </option>
                <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
                    Intermediate
                </option>
                <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>
                    Advanced
                </option>
            </select>
            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <!-- Search Results -->
        <p>
            Showing <?= count($rows) ?> of <?= $totalRecords ?> courses.
        </p>

        <div id="cards">
            <?php if (!$rows): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $course): ?>
                <article class="card">
                    <?php if (!empty($course['Image'])): ?>
                        <img src="<?= escape(courseImageUrl($course['Image'])) ?>" alt="<?= escape($course['AltText']) ?>">
                    <?php endif; ?>
                    <h3>
                        <?= escape($course['CourseName']) ?>
                    </h3>
                    <p>
                        <?= escape($course['Description']) ?>
                    </p>
                    <p>
                        Level:
                        <?= escape($course['CourseLevel']) ?>
                    </p>
                    <p>
                        Duration:
                        <?= (int) $course['DurationWeeks'] ?> weeks
                    </p>

                    <?php if (!empty($course['CourseLink'])): ?>
                        <a href="<?= escape($course['CourseLink']) ?>" target="_blank" rel="noopener noreferrer">
                            Read more
                        </a>
                    <?php endif; ?>

                    <div class="actions">
                        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">
                            Edit
                        </a>
                        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">
                            Delete
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $linkParams = [
                    'page' => $i
                ];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);?>
                <a href="<?= escape($url) ?>" class="<?= $page === $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </section>

    <!-- Course Summary -->
    <section id="course-summary">
        <h2>Course at a glance</h2>
        <p>
            Total study time across all courses:
            <?= (int) $totalWeeks ?> weeks
        </p>
    </section>

    <!-- Media -->
    <section id="media">
        <h2>Media</h2>
        <figure>
            <img src="https://bicnepal.edu.np/images/homepage/wlv__image-h.png" alt="University of Wolverhampton">
            <figcaption>
                BIC's UK degree partner, The University of Wolverhampton
            </figcaption>
        </figure>

        <h3>Student Video</h3>
        <video controls>
            <source src="https://bicnepal.edu.np/images/stories/new/testimonial_one.mp4" type="video/mp4">
            Your browser does not support this video.
        </video>
        <h2>Study Music</h2>
        <audio controls>
            Your browser does not support this audio.
        </audio>
    </section>
</main>

<!-- Sidebar -->
<aside>
    <h2>Study Tips</h2>
    <ul>
        <li>Attend every lecture and workshop.</li>
        <li>Start assignments early.</li>
        <li>Ask your tutor when stuck.</li>
    </ul>
</aside>
</div>

<!-- Footer -->
<footer>
    <div>
        <h3>Contact</h3>
        <p>Biratnagar International College</p>
        <p>021-500050</p>
    </div>

    <div>
        <h3>Links</h3>
        <p><a href="#about">About</a></p>
        <p><a href="#courses">Courses</a></p>
    </div>
</footer>
</body>
</html>
