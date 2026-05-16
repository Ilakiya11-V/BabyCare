<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to BabyCare</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        body { height:100vh; width:100vw; overflow:hidden; }

        .front-page {
            height:100vh; width:100vw;
            background: url('images/front.jpg') no-repeat center center / cover;
            display:flex; flex-direction:column;
            justify-content:center; align-items:center; text-align:center;
            position:relative;
        }
        .front-page::before {
            content:''; position:absolute; inset:0;
            background:rgba(0,0,0,0.45);
        }
        .front-content { position:relative; z-index:1; color:white; }
        .front-content h1 {
            font-size:58px; font-weight:bold; letter-spacing:2px;
            text-shadow:2px 2px 8px rgba(0,0,0,0.6); margin-bottom:12px;
        }
        .front-content p {
            font-size:20px; margin-bottom:40px;
            text-shadow:1px 1px 4px rgba(0,0,0,0.5); color:#f0f0f0;
        }
        .btn-login {
            padding:15px 55px; font-size:18px; font-weight:bold;
            background:#ff4081; color:white; border:none;
            border-radius:30px; cursor:pointer; letter-spacing:1px;
            box-shadow:0 4px 20px rgba(255,64,129,0.5);
            transition:background 0.3s, transform 0.2s;
            text-decoration:none; display:inline-block;
        }
        .btn-login:hover { background:#e0356e; transform:scale(1.05); }

        @media(max-width:600px){
            .front-content h1 { font-size:34px; }
            .front-content p  { font-size:16px; }
            .btn-login { padding:12px 35px; font-size:16px; }
        }
    </style>
</head>
<body>
    <div class="front-page">
        <div class="front-content">
            <h1>🍼 Welcome to BabyCare</h1>
            <p>Everything your little one needs, all in one place.</p>
            <a href="login.php" class="btn-login">Login / Register</a>
        </div>
    </div>
</body>
</html>
