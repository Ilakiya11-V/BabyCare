const express = require('express');
const mysql = require('mysql2');
const session = require('express-session');
const bcrypt = require('bcryptjs');
const path = require('path');

const app = express();
const PORT = 2000;

// Middleware
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(express.static(path.join(__dirname)));
app.use(session({
    secret: 'babycare_secret_2026',
    resave: false,
    saveUninitialized: false,
    cookie: { maxAge: 24 * 60 * 60 * 1000 }
}));

// MySQL Connection
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'root',
    database: 'babycare',
    port: 3306
});

db.connect(err => {
    if (err) { console.error('DB Error:', err.message); return; }
    console.log('✅ MySQL Connected!');
    setupDB();
});

function setupDB() {
    db.query(`CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255)
    )`);
    db.query(`CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_name VARCHAR(100),
        price INT,
        image VARCHAR(255),
        category VARCHAR(100),
        description TEXT
    )`);
    db.query(`CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT,
        quantity INT DEFAULT 1
    )`);
    db.query(`CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        name VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(100),
        pincode VARCHAR(10),
        payment_method VARCHAR(50),
        total INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )`);
    db.query(`SELECT COUNT(*) as cnt FROM products`, (err, rows) => {
        if (!err && rows[0].cnt === 0) {
            const products = [
                ['Baby Diapers',450,'images/diapers.jpg','Essentials','Soft and comfortable diapers for your baby.'],
                ['Feeding Bottles',250,'images/bottles.jpg','Feeding','BPA-free feeding bottles for newborns.'],
                ['Baby Clothes',799,'images/clothes.jpg','Clothing','Soft cotton clothes for babies 0-12 months.'],
                ['Baby Shampoo',199,'images/shampoo.jpg','Bath Care','Gentle tear-free baby shampoo.'],
                ['Baby Soap',149,'images/soap.jpg','Bath Care','Mild moisturizing soap for sensitive skin.'],
                ['Baby Lotion',299,'images/lotion.jpg','Skin Care','Nourishing lotion to keep skin soft.'],
                ['Baby Oil',199,'images/oil.jpg','Skin Care','Pure baby oil for massage and care.'],
                ['Baby Wipes',180,'images/wipes.jpg','Essentials','Gentle wet wipes for daily use.'],
                ['Baby Food',350,'images/food.jpg','Feeding','Nutritious organic baby food.'],
                ['Baby Blanket',599,'images/blanket.jpg','Clothing','Warm and cozy blanket for babies.'],
                ['Baby Towels',399,'images/towels.jpg','Bath Care','Super soft hooded baby towels.'],
                ['Baby Sippers',220,'images/sippers.jpg','Feeding','Spill-proof sippers for toddlers.'],
                ['Baby Beds',2999,'images/beds.jpg','Furniture','Safe and comfortable baby crib.'],
                ['Baby Chairs',1499,'images/chairs.jpg','Furniture','Adjustable high chair for feeding.'],
                ['Baby Organizer',899,'images/organizer.jpg','Furniture','Multi-pocket organizer for baby essentials.']
            ];
            products.forEach(p => {
                db.query('INSERT INTO products(product_name,price,image,category,description) VALUES(?,?,?,?,?)', p);
            });
            console.log('✅ Products seeded!');
        }
    });
}

// Auth middleware
function auth(req, res, next) {
    if (!req.session.user) return res.redirect('/login');
    next();
}

// HTML helpers
const HEAD = (title) => `<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>${title} - BabyCare</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
body{background:#f1f3f6;}
header{background:#2874f0;padding:12px 5%;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:999;box-shadow:0 2px 8px rgba(0,0,0,0.2);}
.logo{color:white;font-size:22px;font-weight:bold;text-decoration:none;display:flex;flex-direction:column;}
.logo small{color:#ffe500;font-style:italic;font-size:11px;}
.search-bar{flex:1;margin:0 20px;display:flex;background:white;border-radius:4px;overflow:hidden;}
.search-bar input{flex:1;padding:9px 14px;border:none;outline:none;font-size:14px;}
.search-bar button{background:#fb641b;border:none;padding:9px 16px;cursor:pointer;color:white;}
.hdr-links{display:flex;gap:20px;}
.hdr-links a{color:white;text-decoration:none;font-size:12px;font-weight:600;display:flex;flex-direction:column;align-items:center;gap:2px;}
.hdr-links a i{font-size:17px;}
nav{background:#1a5dc8;padding:8px 5%;display:flex;gap:25px;overflow-x:auto;}
nav a{color:white;text-decoration:none;font-size:13px;white-space:nowrap;font-weight:500;opacity:.9;}
nav a:hover{opacity:1;text-decoration:underline;}
footer{background:#172337;color:white;padding:30px 5%;margin-top:40px;}
.footer-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;margin-bottom:20px;}
.footer-col h4{font-size:12px;color:#878787;text-transform:uppercase;margin-bottom:12px;}
.footer-col a{display:block;color:#ccc;text-decoration:none;font-size:13px;margin-bottom:6px;}
.footer-bottom{border-top:1px solid #333;padding-top:15px;text-align:center;color:#878787;font-size:12px;}
</style></head><body>`;

