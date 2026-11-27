<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

// Your current setup has one doctoral programme.
$result = $conn->query(
    "SELECT id, name, eligibility, description, application_url
     FROM programmes
     WHERE category = 'doctoral'
     ORDER BY id
     LIMIT 1"
);

$programme = $result->fetch_assoc();

if (!$programme) {
    http_response_code(404);
    exit("No doctoral programme found. Add the PhD row to the programmes table first.");
}

$id = (int) $programme['id'];
$name = $programme['name'];
$eligibility = $programme['eligibility'] ?? '';
$description = $programme['description'] ?? '';
$applicationUrl = $programme['application_url'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['programme-name'] ?? '');
    $eligibility = trim($_POST['eligibility'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $applicationUrl = trim($_POST['application-url'] ?? '');

    $scheme = strtolower((string) parse_url($applicationUrl, PHP_URL_SCHEME));

    if ($name === '') {
        $error = "Enter the programme name.";
    } elseif (
        $applicationUrl !== ''
        && (!filter_var($applicationUrl, FILTER_VALIDATE_URL)
            || !in_array($scheme, ['http', 'https'], true))
    ) {
        $error = "Enter a complete application URL starting with https:// or http://.";
    } else {
        try {
            // Update the selected row only if it belongs to the doctoral category.
            $stmt = $conn->prepare(
                "UPDATE programmes
                 SET name = ?, eligibility = ?, description = ?, application_url = ?
                 WHERE id = ? AND category = 'doctoral'"
            );

            // Four strings followed by the integer ID.
            if ($stmt && $stmt->bind_param(
                "ssssi",
                $name,
                $eligibility,
                $description,
                $applicationUrl,
                $id
            ) && $stmt->execute()) {
                header("Location: doctoral-research.php?saved=1", true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
        }

        $error = "The programme could not be saved. Check that its name is unique.";
    }
}

function doctoralText($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctoral Research | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← Programmes Dashboard</a>
        <h1>Doctoral Research</h1>
        <p class="intro">Programmes / Doctoral Research</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo doctoralText($error); ?></div>
        <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
            <div class="notice" role="status">Doctoral programme updated successfully.</div>
        <?php endif; ?>

        <form class="editor" method="post" action="doctoral-research.php">
            <label for="programme-name">Programme name</label>
            <input id="programme-name" name="programme-name" type="text"
                   maxlength="200" value="<?php echo doctoralText($name); ?>" required>

            <label for="eligibility">Eligibility</label>
            <input id="eligibility" name="eligibility" type="text"
                   value="<?php echo doctoralText($eligibility); ?>">

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"><?php echo doctoralText($description); ?></textarea>

            <label for="application-url">Application URL</label>
            <input id="application-url" name="application-url" type="url"
                   maxlength="500" value="<?php echo doctoralText($applicationUrl); ?>">

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="../../programmes.php#doctoral">View Doctoral Research on website</a>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>
</body>
</html>