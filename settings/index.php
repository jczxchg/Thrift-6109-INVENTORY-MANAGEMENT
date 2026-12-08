<?php
$pageTitle = "Settings";
include '../includes/sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Settings</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="main-content">
        <div class="container-fluid">

            <div class="topbar">
                <div>
                    <div class="eyebrow">SYSTEM PREFERENCES</div>
                    <h1>Settings</h1>
                </div>
                <div class="avatar">A</div>
            </div>


            <div class="row g-4">

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 settings-card">
                        <div class="card-body">
                            <div class="settings-icon">🏪</div>
                            <h5>Store Information</h5>
                            <p class="text-muted">Manage your store name, logo, and contact details.</p>
                            <a href="store.php" class="btn btn-primary btn-sm">Manage Store</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 settings-card">
                        <div class="card-body">
                            <div class="settings-icon">💾</div>
                            <h5>Database Backup</h5>
                            <p class="text-muted">Download a backup of your inventory and sales database.</p>
                            <a href="../backup.php" class="btn btn-primary btn-sm">Backup Database</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 settings-card">
                        <div class="card-body">
                            <div class="settings-icon">🎨</div>
                            <h5>Appearance</h5>
                            <p class="text-muted">Customize the appearance of your system.</p>
                            <a href="appearance.php" class="btn btn-primary btn-sm">Customize Appearance</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 settings-card">
                        <div class="card-body">
                            <div class="settings-icon">ℹ️</div>
                            <h5>About System</h5>
                            <p class="text-muted">View information and details about Thrift6109.</p>
                            <a href="about.php" class="btn btn-primary btn-sm">View Information</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100 settings-card">
                        <div class="card-body">
                            <div class="settings-icon">📖</div>
                            <h5>Bible Verse</h5>
                            <p class="text-muted">
                                Modify the Bible verse displayed on your dashboard.
                            </p>
                            <a href="verse.php" class="btn btn-primary btn-sm">
                                Modify Verse
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>