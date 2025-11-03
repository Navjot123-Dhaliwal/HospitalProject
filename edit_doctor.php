<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if id is set and is a valid integer
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: manage_doctors.php?error=Invalid doctor ID");
    exit();
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM doctors WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

// Check if doctor exists
if (!$doctor) {
    header("Location: manage_doctors.php?error=Doctor not found");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $email = trim($_POST['email']);

    $query = "UPDATE doctors SET name = ?, specialty = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $specialty, $email, $id);
    if ($stmt->execute()) {
        header("Location: manage_doctors.php?success=Doctor updated");
        exit();
    } else {
        $error = "Error updating doctor.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - Hospital Management System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="doctors-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="manage_doctors.php">Back to Doctors</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Doctor</h2>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form action="edit_doctor.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <input type="text" name="name" value="<?php echo htmlspecialchars($doctor['name']); ?>" required>
            <input type="text" name="specialty" value="<?php echo htmlspecialchars($doctor['specialty']); ?>" required>
            <input type="email" name="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" required>
            <button type="submit" class="btn">Update Doctor</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>