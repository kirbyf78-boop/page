<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crème Haven | Handcrafted Pastries</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #c84b2c;
    --secondary: #f2d1c9;
    --accent: #f39c12;
    --bg: #f9f3f3;
    --text: #5f4b4b;
    --white: #ffffff;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    color: var(--text);
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 8%;
    background: var(--secondary);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.8em;
    color: var(--primary);
    text-decoration: none;
}
.nav-links a {
    margin-left: 25px;
    text-decoration: none;
    font-weight: 600;
    color: var(--text);
}
.nav-links a:hover { color: var(--primary); }

/* HERO */
.hero {
    height: 85vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        linear-gradient(rgba(249,243,243,.8), rgba(249,243,243,.8)),
        url('https://images.unsplash.com/photo-1565958011703-44f9829ba187');
    background-size: cover;
    text-align: center;
}
.hero-box {
    background: white;
    padding: 60px;
    border-radius: 30px;
    max-width: 800px;
}
.hero-box h1 {
    font-family: 'Playfair Display', serif;
    font-size: 3.2em;
    color: var(--primary);
}
.hero-box p {
    margin: 20px 0 30px;
    font-size: 1.1em;
}
.btn {
    padding: 14px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    margin: 5px;
    display: inline-block;
}
.btn-primary {
    background: var(--primary);
    color: white;
}
.btn-outline {
    border: 2px solid var(--primary);
    color: var(--primary);
}

/* FEATURED */
.featured {
    padding: 100px 8%;
    text-align: center;
    background: white;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
    gap: 30px;
}
.card {
    background: var(--bg);
    padding: 25px;
    border-radius: 25px;
}
.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 20px;
}
.card h3 { margin: 15px 0; color: var(--primary); }

/* FOOTER */
footer {
    background: var(--text);
    color: var(--secondary);
    padding: 50px 8%;
    text-align: center;
}

/* MODALS */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.modal-content {
    background: white;
    padding: 40px;
    border-radius: 25px;
    width: 90%;
    max-width: 400px;
    position: relative;
    text-align: center;
}
.modal-content h2 { color: var(--primary); margin-bottom: 20px; }
.modal-content input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: 1px solid #ccc;
}
.modal-content button {
    width: 100%;
    padding: 12px;
    background: var(--accent);
    border: none;
    color: white;
    border-radius: 50px;
    font-weight: 600;
}
.close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 24px;
    cursor: pointer;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="#" class="logo">Crème Haven</a>
    <div class="nav-links">
        <a href="#featured"></a>

        <?php if ($is_logged_in): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="#" onclick="openLogin()">Login</a>
            <a href="#" onclick="openSignup()" class="btn-primary btn">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-box">
        <h1>Baked With Love 🍰</h1>
        <p>Handcrafted cakes & cupcakes for every celebration.</p>

        <?php if (!$is_logged_in): ?>
            <a href="#" onclick="openSignup()" class="btn btn-primary">Get Started</a>
            <a href="#" onclick="openLogin()" class="btn btn-outline">I Have an Account</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-primary">Order Now</a>
        <?php endif; ?>
    </div>
</section>

<!-- FEATURED -->
<section class="featured" id="featured">
    <h2>Our Signature Sweets</h2>
    <div class="grid">
        <div class="card">
            <img src="C3.webp">
            <h3>Charlotte Raspberry</h3>
            <p>₱1,899.00</p>
        </div>
        <div class="card">
            <img src="cup1.webp">
            <h3>Salted Caramel Choco</h3>
            <p>₱399.00</p>
        </div>
        <div class="card">
            <img src="cup2.jpg">
            <h3>Choco Matcha</h3>
            <p>₱499.00</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>&copy; <?php echo date("Y"); ?> Crème Haven. All sweetness reserved.</p>
</footer>

<!-- LOGIN MODAL -->
<div class="modal" id="loginModal">
    <div class="modal-content">
        <span class="close" onclick="closeLogin()">&times;</span>
        <h2>Welcome Back</h2>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="margin-top:15px">
            No account? <a href="#" onclick="switchToSignup()">Sign up</a>
        </p>
    </div>
</div>

<!-- SIGNUP MODAL -->
<div class="modal" id="signupModal">
    <div class="modal-content">
        <span class="close" onclick="closeSignup()">&times;</span>
        <h2>Create Account</h2>
        <form method="POST" action="signup.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
        <p style="margin-top:15px">
            Already have an account? <a href="#" onclick="switchToLogin()">Login</a>
        </p>
    </div>
</div>

<script>
function openLogin(){ document.getElementById("loginModal").style.display="flex"; }
function closeLogin(){ document.getElementById("loginModal").style.display="none"; }
function openSignup(){ document.getElementById("signupModal").style.display="flex"; }
function closeSignup(){ document.getElementById("signupModal").style.display="none"; }
function switchToSignup(){ closeLogin(); openSignup(); }
function switchToLogin(){ closeSignup(); openLogin(); }

window.onclick = e => {
    if(e.target.classList.contains("modal")){
        e.target.style.display="none";
    }
}
</script>

</body>
</html>
