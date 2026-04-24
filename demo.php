<?php
session_start();

// LOGOUT PROCESS
if (isset($_GET['confirm_logout'])) {
    session_unset();
    session_destroy();
    header("Location: user_login.php");
    exit();
}

// பாதுகாப்பு
if (!isset($_SESSION['user'])) {
    header("Location: user_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Ration Shop</title>

    <style>
        body { margin:0; font-family: Arial; }

        /* SIDEBAR */
        .sidebar {
            width:200px;
            height:100vh;
            background:#b30000;
            color:white;
            position:fixed;
            padding:20px;
        }

        .sidebar a {
            display:block;
            color:white;
            padding:10px;
            text-decoration:none;
            cursor:pointer;
        }

        .sidebar a:hover {
            background:#800000;
        }

        /* TOPBAR */
        .topbar {
            margin-left:200px;
            background:#cc0000;
            color:white;
            padding:15px;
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

<!-- SIDEBAR (UNCHANGED) -->
<div class="sidebar">
    <h3>Dashboard</h3>
    <a>Book Slot</a>
    <a>Delivery Request</a>
    <a>My Bookings</a>
    <a>Queue Status</a>
    <a>Notifications</a>

    <!-- Logout -->
    <a onclick="openModal()">Logout</a>
</div>

<!-- TOPBAR (UNCHANGED) -->
<div class="topbar">
    SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM
</div>

<!-- 🔴 LOGOUT POPUP -->
<div id="logoutModal" class="modal">
    <div class="modal-box">
        <h3>Are you sure you want to logout?</h3>

        <button class="btn logout-btn" onclick="logoutConfirm()">Logout</button>
        <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
    </div>
</div>

<script>
function openModal() {
    document.getElementById("logoutModal").style.display = "block";
}

function closeModal() {
    document.getElementById("logoutModal").style.display = "none";
}

function logoutConfirm() {
    window.location.href = "?confirm_logout=true";
}
</script>

</body>
</html>