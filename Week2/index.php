
<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML Fundamentals",
        "description" => "Build professional web pages using HTML and semantic elements.",
        "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg",
        "alt" => "HTML5 orange shield logo",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "CSS Web Design",
        "description" => "Master modern styling, animations, Flexbox and CSS Grid.",
        "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg",
        "alt" => "CSS3 blue shield logo",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "JavaScript Programming",
        "description" => "Create interactive websites using JavaScript programming.",
        "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg",
        "alt" => "JavaScript yellow logo",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ],
    [
        "title" => "PHP Development",
        "description" => "Learn PHP, arrays, functions and dynamic website development.",
        "image" => "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg",
        "alt" => "PHP purple logo",
        "category" => ["Level" => "Intermediate", "Length" => "4 weeks"]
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

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="navbar">
    <div class="container nav-content">

        <a href="#home" class="brand">
            <img
                src="https://img.icons8.com/fluency/96/graduation-cap.png"
                alt="LearnHub graduation cap logo"
            >
            <span>Learn<span class="brand-highlight">Hub</span></span>
        </a>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner</a>
            <a href="#overview">Overview</a>
        </nav>

        <a href="#courses" class="nav-button">Start Learning</a>

    </div>
</header>


<!-- HERO SECTION -->
<section class="hero" id="home">

    <div class="hero-glow glow-one"></div>
    <div class="hero-glow glow-two"></div>

    <div class="container hero-content">

        <div class="hero-text">

            <span class="hero-label">
                ✦ YOUR FUTURE STARTS HERE
            </span>

            <h1>
                Learn Skills.<br>
                Build Your <span>Future.</span>
            </h1>

            <p>
                Discover programming courses, improve your
                knowledge and develop real-world skills with LearnHub.
            </p>

            <div class="hero-actions">
                <a href="#courses" class="primary-button">
                    Explore Courses →
                </a>

                <a href="#overview" class="secondary-button">
                    View Overview
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <strong>4+</strong>
                    <small>Courses</small>
                </div>

                <div>
                    <strong>2</strong>
                    <small>Learning Levels</small>
                </div>

                <div>
                    <strong>19</strong>
                    <small>Study Weeks</small>
                </div>
            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>

            <div class="hero-image-card">
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=85"
                    alt="Student learning with digital technology"
                >
            </div>

            <div class="floating-card float-top">
                <span>🎓</span>
                <div>
                    <strong>Learn Every Day</strong>
                    <small>Build your skills</small>
                </div>
            </div>

            <div class="floating-card float-bottom">
                <span>🚀</span>
                <div>
                    <strong>Keep Growing</strong>
                    <small>Your future matters</small>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- FEATURED COURSES -->
<main class="container">

<section class="section" id="courses">

    <div class="section-heading">
        <span class="section-tag">OUR LEARNING PROGRAMS</span>
        <h2>Explore Featured Courses</h2>
        <p>Learn essential skills with our practical programming courses.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="course-card">

                <div class="course-image">
                    <img
                        src="<?= htmlspecialchars($course['image']) ?>"
                        alt="<?= htmlspecialchars($course['alt']) ?>"
                    >
                </div>

                <div class="course-info">

                    <span class="level-badge">
                        <?= htmlspecialchars($course['category']['Level']) ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($course['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['description']) ?>
                    </p>

                    <div class="course-footer">
                        <span>◷ <?= formatDuration((int)$course['category']['Length']) ?></span>
                        <span class="course-arrow">↗</span>
                    </div>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<!-- BEGINNER COURSES -->
<section class="section beginner-section" id="beginner">

    <div class="section-heading">
        <span class="section-tag">START FROM ZERO</span>
        <h2>Beginner Courses</h2>
        <p>Start your programming journey with beginner-friendly lessons.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="course-card beginner-card">

                <div class="course-image">
                    <img
                        src="<?= htmlspecialchars($course['image']) ?>"
                        alt="<?= htmlspecialchars($course['alt']) ?>"
                    >
                </div>

                <div class="course-info">

                    <span class="level-badge">Beginner</span>

                    <h3>
                        <?= htmlspecialchars($course['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['description']) ?>
                    </p>

                    <div class="course-footer">
                        <span>◷ <?= formatDuration((int)$course['category']['Length']) ?></span>
                        <span class="course-arrow">↗</span>
                    </div>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<!-- COURSE SUMMARY -->
<section class="overview-section" id="overview">

    <div class="section-heading">
        <span class="section-tag">YOUR LEARNING PLAN</span>
        <h2>Course at a Glance</h2>
        <p>Check the duration of every available course.</p>
    </div>

    <div class="overview-card">

        <ul class="summary-list">

            <?php foreach ($courseSummaries as $summary): ?>

                <li>
                    <span class="check-icon">✓</span>
                    <?= htmlspecialchars($summary) ?>
                </li>

            <?php endforeach; ?>

        </ul>

        <div class="total-box">
            <span>📚</span>
            <div>
                <small>Total Study Time</small>
                <h3><?= $totalWeeks ?> Weeks</h3>
            </div>
        </div>

    </div>

</section>

</main>


<!-- FOOTER -->
<footer class="footer">

    <div class="container footer-content">

        <div class="footer-brand">
            <img
                src="https://img.icons8.com/fluency/96/graduation-cap.png"
                alt="LearnHub logo"
            >
            <span>LearnHub</span>
        </div>

        <p>Learn today. Lead tomorrow.</p>

        <p class="copyright">
            © 2026 LearnHub. Student Learning Resource Platform.
        </p>

    </div>

</footer>

</body>
</html>
