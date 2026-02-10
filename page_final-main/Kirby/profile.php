<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "creme_haven");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile | Crème Haven</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body */
body {
    font-family: 'Arial', sans-serif;
    background-color: #fdf6f2;
    color: #333;
}

/* Navbar */
.navbar {
    background-color: #f5d6c9;
    padding: 15px 40px;
    display: flex;
    justify-content: flex-end;
    gap: 25px;
}

.navbar a {
    text-decoration: none;
    color: #6b4b3e;
    font-weight: 600;
}

.navbar a:hover {
    text-decoration: underline;
}

/* Main Container */
.main-container {
    display: flex;
    justify-content: center;
    padding: 60px 20px;
}

/* Profile Card */
.profile-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 40px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
}

/* Logo */
.profile-card img {
    width: 90px;
    margin-bottom: 20px;
}

/* Heading */
.profile-card h2 {
    color: #d35400;
    margin-bottom: 10px;
}

.profile-card p.subtitle {
    font-size: 14px;
    color: #777;
    margin-bottom: 30px;
}

/* Profile Info */
.profile-info {
    text-align: left;
    margin-bottom: 30px;
}

.profile-info div {
    margin-bottom: 15px;
}

.profile-info span {
    display: block;
    font-size: 13px;
    color: #888;
}

.profile-info strong {
    font-size: 16px;
    color: #333;
}

/* Buttons */
.profile-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.profile-actions a {
    padding: 12px 22px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
}

.edit-btn {
    background-color: #f39c12;
    color: #fff;
}

.edit-btn:hover {
    background-color: #e67e22;
}

.logout-btn {
    background-color: #e74c3c;
    color: #fff;
}

.logout-btn:hover {
    background-color: #c0392b;
}

/* Responsive */
@media (max-width: 480px) {
    .profile-card {
        padding: 30px 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="profile.php">Edit Profile</a>
    <a href="orders.php">View Orders</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main-container">
    <div class="profile-card">
        <!-- Optional logo -->
        <img src="logo.png" alt="Crème Haven Logo">

        <h2>My Profile</h2>
        <p class="subtitle">Your Crème Haven account details</p>

        <div class="profile-info">
            <div>
                <span>Username</span>
                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
            </div>
            <div>
                <span>Email Address</span>
                <strong><?php echo htmlspecialchars($user['email']); ?></strong>
            </div>
        </div>

        <div class="profile-actions">
            <a href="edit_profile.php" class="edit-btn">Edit Profile</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</div>

</body>
</html>
