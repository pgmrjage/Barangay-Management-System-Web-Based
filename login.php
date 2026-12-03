<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Mabuhay Household Profiling System</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f8fafc;
    color:#1e293b;
}

/* HEADER */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    height:70px;
    padding:0 8%;
    background:#fff;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
    position:sticky;
    top:0;
    z-index:100;
}

.logo img{
    width:50px;
    height:50px;
}

nav a{
    text-decoration:none;
    color:#475569;
    margin-left:25px;
    font-weight:500;
    transition:.3s;
}

nav a:hover{
    color:#2563eb;
}

/* HERO */
.hero{
    min-height:85vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:20px;
}

.hero-content{
    max-width:800px;
}

.hero h1{
    font-size:3rem;
    color:#0f172a;
    margin-bottom:15px;
}

.hero p{
    color:#64748b;
    font-size:1.1rem;
    line-height:1.7;
    margin-bottom:30px;
}

.btn{
    border:none;
    background:#2563eb;
    color:white;
    padding:14px 30px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    transition:.3s;
}

.btn:hover{
    background:#1d4ed8;
}

/* STATISTICS */
.statistics{
    padding:60px 8%;
}

.stats{
    display:flex;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    width:220px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
}

.card h2{
    color:#2563eb;
    margin-bottom:10px;
}

/* FOOTER */
footer{
    text-align:center;
    padding:25px;
    color:#64748b;
}

/* LOGIN MODAL */
.modal{
    display:none;
    position:fixed;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.5);
    z-index:1000;
}

.modal-content{
    background:#fff;
    width:400px;
    max-width:90%;
    margin:8% auto;
    padding:30px;
    border-radius:12px;
    position:relative;
}

.modal-content h2{
    margin-bottom:20px;
    text-align:center;
}

.close{
    position:absolute;
    top:10px;
    right:15px;
    font-size:24px;
    cursor:pointer;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-size:14px;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    outline:none;
}

.form-group input:focus{
    border-color:#2563eb;
}

.login-btn{
    width:100%;
    border:none;
    background:#2563eb;
    color:white;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.login-btn:hover{
    background:#1d4ed8;
}
</style>
</head>
<body>

<header>

    <div class="logo">
        <img src="assets/bmlogo.png" alt="Barangay Logo">
    </div>

    <nav>
        <a href="#">Home</a>
        <a href="#about">Statistics</a>
        <a href="#">Contact</a>
        <a href="#" id="navLogin">Login</a>
    </nav>

</header>

<section class="hero">

    <div class="hero-content">

        <h1>Barangay Mabuhay Household Profiling System</h1>

        <p>
            A centralized platform for managing household and resident
            information efficiently, securely, and accurately.
        </p>

        <button class="btn" id="openLogin">
            Login to System
        </button>

    </div>

</section>

<section class="statistics" id="about">

    <div class="stats">

        <div class="card">
            <h2>1,250</h2>
            <p>Households</p>
        </div>

        <div class="card">
            <h2>4,890</h2>
            <p>Residents</p>
        </div>

        <div class="card">
            <h2>95</h2>
            <p>PWD</p>
        </div>

        <div class="card">
            <h2>320</h2>
            <p>Senior Citizens</p>
        </div>

    </div>

</section>

<footer>
    © 2026 Barangay Mabuhay Household Profiling System
</footer>

<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">

    <div class="modal-content">

        <span class="close">&times;</span>

        <h2>System Login</h2>

        <form action="login.php" method="POST">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

    </div>

</div>

<script>

const modal = document.getElementById("loginModal");
const openLogin = document.getElementById("openLogin");
const navLogin = document.getElementById("navLogin");
const closeBtn = document.querySelector(".close");

openLogin.addEventListener("click", () => {
    modal.style.display = "block";
});

navLogin.addEventListener("click", (e) => {
    e.preventDefault();
    modal.style.display = "block";
});

closeBtn.addEventListener("click", () => {
    modal.style.display = "none";
});

window.addEventListener("click", (e) => {
    if(e.target === modal){
        modal.style.display = "none";
    }
});

</script>

</body>
</html>
```
