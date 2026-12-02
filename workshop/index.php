
<?php

require_once 'function.php';

$featuredCourses = [
    [
        "title" => "Programming",
        "description" => "Learn coding and basic programming skills.",
        "image" => "Mind Lattice.jpeg",
        "alt" => "Image of programming",
        "category" => ["Level" => "Beginner", "Length" => 8]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn how to create simple websites.",
        "image" => "web .jpeg",
        "alt" => "Image of Web Development",
        "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
        "title" => "Data Analysis",
        "description" => "Learn how to understand data and charts.",
        "image" => "Data Analyst Course In Gurgaon Building Industry Ready Analytical Skills.jpeg",
        "alt" => "Image of Data Analyst",
        "category" => ["Level" => "Intermediate", "Length" => 5]
    ],
    [
        "title" => "Database",
        "description" => "Learn basic SQL and database concepts.",
        "image" => "Data Base.jpeg",
        "alt" => "Image of Database",
        "category" => ["Level" => "Intermediate", "Length" => 4]
    ],
    [
        "title" => "Cyber Security",
        "description" => "Learn how to stay safe online.",
        "image" => "cyber security.jpeg",
        "alt" => "Image of Cyber Security",
        "category" => ["Level" => "Beginner", "Length" => 1]
    ]
];
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Time</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Learning Time</h1>

    <nav>
        <a href="#courses">Courses</a>
        <a href="#media">Media</a>
        <a href="#tips">Tips</a>
    </nav>
</header>

<main>

<div class="layout">

<section>

<h2 id="courses">Courses</h2>

<div class="cards">

<?php foreach ($featuredCourses as $course): ?>

    <article>
        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

        <h3><?= $course["title"] ?></h3>

        <p><?= $course["description"] ?></p>

        <span><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
    </article>

<?php endforeach; ?>

</div>

<h2 id="beginner">Beginner Courses</h2>

<div class="cards">

<?php foreach ($beginnerCourses as $course): ?>

    <article>
        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

        <h3><?= $course["title"] ?></h3>

        <p><?= $course["description"] ?></p>

        <span><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
    </article>

<?php endforeach; ?>

</div>

<h2>Course at a glance</h2>

<ul>
<?php foreach ($courseSummaries as $summary): ?>
    <li><?= $summary ?></li>
<?php endforeach; ?>
</ul>

<p>Total study time: <?= formatDuration($totalWeeks) ?></p>

<h2 id="media">Learning Media</h2>

<video controls>
    <source src="https://www.w3schools.com/html/mov_bbb.mp4">
</video>

<audio controls>
    <source src="https://www.w3schools.com/html/horse.ogg">
</audio>

</section>
<aside id="tips">

    <h2>Quick Links</h2>

    <ul>
        <li>Programming</li>
        <li>Web Development</li>
        <li>Database</li>
        <li>Cyber Security</li>
    </ul>

    <h3>Study Tip</h3>

    <p>Study a little every day and revise regularly.</p>

</aside>

</div>

<section class="about">

    <h2>About Learning Time</h2>

    <p>
        Learning Time helps students find courses, study materials
        and useful learning resources in one place.
    </p>

</section>

</main>

<footer>
    <p>© 2026 Learning Time | Student Learning Platform</p>
</footer>

</body>
</html>
