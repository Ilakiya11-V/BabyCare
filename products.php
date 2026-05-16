<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';

// Add to cart
if(isset($_POST['add_cart'])){
    $pid = (int)$_POST['product_id'];
    $uid = (int)$_SESSION['user_id'];
    $check = mysqli_query($conn,"SELECT * FROM cart WHERE user_id=$uid AND product_id=$pid");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE user_id=$uid AND product_id=$pid");
    } else {
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity) VALUES($uid,$pid,1)");
    }
    echo "<script>
        document.addEventListener('DOMContentLoaded',function(){
            showToast('Item added to cart!');
        });
    </script>";
}

$cat   = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';
$where = $cat ? "WHERE category='$cat'" : '';
$prods = mysqli_query($conn,"SELECT * FROM products $where");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - Products</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
body{background:#f1f3f6;}

header{
    background:#2874f0;padding:12px 5%;
    display:flex;align-items:center;justify-content:space-between;
    position:sticky;top:0;z-index:999;box-shadow:0 2px 8px rgba(0,0,0,0.2);
}
.logo{color:white;font-size:24px;font-weight:bold;text-decoration:none;}
.logo span{color:#ffe500;font-style:italic;font-size:13px;display:block;margin-top:-4px;}
.search-bar{flex:1;margin:0 30px;display:flex;background:white;border-radius:4px;overflow:hidden;}
.search-bar input{flex:1;padding:10px 15px;border:none;outline:none;font-size:14px;}
.search-bar button{background:#fb641b;border:none;padding:10px 18px;cursor:pointer;color:white;font-size:16px;}
.header-right{display:flex;align-items:center;gap:25px;}
.header-right a{color:white;text-decoration:none;font-size:13px;font-weight:600;display:flex;flex-direction:column;align-items:center;gap:2px;}
.header-right a i{font-size:18px;}

nav{background:#1a5dc8;padding:8px 5%;display:flex;gap:30px;overflow-x:auto;}
nav a{color:white;text-decoration:none;font-size:13px;white-space:nowrap;font-weight:500;opacity:0.9;}
nav a:hover{opacity:1;text-decoration:underline;}

.page-wrap{display:flex;padding:20px 5%;gap:20px;}

/* SIDEBAR */
.sidebar{width:220px;flex-shrink:0;}
.filter-box{background:white;border-radius:8px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.filter-box h3{font-size:15px;margin-bottom:15px;border-bottom:1px solid #eee;padding-bottom:10px;}
.filter-box a{
    display:block;padding:8px 10px;border-radius:4px;
    text-decoration:none;color:#212121;font-size:13px;margin-bottom:4px;
    transition:background 0.2s;
}
.filter-box a:hover,.filter-box a.active{background:#e8f0fe;color:#2874f0;font-weight:600;}

/* PRODUCTS GRID */
.products-area{flex:1;}
.page-title{font-size:18px;font-weight:600;margin-bottom:15px;color:#212121;}
.prod-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(210px,1fr));
    gap:18px;
}
.prod-card{
    background:white;border-radius:8px;overflow:hidden;
    border:1px solid #e0e0e0;
    transition:box-shadow 0.3s,transform 0.3s;
    position:relative;
}
.prod-card:hover{box-shadow:0 8px 24px rgba(0,0,0,0.15);transform:translateY(-6px);}
.prod-card:hover .overlay{opacity:1;}
.overlay{
    position:absolute;top:0;left:0;right:0;bottom:0;
    background:rgba(40,116,240,0.08);
    opacity:0;transition:opacity 0.3s;pointer-events:none;
}
.prod-card img{width:100%;height:200px;object-fit:cover;display:block;}
.badge{
    position:absolute;top:10px;left:10px;
    background:#388e3c;color:white;font-size:11px;
    padding:3px 8px;border-radius:3px;font-weight:bold;
}
.prod-info{padding:14px;}
.prod-info h3{font-size:14px;color:#212121;margin-bottom:6px;line-height:1.3;}
.prod-info .desc{font-size:12px;color:#878787;margin-bottom:10px;}
.prod-info .price-row{display:flex;align-items:center;gap:8px;margin-bottom:12px;}
.prod-info .price{font-size:18px;font-weight:bold;color:#212121;}
.prod-info .old-price{font-size:13px;color:#878787;text-decoration:line-through;}
.prod-info .off{color:#388e3c;font-size:12px;font-weight:600;}
.btn-cart{
    width:100%;padding:10px;background:#ff9f00;color:white;
    border:none;border-radius:4px;font-size:14px;font-weight:bold;
    cursor:pointer;transition:background 0.2s;
    display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-cart:hover{background:#e68900;}

/* TOAST */
.toast{
    position:fixed;bottom:30px;right:30px;
    background:#323232;color:white;padding:14px 24px;
    border-radius:6px;font-size:14px;z-index:9999;
    opacity:0;transform:translateY(20px);
    transition:all 0.3s;pointer-events:none;
}
.toast.show{opacity:1;transform:translateY(0);}
</style>
</head>
<body>

<header>
    <a href="home.php" class="logo">🍼 BabyCare <span>Explore Plus</span></a>
    <div class="search-bar">
        <input type="text" placeholder="Search for baby products...">
        <button><i class="fa fa-search"></i></button>
    </div>
    <div class="header-right">
        <a href="home.php"><i class="fa fa-home"></i>Home</a>
        <a href="about.php"><i class="fa fa-info-circle"></i>About</a>
        <a href="cart.php"><i class="fa fa-shopping-cart"></i>Cart</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>
    </div>
</header>

<nav>
    <a href="products.php">All</a>
    <a href="products.php?cat=Essentials">Essentials</a>
    <a href="products.php?cat=Feeding">Feeding</a>
    <a href="products.php?cat=Clothing">Clothing</a>
    <a href="products.php?cat=Bath+Care">Bath Care</a>
    <a href="products.php?cat=Skin+Care">Skin Care</a>
    <a href="products.php?cat=Furniture">Furniture</a>
</nav>

<div class="page-wrap">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="filter-box">
            <h3>Categories</h3>
            <a href="products.php" <?= !$cat?'class="active"':'' ?>>All Products</a>
            <a href="products.php?cat=Essentials" <?= $cat=='Essentials'?'class="active"':'' ?>>Essentials</a>
            <a href="products.php?cat=Feeding" <?= $cat=='Feeding'?'class="active"':'' ?>>Feeding</a>
            <a href="products.php?cat=Clothing" <?= $cat=='Clothing'?'class="active"':'' ?>>Clothing</a>
            <a href="products.php?cat=Bath+Care" <?= $cat=='Bath Care'?'class="active"':'' ?>>Bath Care</a>
            <a href="products.php?cat=Skin+Care" <?= $cat=='Skin Care'?'class="active"':'' ?>>Skin Care</a>
            <a href="products.php?cat=Furniture" <?= $cat=='Furniture'?'class="active"':'' ?>>Furniture</a>
        </div>
    </div>

    <!-- PRODUCTS -->
    <div class="products-area">
        <div class="page-title"><?= $cat ? $cat : 'All Baby Products' ?></div>
        <div class="prod-grid">
            <?php while($p = mysqli_fetch_assoc($prods)):
                $off = round(200/($p['price']+200)*100);
            ?>
            <div class="prod-card">
                <div class="overlay"></div>
                <span class="badge"><?= $off ?>% OFF</span>
                <img src="<?= $p['image'] ?>" alt="<?= $p['product_name'] ?>">
                <div class="prod-info">
                    <h3><?= $p['product_name'] ?></h3>
                    <p class="desc"><?= $p['description'] ?></p>
                    <div class="price-row">
                        <span class="price">₹<?= $p['price'] ?></span>
                        <span class="old-price">₹<?= $p['price']+200 ?></span>
                        <span class="off"><?= $off ?>% off</span>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <button type="submit" name="add_cart" class="btn-cart">
                            <i class="fa fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
function showToast(msg){
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'), 2500);
}
</script>
</body>
</html>
