<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$uid = (int)$_SESSION['user_id'];

// Remove item
if(isset($_GET['remove'])){
    $rid = (int)$_GET['remove'];
    mysqli_query($conn,"DELETE FROM cart WHERE id=$rid AND user_id=$uid");
    header("Location: cart.php"); exit();
}
// Update qty
if(isset($_POST['update'])){
    $cid = (int)$_POST['cart_id'];
    $qty = (int)$_POST['qty'];
    if($qty < 1) $qty = 1;
    mysqli_query($conn,"UPDATE cart SET quantity=$qty WHERE id=$cid AND user_id=$uid");
    header("Location: cart.php"); exit();
}

$items = mysqli_query($conn,
    "SELECT cart.id as cid, products.*, cart.quantity
     FROM cart JOIN products ON cart.product_id=products.id
     WHERE cart.user_id=$uid");

$total = 0; $count = 0;
$rows = [];
while($r = mysqli_fetch_assoc($items)){ $rows[] = $r; $total += $r['price']*$r['quantity']; $count++; }
$delivery = $total > 500 ? 0 : 40;
$grand = $total + $delivery;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - Cart</title>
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

.container{max-width:1100px;margin:30px auto;padding:0 20px;display:flex;gap:20px;align-items:flex-start;}
.cart-left{flex:1;}
.cart-title{background:white;padding:18px 20px;border-radius:8px 8px 0 0;border-bottom:1px solid #eee;}
.cart-title h2{font-size:18px;color:#212121;}
.cart-title span{color:#388e3c;font-size:13px;margin-left:10px;}

.cart-item{
    background:white;padding:20px;border-bottom:1px solid #f0f0f0;
    display:flex;gap:20px;align-items:flex-start;
}
.cart-item img{width:100px;height:100px;object-fit:cover;border-radius:4px;border:1px solid #eee;}
.item-details{flex:1;}
.item-details h3{font-size:15px;color:#212121;margin-bottom:6px;}
.item-details .price{font-size:20px;font-weight:bold;color:#212121;margin-bottom:10px;}
.qty-row{display:flex;align-items:center;gap:10px;}
.qty-row button{
    width:28px;height:28px;border:1px solid #ccc;background:white;
    border-radius:50%;cursor:pointer;font-size:16px;font-weight:bold;
    display:flex;align-items:center;justify-content:center;
}
.qty-row input{width:40px;text-align:center;border:1px solid #ccc;padding:4px;border-radius:4px;}
.remove-btn{color:#2874f0;font-size:13px;cursor:pointer;background:none;border:none;margin-top:10px;font-weight:600;}
.remove-btn:hover{text-decoration:underline;}
.empty-cart{background:white;padding:60px;text-align:center;border-radius:8px;}
.empty-cart i{font-size:60px;color:#ccc;margin-bottom:20px;}
.empty-cart h3{color:#878787;margin-bottom:15px;}
.empty-cart a{background:#2874f0;color:white;padding:12px 30px;border-radius:4px;text-decoration:none;font-weight:bold;}

/* SUMMARY */
.cart-right{width:300px;flex-shrink:0;}
.summary{background:white;border-radius:8px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.summary h3{font-size:13px;color:#878787;text-transform:uppercase;margin-bottom:15px;border-bottom:1px solid #eee;padding-bottom:10px;}
.summary-row{display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;}
.summary-row.total{font-size:16px;font-weight:bold;border-top:1px solid #eee;padding-top:12px;margin-top:5px;}
.summary-row .green{color:#388e3c;}
.btn-checkout{
    display:block;width:100%;padding:14px;background:#fb641b;color:white;
    border:none;border-radius:4px;font-size:16px;font-weight:bold;
    cursor:pointer;text-align:center;text-decoration:none;margin-top:20px;
    transition:background 0.2s;
}
.btn-checkout:hover{background:#e05510;}
.safe{text-align:center;font-size:12px;color:#878787;margin-top:10px;}
.safe i{color:#388e3c;}
</style>
</head>
<body>
<header>
    <a href="home.php" class="logo">🍼 BabyCare <span>Explore Plus</span></a>
    <div class="header-right">
        <a href="home.php"><i class="fa fa-home"></i>Home</a>
        <a href="products.php"><i class="fa fa-box"></i>Products</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i>Logout</a>
    </div>
</header>

<div class="container">
    <div class="cart-left">
        <div class="cart-title">
            <h2>My Cart <span><?= $count ?> item(s)</span></h2>
        </div>

        <?php if(empty($rows)): ?>
        <div class="empty-cart">
            <i class="fa fa-shopping-cart"></i>
            <h3>Your cart is empty!</h3>
            <a href="products.php">Shop Now</a>
        </div>
        <?php else: ?>
        <?php foreach($rows as $r): ?>
        <div class="cart-item">
            <img src="<?= $r['image'] ?>" alt="<?= $r['product_name'] ?>">
            <div class="item-details">
                <h3><?= $r['product_name'] ?></h3>
                <div class="price">₹<?= $r['price'] * $r['quantity'] ?></div>
                <form method="POST" class="qty-row">
                    <input type="hidden" name="cart_id" value="<?= $r['cid'] ?>">
                    <button type="button" onclick="changeQty(this,-1)">−</button>
                    <input type="number" name="qty" value="<?= $r['quantity'] ?>" min="1" id="qty_<?= $r['cid'] ?>">
                    <button type="button" onclick="changeQty(this,1)">+</button>
                    <button type="submit" name="update" style="background:#2874f0;color:white;border-radius:4px;padding:4px 10px;font-size:12px;border:none;cursor:pointer;">Update</button>
                </form>
                <a href="cart.php?remove=<?= $r['cid'] ?>" class="remove-btn">REMOVE</a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if(!empty($rows)): ?>
    <div class="cart-right">
        <div class="summary">
            <h3>Price Details</h3>
            <div class="summary-row"><span>Price (<?= $count ?> items)</span><span>₹<?= $total ?></span></div>
            <div class="summary-row"><span>Delivery Charges</span><span class="green"><?= $delivery==0 ? 'FREE' : '₹'.$delivery ?></span></div>
            <div class="summary-row total"><span>Total Amount</span><span>₹<?= $grand ?></span></div>
            <?php if($delivery==0): ?>
            <p style="color:#388e3c;font-size:12px;margin-top:8px;">🎉 You saved ₹40 on delivery!</p>
            <?php endif; ?>
            <a href="checkout.php" class="btn-checkout">PLACE ORDER</a>
            <p class="safe"><i class="fa fa-shield-alt"></i> Safe and Secure Payments</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeQty(btn, delta){
    const form = btn.closest('form');
    const input = form.querySelector('input[name=qty]');
    let val = parseInt(input.value) + delta;
    if(val < 1) val = 1;
    input.value = val;
}
</script>
</body>
</html>
