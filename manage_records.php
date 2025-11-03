<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Create or Update Medical Record
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $patient_id = $_POST['patient_id'];
    $record_type = $_POST['record_type'];
    $details = $_POST['details'];

    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO medical_records (patient_id, record_type, details) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iss", $patient_id, $record_type, $details);
        $stmt->execute();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $query = "UPDATE medical_records SET patient_id = ?, record_type = ?, details = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issi", $patient_id, $record_type, $details, $id);
        $stmt->execute();
    }
}

// Delete Medical Record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM medical_records WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_records.php");
    exit();
}

// Read Medical Records
$query = "SELECT r.id, p.name AS patient_name, r.record_type, r.details, r.created_at FROM medical_records r JOIN patients p ON r.patient_id = p.id";
$result = $conn->query($query);

// Fetch Patients for Dropdown
$patients = $conn->query("SELECT id, name FROM patients");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Records - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="records-page">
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
        <h2>Manage Medical Records</h2>
        <form action="manage_records.php" method="POST" class="crud-form">
            <input type="hidden" name="action" value="add">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                <?php } ?>
            </select>
            <select name="record_type" required>
                <option value="test_result">Test Result</option>
                <option value="prescription">Prescription</option>
                <option value="treatment_note">Treatment Note</option>
            </select>
            <textarea name="details" placeholder="Details" required></textarea>
            <button type="submit" class="btn">Add Record</button>
        </form>

        <h3>Record List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Record Type</th>
                    <th>Details</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo $row['record_type']; ?></td>
                        <td><?php echo htmlspecialchars($row['details']); ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="edit_record.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                            <a href="manage_records.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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