const HEADER = (user) => `
<header>
  <a href="/home" class="logo">🍼 BabyCare<small>Explore Plus</small></a>
  <div class="search-bar">
    <input type="text" placeholder="Search baby products..." id="searchInput">
    <button onclick="doSearch()"><i class="fa fa-search"></i></button>
  </div>
  <div class="hdr-links">
    ${user ? `<a href="/home"><i class="fa fa-user"></i>${user.username.split(' ')[0]}</a>` : ''}
    <a href="/about"><i class="fa fa-info-circle"></i>About</a>
    <a href="/cart"><i class="fa fa-shopping-cart"></i>Cart</a>
    ${user ? `<a href="/logout"><i class="fa fa-sign-out-alt"></i>Logout</a>` : `<a href="/login"><i class="fa fa-user"></i>Login</a>`}
  </div>
</header>
<nav>
  <a href="/products">All Products</a>
  <a href="/products?cat=Essentials">Essentials</a>
  <a href="/products?cat=Feeding">Feeding</a>
  <a href="/products?cat=Clothing">Clothing</a>
  <a href="/products?cat=Bath Care">Bath Care</a>
  <a href="/products?cat=Skin Care">Skin Care</a>
  <a href="/products?cat=Furniture">Furniture</a>
  <a href="/about">About Us</a>
</nav>
<script>function doSearch(){const v=document.getElementById('searchInput').value.trim();if(v)window.location='/products?search='+encodeURIComponent(v);}</script>`;

const FOOTER = () => `
<footer>
  <div class="footer-grid">
    <div class="footer-col"><h4>About</h4><a href="/about">About BabyCare</a><a href="#">Careers</a></div>
    <div class="footer-col"><h4>Help</h4><a href="#">Shipping</a><a href="#">Returns</a><a href="#">FAQ</a></div>
    <div class="footer-col"><h4>Follow Us</h4>
      <div style="display:flex;gap:15px;font-size:20px;">
        <a href="#" style="color:white;"><i class="fab fa-facebook"></i></a>
        <a href="#" style="color:white;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="color:white;"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">© 2026 BabyCare Store. All rights reserved.</div>
</footer></body></html>`;

// ─── ROUTES ───────────────────────────────────────────────

// Root → login
app.get('/', (req, res) => res.redirect(req.session.user ? '/home' : '/login'));

// ── LOGIN ──
app.get('/login', (req, res) => {
    const err = req.query.err || '';
    res.send(`${HEAD('Login')}
<style>
body{background:url('images/front.jpg') no-repeat center center/cover;display:flex;justify-content:center;align-items:center;min-height:100vh;}
body::before{content:'';position:fixed;inset:0;background:rgba(0,0,0,0.55);}
.box{position:relative;z-index:1;background:white;border-radius:12px;width:420px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.4);}
.box-header{background:#2874f0;padding:25px 30px;color:white;}
.box-header h2{font-size:24px;margin-bottom:4px;}
.box-header p{font-size:13px;opacity:.85;}
.tabs{display:flex;border-bottom:2px solid #eee;}
.tab{flex:1;padding:13px;text-align:center;cursor:pointer;font-weight:bold;font-size:14px;color:#888;border:none;background:none;}
.tab.active{color:#2874f0;border-bottom:3px solid #2874f0;margin-bottom:-2px;}
.form-body{padding:22px 28px 28px;}
.form-section{display:none;} .form-section.active{display:block;}
.form-section input{width:100%;padding:12px 14px;margin-bottom:13px;border:1px solid #ddd;border-radius:5px;font-size:14px;outline:none;}
.form-section input:focus{border-color:#2874f0;}
.form-section button{width:100%;padding:13px;background:#fb641b;color:white;border:none;border-radius:5px;font-size:15px;font-weight:bold;cursor:pointer;}
.form-section button:hover{background:#e05510;}
.err{color:red;font-size:13px;text-align:center;margin-top:8px;}
</style>
<div class="box">
  <div class="box-header"><h2>🍼 BabyCare</h2><p>Login or register to start shopping</p></div>
  <div class="tabs">
    <button class="tab active" onclick="showTab('login',this)">Login</button>
    <button class="tab" onclick="showTab('register',this)">Register</button>
  </div>
  <div class="form-body">
    <div class="form-section active" id="login">
      <form method="POST" action="/login">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">LOGIN</button>
      </form>
    </div>
    <div class="form-section" id="register">
      <form method="POST" action="/register">
        <input type="text" name="username" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit">REGISTER</button>
      </form>
    </div>
    ${err ? `<p class="err">${err}</p>` : ''}
  </div>
</div>
<script>
function showTab(id,el){
  document.querySelectorAll('.form-section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  el.classList.add('active');
}
</script></body></html>`);
});

app.post('/login', (req, res) => {
    const { email, password } = req.body;
    db.query('SELECT * FROM users WHERE email=?', [email], async (err, rows) => {
        if (err || rows.length === 0) return res.redirect('/login?err=Invalid+email+or+password');
        const match = await bcrypt.compare(password, rows[0].password);
        if (!match) return res.redirect('/login?err=Invalid+email+or+password');
        req.session.user = { id: rows[0].id, username: rows[0].username };
        res.redirect('/home');
    });
});

app.post('/register', async (req, res) => {
    const { username, email, password } = req.body;
    const hash = await bcrypt.hash(password, 10);
    db.query('INSERT INTO users(username,email,password) VALUES(?,?,?)', [username, email, hash], (err) => {
        if (err) return res.redirect('/login?err=Email+already+registered');
        db.query('SELECT * FROM users WHERE email=?', [email], (e, rows) => {
            req.session.user = { id: rows[0].id, username: rows[0].username };
            res.redirect('/home');
        });
    });
});

app.get('/logout', (req, res) => { req.session.destroy(); res.redirect('/login'); });

