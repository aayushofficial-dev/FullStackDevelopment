<?php
require_once 'connect.php';
require_once 'functions.php';

// Get all courses
$stmt = $pdo->prepare(
    "SELECT CourseID, CategoryID, CourseName, Description,
            Image, AltText, CourseLevel, DurationWeeks, CourseLink
     FROM Course
     ORDER BY CourseID DESC"
);

$stmt->execute();
$featuredCourses = $stmt->fetchAll();

// Get beginner courses
$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Description, Image,
            AltText, CourseLevel, DurationWeeks, CourseLink
     FROM Course
     WHERE CourseLevel = :level
     ORDER BY CourseID DESC"
);

$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// Calculate total duration
$stmt = $pdo->prepare(
    "SELECT SUM(DurationWeeks) AS TotalWeeks FROM Course"
);

$stmt->execute();
$totalWeeks = $stmt->fetch()['TotalWeeks'] ?? 0;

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
    </header>
    <div class="container">
        <main>
            <!-- About Section -->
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
            <!-- All Courses -->
            <section id="courses">
                <h2>Courses</h2>
                <a href="add.php">+ Add New Course</a>
                <div id="cards">
                    <?php if (!$featuredCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <?php if (!empty($course['Image'])): ?>
                                <img src="<?= escape($course['Image']) ?>" alt="<?= escape($course['AltText']) ?>">
                            <?php endif; ?>
                            <h3>
                                <?= escape($course['CourseName']) ?>
                            </h3>
                            <p>
                                <?= escape($course['Description']) ?>
                            </p>
                            <p>
                                Level: <?= escape($course['CourseLevel']) ?>
                            </p>
                            <p>
                                Duration: <?= (int) $course['DurationWeeks'] ?> weeks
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
            </section>
            <!-- Beginner Courses -->
            <section id="beginner-courses">
                <h2>Beginner Courses</h2>
                <div id="cards">
                    <?php if (!$beginnerCourses): ?>
                        <p>No beginner courses found.</p>
                    <?php endif; ?>
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <?php if (!empty($course['Image'])): ?>
                                <img src="<?= escape($course['Image']) ?>" alt="<?= escape($course['AltText']) ?>">
                            <?php endif; ?>
                            <h3>
                                <?= escape($course['CourseName']) ?>
                            </h3>
                            <p>
                                <?= escape($course['Description']) ?>
                            </p>
                            <span>
                                <?= escape($course['CourseLevel']) ?>
                            </span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- Course Summary -->
            <section id="course-summary">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($featuredCourses as $course): ?>
                        <li>
                            <?= escape($course['CourseName']) ?>
                            (<?= (int) $course['DurationWeeks'] ?> weeks)
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p>
                    Total study time:
                    <?= (int) $totalWeeks ?> weeks
                </p>
            </section>
            <!-- Media -->
            <section id="media">
                <h2>Media</h2>
                <figure>
                    <img src="https://bicnepal.edu.np/images/homepage/wlv__image-h.png"
                        alt="University of Wolverhampton">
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