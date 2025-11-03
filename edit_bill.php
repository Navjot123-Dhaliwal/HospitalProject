<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM bills WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $query = "UPDATE bills SET patient_id = ?, amount = ?, description = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("idssi", $patient_id, $amount, $description, $status, $id);
    if ($stmt->execute()) {
        header("Location: manage_bills.php");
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
    <title>Edit Bill - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="bills-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital</div>
            <ul class="nav-links">
                <li><a href="manage_bills.php">Back to Bills</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Bill</h2>
        <form action="edit_bill.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $bill['patient_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php } ?>
            </select>
            <input type="number" name="amount" value="<?php echo $bill['amount']; ?>" required step="0.01">
            <textarea name="description" required><?php echo htmlspecialchars($bill['description']); ?></textarea>
            <select name="status" required>
                <option value="pending" <?php if ($bill['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                <option value="paid" <?php if ($bill['status'] == 'paid') echo 'selected'; ?>>Paid</option>
                <option value="overdue" <?php if ($bill['status'] == 'overdue') echo 'selected'; ?>>Overdue</option>
            </select>
            <button type="submit" class="btn">Update Bill</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>