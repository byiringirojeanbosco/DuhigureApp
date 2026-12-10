<?php
require_once "session.php";

$current_page = basename($_SERVER['PHP_SELF']);
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : '';

$page_titles = array(
    'dashboard.php' => 'Dashboard',
    'families.php' => 'Families',
    'members.php' => 'Family Members',
    'imihigo.php' => 'Performance Contracts',
    'reports.php' => 'Reports',
    'index.php' => 'Home',
    'guide.php' => 'User Guide',
    'register.php' => 'Register Family',
    'login.php' => 'Admin Login'
);

if ($current_page === 'imihigo.php') {
    if ($current_tab === 'individual') {
        $page_titles['imihigo.php'] = 'Individual Duties';
    } elseif ($current_tab === 'shared') {
        $page_titles['imihigo.php'] = 'Shared Duties';
    }
}

$topbar_title = isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'DUHIGURE MU MIRYANGO';
$admin_name = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : '';

function show_message() {
    if (isset($_SESSION['msg'])) {
        echo '<div class="alert alert-' . htmlspecialchars($_SESSION['msg_type']) . '">' . htmlspecialchars($_SESSION['msg']) . '</div>';
        unset($_SESSION['msg'], $_SESSION['msg_type']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DUHIGURE MU MIRYANGO Application</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php if (is_logged_in()) { ?>

<div class="admin-shell">
    <aside class="sidebar" id="sidebar" aria-label="Administration navigation">
        <div class="sidebar-brand-block">
            <div class="sidebar-brand">DUHIGURE MU MIRYANGO</div>
            <div class="sidebar-brand-sub">Gatunda Sector</div>
        </div>
        <nav class="sidebar-nav">
            <a class="sidebar-link<?php echo $current_page === 'dashboard.php' ? ' active' : ''; ?>" href="dashboard.php"<?php echo $current_page === 'dashboard.php' ? ' aria-current="page"' : ''; ?>>Dashboard</a>
            <a class="sidebar-link<?php echo $current_page === 'families.php' ? ' active' : ''; ?>" href="families.php"<?php echo $current_page === 'families.php' ? ' aria-current="page"' : ''; ?>>Families</a>
            <a class="sidebar-link<?php echo $current_page === 'members.php' ? ' active' : ''; ?>" href="members.php"<?php echo $current_page === 'members.php' ? ' aria-current="page"' : ''; ?>>Family Members</a>
            <a class="sidebar-link<?php echo ($current_page === 'imihigo.php' && ($current_tab === '' || $current_tab === 'contracts')) ? ' active' : ''; ?>" href="imihigo.php?tab=contracts"<?php echo ($current_page === 'imihigo.php' && ($current_tab === '' || $current_tab === 'contracts')) ? ' aria-current="page"' : ''; ?>>Performance Contracts</a>
            <a class="sidebar-link<?php echo ($current_page === 'imihigo.php' && $current_tab === 'individual') ? ' active' : ''; ?>" href="imihigo.php?tab=individual"<?php echo ($current_page === 'imihigo.php' && $current_tab === 'individual') ? ' aria-current="page"' : ''; ?>>Individual Duties</a>
            <a class="sidebar-link<?php echo ($current_page === 'imihigo.php' && $current_tab === 'shared') ? ' active' : ''; ?>" href="imihigo.php?tab=shared"<?php echo ($current_page === 'imihigo.php' && $current_tab === 'shared') ? ' aria-current="page"' : ''; ?>>Shared Duties</a>
            <a class="sidebar-link<?php echo $current_page === 'reports.php' ? ' active' : ''; ?>" href="reports.php"<?php echo $current_page === 'reports.php' ? ' aria-current="page"' : ''; ?>>Reports</a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-admin-name"><?php echo htmlspecialchars($admin_name); ?> — Administrator</div>
            <a class="sidebar-logout" href="logout.php">Logout</a>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="menu-btn" id="menu-btn" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sidebar">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-text">
                <h1 class="topbar-title" id="topbar-title"><?php echo htmlspecialchars($topbar_title); ?></h1>
            </div>
        </header>
        <main class="main-content" id="main-content">
        <div class="content-inner">
        <?php show_message(); ?>

<?php } else { ?>

<header class="app-header">
    <div class="header-inner">
        <a href="index.php" class="logo">DUHIGURE MU MIRYANGO Application</a>
        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="public-nav">
            <span></span><span></span><span></span>
        </button>
        <nav class="public-nav" id="public-nav" aria-label="Public navigation">
            <a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>"<?php echo $current_page === 'index.php' ? ' aria-current="page"' : ''; ?>>Home</a>
            <a href="index.php#about">About the Program</a>
            <a href="guide.php" class="<?php echo $current_page === 'guide.php' ? 'active' : ''; ?>"<?php echo $current_page === 'guide.php' ? ' aria-current="page"' : ''; ?>>User Guide</a>
            <a href="register.php" class="nav-register<?php echo $current_page === 'register.php' ? ' active' : ''; ?>">Register Family</a>
            <a href="login.php" class="<?php echo $current_page === 'login.php' ? 'active' : ''; ?>"<?php echo $current_page === 'login.php' ? ' aria-current="page"' : ''; ?>>Admin Login</a>
        </nav>
    </div>
</header>
<main class="main-content" id="main-content">
<?php if ($current_page !== 'index.php') { ?><div class="container"><?php } ?>
<?php show_message(); ?>

<?php } ?>
