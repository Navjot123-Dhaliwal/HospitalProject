<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Create or Update Doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $name = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $email = trim($_POST['email']);

    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO doctors (name, specialty, email) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $name, $specialty, $email);
        if ($stmt->execute()) {
            header("Location: manage_doctors.php?success=Doctor added");
            exit();
        } else {
            $error = "Error adding doctor.";
        }
    } elseif ($_POST['action'] == 'update') {
        $id = (int) $_POST['id'];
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
}

// Delete Doctor
if (isset($_GET['delete'])) {
    if (!filter_var($_GET['delete'], FILTER_VALIDATE_INT)) {
        header("Location: manage_doctors.php?error=Invalid doctor ID");
        exit();
    }
    $id = (int) $_GET['delete'];
    // Check if doctor exists
    $query = "SELECT id FROM doctors WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        header("Location: manage_doctors.php?error=Doctor not found");
        exit();
    }
    // Proceed with deletion
    $query = "DELETE FROM doctors WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: manage_doctors.php?success=Doctor deleted");
    } else {
        header("Location: manage_doctors.php?error=Error deleting doctor");
    }
    exit();
}

// Read Doctors
$query = "SELECT * FROM doctors";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="doctors-page">
    <header>
        <nav>
            <div class="logo">Hospital Management System</div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Manage Doctors</h2>
        <?php 
        if (isset($_GET['success'])) { 
            echo "<p style='color: green;'>" . htmlspecialchars($_GET['success']) . "</p>"; 
        }
        if (isset($_GET['error'])) { 
            echo "<p class='error'>" . htmlspecialchars($_GET['error']) . "</p>"; 
        }
        if (isset($error)) { 
            echo "<p class='error'>$error</p>"; 
        }
        ?>
        <form action="manage_doctors.php" method="POST" class="crud-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" placeholder="Doctor Name" required>
            <input type="text" name="specialty" placeholder="Specialty" required>
            <input type="email" name="email" placeholder="Doctor Email" required>
            <button type="submit" class="btn">Add Doctor</button>
        </form>

        <h3>Doctor List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['specialty']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <a href="edit_doctor.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                            <a href="manage_doctors.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>