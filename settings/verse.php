<?php
require_once '../config/database.php';

$pageTitle = "Modify Bible Verse";
include '../includes/sidebar.php';

// Get current verse
$result = $conn->query("
    SELECT verse, reference
    FROM dashboard_verse
    WHERE id = 1
");

$currentVerse = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Modify Verse</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="main-content">
        <div class="container-fluid">

            <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Bible verse updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Unable to update the Bible verse. Please check your inputs.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="topbar">
                <div>
                    <div class="eyebrow">SYSTEM PREFERENCES</div>
                    <h1>Modify Bible Verse</h1>
                </div>
                <div class="avatar">A</div>
            </div>

            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Dashboard Bible Verse</h2>
                        <p>Change the verse displayed on your dashboard.</p>
                    </div>
                </div>

                <form action="update_verse.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Bible Verse</label>
                        <textarea name="verse" class="form-control" rows="4"
                            required><?= htmlspecialchars($currentVerse['verse'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bible Reference</label>
                        <input type="text" name="reference" class="form-control"
                            value="<?= htmlspecialchars($currentVerse['reference'] ?? ''); ?>"
                            placeholder="Example: Philippians 4:13" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Back to Settings
                    </a>

                </form>
            </div>

        </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function () {
            document.querySelectorAll('.alert').forEach(function (alert) {
                alert.classList.remove('show');
                setTimeout(function () {
                    alert.remove();
                }, 150);
            });
        }, 1000);
    </script>
</body>

</html>