<?php
// 1. CONNECT TO DATABASE
$conn = mysqli_connect("localhost", "root", "", "my_shop_db");

if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// ---------------------------------------------------
// 2. DELETE FUNCTIONALITY (Triggered via Link)
// ---------------------------------------------------
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    
    // Prepared statement for security
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('location: orders.php'); // Refresh page after delete
    }
}

// ---------------------------------------------------
// 3. UPDATE FUNCTIONALITY (Triggered via Form Button)
// ---------------------------------------------------
if (isset($_POST['update_btn'])) {
    $id = $_POST['update_id'];
    $qty = $_POST['update_quantity'];

    $stmt = $conn->prepare("UPDATE orders SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $qty, $id);
    
    if ($stmt->execute()) {
        header('location: orders.php'); // Refresh page after update
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <style>
        /* Simple styling to match your image structure */
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th { background-color: #fcece4; color: #c05835; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .btn-update { background: #c05835; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .btn-delete { color: red; text-decoration: none; font-weight: bold; }
        input[type="number"] { width: 50px; padding: 5px; }
    </style>
</head>
<body>

    <h1>Your Orders</h1>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th> <th>Action</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch data
            $result = mysqli_query($conn, "SELECT * FROM orders");

            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['product_name']; ?></td>
                <td>₱<?php echo number_format($row['price'], 2); ?></td>

                <form action="orders.php" method="POST">
                    <td>
                        <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                        <input type="number" name="update_quantity" value="<?php echo $row['quantity']; ?>" min="1">
                    </td>
                    <td>
                        <button type="submit" name="update_btn" class="btn-update">Update</button>
                    </td>
                </form>

                <td>
                    <a href="orders.php?remove=<?php echo $row['id']; ?>" 
                       class="btn-delete"
                       onclick="return confirm('Are you sure you want to delete this?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>