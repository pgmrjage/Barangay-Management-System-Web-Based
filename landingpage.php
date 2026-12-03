
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Mabuhay | Official Portal</title>

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #123b63;
    --primary-dark: #0b2946;
    --accent: #e8f0f7;
    --background: #f7f9fc;
    --white: #ffffff;
    --text: #253447;
    --muted: #718096;
    --border: #e5eaf0;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    background: var(--background);
    color: var(--text);
}

/* HEADER */
.header_container {
    background: var(--primary-dark);
    color: white;
    text-align: center;
    padding: 9px 15px;
    font-size: 13px;
}

/* NAVIGATION */
.navbar_container {
    background: var(--white);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 8%;
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    text-decoration: none;
    font-size: 21px;
    font-weight: bold;
    color: var(--primary);
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 28px;
}

.nav-links a {
    text-decoration: none;
    color: var(--text);
    font-size: 14px;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #2876b8;
}

.nav-links .login {
    background: var(--primary);
    color: white;
    padding: 9px 20px;
    border-radius: 5px;
}

.nav-links .login:hover {
    background: var(--primary-dark);
    color: white;
}

/* HERO SECTION */
.home_container {
    background: linear-gradient(
        120deg,
        #123b63,
        #245c88
    );
    color: white;
    padding: 90px 8%;
}

.home_layout {
    max-width: 1100px;
    margin: auto;
}

.home_layout h1 {
    font-size: clamp(30px, 5vw, 44px);
    max-width: 650px;
    line-height: 1.2;
    margin-bottom: 18px;
}

.home_layout p {
    color: #e1eaf3;
    max-width: 600px;
    margin-bottom: 28px;
}

