<?php
require_once __DIR__ . '/config/dbconnection.php';

// The order here controls the order of the sections on the page.
$categories = [
    'undergraduate' => 'Undergraduate',
    'integrated'    => 'Integrated and Dual Degree',
    'postgraduate'  => 'Postgraduate',
    'doctoral'      => 'Doctoral Research'
];

$programmes = [];
$result = $conn->query(
    "SELECT category, name, description, duration, course_url
     FROM programmes
     ORDER BY id"
);

// Put each database row in its category.
while ($row = $result->fetch_assoc()) {
    $programmes[$row['category']][] = $row;
}

// Display database text safely inside HTML.
function programmeText($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmes | SAU CSE</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="programmes.css">
    <link rel="icon" type="image/png" href="./assets/Images/images.png">

    <style>

    </style>
</head>

<body>
    <div class="top-bar">
        <div class="container top-content">
            <span>South Asian University · New Delhi</span>
            <a href="https://sau.int/">University Website ↗</a>
        </div>
    </div>

    <header>
        <div class="container header-content">
            <img src="assets/Images/South-Asian-University-logo-removebg-preview.png"
                alt="South Asian University logo" class="logo">
            <div>
                <p class="university-name">SOUTH ASIAN UNIVERSITY</p>
                <h2>Department of Computer Science and Engineering</h2>
            </div>
        </div>
    </header>

    <nav aria-label="Main navigation">
        <div class="container navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="programmes.php" aria-current="page">Programmes</a>
            <a href="faculty.php">Faculty</a>
            <a href="index.php#research">Research</a>
            <a href="index.php#notices">Notices</a>
            <a href="index.php#contact">Contact</a>
        </div>
    </nav>

    <main class="programmes-page">
        <section class="programmes-hero">
            <div class="container">
                <h1>Programmes</h1>
                <p>Explore degree and research programmes in Computer Science and Engineering.</p>
                <a href="https://sau.int/department-of-computer-science-and-engineering/">
                    Visit the official SAU department page ↗
                </a>
            </div>
        </section>

        <div class="container">
            <div class="programme-jump" role="navigation" aria-label="Programme categories">
                <?php foreach ($categories as $key => $label): ?>
                    <a href="#<?php echo $key; ?>"><?php echo programmeText($label); ?></a>
                <?php endforeach; ?>
            </div>

            <?php foreach ($categories as $key => $label): ?>
                <section class="programme-section" id="<?php echo $key; ?>">
                    <h2><?php echo programmeText($label); ?></h2>

                    <?php if (empty($programmes[$key])): ?>
                        <p>No programmes listed in this category.</p>
                    <?php else: ?>
                        <div class="programme-grid">
                            <?php foreach ($programmes[$key] as $programme): ?>
                                <article class="programme-card">
                                    <h3><?php echo programmeText($programme['name']); ?></h3>

                                    <?php if (!empty($programme['description'])): ?>
                                        <p><?php echo programmeText($programme['description']); ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($programme['eligibility'])): ?>
                                        <p>
                                            <strong>Eligibility</strong><br>
                                            <?php echo programmeText($programme['eligibility']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php
                                    $applicationUrl = $programme['application_url'] ?? '';
                                    $applicationScheme = strtolower((string) parse_url($applicationUrl, PHP_URL_SCHEME));
                                    ?>

                                    <?php if (
                                        in_array($applicationScheme, ['http', 'https'], true)
                                        && filter_var($applicationUrl, FILTER_VALIDATE_URL)
                                    ): ?>
                                        <p>
                                            <a href="<?php echo programmeText($applicationUrl); ?>">
                                                Apply for this programme ↗
                                            </a>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($programme['duration'])): ?>
                                        <p class="programme-duration">
                                            <?php echo programmeText($programme['duration']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php
                                    $courseUrl = $programme['course_url'] ?? '';
                                    $scheme = strtolower((string) parse_url($courseUrl, PHP_URL_SCHEME));
                                    ?>
                                    <?php if (
                                        in_array($scheme, ['http', 'https'], true)
                                        && filter_var($courseUrl, FILTER_VALIDATE_URL)
                                    ): ?>
                                        <a href="<?php echo programmeText($courseUrl); ?>">
                                            View course structure ↗
                                        </a>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </main>

    <?php require __DIR__ . '/include/footer.php'; ?>
</body>

</html>