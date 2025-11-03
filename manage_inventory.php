<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Create or Update Inventory Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $expiration_date = $_POST['expiration_date'];
    $description = $_POST['description'];

    if ($_POST['action'] == 'add') {
        $query = "INSERT INTO inventory (item_name, quantity, expiration_date, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("siss", $item_name, $quantity, $expiration_date, $description);
        $stmt->execute();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $query = "UPDATE inventory SET item_name = ?, quantity = ?, expiration_date = ?, description = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sissi", $item_name, $quantity, $expiration_date, $description, $id);
        $stmt->execute();
    }
}

// Delete Inventory Item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM inventory WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_inventory.php");
    exit();
}

// Read Inventory
$query = "SELECT * FROM inventory";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="inventory-page">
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
        <h2>Manage Inventory</h2>
        <form action="manage_inventory.php" method="POST" class="crud-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="item_name" placeholder="Item Name" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <input type="date" name="expiration_date" placeholder="Expiration Date">
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit" class="btn">Add Item</button>
        </form>

        <h3>Inventory List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Expiration Date</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['expiration_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>
                            <a href="edit_inventory.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                            <a href="manage_inventory.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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