<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - Home</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}

/* HEADER */
header{
    background:#2874f0;padding:12px 5%;
    display:flex;align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:999;box-shadow:0 2px 8px rgba(0,0,0,0.2);
}
.logo{color:white;font-size:24px;font-weight:bold;text-decoration:none;}
.logo span{color:#ffe500;font-style:italic;font-size:13px;display:block;margin-top:-4px;}
.search-bar{
    flex:1;margin:0 30px;display:flex;
    background:white;border-radius:4px;overflow:hidden;
}
.search-bar input{
    flex:1;padding:10px 15px;border:none;outline:none;font-size:14px;
}
.search-bar button{
    background:#fb641b;border:none;padding:10px 18px;cursor:pointer;color:white;font-size:16px;
}
.header-right{display:flex;align-items:center;gap:25px;}
.header-right a{
    color:white;text-decoration:none;font-size:13px;font-weight:600;
    display:flex;flex-direction:column;align-items:center;gap:2px;
}
.header-right a i{font-size:18px;}
.cart-count{
    background:#fb641b;color:white;border-radius:50%;
    width:18px;height:18px;font-size:10px;display:flex;
    align-items:center;justify-content:center;
    position:absolute;margin-top:-8px;margin-left:10px;
}

/* NAVBAR */
nav{
    background:#1a5dc8;padding:8px 5%;
    display:flex;gap:30px;overflow-x:auto;
}
nav a{
    color:white;text-decoration:none;font-size:13px;
    white-space:nowrap;font-weight:500;opacity:0.9;
}
nav a:hover{opacity:1;text-decoration:underline;}

/* HERO */
.hero{
    height:100vh;
    background:url('images/front.jpg') no-repeat center center/cover;
    display:flex;align-items:center;justify-content:center;
    text-align:center;position:relative;
}
.hero::before{
    content:'';position:absolute;inset:0;
    backdrop-filter:blur(3px);
    background:rgba(0,0,0,0.40);
}
.hero-content{position:relative;z-index:1;color:white;padding:20px;}
.hero-content h1{
    font-size:62px;font-weight:800;letter-spacing:2px;
    text-shadow:2px 4px 12px rgba(0,0,0,0.5);margin-bottom:15px;
    line-height:1.1;
}
.hero-content h1 span{color:#ffe500;}
.hero-content p{
    font-size:20px;margin-bottom:40px;
    text-shadow:1px 1px 6px rgba(0,0,0,0.4);color:#f0f0f0;
}
.btn-shop{
    padding:16px 55px;font-size:18px;font-weight:bold;
    background:#fb641b;color:white;border:none;border-radius:4px;
    cursor:pointer;letter-spacing:1px;
    box-shadow:0 4px 20px rgba(251,100,27,0.5);
    transition:background 0.3s,transform 0.2s;
    text-decoration:none;display:inline-block;
}
.btn-shop:hover{background:#e05510;transform:scale(1.05);}

/* CATEGORIES */
.categories{padding:40px 5%;background:#f1f3f6;}
.categories h2{font-size:22px;margin-bottom:25px;color:#212121;}
.cat-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(130px,1fr));
    gap:15px;
}
.cat-card{
    background:white;border-radius:8px;padding:20px 10px;
    text-align:center;cursor:pointer;
    box-shadow:0 1px 4px rgba(0,0,0,0.1);
    transition:transform 0.2s,box-shadow 0.2s;
    text-decoration:none;color:#212121;
}
.cat-card:hover{transform:translateY(-5px);box-shadow:0 6px 16px rgba(0,0,0,0.15);}
.cat-card i{font-size:32px;color:#2874f0;margin-bottom:10px;display:block;}
.cat-card span{font-size:13px;font-weight:600;}

/* FEATURED */
.featured{padding:40px 5%;background:white;}
.featured h2{font-size:22px;margin-bottom:25px;color:#212121;}
.prod-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
    gap:20px;
}
.prod-card{
    background:white;border:1px solid #e0e0e0;border-radius:8px;
    overflow:hidden;transition:box-shadow 0.3s,transform 0.3s;
    cursor:pointer;text-decoration:none;color:#212121;
}
.prod-card:hover{box-shadow:0 8px 24px rgba(0,0,0,0.15);transform:translateY(-5px);}
.prod-card img{width:100%;height:200px;object-fit:cover;}
.prod-info{padding:12px;}
.prod-info h3{font-size:14px;margin-bottom:6px;color:#212121;}
.prod-info .price{font-size:18px;font-weight:bold;color:#212121;}
.prod-info .price span{font-size:12px;color:#878787;text-decoration:line-through;margin-left:6px;}
.prod-info .off{color:#388e3c;font-size:12px;font-weight:600;}

/* BANNER */
.banner{
    margin:0 5% 40px;border-radius:10px;overflow:hidden;
    background:linear-gradient(135deg,#2874f0,#1a5dc8);
    padding:40px;color:white;display:flex;
    align-items:center;justify-content:space-between;
}
.banner h2{font-size:28px;margin-bottom:10px;}
.banner p{opacity:0.85;margin-bottom:20px;}
.banner a{
    background:white;color:#2874f0;padding:12px 30px;
    border-radius:4px;font-weight:bold;text-decoration:none;
    transition:background 0.2s;
}
.banner a:hover{background:#f0f0f0;}

/* FOOTER */
footer{background:#172337;color:white;padding:40px 5%;}
.footer-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;margin-bottom:30px;}
.footer-col h4{font-size:13px;color:#878787;margin-bottom:15px;text-transform:uppercase;}
.footer-col a{display:block;color:#ccc;text-decoration:none;font-size:13px;margin-bottom:8px;}
.footer-col a:hover{color:white;}
.footer-bottom{border-top:1px solid #333;padding-top:20px;text-align:center;color:#878787;font-size:12px;}
.social-icons a{color:white;margin-right:15px;font-size:20px;}
</style>
</head>
<body>

<!-- HEADER -->
<header>
    <a href="home.php" class="logo">🍼 BabyCare <span>Explore Plus</span></a>
    <div class="search-bar">
        <input type="text" placeholder="Search for baby products, brands and more">
        <button><i class="fa fa-search"></i></button>
    </div>
    <div class="header-right">
        <a href="login.php"><i class="fa fa-user"></i><?= htmlspecialchars($_SESSION['username']) ?></a>
        <a href="about.php"><i class="fa fa-info-circle"></i>About</a>
        <a href="cart.php" style="position:relative;">
            <i class="fa fa-shopping-cart"></i>Cart
        </a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>
    </div>
</header>

<!-- NAVBAR -->
<nav>
    <a href="products.php">All Products</a>
    <a href="products.php?cat=Essentials">Essentials</a>
    <a href="products.php?cat=Feeding">Feeding</a>
    <a href="products.php?cat=Clothing">Clothing</a>
    <a href="products.php?cat=Bath+Care">Bath Care</a>
    <a href="products.php?cat=Skin+Care">Skin Care</a>
    <a href="products.php?cat=Furniture">Furniture</a>
    <a href="about.php">About Us</a>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Best <span>Baby Care</span><br>Products Online</h1>
        <p>Shop diapers, clothes, feeding essentials and more — all in one place.</p>
        <a href="products.php" class="btn-shop">Shop Now &nbsp;<i class="fa fa-arrow-right"></i></a>
    </div>
</section>

<!-- CATEGORIES -->
<section class="categories">
    <h2>Shop by Category</h2>
    <div class="cat-grid">
        <a href="products.php?cat=Essentials" class="cat-card"><i class="fa fa-box"></i><span>Essentials</span></a>
        <a href="products.php?cat=Feeding" class="cat-card"><i class="fa fa-baby-carriage"></i><span>Feeding</span></a>
        <a href="products.php?cat=Clothing" class="cat-card"><i class="fa fa-tshirt"></i><span>Clothing</span></a>
        <a href="products.php?cat=Bath+Care" class="cat-card"><i class="fa fa-bath"></i><span>Bath Care</span></a>
        <a href="products.php?cat=Skin+Care" class="cat-card"><i class="fa fa-hand-sparkles"></i><span>Skin Care</span></a>
        <a href="products.php?cat=Furniture" class="cat-card"><i class="fa fa-chair"></i><span>Furniture</span></a>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<?php
include 'db.php';
$res = mysqli_query($conn, "SELECT * FROM products LIMIT 8");
?>
<section class="featured">
    <h2>Featured Products</h2>
    <div class="prod-grid">
        <?php while($p = mysqli_fetch_assoc($res)): ?>
        <a href="products.php" class="prod-card">
            <img src="<?= $p['image'] ?>" alt="<?= $p['product_name'] ?>">
            <div class="prod-info">
                <h3><?= $p['product_name'] ?></h3>
                <div class="price">₹<?= $p['price'] ?> <span>₹<?= $p['price']+200 ?></span></div>
                <div class="off"><?= round(200/($p['price']+200)*100) ?>% off</div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</section>

<!-- BANNER -->
<div class="banner">
    <div>
        <h2>New Arrivals Every Week!</h2>
        <p>Discover the latest baby care products curated just for your little one.</p>
        <a href="products.php">Explore Now</a>
    </div>
    <i class="fa fa-baby" style="font-size:80px;opacity:0.3;"></i>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h4>About</h4>
            <a href="about.php">About BabyCare</a>
            <a href="#">Careers</a>
            <a href="#">Press</a>
        </div>
        <div class="footer-col">
            <h4>Help</h4>
            <a href="#">Payments</a>
            <a href="#">Shipping</a>
            <a href="#">Returns</a>
            <a href="#">FAQ</a>
        </div>
        <div class="footer-col">
            <h4>Policy</h4>
            <a href="#">Return Policy</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Use</a>
        </div>
        <div class="footer-col">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">© 2026 BabyCare Store. All rights reserved.</div>
</footer>

</body>
</html>
