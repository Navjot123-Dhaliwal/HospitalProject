<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hospital Management System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <?php if ($role == 'admin') { ?>
                    <li><a href="manage_patients.php">Manage Patients</a></li>
                    <li><a href="manage_doctors.php">Manage Doctors</a></li>
                    <li><a href="manage_bills.php">Manage Bills</a></li>
                    <li><a href="manage_inventory.php">Manage Inventory</a></li>
                    <li><a href="manage_records.php">Manage Records</a></li>
                <?php } ?>
                <li><a href="manage_appointments.php">Manage Appointments</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['role']); ?>!</h1>
        <div class="dashboard-options">
            <?php if ($role == 'admin') { ?>
                <div class="option-card">
                    <h3>Manage Patients</h3>
                    <p>Add, edit, or delete patient records.</p>
                    <a href="manage_patients.php" class="btn">Go</a>
                </div>
                <div class="option-card">
                    <h3>Manage Doctors</h3>
                    <p>Add, edit, or delete doctor records.</p>
                    <a href="manage_doctors.php" class="btn">Go</a>
                </div>
                <div class="option-card">
                    <h3>Manage Bills</h3>
                    <p>Generate and manage patient bills.</p>
                    <a href="manage_bills.php" class="btn">Go</a>
                </div>
                <div class="option-card">
                    <h3>Manage Inventory</h3>
                    <p>Track and manage pharmacy inventory.</p>
                    <a href="manage_inventory.php" class="btn">Go</a>
                </div>
                <div class="option-card">
                    <h3>Manage Records</h3>
                    <p>Manage patient medical records.</p>
                    <a href="manage_records.php" class="btn">Go</a>
                </div>
            <?php } ?>
            <div class="option-card">
                <h3>Manage Appointments</h3>
                <p>Book, edit, or cancel appointments.</p>
                <a href="manage_appointments.php" class="btn">Go</a>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>