// ── HOME ──
app.get('/home', auth, (req, res) => {
    db.query('SELECT * FROM products LIMIT 8', (err, featured) => {
        let cards = featured.map(p => {
            const off = Math.round(200/(p.price+200)*100);
            return `<a href="/products" class="prod-card">
              <img src="${p.image}" alt="${p.product_name}">
              <div class="prod-info">
                <h3>${p.product_name}</h3>
                <div class="price">₹${p.price} <span>₹${p.price+200}</span></div>
                <div class="off">${off}% off</div>
              </div></a>`;
        }).join('');

        res.send(`${HEAD('Home')}
<style>
.hero{height:100vh;background:url('images/front.jpg') no-repeat center center/cover;display:flex;align-items:center;justify-content:center;text-align:center;position:relative;}
.hero::before{content:'';position:absolute;inset:0;backdrop-filter:blur(4px);background:rgba(0,0,0,0.42);}
.hero-content{position:relative;z-index:1;color:white;padding:20px;}
.hero-content h1{font-size:58px;font-weight:800;letter-spacing:2px;text-shadow:2px 4px 12px rgba(0,0,0,0.5);margin-bottom:14px;line-height:1.1;}
.hero-content h1 span{color:#ffe500;}
.hero-content p{font-size:19px;margin-bottom:38px;color:#f0f0f0;text-shadow:1px 1px 6px rgba(0,0,0,0.4);}
.btn-shop{padding:15px 52px;font-size:17px;font-weight:bold;background:#fb641b;color:white;border:none;border-radius:4px;cursor:pointer;text-decoration:none;display:inline-block;box-shadow:0 4px 20px rgba(251,100,27,0.5);transition:background .3s,transform .2s;}
.btn-shop:hover{background:#e05510;transform:scale(1.05);}
.categories{padding:35px 5%;background:#f1f3f6;}
.categories h2{font-size:20px;margin-bottom:20px;color:#212121;}
.cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:14px;}
.cat-card{background:white;border-radius:8px;padding:18px 10px;text-align:center;cursor:pointer;box-shadow:0 1px 4px rgba(0,0,0,0.1);transition:transform .2s,box-shadow .2s;text-decoration:none;color:#212121;}
.cat-card:hover{transform:translateY(-5px);box-shadow:0 6px 16px rgba(0,0,0,0.15);}
.cat-card i{font-size:30px;color:#2874f0;margin-bottom:8px;display:block;}
.cat-card span{font-size:12px;font-weight:600;}
.featured{padding:35px 5%;background:white;}
.featured h2{font-size:20px;margin-bottom:20px;color:#212121;}
.prod-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:18px;}
.prod-card{background:white;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;transition:box-shadow .3s,transform .3s;text-decoration:none;color:#212121;display:block;}
.prod-card:hover{box-shadow:0 8px 24px rgba(0,0,0,0.15);transform:translateY(-5px);}
.prod-card img{width:100%;height:190px;object-fit:cover;}
.prod-info{padding:12px;}
.prod-info h3{font-size:13px;margin-bottom:5px;}
.prod-info .price{font-size:17px;font-weight:bold;}
.prod-info .price span{font-size:12px;color:#878787;text-decoration:line-through;margin-left:5px;}
.prod-info .off{color:#388e3c;font-size:12px;font-weight:600;}
.banner{margin:0 5% 35px;border-radius:10px;background:linear-gradient(135deg,#2874f0,#1a5dc8);padding:35px;color:white;display:flex;align-items:center;justify-content:space-between;}
.banner h2{font-size:26px;margin-bottom:8px;}
.banner p{opacity:.85;margin-bottom:18px;}
.banner a{background:white;color:#2874f0;padding:11px 28px;border-radius:4px;font-weight:bold;text-decoration:none;}
</style>
${HEADER(req.session.user)}
<section class="hero">
  <div class="hero-content">
    <h1>Best <span>Baby Care</span><br>Products Online</h1>
    <p>Shop diapers, clothes, feeding essentials and more.</p>
    <a href="/products" class="btn-shop">Shop Now &nbsp;<i class="fa fa-arrow-right"></i></a>
  </div>
</section>
<section class="categories">
  <h2>Shop by Category</h2>
  <div class="cat-grid">
    <a href="/products?cat=Essentials" class="cat-card"><i class="fa fa-box"></i><span>Essentials</span></a>
    <a href="/products?cat=Feeding" class="cat-card"><i class="fa fa-baby-carriage"></i><span>Feeding</span></a>
    <a href="/products?cat=Clothing" class="cat-card"><i class="fa fa-tshirt"></i><span>Clothing</span></a>
    <a href="/products?cat=Bath Care" class="cat-card"><i class="fa fa-bath"></i><span>Bath Care</span></a>
    <a href="/products?cat=Skin Care" class="cat-card"><i class="fa fa-hand-sparkles"></i><span>Skin Care</span></a>
    <a href="/products?cat=Furniture" class="cat-card"><i class="fa fa-chair"></i><span>Furniture</span></a>
  </div>
</section>
<section class="featured">
  <h2>Featured Products</h2>
  <div class="prod-grid">${cards}</div>
</section>
<div class="banner">
  <div>
    <h2>New Arrivals Every Week!</h2>
    <p>Discover the latest baby care products curated just for your little one.</p>
    <a href="/products">Explore Now</a>
  </div>
  <i class="fa fa-baby" style="font-size:70px;opacity:.25;"></i>
</div>
${FOOTER()}`);
    });
});

