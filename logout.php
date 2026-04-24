<?php
session_start();

// 🔴 LOGOUT LOGIC
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: admin_login.php"); // ✅ changed here
    exit();
}

// 🔐 ADMIN CHECK (optional but better)
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Ration Shop</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f5f5f5;
        }

        /* HEADER */
        .header{
            background:linear-gradient(to bottom,#8b0000,#b22222);
            color:white;
            padding:15px;
            font-size:22px;
            display:flex;
            align-items:center;
        }

        .header img{
            height:40px;
            margin-right:10px;
        }

        /* SIDEBAR */
        .sidebar{
            width:220px;
            background:#8b0000;
            height:100vh;
            position:fixed;
        }

        .sidebar a{
            display:block;
            padding:15px;
            color:white;
            text-decoration:none;
        }

        .sidebar a:hover{
            background:#b22222;
        }

        /* POPUP */
        .modal {
            display:none;
            position:fixed;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            z-index:999;
        }

        .modal-box {
            background:white;
            width:300px;
            margin:15% auto;
            padding:20px;
            border-radius:10px;
            text-align:center;
        }

        .btn {
            padding:10px 15px;
            border:none;
            cursor:pointer;
            margin:10px;
        }

        .logout-btn {
            background:red;
            color:white;
        }

        .cancel-btn {
            background:gray;
            color:white;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="logo.png">
    SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM
</div>

<!-- SIDEBAR -->
<div class="sidebar">
<br>
<a href="dashboard.php">Dashboard</a><br><br>
<a href="total_application.php">Total Application</a><br><br>
<a href="today_application.php">Today Application</a><br><br>
<a href="delivery_management.php">Delivery Management</a><br><br>
<a href="stock_updates.php">Stock Updates</a><br><br>
<a href="notification.php">Notification</a><br><br>

<!-- ✅ Logout Button -->
<a href="#" onclick="openLogoutModal(); return false;">Logout</a>
</div>

<!-- 🔴 POPUP -->
<div id="logoutModal" class="modal">
    <div class="modal-box">
        <h3>Are you sure you want to logout?</h3>

        <button class="btn logout-btn" onclick="confirmLogout()">Logout</button>
        <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
    </div>
</div>

<script>
function openLogoutModal() {
    document.getElementById("logoutModal").style.display = "block";
}

function closeModal() {
    document.getElementById("logoutModal").style.display = "none";
}

function confirmLogout() {
    window.location.href = "admin_login.php?logout=true"; // ✅ important
}
</script>

</body>
</html>