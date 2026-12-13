<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Bachelors in Information Technology",
        "description" => "A 3 year degree covering programming, databases, AI, big data and cloud computing.",
        "image" => "https://bicnepal.edu.np/images/banner/bit_banner-new.jpg",
        "alt" => "Information Technology course banner",
        "category" => [
            "Name" => "Information Technology",
            "Level" => "Beginner",
            "Length" => "12 weeks"
        ],
        "modules" => [
            "Introductory Programming and Problem Solving",
            "Full Stack Development",
            "Cloud Systems",
        ],
        "link" => "https://bicnepal.edu.np/bachelors-in-information-technology"
    ],
    [
        "title" => "Bachelors in Cybersecurity",
        "description" => "A 3 year degree on protecting networks and systems from cyber threats.",
        "image" => "https://bicnepal.edu.np/images/banner/cyber-banner.jpg",
        "alt" => "Cybersecurity course banner",
        "category" => [
            "Name" => "Cybersecurity",
            "Level" => "Intermediate",
            "Length" => "12 weeks"
        ],
        "modules" => [
            "Computer Networking",
            "Ethical Hacking",
            "Network Security",
        ],
        "link" => "https://bicnepal.edu.np/bachelors-in-cybersecurity"
    ],
    [
        "title" => "Bachelors in International Business Management",
        "description" => "A 3 year degree on global business, digital skills and sustainability.",
        "image" => "https://bicnepal.edu.np/images/banner/bibm-new.jpg",
        "alt" => "International Business Management course banner",
        "category" => [
            "Name" => "Business",
            "Level" => "Beginner",
            "Length" => "12 weeks"
        ],
        "modules" => [
            "Introduction to Digital Business",
            "Managing Finance and Accounts",
            "Corporate Strategy and International Business",
        ],
        "link" => "https://bicnepal.edu.np/bachelors-in-international-business-management"
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform</title>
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
                <!-- <li><a href="#life">Campus Life</a></li> -->
            </ul>
        </nav>
    </header>

    <div class="container">
        <main>
            <section id="about">
                <h2>About</h2>
                <p>
                    Biratnagar International College (BIC) is the first UK university college in
                    Eastern Nepal. This platform gives students quick access to course information,
                    study resources and media.
                </p>
                <ul>
                    <li>Degrees in partnership with the University of Wolverhampton</li>
                    <li>Lecture, Tutorial and Workshop (LTW) teaching</li>
                    <li>Programmes in IT, Cybersecurity and Business</li>
                </ul>
            </section>

            <section id="courses">
                <h2>Courses</h2>

                <div id="cards">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <ul>
                                <?php foreach ($course["modules"] as $module): ?>
                                    <li><?= htmlspecialchars($module) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?= htmlspecialchars($course["link"]) ?>">Read more</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner-courses">
                <h2>Beginner Courses</h2>
                <div id="cards">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="course-summary">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= $totalWeeks ?> weeks</p>
            </section>

            <section id="media">
                <h2>Media</h2>

                <figure>
                    <img src="https://bicnepal.edu.np/images/homepage/wlv__image-h.png" alt="Uni of Wolverhampton">
                    <figcaption>BIC's UK degree partner, The University of Wolverhampton</figcaption>
                </figure>

                <h3>Student Video</h3>
                <video controls>
                    <source src="https://bicnepal.edu.np/images/stories/new/testimonial_one.mp4" type="video/mp4">
                    Your browser does not support this video.
                </video>

                <h2>Study Music</h2>
                <audio controls>
                    <source src="" type="">
                    Your browser does not support this audio.
                </audio>
            </section>
        </main>

        <aside>
            <h2>Study Tips</h2>
            <ul>
                <li>Attend every lecture and workshop.</li>
                <li>Start assignment early</li>
                <li>Ask your tutor when stuck.</li>
            </ul>
        </aside>
    </div>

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
