<?php
session_start();
include 'db.php';

$error = "";

// LOGIN
if(isset($_POST['login'])){
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $result   = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}

// REGISTER
if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $check    = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered.";
    } else {
        mysqli_query($conn, "INSERT INTO users(username,email,password) VALUES('$username','$email','$password')");
        $uid = mysqli_insert_id($conn);
        $uname = $username;
        $_SESSION['user_id']  = $uid;
        $_SESSION['username'] = $uname;
        header("Location: home.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BabyCare - Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
body{
    min-height:100vh;
    background:url('images/front.jpg') no-repeat center center/cover;
    display:flex;justify-content:center;align-items:center;
}
body::before{content:'';position:fixed;inset:0;background:rgba(0,0,0,0.55);}
.box{
    position:relative;z-index:1;
    background:white;border-radius:12px;
    width:420px;overflow:hidden;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
}
.box-header{
    background:#2874f0;padding:28px 30px;color:white;
}
.box-header h2{font-size:26px;margin-bottom:5px;}
.box-header p{font-size:13px;opacity:0.85;}
.tabs{display:flex;border-bottom:2px solid #eee;}
.tab{
    flex:1;padding:14px;text-align:center;cursor:pointer;
    font-weight:bold;font-size:15px;color:#888;border:none;background:none;
    transition:0.2s;
}
.tab.active{color:#2874f0;border-bottom:3px solid #2874f0;margin-bottom:-2px;}
.form-body{padding:25px 30px 30px;}
.form-section{display:none;}
.form-section.active{display:block;}
.form-section input{
    width:100%;padding:13px 15px;margin-bottom:14px;
    border:1px solid #ddd;border-radius:6px;font-size:14px;outline:none;
    transition:border 0.2s;
}
.form-section input:focus{border-color:#2874f0;}
.form-section button[type=submit]{
    width:100%;padding:14px;background:#fb641b;color:white;
    border:none;border-radius:6px;font-size:16px;font-weight:bold;
    cursor:pointer;letter-spacing:0.5px;transition:background 0.3s;
}
.form-section button[type=submit]:hover{background:#e05510;}
.error{color:red;font-size:13px;text-align:center;margin-top:10px;}
.logo-top{text-align:center;padding:20px 0 0;font-size:28px;font-weight:bold;color:#2874f0;}
.logo-top span{color:#fb641b;}
</style>
</head>
<body>
<div class="box">
    <div class="box-header">
        <h2>🍼 BabyCare</h2>
        <p>Login or create an account to continue shopping</p>
    </div>
    <div class="tabs">
        <button class="tab active" onclick="showTab('login',this)">Login</button>
        <button class="tab" onclick="showTab('register',this)">Register</button>
    </div>
    <div class="form-body">
        <div class="form-section active" id="login">
            <form method="POST">
                <input type="email" name="email" placeholder="Email address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">LOGIN</button>
            </form>
        </div>
        <div class="form-section" id="register">
            <form method="POST">
                <input type="text" name="username" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email address" required>
                <input type="password" name="password" placeholder="Create Password" required>
                <button type="submit" name="register">REGISTER</button>
            </form>
        </div>
        <?php if($error): ?>
        <p class="error"><?= $error ?></p>
        <?php endif; ?>
    </div>
</div>
<script>
function showTab(id, el){
    document.querySelectorAll('.form-section').forEach(s=>s.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    el.classList.add('active');
}
</script>
</body>
</html>
