<?php
require_once __DIR__ . "/config/dbconnection.php";

// Use section_key to find each section by name.
$sections = [];
$result = $conn->query("SELECT * FROM about_sections");

while ($row = $result->fetch_assoc()) {
    $sections[$row['section_key']] = $row;
}

$intro = $sections['introduction'] ?? [];
$visionMission = $sections['vision_mission'] ?? [];
$head = $sections['heads_message'] ?? [];
$facilities = $sections['facilities'] ?? [];

// Display database text safely in HTML.
function aboutText($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About the Department | SAU CSE</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="about.css">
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
            <img
                src="assets/Images/South-Asian-University-logo-removebg-preview.png"
                alt="South Asian University logo"
                class="logo"
            >
            <div>
                <p class="university-name">SOUTH ASIAN UNIVERSITY</p>
                <h2>Department of Computer Science and Engineering</h2>
            </div>
        </div>
    </header>

    <nav aria-label="Main navigation">
        <div class="container navigation">
            <a href="index.php">Home</a>
            <a href="about.php" aria-current="page">About</a>
            <a href="index.php#programmes">Programmes</a>
            <a href="faculty.php">Faculty</a>
            <a href="index.php#research">Research</a>
            <a href="index.php#notices">Notices</a>
            <a href="index.php#contact">Contact</a>
        </div>
    </nav>

    <main class="about-page" id="top">
        <section class="about-hero">
            <div class="container">
                <a href="index.php">← Home</a>
                <h1>About the Department</h1>
                <p>Computer Science and Engineering · South Asian University</p>
            </div>
        </section>

        <div class="container">
            <div class="about-jump" role="navigation" aria-label="About sections">
                <a href="#introduction">Introduction</a>
                <a href="#vision-mission">Vision and Mission</a>
                <a href="#heads-message">Head’s Message</a>
                <a href="#facilities">Facilities</a>
            </div>

            <section class="about-block" id="introduction">
                <div class="about-split<?php echo empty($intro['photo_path']) ? ' about-text-only' : ''; ?>">
                    <div>
                        <h2><?php echo aboutText($intro['heading'] ?? 'Department Introduction'); ?></h2>
                        <p class="about-copy"><?php echo aboutText(
                            $intro['description'] ?: 'The Department of Computer Science and Engineering offers opportunities to explore computing through academic study and research.'
                        ); ?></p>
                    </div>

                    <?php if (!empty($intro['photo_path'])): ?>
                        <img class="about-photo"
                             src="<?php echo aboutText($intro['photo_path']); ?>"
                             alt="Computer Science and Engineering department">
                    <?php endif; ?>
                </div>
            </section>

            <section class="about-block" id="vision-mission">
                <h2><?php echo aboutText($visionMission['heading'] ?? 'Vision and Mission'); ?></h2>

                <div class="about-values">
                    <div class="about-value">
                        <h3>Vision</h3>
                        <p class="about-copy"><?php echo aboutText(
                            ($visionMission['description'] ?? '') ?: 'Vision details will be published here.'
                        ); ?></p>
                    </div>

                    <div class="about-value">
                        <h3>Mission</h3>
                        <p class="about-copy"><?php echo aboutText(
                            ($visionMission['extra_text'] ?? '') ?: 'Mission details will be published here.'
                        ); ?></p>
                    </div>
                </div>
            </section>

            <section class="about-block" id="heads-message">
                <div class="about-split<?php echo empty($head['photo_path']) ? ' about-text-only' : ''; ?>">
                    <div>
                        <h2><?php echo aboutText($head['heading'] ?? 'Head’s Message'); ?></h2>

                        <?php if (!empty($head['person_name'])): ?>
                            <h3><?php echo aboutText($head['person_name']); ?></h3>
                        <?php endif; ?>

                        <?php if (!empty($head['position'])): ?>
                            <p class="about-person"><?php echo aboutText($head['position']); ?></p>
                        <?php endif; ?>

                        <p class="about-copy"><?php echo aboutText(
                            ($head['description'] ?? '') ?: 'The department head’s message will be published here.'
                        ); ?></p>
                    </div>

                    <?php if (!empty($head['photo_path'])): ?>
                        <img class="about-photo"
                             src="<?php echo aboutText($head['photo_path']); ?>"
                             alt="<?php echo aboutText(($head['person_name'] ?? '') ?: 'Department head'); ?>"
                             loading="lazy">
                    <?php endif; ?>
                </div>
            </section>

            <section class="about-block" id="facilities">
                <div class="about-split<?php echo empty($facilities['photo_path']) ? ' about-text-only' : ''; ?>">
                    <div>
                        <h2><?php echo aboutText($facilities['heading'] ?? 'Department Facilities'); ?></h2>
                        <p class="about-copy"><?php echo aboutText(
                            ($facilities['description'] ?? '') ?: 'Department facility details will be published here.'
                        ); ?></p>
                    </div>

                    <?php if (!empty($facilities['photo_path'])): ?>
                        <img class="about-photo"
                             src="<?php echo aboutText($facilities['photo_path']); ?>"
                             alt="<?php echo aboutText($facilities['heading'] ?? 'Department facilities'); ?>"
                             loading="lazy">
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

   

        <?php require __DIR__ . '/include/footer.php'; ?>  
</body>
</html>