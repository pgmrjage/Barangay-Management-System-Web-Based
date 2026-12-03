<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Household Encoder Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f8fafc;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* SIMPLE CARD */
.container{
    background:#ffffff;
    padding:45px;
    border-radius:14px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    text-align:center;
    width:340px;
}

/* TITLE */
h1{
    font-size:18px;
    color:#0f172a;
    margin-bottom:8px;
}

p{
    font-size:13px;
    color:#64748b;
    margin-bottom:25px;
    line-height:1.5;
}

/* MAIN BUTTON */
.btn{
    display:block;
    width:100%;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    font-weight:500;
    transition:.2s;
    background:#2563eb;
    color:#fff;
}

.btn:hover{
    background:#1d4ed8;
}

/* NOTE */
.note{
    margin-top:20px;
    font-size:12px;
    color:#94a3b8;
}

/* LOGOUT */
.logout{
    display:inline-block;
    margin-top:18px;
    font-size:13px;
    color:#ef4444;
    text-decoration:none;
}

.logout:hover{
    text-decoration:underline;
}

</style>
</head>
<body>

<div class="container">

    <h1>Barangay Mabuhay</h1>

    <p>
        Household Profiling System<br>
        Data Encoder Portal
    </p>

    <a href="add_household.php" class="btn">
        + Encode Household
    </a>

    <div class="note">
        This system is used only for household registration.
    </div>

    <a href="logout.php" class="logout">
        Logout
    </a>

</div>

</body>
</html>

