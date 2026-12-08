<?php
// Detect current folder
$currentFolder = basename(dirname($_SERVER['SCRIPT_NAME']));

$isInventory = ($currentFolder === 'inventory');
$isSales = ($currentFolder === 'sales');
$isProducts = ($currentFolder === 'products');
$isCategories = ($currentFolder === 'categories');
$isReports = ($currentFolder === 'reports');
$isSettings = ($currentFolder === 'settings');

$isSubfolder = ($isInventory || $isSales || $isProducts || $isCategories || $isReports || $isSettings);

$base = $isSubfolder ? '../' : '';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>

<div class="sidebar">

    <a href="<?= $base ?>dashboard.php" class="brand">
        <img src="<?= $base ?>assets/images/logo.png" alt="Thrift 6109" class="brand-logo">
        <span>Thrift<span> 6109</span></span>
    </a>

    <!-- MAIN MENU -->
    <p class="side-label">MAIN MENU</p>
    <nav class="side-nav">
        <a href="<?= $base ?>dashboard.php"
            class="<?= (!$isSubfolder && $currentPage === 'dashboard.php') ? 'active' : '' ?>">
            <span>⌂</span> Dashboard
        </a>

        <a href="<?= $base ?>inventory/" class="<?= $isInventory ? 'active' : '' ?>">
            <span>▣</span> Inventory
        </a>

        <a href="<?= $base ?>products/" class="<?= $isProducts ? 'active' : '' ?>">
            <span>▣</span> Items
        </a>

        <a href="<?= $base ?>categories/" class="<?= $isCategories ? 'active' : '' ?>">
            <span>▣</span> Categories
        </a>
    </nav>

    <!-- TRANSACTIONS -->
    <p class="side-label">TRANSACTIONS</p>
    <nav class="side-nav">
        <a href="<?= $base ?>sales/" class="<?= $isSales ? 'active' : '' ?>">
            <span>₱</span> Sales
        </a>
    </nav>

    <!-- ANALYTICS -->
    <p class="side-label">ANALYTICS</p>
    <nav class="side-nav">
        <a href="<?= $base ?>reports/" class="<?= $isReports ? 'active' : '' ?>">
            <span>▥</span> Reports
        </a>
    </nav>

    <!-- PREFERENCES -->
    <p class="side-label preferences-label">PREFERENCES</p>
    <nav class="side-nav">
        <a href="<?= $base ?>settings/" class="<?= $isSettings ? 'active' : '' ?>">
            <span>⚙</span> Settings
        </a>
    </nav>

</div>