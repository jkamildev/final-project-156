<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

// Load the saved introduction to fill the form.
$result = $conn->query(
    "SELECT heading, description, photo_path
     FROM about_sections
     WHERE section_key = 'introduction'"
);

$intro = $result->fetch_assoc();

if (!$intro) {
    exit("The Introduction row is missing. Run the about_sections setup SQL first.");
}

$heading = $intro['heading'];
$description = $intro['description'] ?? '';
$currentPhoto = $intro['photo_path'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $heading = trim($_POST['heading'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $photo = $_FILES['photo'] ?? [];
    $uploadError = $photo['error'] ?? UPLOAD_ERR_NO_FILE;
    $newPhotoPath = null;
    $uploadedFile = null;

    if ($heading === '' || $description === '') {
        $error = "Enter a heading and description.";
    }

    // Check the photo only when the user chooses a file.
    if ($error === '' && $uploadError !== UPLOAD_ERR_NO_FILE) {
        if ($uploadError !== UPLOAD_ERR_OK) {
            $error = "The photo could not be uploaded.";
        } else {
            $image = @getimagesize($photo['tmp_name']);
            $extensions = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG => 'png',
                IMAGETYPE_WEBP => 'webp'
            ];
            $extension = $extensions[$image[2] ?? 0] ?? '';

            if ($extension === '') {
                $error = "Choose a JPG, PNG, or WebP photo.";
            } else {
                // Give each upload a unique name so it cannot overwrite another photo.
                $filename = 'introduction-' . bin2hex(random_bytes(8)) . '.' . $extension;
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
            // COALESCE keeps the current path when $newPhotoPath is null.
            $stmt = $conn->prepare(
                "UPDATE about_sections
                 SET heading = ?,
                     description = ?,
                     photo_path = COALESCE(?, photo_path)
                 WHERE section_key = 'introduction'"
            );

            if ($stmt && $stmt->bind_param("sss", $heading, $description, $newPhotoPath)
                      && $stmt->execute()) {
                header("Location: department-introduction.php?saved=1", true, 303);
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
    <title>Department Introduction | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← About Dashboard</a>

        <h1>Department Introduction</h1>
        <p class="intro">About / Department Introduction</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo escapeHtml($error); ?></div>
        <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
            <div class="notice" role="status">Introduction updated successfully.</div>
        <?php endif; ?>

        <!-- This encoding lets the form send both text and the photo file. -->
        <form class="editor" method="post" action="department-introduction.php"
              enctype="multipart/form-data">

            <label for="heading">Heading</label>
            <input id="heading" name="heading" type="text" maxlength="200"
                   value="<?php echo escapeHtml($heading); ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"
                      required><?php echo escapeHtml($description); ?></textarea>

            <?php if ($currentPhoto !== ''): ?>
                <p>Current photo</p>
                <img src="../../<?php echo escapeHtml($currentPhoto); ?>"
                     alt="Current department introduction photo"
                     style="max-width: 100%; max-height: 180px; object-fit: contain;">
            <?php endif; ?>

            <label for="photo">Upload a new photo (optional)</label>
            <input id="photo" name="photo" type="file"
                   accept="image/jpeg,image/png,image/webp">

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="../../about.php#introduction">View Introduction on website</a>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>
</body>
</html>