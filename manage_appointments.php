<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the user's role from the session
$user_role = $_SESSION['role'] ?? 'patient'; // Default to 'patient' if not set

// Flag to show success message
$appointment_success = false;

// Create or Update Appointment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $appointment_time);
        if ($stmt->execute()) {
            $appointment_success = true; // Set flag for success message
        }
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $query = "UPDATE appointments SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iissi", $patient_id, $doctor_id, $appointment_date, $appointment_time, $id);
        $stmt->execute();
    }
}

// Delete Appointment (only for admins)
if (isset($_GET['delete']) && $user_role === 'admin') {
    $id = $_GET['delete'];
    $query = "DELETE FROM appointments WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_appointments.php");
    exit();
}

// Read Appointments (only for admins)
$query = "SELECT a.id, p.name AS patient_name, d.name AS doctor_name, a.appointment_date, a.appointment_time 
          FROM appointments a 
          JOIN patients p ON a.patient_id = p.id 
          JOIN doctors d ON a.doctor_id = d.id";
$result = $conn->query($query);

// Fetch Patients and Doctors for Dropdowns
$patients = $conn->query("SELECT id, name FROM patients");
$doctors = $conn->query("SELECT id, name FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="appointments-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Manage Appointments</h2>
        <form action="manage_appointments.php" method="POST" class="crud-form">
            <input type="hidden" name="action" value="add">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                <?php } ?>
            </select>
            <select name="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php while ($row = $doctors->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                <?php } ?>
            </select>
            <input type="date" name="appointment_date" required>
            <input type="time" name="appointment_time" required>
            <button type="submit" class="btn">Add Appointment</button>
        </form>

        <?php if ($appointment_success && $user_role === 'patient'): ?>
            <p class="success-message">Thanks, your appointment is done!</p>
        <?php endif; ?>

        <?php if ($user_role === 'admin'): ?>
            <h3>Appointment List</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td><?php echo $row['appointment_time']; ?></td>
                            <td>
                                <a href="edit_appointment.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                                <a href="manage_appointments.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>