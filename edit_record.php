<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM medical_records WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $record_type = $_POST['record_type'];
    $details = $_POST['details'];

    $query = "UPDATE medical_records SET patient_id = ?, record_type = ?, details = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issi", $patient_id, $record_type, $details, $id);
    if ($stmt->execute()) {
        header("Location: manage_records.php");
        exit();
    }
}

// Fetch Patients for Dropdown
$patients = $conn->query("SELECT id, name FROM patients");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="records-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="manage_records.php">Back to Records</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Medical Record</h2>
        <form action="edit_record.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $record['patient_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php } ?>
            </select>
            <select name="record_type" required>
                <option value="test_result" <?php if ($record['record_type'] == 'test_result') echo 'selected'; ?>>Test Result</option>
                <option value="prescription" <?php if ($record['record_type'] == 'prescription') echo 'selected'; ?>>Prescription</option>
                <option value="treatment_note" <?php if ($record['record_type'] == 'treatment_note') echo 'selected'; ?>>Treatment Note</option>
            </select>
            <textarea name="details" required><?php echo htmlspecialchars($record['details']); ?></textarea>
            <button type="submit" class="btn">Update Record</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>