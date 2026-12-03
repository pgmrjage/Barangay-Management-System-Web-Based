<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f8fafc;
    display:flex;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:#ffffff;
    border-right:1px solid #e2e8f0;
    position:fixed;
    left:0;
    top:0;
}

.logo{
    padding:20px;
    text-align:center;
    border-bottom:1px solid #e2e8f0;
}

.logo h2{
    color:#2563eb;
    font-size:18px;
}

.menu{
    padding:20px;
}

.menu a{
    display:block;
    padding:12px;
    margin-bottom:8px;
    border-radius:8px;
    text-decoration:none;
    color:#475569;
    transition:.3s;
}

.menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

/* MAIN CONTENT */

.main{
    margin-left:260px;
    width:100%;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.header h1{
    color:#0f172a;
}

.admin-name{
    color:#64748b;
}

/* STAT CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.card h2{
    color:#2563eb;
    margin-bottom:8px;
}

.card p{
    color:#64748b;
}

/* SECTIONS */

.section{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.section h3{
    margin-bottom:15px;
    color:#0f172a;
}

/* CHART PLACEHOLDER */

.chart-placeholder{
    height:250px;
    border:2px dashed #cbd5e1;
    border-radius:10px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#94a3b8;
}

/* TABLE */

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    text-align:left;
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

table th{
    color:#334155;
}

table td{
    color:#64748b;
}

</style>
</head>
<body>

<div class="sidebar">

    <div class="logo">
        <h2>Barangay Mabuhay</h2>
    </div>

    <div class="menu">
        <a href="#">🏠 Dashboard</a>
        <a href="#">👨‍👩‍👧 Household Records</a>
        <a href="#">👤 Resident Records</a>
        <a href="#">📊 Analytics</a>
        <a href="#">📄 Reports</a>
        <a href="#">👥 User Management</a>
        <a href="#">⚙ Settings</a>
        <a href="#">🚪 Logout</a>
    </div>

</div>

<div class="main">

    <div class="header">
        <h1>Admin Dashboard</h1>
        <div class="admin-name">
            Welcome, Administrator
        </div>
    </div>

    <!-- STATISTICS -->

    <div class="cards">

        <div class="card">
            <h2>1,250</h2>
            <p>Total Households</p>
        </div>

        <div class="card">
            <h2>4,890</h2>
            <p>Total Residents</p>
        </div>

        <div class="card">
            <h2>95</h2>
            <p>PWD Records</p>
        </div>

        <div class="card">
            <h2>320</h2>
            <p>Senior Citizens</p>
        </div>

    </div>

    <!-- POPULATION SUMMARY -->

    <div class="section">

        <h3>Population Summary</h3>

        <div class="chart-placeholder">
            Population Chart Here
        </div>

    </div>

    <!-- USER MANAGEMENT SUMMARY -->

    <div class="section">

        <h3>User Management</h3>

        <p>Total System Users: <strong>5</strong></p>
        <br>
        <p>Active Users Today: <strong>3</strong></p>

    </div>

    <!-- RECENT ACTIVITY -->

    <div class="section">

        <h3>Recent Activities</h3>

        <table>

            <tr>
                <th>User</th>
                <th>Activity</th>
                <th>Date</th>
            </tr>

            <tr>
                <td>Juan Dela Cruz</td>
                <td>Added Household Record</td>
                <td>Today</td>
            </tr>

            <tr>
                <td>Maria Santos</td>
                <td>Updated Resident Information</td>
                <td>Today</td>
            </tr>

            <tr>
                <td>Administrator</td>
                <td>Generated Population Report</td>
                <td>Today</td>
            </tr>

        </table>

    </div>

</div>

</body>
</html>
```
