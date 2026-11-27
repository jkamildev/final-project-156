<?php
require_once __DIR__ . '/config/dbconnection.php';

// This page uses one row for the department's contact details.
$result = $conn->query(
    "SELECT email, office, address FROM department_contact WHERE id = 1"
);
$contact = $result ? $result->fetch_assoc() : null;

function contactText($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination='
    . rawurlencode($contact['address'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | SAU CSE</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .contact-page {
            background: #f2f6fb;
            padding-bottom: 56px;
        }

        .contact-hero {
            padding: 48px 0;
            background: #142b58;
            color: white;
        }

        .contact-hero h1 {
            margin: 0 0 8px;
            color: white;
            font-size: clamp(2rem, 5vw, 3rem);
        }

        .contact-hero p {
            margin: 0;
            color: #dbe7fa;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            padding-top: 32px;
        }

        .contact-card {
            padding: clamp(20px, 4vw, 32px);
            border: 1px solid #dce5f2;
            border-top: 4px solid #3262b1;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 16px rgba(20, 43, 88, 0.07);
        }

        .contact-card h2 {
            margin: 0 0 16px;
            color: #142b58;
        }

        .contact-card p,
        .contact-card address {
            margin: 0 0 16px;
            color: #405572;
            font-style: normal;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .contact-card a {
            color: #244b96;
            text-decoration: underline;
        }

        .contact-card .contact-button {
            display: inline-block;
            padding: 9px 15px;
            border-radius: 6px;
            background: #244b96;
            color: white;
            text-decoration: none;
        }

        .contact-card .contact-button:hover,
        .contact-card .contact-button:focus-visible {
            background: #142b58;
        }

        .navigation a[aria-current="page"] {
            background: #244b96;
            color: white;
        }

        .contact-empty {
            padding-top: 24px;
        }

        @media (max-width: 640px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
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
            <a href="about.php">About</a>
            <a href="programmes.php">Programmes</a>
            <a href="faculty.php">Faculty</a>
            <a href="research.php">Research</a>
            <a href="index.php#notices">Notices</a>
            <a href="contact.php" aria-current="page">Contact</a>
        </div>
    </nav>

    <main class="contact-page">
        <section class="contact-hero">
            <div class="container">
                <h1>Contact the Department</h1>
                <p>Computer Science and Engineering · South Asian University</p>
            </div>
        </section>

        <div class="container">
            <?php if ($contact): ?>
                <div class="contact-grid">
                    <section class="contact-card">
                        <h2>Department Office</h2>

                        <?php if (filter_var($contact['email'], FILTER_VALIDATE_EMAIL)): ?>
                            <p>
                                <strong>Email</strong><br>
                                <a href="mailto:<?php echo contactText($contact['email']); ?>">
                                    <?php echo contactText($contact['email']); ?>
                                </a>
                            </p>
                        <?php endif; ?>

                        <p>
                            <strong>Office</strong><br>
                            <?php echo contactText($contact['office']); ?>
                        </p>

                        <a href="faculty.php">Browse faculty profiles →</a>
                    </section>

                    <section class="contact-card">
                        <h2>Visit the Campus</h2>
                        <address><?php echo contactText($contact['address']); ?></address>
                        <a class="contact-button" href="<?php echo contactText($directionsUrl); ?>">
                            Get directions ↗
                        </a>
                    </section>
                </div>
            <?php else: ?>
                <p class="contact-empty">Contact details are currently unavailable.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/include/footer.php'; ?>
</body>
</html>