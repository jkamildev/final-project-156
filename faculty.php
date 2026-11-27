<?php
require_once __DIR__ . "/config/dbconnection.php";

$result = $conn->query(
    "SELECT name, designation, qualification, email, photo_path
     FROM faculty_members
     ORDER BY id"
);

// Escape database values before displaying them in HTML.
function facultyText($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Members | SAU CSE</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="faculty.css?v=3">
<link rel="icon" type="image/png" href="./assets/Images/images.png">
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
            <a href="index.php#about">About</a>
            <a href="index.php#programmes">Programmes</a>
            <a href="faculty.php" class="current" aria-current="page">Faculty</a>
            <a href="index.php#research">Research</a>
            <a href="index.php#notices">Notices</a>
            <a href="index.php#contact">Contact</a>
        </div>
    </nav>

    <main>
        <section class="section faculty-section">
            <div class="container">
                <div class="faculty-heading">
                    <h1>Faculty Members</h1>
                    <p>Department of Computer Science and Engineering</p>
                </div>

                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="faculty-grid">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <article class="faculty-card">
                                <div class="faculty-portrait">
                                    <?php if (!empty($row['photo_path'])): ?>
                                        <img
                                            src="<?php echo facultyText($row['photo_path']); ?>"
                                            alt="<?php echo facultyText($row['name']); ?>"
                                            loading="lazy"
                                        >
                                    <?php else: ?>
                                        <span>Photo unavailable</span>
                                    <?php endif; ?>
                                </div>

                                <div class="faculty-info">
                                    <h3><?php echo facultyText($row['name']); ?></h3>

                                    <?php if (!empty($row['designation'])): ?>
                                        <p class="faculty-designation">
                                            <?php echo facultyText($row['designation']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($row['qualification'])): ?>
                                        <p class="faculty-qualification">
                                            <?php echo facultyText($row['qualification']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($row['email'])): ?>
                                        <a class="faculty-email"
                                           href="mailto:<?php echo facultyText($row['email']); ?>">
                                            <?php echo facultyText($row['email']); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="faculty-empty">No faculty members found.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>


    <?php if (($_GET['saved'] ?? '') === '1'): ?>
        <script>
            alert("Faculty data saved successfully!");
        </script>
    <?php endif; ?>


        <?php require __DIR__ . '/include/footer.php'; ?>  
</body>
</html>