// ── PRODUCTS ──
app.get('/products', auth, (req, res) => {
    const cat = req.query.cat || '';
    const search = req.query.search || '';
    let sql = 'SELECT * FROM products WHERE 1=1';
    const params = [];
    if (cat) { sql += ' AND category=?'; params.push(cat); }
    if (search) { sql += ' AND product_name LIKE ?'; params.push(`%${search}%`); }

    db.query(sql, params, (err, prods) => {
        const cards = prods.map(p => {
            const off = Math.round(200/(p.price+200)*100);
            return `<div class="prod-card">
              <span class="badge">${off}% OFF</span>
              <img src="${p.image}" alt="${p.product_name}">
              <div class="prod-info">
                <h3>${p.product_name}</h3>
                <p class="desc">${p.description}</p>
                <div class="price-row">
                  <span class="price">₹${p.price}</span>
                  <span class="old">₹${p.price+200}</span>
                  <span class="off">${off}% off</span>
                </div>
                <button class="btn-cart" onclick="addToCart(${p.id},this)">
                  <i class="fa fa-shopping-cart"></i> Add to Cart
                </button>
              </div></div>`;
        }).join('');

        const cats = ['Essentials','Feeding','Clothing','Bath Care','Skin Care','Furniture'];
        const sidebar = cats.map(c =>
            `<a href="/products?cat=${encodeURIComponent(c)}" class="${cat===c?'active':''}">${c}</a>`
        ).join('');

        res.send(`${HEAD('Products')}
<style>
.page-wrap{display:flex;padding:20px 5%;gap:20px;max-width:1400px;margin:0 auto;}
.sidebar{width:210px;flex-shrink:0;}
.filter-box{background:white;border-radius:8px;padding:18px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.filter-box h3{font-size:14px;margin-bottom:14px;border-bottom:1px solid #eee;padding-bottom:8px;}
.filter-box a{display:block;padding:8px 10px;border-radius:4px;text-decoration:none;color:#212121;font-size:13px;margin-bottom:3px;transition:background .2s;}
.filter-box a:hover,.filter-box a.active{background:#e8f0fe;color:#2874f0;font-weight:600;}
.products-area{flex:1;}
.page-title{font-size:17px;font-weight:600;margin-bottom:14px;color:#212121;}
.prod-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;}
.prod-card{background:white;border-radius:8px;overflow:hidden;border:1px solid #e0e0e0;transition:box-shadow .3s,transform .3s;position:relative;}
.prod-card:hover{box-shadow:0 8px 24px rgba(0,0,0,0.15);transform:translateY(-6px);}
.badge{position:absolute;top:10px;left:10px;background:#388e3c;color:white;font-size:11px;padding:3px 7px;border-radius:3px;font-weight:bold;}
.prod-card img{width:100%;height:195px;object-fit:cover;display:block;}
.prod-info{padding:13px;}
.prod-info h3{font-size:13px;color:#212121;margin-bottom:5px;line-height:1.3;}
.desc{font-size:11px;color:#878787;margin-bottom:9px;}
.price-row{display:flex;align-items:center;gap:7px;margin-bottom:11px;flex-wrap:wrap;}
.price{font-size:17px;font-weight:bold;color:#212121;}
.old{font-size:12px;color:#878787;text-decoration:line-through;}
.off{color:#388e3c;font-size:12px;font-weight:600;}
.btn-cart{width:100%;padding:10px;background:#ff9f00;color:white;border:none;border-radius:4px;font-size:13px;font-weight:bold;cursor:pointer;transition:background .2s;}
.btn-cart:hover{background:#e68900;}
.btn-cart.added{background:#388e3c;}
.toast{position:fixed;bottom:28px;right:28px;background:#323232;color:white;padding:13px 22px;border-radius:6px;font-size:14px;z-index:9999;opacity:0;transform:translateY(20px);transition:all .3s;pointer-events:none;}
.toast.show{opacity:1;transform:translateY(0);}
</style>
${HEADER(req.session.user)}
<div class="page-wrap">
  <div class="sidebar">
    <div class="filter-box">
      <h3>Categories</h3>
      <a href="/products" class="${!cat?'active':''}">All Products</a>
      ${sidebar}
    </div>
  </div>
  <div class="products-area">
    <div class="page-title">${search ? `Results for "${search}"` : (cat || 'All Baby Products')} (${prods.length} items)</div>
    <div class="prod-grid">${cards.length ? cards : '<p style="color:#878787;padding:20px;">No products found.</p>'}</div>
  </div>
</div>
<div class="toast" id="toast">✅ Added to cart!</div>
<script>
function addToCart(id, btn) {
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Adding...';
  fetch('/add-to-cart', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({product_id: id})
  }).then(r=>r.json()).then(d=>{
    btn.innerHTML = '<i class="fa fa-check"></i> Added!';
    btn.classList.add('added');
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(()=>{ t.classList.remove('show'); btn.innerHTML='<i class="fa fa-shopping-cart"></i> Add to Cart'; btn.classList.remove('added'); btn.disabled=false; }, 2000);
  });
}
</script>
${FOOTER()}`);
    });
});

app.post('/add-to-cart', auth, (req, res) => {
    const uid = req.session.user.id;
    const pid = req.body.product_id;
    db.query('SELECT * FROM cart WHERE user_id=? AND product_id=?', [uid, pid], (err, rows) => {
        if (rows.length > 0) {
            db.query('UPDATE cart SET quantity=quantity+1 WHERE user_id=? AND product_id=?', [uid, pid]);
        } else {
            db.query('INSERT INTO cart(user_id,product_id,quantity) VALUES(?,?,1)', [uid, pid]);
        }
        res.json({ success: true });
    });
});

