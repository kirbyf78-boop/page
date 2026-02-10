<?php
// view_orders.php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* =======================
   DELETE ITEM
======================= */
if (isset($_POST['delete_order'])) {
    $order_id = $_POST['order_id'];
    $sql = "DELETE FROM orders WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    if ($stmt->execute()) {
        $message = "Item removed from your cart.";
    }
}

/* =======================
   UPDATE QUANTITY
======================= */
if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE orders SET quantity = ? WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $quantity, $order_id, $user_id);
    $stmt->execute();
}

/* =======================
   CHECKOUT
======================= */
if (isset($_POST['confirm_checkout'])) {
    $sql = "UPDATE orders SET status = 'Pending' WHERE user_id = ? AND status = 'In Cart'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $message = "Order placed successfully! 🍰";
    }
}

/* =======================
   FETCH ORDERS
======================= */
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Crème Haven</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f9f3f3;
    margin: 0;
}

.navbar {
    background: #f2d1c9;
    padding: 15px;
    text-align: center;
    position: fixed;
    width: 100%;
    top: 0;
}

.navbar a {
    margin: 0 15px;
    text-decoration: none;
    font-weight: 600;
    color: #5f4b4b;
}

.container {
    max-width: 1000px;
    margin: 100px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
}

h2 {
    text-align: center;
    color: #c84b2c;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

th {
    background: #fbe3d4;
    color: #c84b2c;
}

.qty-input {
    width: 60px;
}

.btn-update {
    background: #c84b2c;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
}

.btn-delete {
    background: none;
    color: red;
    border: none;
    cursor: pointer;
}

.btn-checkout {
    background: #c84b2c;
    color: white;
    padding: 12px 40px;
    border: none;
    border-radius: 30px;
    font-size: 16px;
}

.message {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="view_orders.php">My Orders</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
<h2>Your Cart & Orders</h2>

<?php if ($message): ?>
    <div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>

<table>
<thead>
<tr>
    <th>Date</th>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php
$total = 0;
$has_cart = false;

while ($row = $result->fetch_assoc()):
    $qty = $row['quantity'];
    $subtotal = $row['price'] * $qty;
    $total += $subtotal;
    if ($row['status'] == 'In Cart') $has_cart = true;
?>
<tr>
    <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
    <td>₱<?php echo number_format($row['price'], 2); ?></td>

    <td>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
            <input type="number" name="quantity" value="<?php echo $qty; ?>" min="1" class="qty-input">
            <button name="update_order" class="btn-update">Update</button>
        </form>
    </td>

    <td><?php echo $row['status']; ?></td>

    <td>
        <form method="POST" onsubmit="return confirm('Remove item?');">
            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
            <button name="delete_order" class="btn-delete">Remove</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

<tr>
    <td colspan="4" align="right"><strong>Total:</strong></td>
    <td colspan="2"><strong>₱<?php echo number_format($total, 2); ?></strong></td>
</tr>

</tbody>
</table>

<br>

<form method="POST" style="text-align:center;">
<?php if ($has_cart): ?>
    <button name="confirm_checkout" class="btn-checkout">Checkout</button>
<?php else: ?>
    <button class="btn-checkout" disabled>Already Checked Out</button>
<?php endif; ?>
</form>

<?php else: ?>
<p style="text-align:center;">Your cart is empty.</p>
<?php endif; ?>

</div>
</body>
</html>
