<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Mabuhay Household Profiling System</title>

<link rel="stylesheet" href="/Barangay-Mabuhay-Management-System/public/css/style.css">

</head>
<body>

<header>

    <div class="logo">
        <img src="/Barangay-Mabuhay-Management-System/public/images/bmlogo.png" alt="Barangay Logo" width="50">
    </div>

    <nav>
        <a href="#">Home</a>
        <a href="#">Announcement</a>
        <a href="#about">Services</a>
        <a href="#">Contact</a>
        <a href="#" id="navLogin">Login</a>
    </nav>

</header>

<!-- ZERO SECTION (PHOTO SLIDES) -->
 <!-- =============================================== -->
<section>
    <div class="bg-slideshow">
        
    </div>
</section>
<!-- =============================================== -->



<!-- FIRST SECTION -->
<!-- =============================================== -->
<section class="hero">

    <div class="hero-content">

        <h1>Barangay Mabuhay Management System</h1>

        <p>
            A centralized platform for automate services and providing
            information efficiently, securely, and accurately.
        </p>

        <button class="btn" id="openLogin">
            Login to System
        </button>

    </div>

</section>
<!-- =============================================== -->



<!-- SECOND SECTION -->
 <!-- =============================================== -->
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

<!-- =============================================== -->



<!-- THIRD SECTION -->
<!-- =============================================== -->
<section>
    <div class="announcement">
        <h1>Announcement</h1>

        <div class="announcement-card">
            <h2>TEST</h2>
            <p>Libreng Bakuna</p>
        </div>
    </div>

</section>



<!-- FOURTH SECTION -->
<!-- =============================================== -->
<section>
    <div class="services">
        <h1>Services</h1>
        
        <div class="services-card"></div>
    </div>
</section>
<!-- =============================================== -->

  


<!-- =============================================== -->
                    <!-- FOOTER  -->
<!-- =============================================== -->
                     
<footer>
    © 2026 Barangay Mabuhay Management System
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

<!-- =============================================== -->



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