// ── CART ──
app.get('/cart', auth, (req, res) => {
    const uid = req.session.user.id;
    db.query(`SELECT cart.id as cid, products.*, cart.quantity FROM cart
              JOIN products ON cart.product_id=products.id WHERE cart.user_id=?`, [uid], (err, rows) => {
        let total = 0;
        rows.forEach(r => total += r.price * r.quantity);
        const delivery = total > 500 ? 0 : 40;
        const grand = total + delivery;

        const items = rows.map(r => `
          <div class="cart-item">
            <img src="${r.image}" alt="${r.product_name}">
            <div class="item-details">
              <h3>${r.product_name}</h3>
              <div class="price">₹${r.price * r.quantity}</div>
              <div class="qty-row">
                <button onclick="changeQty(${r.cid},${r.quantity-1})">−</button>
                <span>${r.quantity}</span>
                <button onclick="changeQty(${r.cid},${r.quantity+1})">+</button>
                <a href="/remove-cart/${r.cid}" class="remove-btn">REMOVE</a>
              </div>
            </div>
          </div>`).join('');

        const empty = `<div class="empty-cart">
          <i class="fa fa-shopping-cart"></i>
          <h3>Your cart is empty!</h3>
          <a href="/products">Shop Now</a></div>`;

        res.send(`${HEAD('Cart')}
<style>
.container{max-width:1050px;margin:28px auto;padding:0 20px;display:flex;gap:20px;align-items:flex-start;}
.cart-left{flex:1;}
.cart-title{background:white;padding:16px 20px;border-radius:8px 8px 0 0;border-bottom:1px solid #eee;}
.cart-title h2{font-size:17px;} .cart-title span{color:#388e3c;font-size:13px;margin-left:8px;}
.cart-item{background:white;padding:18px;border-bottom:1px solid #f0f0f0;display:flex;gap:18px;}
.cart-item img{width:95px;height:95px;object-fit:cover;border-radius:4px;border:1px solid #eee;}
.item-details{flex:1;}
.item-details h3{font-size:14px;margin-bottom:5px;}
.item-details .price{font-size:19px;font-weight:bold;margin-bottom:9px;}
.qty-row{display:flex;align-items:center;gap:10px;}
.qty-row button{width:28px;height:28px;border:1px solid #ccc;background:white;border-radius:50%;cursor:pointer;font-size:15px;font-weight:bold;}
.qty-row span{font-size:15px;font-weight:bold;min-width:20px;text-align:center;}
.remove-btn{color:#2874f0;font-size:12px;cursor:pointer;text-decoration:none;font-weight:600;margin-left:10px;}
.empty-cart{background:white;padding:55px;text-align:center;border-radius:8px;}
.empty-cart i{font-size:55px;color:#ccc;margin-bottom:18px;display:block;}
.empty-cart h3{color:#878787;margin-bottom:14px;}
.empty-cart a{background:#2874f0;color:white;padding:11px 28px;border-radius:4px;text-decoration:none;font-weight:bold;}
.cart-right{width:280px;flex-shrink:0;}
.summary{background:white;border-radius:8px;padding:18px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.summary h3{font-size:12px;color:#878787;text-transform:uppercase;margin-bottom:14px;border-bottom:1px solid #eee;padding-bottom:9px;}
.sum-row{display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;}
.sum-row.total{font-size:15px;font-weight:bold;border-top:1px solid #eee;padding-top:10px;margin-top:4px;}
.green{color:#388e3c;}
.btn-checkout{display:block;width:100%;padding:13px;background:#fb641b;color:white;border:none;border-radius:4px;font-size:15px;font-weight:bold;cursor:pointer;text-align:center;text-decoration:none;margin-top:18px;transition:background .2s;}
.btn-checkout:hover{background:#e05510;}
.safe{text-align:center;font-size:11px;color:#878787;margin-top:9px;}
</style>
${HEADER(req.session.user)}
<div class="container">
  <div class="cart-left">
    <div class="cart-title"><h2>My Cart <span>${rows.length} item(s)</span></h2></div>
    ${rows.length ? items : empty}
  </div>
  ${rows.length ? `
  <div class="cart-right">
    <div class="summary">
      <h3>Price Details</h3>
      <div class="sum-row"><span>Price (${rows.length} items)</span><span>₹${total}</span></div>
      <div class="sum-row"><span>Delivery</span><span class="green">${delivery===0?'FREE':'₹'+delivery}</span></div>
      <div class="sum-row total"><span>Total Amount</span><span>₹${grand}</span></div>
      ${delivery===0?'<p style="color:#388e3c;font-size:12px;margin-top:6px;">🎉 You saved ₹40 on delivery!</p>':''}
      <a href="/checkout" class="btn-checkout">PLACE ORDER</a>
      <p class="safe"><i class="fa fa-shield-alt"></i> Safe and Secure Payments</p>
    </div>
  </div>` : ''}
</div>
<script>
function changeQty(cid, qty) {
  if(qty < 1) { if(confirm('Remove this item?')) window.location='/remove-cart/'+cid; return; }
  fetch('/update-cart', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({cid,qty})})
  .then(()=>location.reload());
}
</script>
${FOOTER()}`);
    });
});

