<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
require_once __DIR__ . "/../../config/dbconnection.php";

$errorMessage = "";

// The form sends "save" when the user confirms Save in the popup.
if (isset($_POST['save'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $photo = $_FILES['photo_path'] ?? [];

    if ($id < 1 || $name === '' || $designation === '') {
        $errorMessage = "Enter a valid ID, name, and designation.";
    } elseif (($photo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errorMessage = "Choose a photo and try again.";
    } else {
        // Read the actual image type so the server chooses the file extension.
        $allowedImages = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp'
        ];

        $imageInfo = @getimagesize($photo['tmp_name']);
        $extension = $allowedImages[$imageInfo[2] ?? 0] ?? '';
        $uploadFolder = __DIR__ . "/../../assets/Images/";

        if ($extension === '') {
            $errorMessage = "Choose a JPG, PNG, GIF, or WebP photo.";
        } elseif (!is_dir($uploadFolder) && !mkdir($uploadFolder, 0755, true) && !is_dir($uploadFolder)) {
            $errorMessage = "The photo folder could not be created.";
        } else {
            // A unique filename prevents photos with the same name from overwriting each other.
            $filename = bin2hex(random_bytes(16)) . "." . $extension;
            $destination = $uploadFolder . $filename;
            $photoPath = "assets/Images/" . $filename;

            if (move_uploaded_file($photo['tmp_name'], $destination)) {
                try {
                    // Each ? is filled by bind_param. "i" means integer and "s" means string.
                    $stmt = $conn->prepare(
                        "INSERT INTO faculty_members
                         (id, name, designation, qualification, email, photo_path)
                         VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    if ($stmt) {
                        $stmt->bind_param(
                            "isssss",
                            $id,
                            $name,
                            $designation,
                            $qualification,
                            $email,
                            $photoPath
                        );

                        if ($stmt->execute()) {
                            // The redirected page uses saved=1 to show the success popup.
                            header("Location: faculty-information.php?saved=1", true, 303);
                            exit();
                        }
                    }
                } catch (mysqli_sql_exception $exception) {
                    error_log($exception->getMessage());
                }

                // Remove the new photo if the database row could not be saved.
                unlink($destination);
                $errorMessage = "The faculty member could not be saved.";
            } else {
                $errorMessage = "The photo could not be uploaded.";
            }
        }
    }
}

// Get the rows for the table and suggest the next ID for the form.
$result = $conn->query("SELECT * FROM faculty_members ORDER BY id");
$idResult = $conn->query("SELECT MAX(id) AS last_id FROM faculty_members");
$idRow = $idResult->fetch_assoc();
$nextId = (int) ($idRow['last_id'] ?? 0) + 1;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Information | SAU Admin</title>

    <link rel="stylesheet" href="../assets/dashboard.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/datatables.net-dt@1.13.6/css/jquery.dataTables.min.css">

    <style>
        .faculty-search {
            margin: 1.5rem 0 1rem;
        }

        .faculty-search label {
            display: block;
            margin-bottom: .35rem;
        }

        .faculty-search input {
            width: 100%;
            max-width: 420px;
            box-sizing: border-box;
            padding: .65rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .faculty-photo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: .35rem;
        }

        .faculty-action {
            display: inline-block;
            padding: .4rem .75rem;
            border-radius: .35rem;
            color: white;
            text-decoration: none;
        }

        .faculty-action:hover,
        .faculty-action:focus {
            color: white;
            text-decoration: underline;
        }

        .faculty-update {
            background-color: #0d6efd;
        }

        .faculty-delete {
            background-color: #b42318;
        }
    </style>
</head>

<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← Resources Dashboard</a>

        <h1>Faculty Information</h1>
        <p class="intro">Resources / Faculty Information</p>

        <?php if ($errorMessage !== ''): ?>
            <div class="notice" role="alert">
                <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <!-- enctype allows the form to send the photo file. -->
        <form id="faculty-form" class="editor" method="post" enctype="multipart/form-data">
            <input type="hidden" name="save" value="1">

            <label for="id">ID</label>
            <input id="id" name="id" type="number" min="1"
                value="<?php echo $nextId; ?>" required>

            <label for="name">Name</label>
            <input id="name" name="name" type="text" required>

            <label for="designation">Designation</label>
            <input id="designation" name="designation" type="text" required>

            <label for="qualification">Qualification</label>
            <input id="qualification" name="qualification" type="text">

            <label for="email">Email</label>
            <input id="email" name="email" type="email">

            <label for="photo_path">Photo</label>
            <input id="photo_path" name="photo_path" type="file"
                accept="image/jpeg,image/png,image/gif,image/webp" required>

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a href="index.php">Back to sections</a>
            </div>
        </form>

        <div class="faculty-search">
            <label for="faculty-search">Search faculty</label>
            <input id="faculty-search" type="search"
                placeholder="Search by name, designation, or email">
        </div>

        <div class="table-responsive">
            <table id="faculty-table" class="table table-dark">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Qualification</th>
                        <th>Email</th>
                        <th>Photo</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($result && ($row = $result->fetch_assoc())): ?>
                        <?php
                        $facultyId = (int) $row['id'];

                        // Display the name as text, even if it contains quotes or HTML characters.
                        $facultyName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                        ?>

                        <tr>
                            <td><?php echo $facultyId; ?></td>
                            <td><?php echo $facultyName; ?></td>
                            <td><?php echo htmlspecialchars($row['designation'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['qualification'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>

                            <td>
                                <?php if (!empty($row['photo_path'])): ?>
                                    <img class="faculty-photo"
                                        src="../../<?php echo htmlspecialchars($row['photo_path'], ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="<?php echo $facultyName; ?>">
                                <?php endif; ?>
                            </td>

                            <!-- The update page uses the ID to load this faculty member. -->
                            <td>
                                <a href="../../include/update.php?id=<?php echo $facultyId; ?>"
                                    class="faculty-action faculty-update">
                                    Update
                                </a>
                            </td>

                            <!-- The shared delete page receives the table name and ID. -->
                            <td>
                                <a href="../../include/delete.php?table=faculty_members&amp;id=<?php echo $facultyId; ?>"
                                    class="faculty-action faculty-delete"
                                    onclick="return confirm('Delete this faculty member?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(function() {
            // Wait for the user's answer before sending the form to PHP.
            $("#faculty-form").on("submit", async function(event) {
                event.preventDefault();

                const result = await Swal.fire({
                    title: "Do you want to save the changes?",
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: "Save",
                    denyButtonText: "Don't save"
                });

                if (result.isConfirmed) {
                    this.submit();
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });

            // "t" displays the table by itself so we can use our own search box.
            const table = $("#faculty-table").DataTable({
                dom: "t",
                paging: false,
                info: false,
                columnDefs: [{
                    // Skip the Photo, Update, and Delete columns in searches.
                    targets: [5, 6, 7],
                    searchable: false,
                    orderable: false
                }],
                language: {
                    emptyTable: "No faculty members found.",
                    zeroRecords: "No faculty members match your search."
                }
            });

            $("#faculty-search").on("input", function() {
                table.search(this.value).draw();
            });

            <?php if (($_GET['saved'] ?? '') === '1'): ?>
                // Clear saved=1 so refreshing the page won't show the popup again.
                const pageUrl = new URL(window.location.href);
                pageUrl.searchParams.delete("saved");
                window.history.replaceState(null, "", pageUrl);

                Swal.fire("Saved!", "", "success");
            <?php endif; ?>
        });
    </script>
</body>

</html>