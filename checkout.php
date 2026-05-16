<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$uid = (int)$_SESSION['user_id'];

// Get cart total
$items = mysqli_query($conn,
    "SELECT cart.id as cid, products.*, cart.quantity
     FROM cart JOIN products ON cart.product_id=products.id
     WHERE cart.user_id=$uid");
$rows=[]; $total=0;
while($r=mysqli_fetch_assoc($items)){ $rows[]=$r; $total+=$r['price']*$r['quantity']; }
$delivery = $total > 500 ? 0 : 40;
$grand = $total + $delivery;

if(empty($rows)){ header("Location: cart.php"); exit(); }

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$success = false;

// Step 2: Save address, go to payment
if(isset($_POST['save_address'])){
    $_SESSION['order_address'] = $_POST;
    header("Location: checkout.php?step=2"); exit();
}

// Step 3: Place order
if(isset($_POST['place_order'])){
    $a = $_SESSION['order_address'];
    $name    = mysqli_real_escape_string($conn, $a['name']);
    $phone   = mysqli_real_escape_string($conn, $a['phone']);
    $address = mysqli_real_escape_string($conn, $a['address']);
    $city    = mysqli_real_escape_string($conn, $a['city']);
    $pincode = mysqli_real_escape_string($conn, $a['pincode']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);

    mysqli_query($conn,"INSERT INTO orders(user_id,name,phone,address,city,pincode,payment_method,total)
        VALUES($uid,'$name','$phone','$address','$city','$pincode','$payment',$grand)");
    mysqli_query($conn,"DELETE FROM cart WHERE user_id=$uid");
    unset($_SESSION['order_address']);
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - Checkout</title>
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

/* STEPS */
.steps{background:white;padding:20px 5%;display:flex;align-items:center;gap:0;border-bottom:1px solid #eee;}
.step{display:flex;align-items:center;gap:10px;flex:1;}
.step-num{
    width:32px;height:32px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-weight:bold;font-size:14px;
    background:#e0e0e0;color:#878787;
}
.step.active .step-num{background:#2874f0;color:white;}
.step.done .step-num{background:#388e3c;color:white;}
.step-label{font-size:13px;color:#878787;font-weight:600;}
.step.active .step-label{color:#2874f0;}
.step.done .step-label{color:#388e3c;}
.step-line{flex:1;height:2px;background:#e0e0e0;margin:0 10px;}
.step-line.done{background:#388e3c;}

.container{max-width:1000px;margin:30px auto;padding:0 20px;display:flex;gap:20px;align-items:flex-start;}
.checkout-left{flex:1;}
.checkout-right{width:280px;flex-shrink:0;}

/* FORM CARD */
.card{background:white;border-radius:8px;padding:25px;box-shadow:0 1px 4px rgba(0,0,0,0.1);margin-bottom:20px;}
.card h3{font-size:16px;font-weight:bold;margin-bottom:20px;color:#212121;border-bottom:1px solid #eee;padding-bottom:12px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:15px;}
.form-group{margin-bottom:15px;}
.form-group label{display:block;font-size:13px;color:#878787;margin-bottom:6px;font-weight:600;}
.form-group input,.form-group select,.form-group textarea{
    width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:4px;
    font-size:14px;outline:none;transition:border 0.2s;
}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#2874f0;}

/* PAYMENT OPTIONS */
.pay-option{
    border:2px solid #e0e0e0;border-radius:6px;padding:15px;
    margin-bottom:12px;cursor:pointer;display:flex;align-items:center;gap:15px;
    transition:border 0.2s;
}
.pay-option:hover{border-color:#2874f0;}
.pay-option input[type=radio]{accent-color:#2874f0;width:18px;height:18px;}
.pay-option-info h4{font-size:14px;font-weight:bold;color:#212121;}
.pay-option-info p{font-size:12px;color:#878787;}
.pay-icon{font-size:24px;color:#2874f0;width:35px;text-align:center;}

.btn-next{
    width:100%;padding:14px;background:#fb641b;color:white;
    border:none;border-radius:4px;font-size:16px;font-weight:bold;
    cursor:pointer;transition:background 0.2s;margin-top:10px;
}
.btn-next:hover{background:#e05510;}

/* ORDER SUMMARY */
.summary{background:white;border-radius:8px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.summary h3{font-size:13px;color:#878787;text-transform:uppercase;margin-bottom:15px;border-bottom:1px solid #eee;padding-bottom:10px;}
.sum-item{display:flex;gap:10px;margin-bottom:12px;align-items:center;}
.sum-item img{width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #eee;}
.sum-item-info{flex:1;}
.sum-item-info h4{font-size:13px;color:#212121;}
.sum-item-info p{font-size:12px;color:#878787;}
.summary-row{display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;}
.summary-row.total{font-size:16px;font-weight:bold;border-top:1px solid #eee;padding-top:10px;margin-top:5px;}
.green{color:#388e3c;}

/* SUCCESS */
.success-box{
    background:white;border-radius:8px;padding:60px;text-align:center;
    box-shadow:0 1px 4px rgba(0,0,0,0.1);
}
.success-box i{font-size:70px;color:#388e3c;margin-bottom:20px;}
.success-box h2{font-size:26px;color:#212121;margin-bottom:10px;}
.success-box p{color:#878787;margin-bottom:25px;}
.success-box a{background:#2874f0;color:white;padding:13px 35px;border-radius:4px;text-decoration:none;font-weight:bold;}
</style>
</head>
<body>
<header>
    <a href="home.php" class="logo">🍼 BabyCare <span>Explore Plus</span></a>
    <div class="header-right">
        <a href="home.php"><i class="fa fa-home"></i>Home</a>
        <a href="cart.php"><i class="fa fa-shopping-cart"></i>Cart</a>
    </div>
</header>

<?php if(!$success): ?>
<!-- STEPS BAR -->
<div class="steps">
    <div class="step <?= $step>=1?'active':'' ?> <?= $step>1?'done':'' ?>">
        <div class="step-num"><?= $step>1?'✓':'1' ?></div>
        <div class="step-label">DELIVERY ADDRESS</div>
    </div>
    <div class="step-line <?= $step>1?'done':'' ?>"></div>
    <div class="step <?= $step>=2?'active':'' ?>">
        <div class="step-num">2</div>
        <div class="step-label">PAYMENT</div>
    </div>
    <div class="step-line"></div>
    <div class="step">
        <div class="step-num">3</div>
        <div class="step-label">CONFIRM</div>
    </div>
</div>

<div class="container">
    <div class="checkout-left">

    <?php if($step == 1): ?>
    <!-- STEP 1: ADDRESS -->
    <div class="card">
        <h3><i class="fa fa-map-marker-alt" style="color:#2874f0;margin-right:8px;"></i>Delivery Address</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter full name" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" name="phone" placeholder="10-digit mobile number" maxlength="10" required>
                </div>
            </div>
            <div class="form-group">
                <label>Address (House No, Street, Area)</label>
                <textarea name="address" rows="3" placeholder="Enter your full address" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City / Town</label>
                    <input type="text" name="city" placeholder="City" required>
                </div>
                <div class="form-group">
                    <label>PIN Code</label>
                    <input type="text" name="pincode" placeholder="6-digit PIN code" maxlength="6" required>
                </div>
            </div>
            <div class="form-group">
                <label>State</label>
                <select name="state">
                    <option>Tamil Nadu</option><option>Karnataka</option><option>Maharashtra</option>
                    <option>Delhi</option><option>Kerala</option><option>Andhra Pradesh</option>
                    <option>Telangana</option><option>Gujarat</option><option>Rajasthan</option>
                    <option>West Bengal</option>
                </select>
            </div>
            <button type="submit" name="save_address" class="btn-next">
                DELIVER HERE &nbsp;<i class="fa fa-arrow-right"></i>
            </button>
        </form>
    </div>

    <?php elseif($step == 2): ?>
    <!-- STEP 2: PAYMENT -->
    <div class="card">
        <h3><i class="fa fa-credit-card" style="color:#2874f0;margin-right:8px;"></i>Payment Options</h3>
        <form method="POST">
            <label class="pay-option">
                <input type="radio" name="payment" value="UPI" checked>
                <span class="pay-icon"><i class="fa fa-mobile-alt"></i></span>
                <div class="pay-option-info">
                    <h4>UPI</h4>
                    <p>Pay using Google Pay, PhonePe, Paytm</p>
                </div>
            </label>
            <label class="pay-option">
                <input type="radio" name="payment" value="Credit/Debit Card">
                <span class="pay-icon"><i class="fa fa-credit-card"></i></span>
                <div class="pay-option-info">
                    <h4>Credit / Debit Card</h4>
                    <p>Visa, Mastercard, RuPay accepted</p>
                </div>
            </label>
            <label class="pay-option">
                <input type="radio" name="payment" value="Net Banking">
                <span class="pay-icon"><i class="fa fa-university"></i></span>
                <div class="pay-option-info">
                    <h4>Net Banking</h4>
                    <p>All major banks supported</p>
                </div>
            </label>
            <label class="pay-option">
                <input type="radio" name="payment" value="Cash on Delivery">
                <span class="pay-icon"><i class="fa fa-money-bill-wave"></i></span>
                <div class="pay-option-info">
                    <h4>Cash on Delivery</h4>
                    <p>Pay when your order arrives</p>
                </div>
            </label>
            <button type="submit" name="place_order" class="btn-next">
                <i class="fa fa-lock"></i> &nbsp;PAY ₹<?= $grand ?> SECURELY
            </button>
        </form>
    </div>
    <?php endif; ?>

    </div>

    <!-- ORDER SUMMARY SIDEBAR -->
    <div class="checkout-right">
        <div class="summary">
            <h3>Order Summary</h3>
            <?php foreach($rows as $r): ?>
            <div class="sum-item">
                <img src="<?= $r['image'] ?>" alt="<?= $r['product_name'] ?>">
                <div class="sum-item-info">
                    <h4><?= $r['product_name'] ?></h4>
                    <p>Qty: <?= $r['quantity'] ?> × ₹<?= $r['price'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="summary-row"><span>Subtotal</span><span>₹<?= $total ?></span></div>
            <div class="summary-row"><span>Delivery</span><span class="green"><?= $delivery==0?'FREE':'₹'.$delivery ?></span></div>
            <div class="summary-row total"><span>Total</span><span>₹<?= $grand ?></span></div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- SUCCESS -->
<div class="container" style="justify-content:center;">
    <div class="success-box" style="max-width:600px;width:100%;">
        <i class="fa fa-check-circle"></i>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for shopping with BabyCare! Your order has been confirmed and will be delivered soon.</p>
        <a href="home.php">Continue Shopping</a>
    </div>
</div>
<?php endif; ?>

</body>
</html>