app.post('/update-cart', auth, (req, res) => {
    const { cid, qty } = req.body;
    db.query('UPDATE cart SET quantity=? WHERE id=? AND user_id=?', [qty, cid, req.session.user.id], () => res.json({ok:true}));
});

app.get('/remove-cart/:id', auth, (req, res) => {
    db.query('DELETE FROM cart WHERE id=? AND user_id=?', [req.params.id, req.session.user.id], () => res.redirect('/cart'));
});

// ── CHECKOUT ──
app.get('/checkout', auth, (req, res) => {
    const uid = req.session.user.id;
    db.query(`SELECT cart.id as cid,products.*,cart.quantity FROM cart
              JOIN products ON cart.product_id=products.id WHERE cart.user_id=?`, [uid], (err, rows) => {
        if (!rows.length) return res.redirect('/cart');
        let total = 0; rows.forEach(r => total += r.price * r.quantity);
        const delivery = total > 500 ? 0 : 40;
        const grand = total + delivery;
        const step = req.query.step || '1';

        const summaryItems = rows.map(r => `
          <div class="sum-item">
            <img src="${r.image}">
            <div><h4>${r.product_name}</h4><p>Qty: ${r.quantity} × ₹${r.price}</p></div>
          </div>`).join('');

        const summaryBox = `
          <div class="cart-right">
            <div class="summary">
              <h3>Order Summary</h3>
              ${summaryItems}
              <div class="sum-row"><span>Subtotal</span><span>₹${total}</span></div>
              <div class="sum-row"><span>Delivery</span><span class="green">${delivery===0?'FREE':'₹'+delivery}</span></div>
              <div class="sum-row total"><span>Total</span><span>₹${grand}</span></div>
            </div>
          </div>`;

        const addr = req.session.orderAddress || {};
        const step1 = `
          <div class="card">
            <h3><i class="fa fa-map-marker-alt" style="color:#2874f0;margin-right:8px;"></i>Delivery Address</h3>
            <form method="POST" action="/save-address">
              <div class="form-row">
                <div class="fg"><label>Full Name</label><input name="name" value="${addr.name||''}" placeholder="Full name" required></div>
                <div class="fg"><label>Mobile Number</label><input name="phone" value="${addr.phone||''}" placeholder="10-digit mobile" maxlength="10" required></div>
              </div>
              <div class="fg"><label>Address</label><textarea name="address" rows="3" placeholder="House No, Street, Area" required>${addr.address||''}</textarea></div>
              <div class="form-row">
                <div class="fg"><label>City</label><input name="city" value="${addr.city||''}" placeholder="City" required></div>
                <div class="fg"><label>PIN Code</label><input name="pincode" value="${addr.pincode||''}" placeholder="6-digit PIN" maxlength="6" required></div>
              </div>
              <div class="fg"><label>State</label>
                <select name="state">
                  ${['Tamil Nadu','Karnataka','Maharashtra','Delhi','Kerala','Andhra Pradesh','Telangana','Gujarat','Rajasthan','West Bengal'].map(s=>`<option ${addr.state===s?'selected':''}>${s}</option>`).join('')}
                </select>
              </div>
              <button type="submit" class="btn-next">DELIVER HERE &nbsp;<i class="fa fa-arrow-right"></i></button>
            </form>
          </div>`;

        const step2 = `
          <div class="card">
            <h3><i class="fa fa-credit-card" style="color:#2874f0;margin-right:8px;"></i>Payment Options</h3>
            <form method="POST" action="/place-order">
              ${[['UPI','fa-mobile-alt','Pay via Google Pay, PhonePe, Paytm'],
                 ['Credit/Debit Card','fa-credit-card','Visa, Mastercard, RuPay'],
                 ['Net Banking','fa-university','All major banks supported'],
                 ['Cash on Delivery','fa-money-bill-wave','Pay when order arrives']].map((p,i)=>`
              <label class="pay-option">
                <input type="radio" name="payment" value="${p[0]}" ${i===0?'checked':''}>
                <span class="pay-icon"><i class="fa ${p[1]}"></i></span>
                <div><h4>${p[0]}</h4><p>${p[2]}</p></div>
              </label>`).join('')}
              <button type="submit" class="btn-next"><i class="fa fa-lock"></i> &nbsp;PAY ₹${grand} SECURELY</button>
            </form>
          </div>`;

        res.send(`${HEAD('Checkout')}
<style>
.steps{background:white;padding:18px 5%;display:flex;align-items:center;border-bottom:1px solid #eee;}
.step{display:flex;align-items:center;gap:9px;flex:1;}
.step-num{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:13px;background:#e0e0e0;color:#878787;}
.step.active .step-num{background:#2874f0;color:white;}
.step.done .step-num{background:#388e3c;color:white;}
.step-label{font-size:12px;color:#878787;font-weight:600;}
.step.active .step-label{color:#2874f0;}
.step-line{flex:1;height:2px;background:#e0e0e0;margin:0 8px;}
.step-line.done{background:#388e3c;}
.container{max-width:1000px;margin:25px auto;padding:0 20px;display:flex;gap:20px;align-items:flex-start;}
.checkout-left{flex:1;}
.cart-right{width:270px;flex-shrink:0;}
.card{background:white;border-radius:8px;padding:22px;box-shadow:0 1px 4px rgba(0,0,0,0.1);margin-bottom:18px;}
.card h3{font-size:15px;font-weight:bold;margin-bottom:18px;border-bottom:1px solid #eee;padding-bottom:10px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-bottom:13px;}
.fg{margin-bottom:13px;}
.fg label{display:block;font-size:12px;color:#878787;margin-bottom:5px;font-weight:600;}
.fg input,.fg select,.fg textarea{width:100%;padding:11px 13px;border:1px solid #ddd;border-radius:4px;font-size:13px;outline:none;}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:#2874f0;}
.pay-option{border:2px solid #e0e0e0;border-radius:6px;padding:13px;margin-bottom:10px;cursor:pointer;display:flex;align-items:center;gap:13px;transition:border .2s;}
.pay-option:hover{border-color:#2874f0;}
.pay-option input{accent-color:#2874f0;width:17px;height:17px;}
.pay-icon{font-size:22px;color:#2874f0;width:32px;text-align:center;}
.pay-option h4{font-size:13px;font-weight:bold;} .pay-option p{font-size:11px;color:#878787;}
.btn-next{width:100%;padding:13px;background:#fb641b;color:white;border:none;border-radius:4px;font-size:15px;font-weight:bold;cursor:pointer;margin-top:8px;}
.btn-next:hover{background:#e05510;}
.summary{background:white;border-radius:8px;padding:18px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.summary h3{font-size:12px;color:#878787;text-transform:uppercase;margin-bottom:13px;border-bottom:1px solid #eee;padding-bottom:8px;}
.sum-item{display:flex;gap:9px;margin-bottom:11px;align-items:center;}
.sum-item img{width:46px;height:46px;object-fit:cover;border-radius:4px;border:1px solid #eee;}
.sum-item h4{font-size:12px;} .sum-item p{font-size:11px;color:#878787;}
.sum-row{display:flex;justify-content:space-between;margin-bottom:9px;font-size:13px;}
.sum-row.total{font-size:15px;font-weight:bold;border-top:1px solid #eee;padding-top:9px;margin-top:4px;}
.green{color:#388e3c;}
</style>
${HEADER(req.session.user)}
<div class="steps">
  <div class="step ${step>='1'?'active':''} ${step>'1'?'done':''}">
    <div class="step-num">${step>'1'?'✓':'1'}</div>
    <div class="step-label">DELIVERY ADDRESS</div>
  </div>
  <div class="step-line ${step>'1'?'done':''}"></div>
  <div class="step ${step>='2'?'active':''}">
    <div class="step-num">2</div><div class="step-label">PAYMENT</div>
  </div>
  <div class="step-line"></div>
  <div class="step"><div class="step-num">3</div><div class="step-label">CONFIRM</div></div>
</div>
<div class="container">
  <div class="checkout-left">${step==='2' ? step2 : step1}</div>
  ${summaryBox}
</div>
${FOOTER()}`);
    });
});