.hero-btn {
    display: inline-block;
    background: white;
    color: var(--primary);
    text-decoration: none;
    padding: 12px 23px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.hero-btn:hover {
    background: #e8f0f7;
}

/* MAIN LAYOUT */
main {
    max-width: 1100px;
    margin: 55px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 2.5fr 1fr;
    gap: 25px;
}

.content {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

/* SECTIONS */
section,
aside {
    background: var(--white);
    padding: 28px;
    border: 1px solid var(--border);
    border-radius: 8px;
}

section h2,
aside h3 {
    color: var(--primary);
    margin-bottom: 12px;
    font-size: 20px;
}

section p {
    color: var(--muted);
    font-size: 14px;
}

.section-label {
    color: #2876b8;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

/* ARTICLE */
article {
    margin-bottom: 25px;
}

article:last-child {
    margin-bottom: 0;
}

article h3 {
    font-size: 16px;
    margin-bottom: 7px;
    color: var(--text);
}

/* SIDEBAR */
aside {
    height: fit-content;
}

aside ul {
    list-style: none;
}

aside li {
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
}

aside li:last-child {
    border-bottom: none;
}

aside a {
    text-decoration: none;
    color: var(--muted);
    font-size: 14px;
    transition: 0.3s;
}

aside a:hover {
    color: var(--primary);
}

/* FOOTER */
footer {
    background: var(--primary-dark);
    color: white;
    padding: 45px 8% 20px;
}

.footer_container {
    max-width: 1100px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 35px;
}

.footer_section h4 {
    font-size: 16px;
    margin-bottom: 12px;
}

.footer_section p,
.footer_section a {
    color: #b9c9d9;
    font-size: 13px;
    text-decoration: none;
}

.footer_section a:hover {
    color: white;
}

.footer_links {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.footer_bottom {
    max-width: 1100px;
    margin: 35px auto 0;
    padding-top: 20px;
    border-top: 1px solid #30475f;
    text-align: center;
    color: #b9c9d9;
    font-size: 12px;
}

/* RESPONSIVE DESIGN */
@media (max-width: 768px) {
    .navbar_container {
        flex-direction: column;
        gap: 15px;
        padding: 16px 5%;
    }

    .nav-links {
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px 18px;
    }

    .nav-links a {
        font-size: 13px;
    }

    .home_container {
        padding: 65px 7%;
    }

    main {
        grid-template-columns: 1fr;
        margin: 30px auto;
    }

    .footer_container {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 25px;
    }

    .footer_links {
        align-items: center;
    }
}

@media (max-width: 420px) {
    .nav-links {
        gap: 10px;
    }

    .nav-links a {
        font-size: 12px;
    }

    section,
    aside {
        padding: 20px;
    }
}







/* LOGIN MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(11, 41, 70, 0.65);
    z-index: 1000;
    backdrop-filter: blur(3px);
}

.modal-content {
    background: #fff;
    width: 400px;
    max-width: 90%;
    margin: 8% auto;
    padding: 35px;
    border-radius: 12px;
    position: relative;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}

.close {
    position: absolute;
    top: 10px;
    right: 18px;
    font-size: 26px;
    cursor: pointer;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
}

.login-btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #123b63;
    color: white;
    cursor: pointer;
}



</style>
</head>

<body>

<!-- HEADER -->
<header>
    <div class="header_container">
        Official Barangay Mabuhay Portal
    </div>
</header>

<!-- NAVIGATION -->
<nav>
    <div class="navbar_container">

        <a href="#" class="logo">
            Barangay Mabuhay
        </a>

        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#services_section">Services</a>
            <a href="#officials_section">Officials</a>
            <a href="#news_section">News</a>
            <a href="#" class="login" id="navLogin">Login</a>
        </div>

    </div>
</nav>

<!-- HERO -->
<div class="home_container">
    <div class="home_layout">

        <h1>Welcome to Barangay Mabuhay</h1>

        <p>
            Your official community portal. Stay informed,
            access public services, and connect with your
            local government.
        </p>

        <a href="#services_section" class="hero-btn">
            Explore Services
        </a>

    </div>
</div>

<!-- MAIN CONTENT -->
<main>

    <div class="content">

        <!-- NEWS -->
        <section id="news_section">
            <div class="section-label">Latest Updates</div>
            <h2>News and Announcements</h2>

            <article>
                <h3>Community Announcement</h3>
                <p>
                    Stay updated with the latest announcements,
                    activities, and important information
                    from Barangay Mabuhay.
                </p>
            </article>

            <article>
                <h3>Upcoming Barangay Activities</h3>
                <p>
                    Find out about upcoming community programs,
                    events, and public activities.
                </p>
            </article>
        </section>

        <!-- ABOUT -->
        <section id="about_section">
            <div class="section-label">Who We Are</div>
            <h2>About Our Barangay</h2>

            <p>
                Barangay Mabuhay is committed to providing
                accessible public services, promoting
                community development, and maintaining a
                safe and progressive community.
            </p>
        </section>

        <!-- SERVICES -->
        <section id="services_section">
            <div class="section-label">Public Assistance</div>
            <h2>Our Services</h2>

            <p>
                Access barangay certificates, clearances,
                community assistance, and other public services.
            </p>
        </section>

        <!-- OFFICIALS -->
        <section id="officials_section">
            <div class="section-label">Local Leadership</div>
            <h2>Barangay Officials</h2>

            <p>
                Get to know the elected officials and
                community leaders serving Barangay Mabuhay.
            </p>
        </section>

    </div>

    <!-- SIDEBAR -->
    <aside>
        <h3>Quick Links</h3>

        <ul>
            <li><a href="#about_section">About Barangay</a></li>
            <li><a href="#services_section">Public Services</a></li>
            <li><a href="#officials_section">Barangay Officials</a></li>
            <li><a href="#news_section">Announcements</a></li>
        </ul>
    </aside>

</main>

<!-- FOOTER -->
<footer>

    <div class="footer_container">

        <div class="footer_section">
            <h4>Barangay Mabuhay</h4>
            <p>
                Serving the community with transparency,
                dedication, and commitment.
            </p>
        </div>

        <div class="footer_section">
            <h4>Quick Navigation</h4>
            <div class="footer_links">
                <a href="#">Home</a>
                <a href="#about_section">About Us</a>
                <a href="#services_section">Services</a>
                <a href="#officials_section">Officials</a>
            </div>
        </div>

        <div class="footer_section">
            <h4>Contact Information</h4>
            <p>Barangay Mabuhay</p>
            <p>Official Community Portal</p>
            <p>Email: barangay@example.com</p>
        </div>

    </div>

    <div class="footer_bottom">
        &copy; 2026 Barangay Mabuhay. All rights reserved.
    </div>



<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">

    <div class="modal-content">

        <span class="close">&times;</span>

        <h2>System Login</h2>

        <form action="user_dashboard.php" method="POST">    <!--REPLACE THE ACTION TO SPECIFIC PHP TO REDIRECT IT-->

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

const navLogin = document.getElementById("navLogin");
const modal = document.getElementById("loginModal");
const closeBtn = document.querySelector(".close");

// OPEN MODAL
navLogin.addEventListener("click", function(e) {
    e.preventDefault();
    modal.style.display = "block";
});

// CLOSE MODAL
closeBtn.addEventListener("click", function() {
    modal.style.display = "none";
});

// CLOSE WHEN CLICKING OUTSIDE
window.addEventListener("click", function(e) {
    if (e.target === modal) {
        modal.style.display = "none";
    }
});

// CLOSE USING ESCAPE
window.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        modal.style.display = "none";
    }
});


    </script>


</footer>

</body>
</html>
