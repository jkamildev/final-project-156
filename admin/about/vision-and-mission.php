<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

// Load the current text to fill the form.
$result = $conn->query(
    "SELECT description, extra_text
     FROM about_sections
     WHERE section_key = 'vision_mission'"
);

$section = $result->fetch_assoc();

if (!$section) {
    exit("The Vision and Mission row is missing. Run the about_sections setup SQL first.");
}

$vision = $section['description'] ?? '';
$mission = $section['extra_text'] ?? '';
$error = '';

// POST runs when the user clicks Save Changes.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vision = trim($_POST['vision'] ?? '');
    $mission = trim($_POST['mission'] ?? '');

    if ($vision === '' || $mission === '') {
        $error = "Enter both the vision and the mission.";
    } else {
        try {
            // Update only the Vision and Mission row.
            $stmt = $conn->prepare(
                "UPDATE about_sections
                 SET description = ?, extra_text = ?
                 WHERE section_key = 'vision_mission'"
            );

            // Each "s" means the value passed into the query is text.
            if ($stmt && $stmt->bind_param("ss", $vision, $mission) && $stmt->execute()) {
                // Redirect after saving so a refresh opens the form again.
                header("Location: vision-and-mission.php?saved=1", true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
        }

        $error = "The changes could not be saved.";
    }
}

// Display the saved content safely as text in the form.
function escapeHtml($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision and Mission | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← About Dashboard</a>
        <h1>Vision and Mission</h1>
        <p class="intro">About / Vision and Mission</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo escapeHtml($error); ?></div>
        <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
            <div class="notice" role="status">Vision and Mission updated successfully.</div>
        <?php endif; ?>

        <form class="editor" method="post" action="vision-and-mission.php">
            <label for="vision">Vision</label>
            <textarea id="vision" name="vision" rows="5" required><?php echo escapeHtml($vision); ?></textarea>

            <label for="mission">Mission</label>
            <textarea id="mission" name="mission" rows="5" required><?php echo escapeHtml($mission); ?></textarea>

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="../../about.php#vision-mission">View Vision and Mission on website</a>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>



</body>
</html>