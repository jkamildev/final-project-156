<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

// Load the saved information so the form opens with the current values.
$result = $conn->query(
    "SELECT person_name, position, description, photo_path
     FROM about_sections
     WHERE section_key = 'heads_message'"
);

$head = $result->fetch_assoc();

if (!$head) {
    exit("The Head’s Message row is missing. Run the about_sections setup SQL first.");
}

$name = $head['person_name'] ?? '';
$position = $head['position'] ?? '';
$message = $head['description'] ?? '';
$currentPhoto = $head['photo_path'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $photo = $_FILES['photo'] ?? [];
    $uploadError = $photo['error'] ?? UPLOAD_ERR_NO_FILE;
    $newPhotoPath = null;
    $uploadedFile = null;

    if ($name === '' || $position === '' || $message === '') {
        $error = "Enter the name, position, and message.";
    }

    // Check and save the photo only when the user selects one.
    if ($error === '' && $uploadError !== UPLOAD_ERR_NO_FILE) {
        if ($uploadError !== UPLOAD_ERR_OK) {
            $error = "The photo could not be uploaded.";
        } else {
            $image = @getimagesize($photo['tmp_name']);
            $extensions = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG  => 'png',
                IMAGETYPE_WEBP => 'webp'
            ];
            $extension = $extensions[$image[2] ?? 0] ?? '';

            if ($extension === '') {
                $error = "Choose a JPG, PNG, or WebP photo.";
            } else {
                // Give the upload a unique name to avoid overwriting another photo.
                $filename = 'department-head-' . bin2hex(random_bytes(8)) . '.' . $extension;
                $newPhotoPath = 'assets/Images/' . $filename;
                $destination = __DIR__ . '/../../' . $newPhotoPath;

                if (move_uploaded_file($photo['tmp_name'], $destination)) {
                    $uploadedFile = $destination;
                } else {
                    $error = "Could not save the photo in assets/Images.";
                }
            }
        }
    }

    if ($error === '') {
        try {
            // about.php reads the message from description.
            // COALESCE keeps the current photo path when no new file was selected.
            $stmt = $conn->prepare(
                "UPDATE about_sections
                 SET person_name = ?,
                     position = ?,
                     description = ?,
                     photo_path = COALESCE(?, photo_path)
                 WHERE section_key = 'heads_message'"
            );

            if ($stmt && $stmt->bind_param("ssss", $name, $position, $message, $newPhotoPath)
                      && $stmt->execute()) {
                header("Location: heads-message.php?saved=1", true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
        }

        // Remove the new upload if the database update failed.
        if ($uploadedFile !== null) {
            unlink($uploadedFile);
        }

        $error = "The changes could not be saved.";
    }
}

// Display saved text safely inside the HTML form.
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
    <title>Head’s Message | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← About Dashboard</a>

        <h1>Head’s Message</h1>
        <p class="intro">About / Head’s Message</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo escapeHtml($error); ?></div>
        <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
            <div class="notice" role="status">Head’s Message updated successfully.</div>
        <?php endif; ?>

        <!-- multipart/form-data lets the form send the photo file. -->
        <form class="editor" method="post" action="heads-message.php"
              enctype="multipart/form-data">

            <label for="head-name">Name</label>
            <input id="head-name" name="name" type="text" maxlength="150"
                   value="<?php echo escapeHtml($name); ?>" required>

            <label for="head-position">Position</label>
            <input id="head-position" name="position" type="text" maxlength="150"
                   value="<?php echo escapeHtml($position); ?>" required>

            <label for="head-message">Message</label>
            <textarea id="head-message" name="message" rows="6"
                      required><?php echo escapeHtml($message); ?></textarea>

            <?php if ($currentPhoto !== ''): ?>
                <p>Current photo</p>
                <img src="../../<?php echo escapeHtml($currentPhoto); ?>"
                     alt="Current department head photo"
                     style="max-width: 100%; max-height: 180px; object-fit: contain;">
            <?php endif; ?>

            <label for="head-photo">Upload a new photo (optional)</label>
            <input id="head-photo" name="photo" type="file"
                   accept="image/jpeg,image/png,image/webp">

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="../../about.php#heads-message">View Head’s Message on website</a>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>
</body>
</html>