app.post('/save-address', auth, (req, res) => {
    req.session.orderAddress = req.body;
    res.redirect('/checkout?step=2');
});

app.post('/place-order', auth, (req, res) => {
    const uid = req.session.user.id;
    const a = req.session.orderAddress || {};
    const payment = req.body.payment;
    db.query(`SELECT cart.id as cid,products.*,cart.quantity FROM cart
              JOIN products ON cart.product_id=products.id WHERE cart.user_id=?`, [uid], (err, rows) => {
        let total = 0; rows.forEach(r => total += r.price * r.quantity);
        const grand = total + (total > 500 ? 0 : 40);
        db.query('INSERT INTO orders(user_id,name,phone,address,city,pincode,payment_method,total) VALUES(?,?,?,?,?,?,?,?)',
            [uid, a.name, a.phone, a.address, a.city, a.pincode, payment, grand], () => {
            db.query('DELETE FROM cart WHERE user_id=?', [uid], () => {
                delete req.session.orderAddress;
                res.redirect('/order-success');
            });
        });
    });
});

app.get('/order-success', auth, (req, res) => {
    res.send(`${HEAD('Order Placed')}
<style>
.success-wrap{max-width:600px;margin:60px auto;padding:0 20px;}
.success-box{background:white;border-radius:10px;padding:55px;text-align:center;box-shadow:0 1px 6px rgba(0,0,0,0.1);}
.success-box i{font-size:65px;color:#388e3c;margin-bottom:18px;display:block;}
.success-box h2{font-size:24px;margin-bottom:10px;}
.success-box p{color:#878787;margin-bottom:22px;}
.success-box a{background:#2874f0;color:white;padding:12px 32px;border-radius:4px;text-decoration:none;font-weight:bold;}
</style>
${HEADER(req.session.user)}
<div class="success-wrap">
  <div class="success-box">
    <i class="fa fa-check-circle"></i>
    <h2>Order Placed Successfully!</h2>
    <p>Thank you for shopping with BabyCare!<br>Your order has been confirmed and will be delivered soon.</p>
    <a href="/home">Continue Shopping</a>
  </div>
</div>
${FOOTER()}`);
});

