
<?php
// Prevent the browser from serving an older cached copy.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barangay Mabuhay | Admin Dashboard</title>

    <style>
        :root {
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --page: #f8fafc;
            --surface: #ffffff;
            --text: #172033;
            --muted: #64748b;
            --subtle: #94a3b8;
            --border: #e2e8f0;
            --success: #15803d;
            --success-bg: #f0fdf4;
            --danger: #dc2626;
            --sidebar-width: 248px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--page);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 10;
            display: flex;
            width: var(--sidebar-width);
            flex-direction: column;
            overflow-y: auto;
            background: var(--surface);
            border-right: 1px solid var(--border);
        }

        .brand {
            padding: 25px 22px 22px;
            border-bottom: 1px solid var(--border);
        }

        .brand-name {
            color: var(--primary);
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .brand-caption {
            margin-top: 3px;
            color: var(--subtle);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
        }

        .navigation {
            padding: 18px 12px;
        }

        .nav-heading {
            padding: 13px 11px 8px;
            color: var(--subtle);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-link,
        .group-summary {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 7px;
            color: var(--muted);
            font-size: 13px;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .nav-link:hover,
        .group-summary:hover {
            background: #f8fafc;
            color: var(--text);
        }

        .nav-link.active,
        .transaction-links a.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 600;
        }

        .icon-slot {
            display: inline-flex;
            width: 18px;
            min-width: 18px;
            height: 18px;
            align-items: center;
            justify-content: center;
        }

        .transaction-group {
            margin: 2px 0;
        }

        .group-summary {
            cursor: pointer;
            justify-content: space-between;
            list-style: none;
            color: #334155;
            font-weight: 600;
        }

        .group-summary::-webkit-details-marker {
            display: none;
        }

        .group-title {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .chevron {
            width: 7px;
            height: 7px;
            border-right: 1.5px solid var(--subtle);
            border-bottom: 1.5px solid var(--subtle);
            transform: rotate(45deg);
            transition: transform 0.18s ease;
        }

        .transaction-group[open] .chevron {
            transform: rotate(225deg);
        }

        .transaction-links {
            margin: 3px 0 7px 20px;
            padding: 3px 0 3px 13px;
            border-left: 1px solid var(--border);
        }

        .transaction-links a {
            display: block;
            padding: 8px 10px;
            border-radius: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .transaction-links a:hover {
            background: #f8fafc;
            color: var(--primary);
        }

        /* MAIN CONTENT */

        .main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 30px 34px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-title {
            color: var(--text);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.7px;
        }

        .page-description {
            margin-top: 4px;
            color: var(--muted);
            font-size: 13px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
        }

        .avatar {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #dbeafe;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
        }

        /* DASHBOARD CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card,
        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .stat-card {
            padding: 19px 20px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .stat-value {
            margin-top: 9px;
            color: var(--text);
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .stat-note {
            margin-top: 7px;
            color: var(--subtle);
            font-size: 11px;
        }

        /* PANELS */

        .panel {
            margin-bottom: 20px;
            padding: 21px 22px;
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .panel-title {
            color: var(--text);
            font-size: 15px;
            font-weight: 650;
        }

        .panel-description {
            margin-top: 3px;
            color: var(--subtle);
            font-size: 12px;
        }

        .chart-placeholder {
            display: grid;
            min-height: 220px;
            place-items: center;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: #fbfdff;
            color: var(--subtle);
            font-size: 12px;
        }

        .user-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 180px));
            gap: 35px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-value {
            display: block;
            margin-top: 5px;
            color: var(--text);
            font-size: 21px;
            font-weight: 700;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 12px;
            border-bottom: 1px solid #eef2f6;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #f8fafc;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        td {
            color: #475569;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: var(--success-bg);
            color: var(--success);
            font-size: 10px;
            font-weight: 600;
        }

        /* HOUSEHOLD REGISTRATION FORM */

        .household-form-container {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .household-form-container h2 {
            margin-bottom: 20px;
            color: #0f172a;
            text-align: center;
        }

        .household-form-container .section {
            margin-bottom: 25px;
        }

        .household-form-container .section h3 {
            margin-bottom: 15px;
            padding-left: 10px;
            border-left: 4px solid var(--primary);
            color: var(--primary);
        }

        .household-form-container label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #334155;
            font-size: 13px;
        }

        .household-form-container input,
        .household-form-container select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: #fff;
            font: inherit;
        }

        .household-form-container input:focus,
        .household-form-container select:focus {
            border-color: var(--primary);
        }

        .household-form-container button {
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .household-form-container .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }

        .household-form-container .member-card {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            background: #f8fafc;
        }

        .household-form-container .member-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .household-form-container .member-title {
            color: var(--primary);
            font-weight: bold;
        }

        .household-form-container .remove-btn {
            padding: 8px 15px;
            background: var(--danger);
            color: white;
        }

        .household-form-container .add-btn {
            margin-top: 15px;
            background: #16a34a;
            color: white;
        }

        .household-form-container .submit-btn {
            width: 100%;
            margin-top: 20px;
            background: var(--primary);
            color: white;
        }

        .household-form-container .summary-box {
            margin-top: 10px;
            padding: 12px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            background: #eff6ff;
        }

        .household-form-container .note {
            margin-top: 15px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        /* PLACEHOLDER PAGE */

        .empty-message {
            color: var(--muted);
            margin-top: 8px;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 25px;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                position: static;
                width: 100%;
                max-height: 310px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .brand {
                padding: 17px 20px;
            }

            .navigation {
                padding: 10px 12px 14px;
            }

            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .page-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .page-title {
                font-size: 21px;
            }

            .profile-name {
                display: none;
            }

            .panel {
                padding: 17px 15px;
            }

            .user-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .household-form-container {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<!-- ======================================
     SIDEBAR NAVIGATION
====================================== -->

<aside class="sidebar">

    <div class="brand">
        <div class="brand-name">Barangay Mabuhay</div>
        <div class="brand-caption">ADMINISTRATION PORTAL</div>
    </div>

    <nav class="navigation" aria-label="Main navigation">

        <div class="nav-heading">Main menu</div>

        <a class="nav-link active" href="#" data-page="dashboard">
            <span class="icon-slot"></span>
            <span>Dashboard</span>
        </a>

        <a class="nav-link" href="#" data-page="household-records">
            <span class="icon-slot"></span>
            <span>Household Records</span>
        </a>

        <a class="nav-link" href="#" data-page="resident-records">
            <span class="icon-slot"></span>
            <span>Resident Records</span>
        </a>

        <a class="nav-link" href="#" data-page="analytics">
            <span class="icon-slot"></span>
            <span>Analytics</span>
        </a>

        <a class="nav-link" href="#" data-page="reports">
            <span class="icon-slot"></span>
            <span>Reports</span>
        </a>

        <div class="nav-heading">Transactions</div>

        <!-- SECRETARY -->

        <details class="transaction-group" open>
            <summary class="group-summary">
                <span class="group-title">
                    <span class="icon-slot"></span>
                    <span>Secretary</span>
                </span>
                <span class="chevron"></span>
            </summary>

            <div class="transaction-links">
                <a href="#" data-page="travel-ticket">Travel Ticket</a>
                <a href="#" data-page="barangay-clearance">Barangay Clearance</a>
                <a href="#" data-page="business-clearance">Business Clearance</a>
            </div>
        </details>

        <!-- BARANGAY RECORD KEEPER -->

        <details class="transaction-group">
            <summary class="group-summary">
                <span class="group-title">
                    <span class="icon-slot"></span>
                    <span>Barangay Record Keeper</span>
                </span>
                <span class="chevron"></span>
            </summary>

            <div class="transaction-links">
                <a href="#" data-page="household">Household Registration</a>
                <a href="#" data-page="ris">Requisition Issuance Slip (RIS)</a>
                <a href="#" data-page="collection-tracker">Collection Tracker</a>
                <a href="#" data-page="purchase-order">Purchase Order (Gasoline)</a>
                <a href="#" data-page="inventory-tracker">Inventory Tracker</a>
            </div>
        </details>

        <div class="nav-heading">Administration</div>

        <a class="nav-link" href="#" data-page="user-management">
            <span class="icon-slot"></span>
            <span>User Management</span>
        </a>

        <a class="nav-link" href="#" data-page="settings">
            <span class="icon-slot"></span>
            <span>Settings</span>
        </a>

        <a class="nav-link" href="#" data-page="logout">
            <span class="icon-slot"></span>
            <span>Logout</span>
        </a>

    </nav>
</aside>


<!-- ======================================
     MAIN CONTENT AREA
====================================== -->

<main class="main">

    <header class="page-header">

        <div>
            <h1 class="page-title" id="page-title">Dashboard</h1>

            <p class="page-description" id="page-description">
                Overview of Barangay Mabuhay records and activities
            </p>
        </div>

        <div class="profile">
            <div class="avatar">A</div>
            <span class="profile-name">Administrator</span>
        </div>

    </header>

    <!-- Selected page will be displayed here -->
    <div id="page-content"></div>

</main>


<!-- ======================================
     DASHBOARD TEMPLATE
====================================== -->

<template id="dashboard-template">

    <section class="stats-grid">

        <article class="stat-card">
            <p class="stat-label">Total Households</p>
            <h2 class="stat-value">1,250</h2>
            <p class="stat-note">Registered households</p>
        </article>

        <article class="stat-card">
            <p class="stat-label">Total Residents</p>
            <h2 class="stat-value">4,890</h2>
            <p class="stat-note">Registered residents</p>
        </article>

        <article class="stat-card">
            <p class="stat-label">PWD Records</p>
            <h2 class="stat-value">95</h2>
            <p class="stat-note">Registered PWD residents</p>
        </article>

        <article class="stat-card">
            <p class="stat-label">Senior Citizens</p>
            <h2 class="stat-value">320</h2>
            <p class="stat-note">Registered senior citizens</p>
        </article>

    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h2 class="panel-title">Population Summary</h2>
                <p class="panel-description">
                    Overview of registered population
                </p>
            </div>
        </div>

        <div class="chart-placeholder">
            Population chart will appear here
        </div>

    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h2 class="panel-title">User Management</h2>
                <p class="panel-description">System account overview</p>
            </div>
        </div>

        <div class="user-summary">
            <div>
                <p class="summary-label">Total System Users</p>
                <strong class="summary-value">5</strong>
            </div>

            <div>
                <p class="summary-label">Active Users Today</p>
                <strong class="summary-value">3</strong>
            </div>
        </div>

    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h2 class="panel-title">Recent Activities</h2>
                <p class="panel-description">
                    Latest system transactions and updates
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Juan Dela Cruz</td>
                        <td>Added Household Record</td>
                        <td>Today</td>
                        <td><span class="status">Completed</span></td>
                    </tr>

                    <tr>
                        <td>Maria Santos</td>
                        <td>Updated Resident Information</td>
                        <td>Today</td>
                        <td><span class="status">Completed</span></td>
                    </tr>

                    <tr>
                        <td>Administrator</td>
                        <td>Generated Population Report</td>
                        <td>Today</td>
                        <td><span class="status">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

</template>


<!-- ======================================
     HOUSEHOLD REGISTRATION TEMPLATE
====================================== -->

<template id="household-template">

    <div class="household-form-container">

        <h2>Barangay Household Profiling Form</h2>

        <form action="save_household.php" method="POST">

            <!-- BASIC INFORMATION -->

            <div class="section">

                <h3>Basic Information</h3>

                <div class="grid">

                    <div>
                        <label for="surname">Surname</label>
                        <input type="text" id="surname" name="surname">
                    </div>

                    <div>
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name">
                    </div>

                    <div>
                        <label for="middle_initial">Middle Initial</label>
                        <input type="text" id="middle_initial" name="middle_initial">
                    </div>

                    <div>
                        <label for="qualifier">Qualifier</label>
                        <select id="qualifier" name="qualifier">
                            <option value="">Please Choose</option>
                            <option value="Sr">Sr.</option>
                            <option value="Jr">Jr.</option>
                            <option value="III">III</option>
                            <option value="II">II</option>
                        </select>
                    </div>

                    <div>
                        <label for="sex">Sex</label>
                        <select id="sex" name="sex">
                            <option value="">Please Choose</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div>
                        <label for="birthdate">Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate">
                    </div>

                    <div>
                        <label for="place_of_birth">Place of Birth</label>
                        <input type="text" id="place_of_birth" name="place_of_birth">
                    </div>

                    <div>
                        <label for="civil_status">Civil Status</label>
                        <select id="civil_status" name="civil_status">
                            <option value="">Please Choose</option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Divorced">Divorced / Separated</option>
                            <option value="Common Law">Common Law / Live-in</option>
                        </select>
                    </div>

                </div>
            </div>


            <!-- LOCATION INFORMATION -->

            <div class="section">

                <h3>Location Information</h3>

                <label for="purok">Purok / Zone</label>
                <input type="text" id="purok" name="purok" required>

                <label for="address">Complete Address</label>
                <input type="text" id="address" name="address" required>

                <label for="landmark">Landmark</label>
                <input type="text" id="landmark" name="landmark">

            </div>


            <!-- HOUSEHOLD HEAD -->

            <div class="section">

                <h3>Household Head</h3>

                <div class="grid">

                    <div>
                        <label for="head_name">Full Name</label>
                        <input type="text" id="head_name" name="head_name" required>
                    </div>

                    <div>
                        <label for="contact_number">Contact Number</label>
                        <input type="text" id="contact_number" name="contact_number">
                    </div>

                    <div>
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div>
                        <label for="head_civil_status">Civil Status</label>
                        <select id="head_civil_status" name="head_civil_status">
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Widowed">Widowed</option>
                            <option value="Separated">Separated</option>
                        </select>
                    </div>

                </div>
            </div>


            <!-- HOUSING DETAILS -->

            <div class="section">

                <h3>Housing Details</h3>

                <div class="grid">

                    <div>
                        <label for="house_type">House Type</label>
                        <select id="house_type" name="house_type">
                            <option value="Concrete">Concrete</option>
                            <option value="Semi-Concrete">Semi-Concrete</option>
                            <option value="Light Materials">Light Materials</option>
                        </select>
                    </div>

                    <div>
                        <label for="ownership">Ownership</label>
                        <select id="ownership" name="ownership">
                            <option value="Owned">Owned</option>
                            <option value="Rented">Rented</option>
                            <option value="Shared">Shared</option>
                        </select>
                    </div>

                    <div>
                        <label for="electricity">Electricity</label>
                        <select id="electricity" name="electricity">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <div>
                        <label for="water_source">Water Source</label>
                        <select id="water_source" name="water_source">
                            <option value="NAWASA">NAWASA</option>
                            <option value="Deep Well">Deep Well</option>
                            <option value="Shared">Shared</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                </div>
            </div>


            <!-- FAMILY MEMBERS -->

            <div class="section">

                <h3>Family Members</h3>

                <div class="summary-box">
                    Total Family Members:
                    <strong id="memberCount">0</strong>
                </div>

                <div id="familyMembers"></div>

                <button
                    type="button"
                    class="add-btn"
                    onclick="addMember()">
                    + Add Family Member
                </button>

            </div>


            <button type="submit" class="submit-btn">
                Save Household Profile
            </button>

            <div class="note">
                Ensure all information is complete and accurate.
            </div>

        </form>

    </div>

</template>


<!-- ======================================
     JAVASCRIPT
====================================== -->

<script>

// PAGE INFORMATION

const pageDetails = {

    dashboard: {
        title: "Dashboard",
        description: "Overview of Barangay Mabuhay records and activities"
    },

    household: {
        title: "Household Registration",
        description: "Manage household profiling and family records"
    },

    "household-records": {
        title: "Household Records",
        description: "View and manage registered households"
    },

    "resident-records": {
        title: "Resident Records",
        description: "View and manage registered residents"
    },

    analytics: {
        title: "Analytics",
        description: "Barangay statistics and population analysis"
    },

    reports: {
        title: "Reports",
        description: "View and generate barangay reports"
    },

    "travel-ticket": {
        title: "Travel Ticket",
        description: "Manage travel ticket transactions"
    },

    "barangay-clearance": {
        title: "Barangay Clearance",
        description: "Manage barangay clearance applications"
    },

    "business-clearance": {
        title: "Business Clearance",
        description: "Manage business clearance applications"
    },

    ris: {
        title: "Requisition Issuance Slip (RIS)",
        description: "Manage requisition and issuance records"
    },

    "collection-tracker": {
        title: "Collection Tracker",
        description: "Monitor barangay collections"
    },

    "purchase-order": {
        title: "Purchase Order (Gasoline)",
        description: "Manage gasoline purchase orders"
    },

    "inventory-tracker": {
        title: "Inventory Tracker",
        description: "Monitor barangay inventory"
    },

    "user-management": {
        title: "User Management",
        description: "Manage system users and account access"
    },

    settings: {
        title: "Settings",
        description: "Configure system settings"
    },

    logout: {
        title: "Logout",
        description: "System logout"
    }
};


// NAVIGATION FUNCTION

function showContent(page, clickedLink) {

    const content = document.getElementById("page-content");

    // Check whether the selected page exists
    if (!pageDetails[page]) {
        return;
    }

    // Remove active state from all navigation links
    document.querySelectorAll(".nav-link, .transaction-links a")
        .forEach(link => {
            link.classList.remove("active");
        });

    // Highlight selected navigation link
    if (clickedLink) {
        clickedLink.classList.add("active");
    }

    // Change page heading and description
    document.getElementById("page-title").textContent =
        pageDetails[page].title;

    document.getElementById("page-description").textContent =
        pageDetails[page].description;


    // DISPLAY SELECTED CONTENT

    if (page === "dashboard") {

        content.innerHTML =
            document.getElementById("dashboard-template").innerHTML;

    } else if (page === "household") {

        content.innerHTML =
            document.getElementById("household-template").innerHTML;

        // Reset family member counter for the newly loaded form
        memberIndex = 0;
        updateMemberCount();

    } else {

        // Placeholder for other pages
        content.innerHTML = `
            <section class="panel">
                <h2 class="panel-title">
                    ${pageDetails[page].title}
                </h2>

                <p class="empty-message">
                    The ${pageDetails[page].title} page content
                    will be added here.
                </p>
            </section>
        `;

    }

}


// SIDEBAR CLICK EVENTS

document.querySelectorAll("[data-page]").forEach(link => {

    link.addEventListener("click", function(event) {

        event.preventDefault();

        const selectedPage = this.dataset.page;

        showContent(selectedPage, this);

    });

});


// LOAD DASHBOARD WHEN PAGE OPENS

document.addEventListener("DOMContentLoaded", function() {

    const dashboardLink = document.querySelector(
        '[data-page="dashboard"]'
    );

    showContent("dashboard", dashboardLink);

});


// ======================================
// FAMILY MEMBER FUNCTIONS
// ======================================

let memberIndex = 0;


// UPDATE TOTAL FAMILY MEMBERS

function updateMemberCount() {

    const familyMembers = document.getElementById("familyMembers");
    const memberCount = document.getElementById("memberCount");

    // The Household page may not currently be displayed
    if (!familyMembers || !memberCount) {
        return;
    }

    const totalMembers =
        familyMembers.querySelectorAll(".member-card").length;

    memberCount.textContent = totalMembers;

}


// ADD FAMILY MEMBER

function addMember() {

    const familyMembers = document.getElementById("familyMembers");

    if (!familyMembers) {
        return;
    }

    memberIndex++;

    const memberCard = document.createElement("div");

    memberCard.className = "member-card";

    memberCard.innerHTML = `

        <div class="member-header">

            <span class="member-title">
                Family Member ${memberIndex}
            </span>

            <button
                type="button"
                class="remove-btn"
                onclick="removeMember(this)">

                Remove

            </button>

        </div>

        <div class="grid">

            <div>
                <label>Full Name</label>

                <input
                    type="text"
                    name="member_name[]"
                    required>
            </div>

            <div>
                <label>Relationship to Household Head</label>

                <select name="relationship[]" required>
                    <option value="">Please Choose</option>
                    <option value="Spouse">Spouse</option>
                    <option value="Child">Child</option>
                    <option value="Parent">Parent</option>
                    <option value="Sibling">Sibling</option>
                    <option value="Relative">Relative</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div>
                <label>Gender</label>

                <select name="member_gender[]" required>
                    <option value="">Please Choose</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div>
                <label>Birthdate</label>

                <input
                    type="date"
                    name="member_birthdate[]"
                    onchange="calculateAge(this)"
                    required>
            </div>

            <div>
                <label>Age</label>

                <input
                    type="number"
                    name="member_age[]"
                    readonly>
            </div>

        </div>

    `;

    familyMembers.appendChild(memberCard);

    updateMemberCount();

}


// REMOVE FAMILY MEMBER

function removeMember(button) {

    const memberCard = button.closest(".member-card");

    if (memberCard) {
        memberCard.remove();
    }

    updateMemberCount();

}


// CALCULATE FAMILY MEMBER AGE

function calculateAge(input) {

    const birthdate = new Date(input.value);
    const today = new Date();

    const ageInput = input
        .closest(".grid")
        .querySelector('[name="member_age[]"]');

    if (!input.value) {
        ageInput.value = "";
        return;
    }

    let age = today.getFullYear() - birthdate.getFullYear();

    const monthDifference =
        today.getMonth() - birthdate.getMonth();

    if (
        monthDifference < 0 ||
        (
            monthDifference === 0 &&
            today.getDate() < birthdate.getDate()
        )
    ) {
        age--;
    }

    // Do not allow future birthdates
    ageInput.value = age < 0 ? "" : age;

}

</script>

</body>
</html>
