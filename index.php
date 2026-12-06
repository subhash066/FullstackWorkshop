<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Python for Beginners",
        "description" => "Learn Python programming from the basics.",
        "image" => "https://img.youtube.com/vi/UrsmFxEIp5k/hqdefault.jpg",
        "alt" => "Python course",
        "link" => "https://www.youtube.com/watch?v=UrsmFxEIp5k&t=13445s",
        "category" => [
            "Topic" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Full Stack Development",
        "description" => "Understand how modern websites are developed.",
        "image" => "https://img.youtube.com/vi/HVjjoMvutj4/hqdefault.jpg",
        "alt" => "Web development course",
        "link" => "https://www.youtube.com/watch?v=HVjjoMvutj4",
        "category" => [
            "Topic" => "Web Development",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Java Programming",
        "description" => "Build your programming foundation with Java.",
        "image" => "https://img.youtube.com/vi/UmnCZ7-9yDY/hqdefault.jpg",
        "alt" => "Java course",
        "link" => "https://www.youtube.com/watch?v=UmnCZ7-9yDY&t=444s",
        "category" => [
            "Topic" => "Programming",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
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
    <title>SKILL UP - Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header and Navigation -->
    <header>
        <nav class="navbar">
            <h2 class="logo">SKILL<span>UP.</span></h2>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="hero-text">
                <p class="tag">YOUR LEARNING JOURNEY STARTS HERE</p>
                <h1>Learn New Skills.<br>Build Your <span>Future.</span></h1>
                <p>Explore useful courses, educational resources and learning materials to improve your knowledge.</p>
                <a href="#courses" class="btn">Explore Courses</a>
            </div>
            <img src="image1.png" alt="Students learning together">
        </section>

        <!-- Courses Section -->
        <section class="section" id="courses">
            <?php
            $courseGroups = [
                [
                    "tag" => "START LEARNING",
                    "title" => "Explore Our Courses",
                    "subtitle" => "Choose a course and start developing new skills.",
                    "courses" => $featuredCourses,
                    "isSubsection" => false
                ],
                [
                    "tag" => "BEGINNER LEVEL",
                    "title" => "Beginner Courses",
                    "subtitle" => "Courses designed for learners starting from the basics.",
                    "courses" => $beginnerCourses,
                    "isSubsection" => true
                ]
            ];
            ?>

            <?php foreach ($courseGroups as $group): ?>
                <div class="heading<?= $group["isSubsection"] ? " subsection-heading" : "" ?>">
                    <p class="tag"><?= htmlspecialchars($group["tag"]) ?></p>
                    <?php if ($group["isSubsection"]): ?>
                        <h3><?= htmlspecialchars($group["title"]) ?></h3>
                    <?php else: ?>
                        <h2><?= htmlspecialchars($group["title"]) ?></h2>
                    <?php endif; ?>
                    <p><?= htmlspecialchars($group["subtitle"]) ?></p>
                </div>

                <div class="course-container">
                    <?php foreach ($group["courses"] as $course): ?>
                        <article class="course-card">
                            <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">
                                <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                            </a>
                            <div class="course-info">
                                <span class="category">
                                    <?= htmlspecialchars($course["category"]["Topic"]) ?> ·
                                    <?= htmlspecialchars($course["category"]["Level"]) ?> ·
                                    <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <a class="course-link" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">Start Learning →</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <div class="course-summary-box">
                <p class="tag">QUICK OVERVIEW</p>
                <h3>Course at a Glance</h3>
                <ul class="course-summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-study-time">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
            </div>
        </section>

        <!-- Learning Resources -->
        <section class="section" id="resources">
            <div class="heading">
                <p class="tag">LEARNING MATERIALS</p>
                <h2>Useful Learning Resources</h2>
                <p>Explore websites that help you learn and practise.</p>
            </div>

            <div class="resource-container">
                <article class="resource-card">
                    <h3>W3Schools</h3>
                    <p>Learn HTML, CSS, JavaScript and other technologies.</p>
                    <a href="https://www.w3schools.com/" target="_blank">Visit Website →</a>
                </article>

                <article class="resource-card">
                    <h3>Python.org</h3>
                    <p>Explore Python tutorials and official documentation.</p>
                    <a href="https://www.python.org/" target="_blank">Visit Website →</a>
                </article>

                <article class="resource-card">
                    <h3>GeeksforGeeks</h3>
                    <p>Improve programming and computer science knowledge.</p>
                    <a href="https://www.geeksforgeeks.org/" target="_blank">Visit Website →</a>
                </article>

                <article class="resource-card">
                    <h3>Coursera</h3>
                    <p>Discover online courses from different universities.</p>
                    <a href="https://www.coursera.org/" target="_blank">Visit Website →</a>
                </article>
            </div>

            <aside class="tip">
                <h3>💡 Daily Learning Tip</h3>
                <p>Spend at least 30 minutes every day learning something new. Consistency creates progress!</p>
            </aside>
        </section>

        <!-- Featured Section -->
        <section class="featured section">
            <figure>
                <img src="image2.jpeg" alt="Learning and educational materials">
                <figcaption>Practice makes learning better.</figcaption>
            </figure>

            <div>
                <p class="tag">KEEP IMPROVING</p>
                <h2>Knowledge is Your Greatest Investment</h2>
                <p>Learning is a continuous process. Explore new ideas, practise your skills and keep moving forward.</p>
            </div>
        </section>

        <!-- Educational Media -->
        <section class="section media-section" id="media">
            <div class="heading">
                <p class="tag">WATCH & LISTEN</p>
                <h2>Educational Media</h2>
                <p>Explore science through short video and audio lessons.</p>
            </div>

            <div class="media-container">
                <article class="media-card">
                    <p class="media-label">VIDEO LESSON · 15 SECONDS</p>
                    <h3>Daily Routine</h3>
                    <video id="eduVideo" controls>
                        <source src="video.mp4" type="video/webm">
                        Your browser does not support video.
                    </video>
                    <p>Watch a short demonstration of a timer circuit based on capacitors.</p>
                </article>

                <article class="media-card">
                    <p class="media-label">AUDIO LESSON · 10 SECONDS</p>
                    <h3>The Sound of the Big Bang</h3>
                    <div class="audio-icon">🎧</div>
                    <audio controls>
                        <source src="bigbang.wav">
                        Your browser does not support audio.
                    </audio>
                    <p>Listen to a scientific sound simulation based on the Big Bang.</p>
                </article>
            </div>
        </section>

        <!-- About Section -->
        <section class="section about" id="about">
            <p class="tag">ABOUT OUR PLATFORM</p>
            <h2>Welcome to SKILL UP</h2>
            <p>SKILL UP is a student learning resource platform designed to make learning simple and accessible. It provides courses, useful resources, videos and audio materials in one place.</p>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <h2>SKILL UP.</h2>
        <p>Learn Today, Lead Tomorrow.</p>
        <p>© 2026 SKILL UP. All Rights Reserved.</p>
    </footer>

    <!-- Stop Video After 12 Seconds -->
    <script>
        const video = document.getElementById("eduVideo");

        video.addEventListener("timeupdate", function () {
            if (video.currentTime >= 12) {
                video.pause();
                video.currentTime = 0;
            }
        });
    </script>

</body>
</html>