<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM inventory WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$inventory = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $expiration_date = $_POST['expiration_date'];
    $description = $_POST['description'];

    $query = "UPDATE inventory SET item_name = ?, quantity = ?, expiration_date = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sissi", $item_name, $quantity, $expiration_date, $description, $id);
    if ($stmt->execute()) {
        header("Location: manage_inventory.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventory - Sewa Shakti Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="inventory-page">
    <header>
        <nav>
            <div class="logo">Sewa Shakti Hospital </div>
            <ul class="nav-links">
                <li><a href="manage_inventory.php">Back to Inventory</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">☰</div>
        </nav>
    </header>

    <section class="manage">
        <h2>Edit Inventory Item</h2>
        <form action="edit_inventory.php?id=<?php echo $id; ?>" method="POST" class="crud-form">
            <input type="text" name="item_name" value="<?php echo htmlspecialchars($inventory['item_name']); ?>" required>
            <input type="number" name="quantity" value="<?php echo $inventory['quantity']; ?>" required>
            <input type="date" name="expiration_date" value="<?php echo $inventory['expiration_date']; ?>">
            <textarea name="description"><?php echo htmlspecialchars($inventory['description']); ?></textarea>
            <button type="submit" class="btn">Update Item</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>