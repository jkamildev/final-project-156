<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

// Load the Facilities row to fill the form.
$result = $conn->query(
    "SELECT heading, description, photo_path
     FROM about_sections
     WHERE section_key = 'facilities'"
);

$facility = $result->fetch_assoc();

if (!$facility) {
    exit("The Facilities row is missing. Run the about_sections setup SQL first.");
}

$name = $facility['heading'];
$description = $facility['description'] ?? '';
$currentPhoto = $facility['photo_path'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $photo = $_FILES['photo'] ?? [];
    $uploadError = $photo['error'] ?? UPLOAD_ERR_NO_FILE;
    $newPhotoPath = null;
    $uploadedFile = null;

    if ($name === '' || $description === '') {
        $error = "Enter a name and description.";
    }

    // Only handle an upload if the user selected a photo.
    if ($error === '' && $uploadError !== UPLOAD_ERR_NO_FILE) {
        if ($uploadError !== UPLOAD_ERR_OK) {
            $error = "The photo could not be uploaded.";
        } else {
            // Check the actual image type and use the matching file extension.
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
                // A unique filename prevents overwriting another image.
                $filename = 'facilities-' . bin2hex(random_bytes(8)) . '.' . $extension;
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
            // COALESCE keeps the current photo path when no new photo was chosen.
            $stmt = $conn->prepare(
                "UPDATE about_sections
                 SET heading = ?,
                     description = ?,
                     photo_path = COALESCE(?, photo_path)
                 WHERE section_key = 'facilities'"
            );

            if ($stmt && $stmt->bind_param("sss", $name, $description, $newPhotoPath)
                      && $stmt->execute()) {
                header("Location: department-facilities.php?saved=1", true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
        }

        // Remove the newly uploaded file if the database update failed.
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
    <title>Department Facilities | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← About Dashboard</a>
        <h1>Department Facilities</h1>
        <p class="intro">About / Department Facilities</p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo escapeHtml($error); ?></div>
        <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
            <div class="notice" role="status">Facilities updated successfully.</div>
        <?php endif; ?>

        <!-- multipart/form-data allows the browser to send the photo file. -->
        <form class="editor" method="post" action="department-facilities.php"
              enctype="multipart/form-data">

            <label for="facility-name">Name</label>
            <input id="facility-name" name="name" type="text" maxlength="200"
                   value="<?php echo escapeHtml($name); ?>" required>

            <label for="facility-description">Description</label>
            <textarea id="facility-description" name="description" rows="5"
                      required><?php echo escapeHtml($description); ?></textarea>

            <?php if ($currentPhoto !== ''): ?>
                <p>Current photo</p>
                <img src="../../<?php echo escapeHtml($currentPhoto); ?>"
                     alt="Current department facilities photo"
                     style="max-width: 100%; max-height: 180px; object-fit: contain;">
            <?php endif; ?>

            <label for="facility-photo">Upload a new photo (optional)</label>
            <input id="facility-photo" name="photo" type="file"
                   accept="image/jpeg,image/png,image/webp">

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="../../about.php#facilities">View Facilities on website</a>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>
</body>
</html>