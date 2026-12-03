
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barangay Mabuhay | Official Community Portal</title>

    <link rel="stylesheet" href="D:\xampp\htdocs\Barangay-Mabuhay-Management-System\public\css\style.css">
</head>
<body>

<header class="site-header">

    <a href="/" class="brand">
        <div class="brand-logo">⌂</div>
        <div>
            <h3>Barangay Mabuhay</h3>
            <small>Official Community Portal</small>
        </div>
    </a>

    <button class="menu-toggle" id="menuToggle"
            aria-label="Toggle navigation">☰</button>

    <nav>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#announcements">Announcements</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

</header>

<?php require __DIR__ . '/../home.php'; ?>

<footer class="site-footer">
    <p>© <?= date('Y') ?> Barangay Mabuhay.
       All Rights Reserved.</p>
    <p>Official Barangay Community Portal</p>
</footer>

<script src="/js/script.js"></script>

</body>
</html>
