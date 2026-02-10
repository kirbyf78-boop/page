<?php
// dashboard.php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Crème Haven</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* ===== RESET ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f3f3;
            color: #5f4b4b;
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: #f2d1c9;
            width: 100%;
            padding: 12px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            z-index: 10;
            text-align: center;
        }

        .navbar a {
            color: #5f4b4b;
            text-decoration: none;
            margin: 0 20px;
            font-size: 17px;
            font-weight: 600;
        }

        .navbar a:hover { color: #f39c12; }

        /* ===== MAIN CONTENT ===== */
        .content {
            width: 90%;
            max-width: 1200px;
            margin: 100px auto 40px;
            padding: 30px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .logo-header { text-align: center; margin-bottom: 30px; }
        .dashboard-logo { height: 150px; object-fit: contain; }

        .section-title {
            font-size: 28px;
            color: #c84b2c;
            text-align: center;
            margin-bottom: 15px;
        }

        .section-desc {
            font-size: 18px;
            color: #7d4b3d;
            text-align: center;
            margin-bottom: 40px;
        }

        /* ===== PRODUCT GRID ===== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        /* ===== PRODUCT CARD ===== */
        .product-card {
            background-color: #fbe3d4;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover { transform: translateY(-10px); }

        .product-card img { width: 100%; border-radius: 8px; }

        .product-card h3 {
            font-size: 20px;
            color: #c84b2c;
            margin-top: 15px;
        }

        .product-card p {
            font-size: 16px;
            color: #7d4b3d;
            margin-bottom: 18px;
        }

        /* BUTTON STYLING FOR FORMS */
        .btn {
            background-color: #f39c12;
            color: #fff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: bold;
            display: inline-block;
            transition: background-color 0.3s ease;
            border: none; /* Removed border for button element */
            cursor: pointer; /* Pointer cursor for button */
            font-family: inherit; /* Inherit font from body */
            font-size: 16px;
        }

        .btn:hover { background-color: #e67e22; }

        .menu-section { margin-top: 80px; }

        @media (max-width: 768px) {
            .content { padding: 20px; }
            .dashboard-logo { height: 90px; }
            .navbar a { margin: 0 12px; font-size: 15px; }
        }
    </style>
</head>
<body>

    <?php
    if (isset($_GET['added']) && $_GET['added'] == 'success') {
        echo "<script>alert('Item successfully added to cart!');</script>";
    }
    ?>

    <div class="navbar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Edit Profile</a>
        <a href="view_orders.php">View Orders</a> <a href="logout.php">Logout</a>
    </div>

    <div class="content">

        <div class="logo-header">
            <img src="logo.png" alt="Crème Haven Logo" class="dashboard-logo">
        </div>

        <h2 class="section-title">Perfect Cakes to Celebrate!</h2>
        <p class="section-desc">Each celebration calls for a special kind of cake, crafted with love and elegance.</p>

        <div class="product-grid">
            <div class="product-card">
                <img src="C1.webp" alt="Strawberry Shortcake">
                <h3>Strawberry Shortcake</h3>
                <p>From ₱489.00</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_name" value="Strawberry Shortcake">
                    <input type="hidden" name="price" value="595.00">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="C2.webp" alt="Tres Leches">
                <h3>Tres Leches</h3>
                <p>₱1,989.00</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_name" value="Tres Leches">
                    <input type="hidden" name="price" value="2150.00">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="C3.webp" alt="Charlotte Raspberry">
                <h3>Charlotte Raspberry</h3>
                <p>₱1,899.00</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_name" value="Charlotte Raspberry">
                    <input type="hidden" name="price" value="1995.00">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="C4.webp" alt="Samba">
                <h3>Samba</h3>
                <p>From ₱799.00</p>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_name" value="Samba">
                    <input type="hidden" name="price" value="465.00">
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </div>
        </div>

        <div class="menu-section">
            <h2 class="section-title">Perfect Cupcakes for Every Craving!</h2>
            <p class="section-desc">Small in size, big in flavor — baked fresh every day.</p>

            <div class="product-grid">
                <div class="product-card">
                    <img src="cup1.webp" alt="Salted Caramel Cupcake">
                    <h3>Salted Caramel Cupcake</h3>
                    <p>₱399.00</p>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_name" value="Salted Caramel Cupcake">
                        <input type="hidden" name="price" value="120.00">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>

                <div class="product-card">
                    <img src="cup2.jpg" alt="Choco Matcha Cupcake">
                    <h3>Choco Matcha Cupcake</h3>
                    <p>₱499.00</p>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_name" value="Choco Matcha Cupcake">
                        <input type="hidden" name="price" value="130.00">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>

                <div class="product-card">
                    <img src="cup3.webp" alt="Dulce de Leche Cupcake">
                    <h3>Dulce de Leche Cupcake</h3>
                    <p>₱529.00</p>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_name" value="Dulce de Leche Cupcake">
                        <input type="hidden" name="price" value="140.00">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>

                <div class="product-card">
                    <img src="cup4.webp" alt="Pink Vanilla Cupcake">
                    <h3>Pink Vanilla Frosting cupcake</h3>
                    <p>₱689.00</p>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_name" value="Pink Vanilla Cupcake">
                        <input type="hidden" name="price" value="125.00">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</body>
</html>