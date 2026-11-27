<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../include/require-admin.php';
// Go up once from include to SAU_Project, then open config.
require_once __DIR__ . "/../config/dbconnection.php";

// Use the same admin login check as your dashboard here, if you have one.

// GET gives us the ID from the Update link.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid faculty ID.");
}

$facultyPage = "../admin/resources/faculty-information.php";

// Load the selected row to fill the form.
$stmt = $conn->prepare(
    "SELECT name, designation, qualification, email
     FROM faculty_members
     WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$faculty = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$faculty) {
    http_response_code(404);
    exit("Faculty member not found.");
}

$error = "";

// POST gives us the new values when the form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty['name'] = trim($_POST['name'] ?? '');
    $faculty['designation'] = trim($_POST['designation'] ?? '');
    $faculty['qualification'] = trim($_POST['qualification'] ?? '');
    $faculty['email'] = trim($_POST['email'] ?? '');

    if ($faculty['name'] === '' || $faculty['designation'] === '') {
        $error = "Enter a name and designation.";
    } elseif ($faculty['email'] !== '' && !filter_var($faculty['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } else {
        try {
            // WHERE id = ? updates only the faculty member you selected.
            $stmt = $conn->prepare(
                "UPDATE faculty_members
                 SET name = ?, designation = ?, qualification = ?, email = ?
                 WHERE id = ?"
            );

            // Four s characters are for text fields. The i is for the integer ID.
            $stmt->bind_param(
                "ssssi",
                $faculty['name'],
                $faculty['designation'],
                $faculty['qualification'],
                $faculty['email'],
                $id
            );

            if ($stmt->execute()) {
                // Return to the table and reuse its existing Saved! popup.
                header("Location: " . $facultyPage . "?saved=1", true, 303);
                exit();
            }
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
        }

        $error = "The faculty member could not be updated.";
    }
}

// Show values safely inside the HTML form, including quotes in names.
function escape($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Faculty | SAU Admin</title>
    <link rel="stylesheet" href="../admin/assets/dashboard.css">
</head>

<body>
    <main class="container">
        <a class="back" href="<?php echo $facultyPage; ?>">
            ← Back to Faculty Information
        </a>

        <h1>Update Faculty</h1>
        <p>Faculty ID: <?php echo $id; ?></p>

        <?php if ($error !== ''): ?>
            <div class="notice" role="alert"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <!-- Keep the ID in the URL so PHP knows which row to update. -->
        <form class="editor" method="post" action="update.php?id=<?php echo $id; ?>">
            <label for="name">Name</label>
            <input id="name" name="name" type="text"
                   value="<?php echo escape($faculty['name']); ?>" required>

            <label for="designation">Designation</label>
            <input id="designation" name="designation" type="text"
                   value="<?php echo escape($faculty['designation']); ?>" required>

            <label for="qualification">Qualification</label>
            <input id="qualification" name="qualification" type="text"
                   value="<?php echo escape($faculty['qualification']); ?>">

            <label for="email">Email</label>
            <input id="email" name="email" type="email"
                   value="<?php echo escape($faculty['email']); ?>">

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="<?php echo $facultyPage; ?>">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>