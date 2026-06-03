<?php
$currentPage = basename($_SERVER['PHP_SELF']);
function navActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore Hospital Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">M</div>
            <div>
                <h2>MediCore</h2>
                <p>Hospital Admin</p>
            </div>
        </div>
        <nav class="nav">
            <a class="<?php echo navActive('index.php', $currentPage); ?>" href="index.php">Dashboard</a>
            <a class="<?php echo navActive('patients.php', $currentPage); ?>" href="patients.php">Patients</a>
            <a class="<?php echo navActive('doctors.php', $currentPage); ?>" href="doctors.php">Doctors</a>
            <a class="<?php echo navActive('appointments.php', $currentPage); ?>" href="appointments.php">Appointments</a>
            <a class="<?php echo navActive('billing.php', $currentPage); ?>" href="billing.php">Billing</a>
            <a class="<?php echo navActive('reports.php', $currentPage); ?>" href="reports.php">Reports</a>
        </nav>
        <div class="sidebar-footer">Demo SQL Project<br><span>PHP + MySQL</span></div>
    </aside>
    <main class="main">
