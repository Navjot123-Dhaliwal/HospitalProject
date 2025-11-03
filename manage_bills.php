<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Create or Update Bill
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) ) {
    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO bills (patient_id, amount, description, status) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("idss", $patient_id, $amount, $description, $status);
        $stmt->execute();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $query = "UPDATE bills SET patient_id = ?, amount = ?, description = ?, status = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("idssi", $patient_id, $amount, $description, $status, $id);
        $stmt->execute();
    }
}

// Delete Bill
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM bills WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_bills.php");
    exit();
}

// Read Bills
$query = "SELECT b.id, p.name AS patient_name, b.amount, b.description, b.status, b.created_at FROM bills b JOIN patients p ON b.patient_id = p.id";
$result = $conn->query($query);

// Fetch Patients for Dropdown
$patients = $conn->query("SELECT id, name FROM patients");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bills - Hospital Management System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="bills-page">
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
        <h2>Manage Bills</h2>
        <form action="manage_bills.php" method="POST" class="crud-form">
            <input type="hidden" name="action" value="add">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                <?php } ?>
            </select>
            <input type="number" name="amount" placeholder="Amount" required step="0.01">
            <textarea name="description" placeholder="Description" required></textarea>
            <select name="status" required>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="overdue">Overdue</option>
            </select>
            <button type="submit" class="btn">Add Bill</button>
        </form>

        <h3>Bill List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo $row['amount']; ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="edit_bill.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                            <a href="manage_bills.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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