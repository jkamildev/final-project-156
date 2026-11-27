<?php
// Check the admin login before running this page.
require_once __DIR__ . '/../../include/require-admin.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Projects | SAU Admin</title>
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <main class="container">
        <p class="brand">SOUTH ASIAN UNIVERSITY · ADMIN</p>
        <a class="back" href="index.php">← Research Dashboard</a>
        <h1>Research Projects</h1>
        <p class="intro">Research / Research Projects</p>
        <div class="notice">Form preview: saving is not connected to a database yet. These fields do not update the public website.</div>
        <form class="editor">
            <label for="field-0">Title</label>
            <input id="field-0" name="title" type="text">
            <label for="field-1">Project lead</label>
            <input id="field-1" name="project-lead" type="text">
            <label for="field-2">Description</label>
            <textarea id="field-2" name="description" rows="5"></textarea>
            <label for="field-3">Link URL</label>
            <input id="field-3" name="link-url" type="text">
            <div class="actions">
                <button type="button" disabled>Save Changes — database required</button>
                <a href="index.php">Back to sections</a>
            </div>
        </form>
    </main>
</body>
</html>
