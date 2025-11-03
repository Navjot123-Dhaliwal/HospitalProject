<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM patients WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $query = "UPDATE patients SET name = ?, email = ?, phone = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $email, $phone, $id);
    if ($stmt->execute()) {
        header("Location: manage_patients.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="patients-page">
    <header>
        <nav>
            <div class="logo">Hospital Management System</div>
            <ul class="nav-links">
                <li><a href="manage_patients.php">Back to Patients</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Patient</h2>
        <form action="edit_patient.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <input type="text" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
            <input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required>
            <button type="submit" class="btn">Update Patient</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>