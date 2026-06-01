<?php
// Include the database connection file
include 'db.php';

// 1. HANDLE ADDING NEW ITEMS (CREATE)
if (isset($_POST['add_item'])) {
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];

    if (!empty($item_name) && !empty($quantity)) {
        $sql = "INSERT INTO items (item_name, quantity) VALUES ('$item_name', '$quantity')";
        $conn->query($sql);
        header("Location: index.php"); // Refresh page to show new item
    }
}

// 2. FETCH ALL ITEMS FROM DATABASE (READ)
$sql = "SELECT * FROM items";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM Internship Project - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <h2 class="text-center mb-4">📦 Office Inventory System</h2>
        <p class="text-center text-muted">A PHP/MySQL CRUD system built for asset management simulation.</p>

        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <h5>Add New Stock</h5>
                    <form action="index.php" method="POST" class="mt-3">
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <input type="text" name="item_name" class="form-control" placeholder="e.g., A4 Paper, Laptop" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" placeholder="e.g., 10" required>
                        </div>
                        <button type="submit" name="add_item" class="btn btn-primary w-100">Add to Inventory</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8 mt-4 mt-md-0">
                <div class="card shadow-sm p-4">
                    <h5>Current Stock Levels</h5>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['id'] . "</td>";
                                    echo "<td>" . $row['item_name'] . "</td>";
                                    echo "<td><span class='badge bg-success'>" . $row['quantity'] . " units</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-muted'>No items found in database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>