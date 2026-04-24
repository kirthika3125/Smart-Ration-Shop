<?php
session_start();

// logout logic
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: user_login.php");
    exit();
}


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

        /* LOGOUT BUTTON STYLE */
        .logout-btn-link{
            display:block;
            width:100%;
            padding:15px;
            background:none;
            border:none;
            color:white;
            text-align:left;
            cursor:pointer;
            font-size:16px;
        }

        .logout-btn-link:hover{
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
<br><br>
<a href="user_dashboard.php">Dashboard</a><br><br>
<a href="book_slot.php">Book Slot</a><br><br>
<a href="delivery_request.php">Delivery Request</a><br><br>
<a href="my_bookings.php">My Bookings</a><br><br>
<a href="queue_status.php">Queue Status</a><br><br>
<a href="user_notification.php">Notifications</a><br><br>

<!-- ✅ LOGOUT BUTTON -->
<button onclick="openLogoutModal()" class="logout-btn-link">
    Logout
</button>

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
    window.location.href = "?logout=true";
}
</script>

</body>
</html>