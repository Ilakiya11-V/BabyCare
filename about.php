<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - About Us</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
body{background:#f1f3f6;}
header{background:#2874f0;padding:12px 5%;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:999;}
.logo{color:white;font-size:24px;font-weight:bold;text-decoration:none;}
.logo span{color:#ffe500;font-style:italic;font-size:13px;display:block;margin-top:-4px;}
.header-right{display:flex;gap:25px;}
.header-right a{color:white;text-decoration:none;font-size:13px;font-weight:600;display:flex;flex-direction:column;align-items:center;gap:2px;}
.header-right a i{font-size:18px;}

/* HERO */
.about-hero{
    background:url('images/front.jpg') no-repeat center center/cover;
    height:320px;display:flex;align-items:center;justify-content:center;
    text-align:center;position:relative;
}
.about-hero::before{content:'';position:absolute;inset:0;background:rgba(0,0,0,0.55);}
.about-hero-content{position:relative;z-index:1;color:white;}
.about-hero-content h1{font-size:46px;font-weight:800;margin-bottom:10px;}
.about-hero-content p{font-size:18px;opacity:0.9;}

/* CONTENT */
.about-section{max-width:1000px;margin:40px auto;padding:0 20px;}
.about-card{background:white;border-radius:10px;padding:35px;box-shadow:0 1px 6px rgba(0,0,0,0.1);margin-bottom:25px;}
.about-card h2{font-size:22px;color:#2874f0;margin-bottom:15px;}
.about-card p{color:#555;line-height:1.8;font-size:15px;}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:25px;}
.stat-box{background:white;border-radius:10px;padding:25px;text-align:center;box-shadow:0 1px 6px rgba(0,0,0,0.1);}
.stat-box i{font-size:36px;color:#2874f0;margin-bottom:12px;}
.stat-box h3{font-size:28px;font-weight:bold;color:#212121;}
.stat-box p{font-size:13px;color:#878787;margin-top:5px;}

/* CATEGORIES */
.cat-section h2{font-size:22px;color:#212121;margin-bottom:20px;}
.cat-list{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;}
.cat-item{
    background:white;border-radius:8px;padding:20px;
    display:flex;align-items:center;gap:15px;
    box-shadow:0 1px 4px rgba(0,0,0,0.1);
    transition:transform 0.2s;
}
.cat-item:hover{transform:translateY(-3px);}
.cat-item i{font-size:28px;color:#2874f0;width:40px;text-align:center;}
.cat-item-info h4{font-size:14px;font-weight:bold;color:#212121;}
.cat-item-info p{font-size:12px;color:#878787;margin-top:3px;}

/* TEAM */
.team-section{margin-top:25px;}
.team-section h2{font-size:22px;color:#212121;margin-bottom:20px;}
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.team-card{background:white;border-radius:10px;padding:25px;text-align:center;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.team-card i{font-size:50px;color:#2874f0;margin-bottom:12px;}
.team-card h4{font-size:15px;font-weight:bold;color:#212121;}
.team-card p{font-size:13px;color:#878787;margin-top:5px;}

/* FOOTER */
footer{background:#172337;color:white;padding:30px 5%;text-align:center;margin-top:40px;}
footer p{color:#878787;font-size:13px;}
</style>
</head>
<body>

<header>
    <a href="home.php" class="logo">🍼 BabyCare <span>Explore Plus</span></a>
    <div class="header-right">
        <a href="home.php"><i class="fa fa-home"></i>Home</a>
        <a href="products.php"><i class="fa fa-box"></i>Products</a>
        <a href="cart.php"><i class="fa fa-shopping-cart"></i>Cart</a>
        <?php if(isset($_SESSION['user_id'])): ?>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>
        <?php else: ?>
        <a href="login.php"><i class="fa fa-user"></i>Login</a>
        <?php endif; ?>
    </div>
</header>

<!-- HERO -->
<div class="about-hero">
    <div class="about-hero-content">
        <h1>🍼 About BabyCare</h1>
        <p>Caring for your little one, every step of the way.</p>
    </div>
</div>

<div class="about-section">

    <!-- STATS -->
    <div class="stats">
        <div class="stat-box"><i class="fa fa-users"></i><h3>50K+</h3><p>Happy Customers</p></div>
        <div class="stat-box"><i class="fa fa-box-open"></i><h3>200+</h3><p>Products</p></div>
        <div class="stat-box"><i class="fa fa-star"></i><h3>4.8★</h3><p>Average Rating</p></div>
        <div class="stat-box"><i class="fa fa-truck"></i><h3>Free</h3><p>Delivery on ₹500+</p></div>
    </div>

    <!-- ABOUT -->
    <div class="about-card">
        <h2>Who We Are</h2>
        <p>BabyCare is India's trusted online store for premium baby products. Founded with a mission to make parenting easier and more joyful, we offer a wide range of carefully curated products — from diapers and feeding essentials to clothing, skincare, and furniture — all designed with your baby's safety and comfort in mind.</p>
        <br>
        <p>Every product on our platform is tested for quality and safety. We partner with trusted brands and manufacturers to ensure that only the best reaches your doorstep. Our team of parents and childcare experts handpick every item in our catalog.</p>
    </div>

    <!-- CATEGORIES -->
    <div class="about-card cat-section">
        <h2>Our Product Categories</h2>
        <div class="cat-list">
            <div class="cat-item"><i class="fa fa-box"></i><div class="cat-item-info"><h4>Essentials</h4><p>Diapers, wipes and daily must-haves</p></div></div>
            <div class="cat-item"><i class="fa fa-baby-carriage"></i><div class="cat-item-info"><h4>Feeding</h4><p>Bottles, sippers and baby food</p></div></div>
            <div class="cat-item"><i class="fa fa-tshirt"></i><div class="cat-item-info"><h4>Clothing</h4><p>Soft cotton clothes and blankets</p></div></div>
            <div class="cat-item"><i class="fa fa-bath"></i><div class="cat-item-info"><h4>Bath Care</h4><p>Shampoo, soap and towels</p></div></div>
            <div class="cat-item"><i class="fa fa-hand-sparkles"></i><div class="cat-item-info"><h4>Skin Care</h4><p>Lotion, oil and gentle creams</p></div></div>
            <div class="cat-item"><i class="fa fa-chair"></i><div class="cat-item-info"><h4>Furniture</h4><p>Cribs, high chairs and organizers</p></div></div>
        </div>
    </div>

    <!-- WHY US -->
    <div class="about-card">
        <h2>Why Choose BabyCare?</h2>
        <p>✅ &nbsp;<strong>100% Safe Products</strong> — All items are dermatologically tested and baby-safe.<br><br>
           ✅ &nbsp;<strong>Free Delivery</strong> — On orders above ₹500 across India.<br><br>
           ✅ &nbsp;<strong>Easy Returns</strong> — 7-day hassle-free return policy.<br><br>
           ✅ &nbsp;<strong>Secure Payments</strong> — UPI, Cards, Net Banking and COD accepted.<br><br>
           ✅ &nbsp;<strong>24/7 Support</strong> — Our team is always here to help you.</p>
    </div>

    <!-- TEAM -->
    <div class="about-card team-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-card"><i class="fa fa-user-tie"></i><h4>Arjun Sharma</h4><p>Founder & CEO</p></div>
            <div class="team-card"><i class="fa fa-user-nurse"></i><h4>Priya Nair</h4><p>Head of Product</p></div>
            <div class="team-card"><i class="fa fa-headset"></i><h4>Ravi Kumar</h4><p>Customer Support Lead</p></div>
        </div>
    </div>

</div>

<footer>
    <p>© 2026 BabyCare Store. Made with ❤️ for every little one.</p>
</footer>

</body>
</html>
