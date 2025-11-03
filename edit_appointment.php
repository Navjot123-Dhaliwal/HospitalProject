<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM appointments WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    $query = "UPDATE appointments SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iissi", $patient_id, $doctor_id, $appointment_date, $appointment_time, $id);
    if ($stmt->execute()) {
        header("Location: manage_appointments.php");
        exit();
    }
}

// Fetch Patients and Doctors for Dropdowns
$patients = $conn->query("SELECT id, name FROM patients");
$doctors = $conn->query("SELECT id, name FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="appointments-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="manage_appointments.php">Back to Appointments</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Appointment</h2>
        <form action="edit_appointment.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $appointment['patient_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php } ?>
            </select>
            <select name="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php while ($row = $doctors->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $appointment['doctor_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php } ?>
            </select>
            <input type="date" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>" required>
            <input type="time" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>" required>
            <button type="submit" class="btn">Update Appointment</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>