// ── ABOUT ──
app.get('/about', (req, res) => {
    res.send(`${HEAD('About Us')}
<style>
.about-hero{background:url('images/front.jpg') no-repeat center center/cover;height:300px;display:flex;align-items:center;justify-content:center;text-align:center;position:relative;}
.about-hero::before{content:'';position:absolute;inset:0;background:rgba(0,0,0,0.55);}
.about-hero-content{position:relative;z-index:1;color:white;}
.about-hero-content h1{font-size:42px;font-weight:800;margin-bottom:8px;}
.about-hero-content p{font-size:17px;opacity:.9;}
.about-section{max-width:980px;margin:35px auto;padding:0 20px;}
.about-card{background:white;border-radius:10px;padding:30px;box-shadow:0 1px 6px rgba(0,0,0,0.1);margin-bottom:22px;}
.about-card h2{font-size:20px;color:#2874f0;margin-bottom:13px;}
.about-card p{color:#555;line-height:1.8;font-size:14px;}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:22px;}
.stat-box{background:white;border-radius:10px;padding:22px;text-align:center;box-shadow:0 1px 6px rgba(0,0,0,0.1);}
.stat-box i{font-size:32px;color:#2874f0;margin-bottom:10px;display:block;}
.stat-box h3{font-size:26px;font-weight:bold;}
.stat-box p{font-size:12px;color:#878787;margin-top:4px;}
.cat-list{display:grid;grid-template-columns:repeat(3,1fr);gap:13px;}
.cat-item{background:#f8f9fa;border-radius:8px;padding:16px;display:flex;align-items:center;gap:13px;}
.cat-item i{font-size:26px;color:#2874f0;width:36px;text-align:center;}
.cat-item h4{font-size:13px;font-weight:bold;} .cat-item p{font-size:11px;color:#878787;margin-top:2px;}
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
.team-card{background:white;border-radius:10px;padding:22px;text-align:center;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
.team-card i{font-size:44px;color:#2874f0;margin-bottom:10px;display:block;}
.team-card h4{font-size:14px;font-weight:bold;} .team-card p{font-size:12px;color:#878787;margin-top:4px;}
@media(max-width:600px){.stats{grid-template-columns:1fr 1fr;}.cat-list{grid-template-columns:1fr;}.team-grid{grid-template-columns:1fr;}}
</style>
${HEADER(req.session.user)}
<div class="about-hero">
  <div class="about-hero-content">
    <h1>🍼 About BabyCare</h1>
    <p>Caring for your little one, every step of the way.</p>
  </div>
</div>
<div class="about-section">
  <div class="stats">
    <div class="stat-box"><i class="fa fa-users"></i><h3>50K+</h3><p>Happy Customers</p></div>
    <div class="stat-box"><i class="fa fa-box-open"></i><h3>200+</h3><p>Products</p></div>
    <div class="stat-box"><i class="fa fa-star"></i><h3>4.8★</h3><p>Average Rating</p></div>
    <div class="stat-box"><i class="fa fa-truck"></i><h3>Free</h3><p>Delivery on ₹500+</p></div>
  </div>
  <div class="about-card">
    <h2>Who We Are</h2>
    <p>BabyCare is India's trusted online store for premium baby products. Founded with a mission to make parenting easier and more joyful, we offer a wide range of carefully curated products — from diapers and feeding essentials to clothing, skincare, and furniture — all designed with your baby's safety and comfort in mind.</p>
    <br><p>Every product is tested for quality and safety. We partner with trusted brands to ensure only the best reaches your doorstep.</p>
  </div>
  <div class="about-card">
    <h2>Our Product Categories</h2>
    <div class="cat-list">
      <div class="cat-item"><i class="fa fa-box"></i><div><h4>Essentials</h4><p>Diapers, wipes and daily must-haves</p></div></div>
      <div class="cat-item"><i class="fa fa-baby-carriage"></i><div><h4>Feeding</h4><p>Bottles, sippers and baby food</p></div></div>
      <div class="cat-item"><i class="fa fa-tshirt"></i><div><h4>Clothing</h4><p>Soft cotton clothes and blankets</p></div></div>
      <div class="cat-item"><i class="fa fa-bath"></i><div><h4>Bath Care</h4><p>Shampoo, soap and towels</p></div></div>
      <div class="cat-item"><i class="fa fa-hand-sparkles"></i><div><h4>Skin Care</h4><p>Lotion, oil and gentle creams</p></div></div>
      <div class="cat-item"><i class="fa fa-chair"></i><div><h4>Furniture</h4><p>Cribs, high chairs and organizers</p></div></div>
    </div>
  </div>
  <div class="about-card">
    <h2>Why Choose BabyCare?</h2>
    <p>✅ &nbsp;<strong>100% Safe Products</strong> — Dermatologically tested and baby-safe.<br><br>
       ✅ &nbsp;<strong>Free Delivery</strong> — On orders above ₹500 across India.<br><br>
       ✅ &nbsp;<strong>Easy Returns</strong> — 7-day hassle-free return policy.<br><br>
       ✅ &nbsp;<strong>Secure Payments</strong> — UPI, Cards, Net Banking and COD accepted.<br><br>
       ✅ &nbsp;<strong>24/7 Support</strong> — Our team is always here to help you.</p>
  </div>
  <div class="about-card">
    <h2>Meet Our Team</h2>
    <div class="team-grid">
      <div class="team-card"><i class="fa fa-user-tie"></i><h4>Arjun Sharma</h4><p>Founder & CEO</p></div>
      <div class="team-card"><i class="fa fa-user-nurse"></i><h4>Priya Nair</h4><p>Head of Product</p></div>
      <div class="team-card"><i class="fa fa-headset"></i><h4>Ravi Kumar</h4><p>Customer Support Lead</p></div>
    </div>
  </div>
</div>
${FOOTER()}`);
});

// ── START SERVER ──
app.listen(PORT, () => {
    console.log('');
    console.log('🍼 ============================================');
    console.log(`✅  BabyCare is running!`);
    console.log(`🌐  Open: http://localhost:${PORT}/login`);
    console.log('🍼 ============================================');
    console.log('');
});
