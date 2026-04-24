<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* ===== DB CONNECTION ===== */
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("DB Error");
}

/* ===== TOTAL APPLICATION COUNT ===== */
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM bookings");
$total = $totalResult->fetch_assoc()['total'];

/* ===== TODAY APPLICATION COUNT ===== */
// $today = date('Y-m-d');
// $todayResult = $conn->query(
//     "SELECT COUNT(*) AS today 
//      FROM bookings 
//      WHERE DATE(booking_date) = '$today'"
// );
// $todayCount = $todayResult->fetch_assoc()['today'];
$today = date('Y-m-d');

$todayResult = $conn->query(
    "SELECT COUNT(*) AS today 
     FROM bookings 
     WHERE booking_date = '$today'"
);

$todayCount = $todayResult->fetch_assoc()['today'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Ration Shop – Queen and Delivery Management System</title>
    <style>
        *{box-sizing:border-box;font-family:Arial,Helvetica,sans-serif}
        body{margin:0;background:#f2f2f2}
        /* ===== HEADER ===== */
    .header{
        background:linear-gradient(to bottom,#8b0000,#b22222);
        color:#fff;
        padding:15px 20px;
        display:flex;
        align-items:center;
        gap:15px;
    }
    .header img{height:45px}
    .header h1{font-size:20px;margin:0;text-transform:uppercase}

    /* ===== LAYOUT ===== */
    .container{display:flex;min-height:calc(100vh - 75px)}

    /* ===== SIDEBAR ===== */
    .sidebar{
        width:230px;
        background:#7a0000;
        color:#fff;
        padding-top:20px;
    }
    .sidebar a{
        display:block;
        padding:14px 20px;
        color:#fff;
        text-decoration:none;
        /* border-bottom:1px solid rgba(255,255,255,0.2); */
    }
    .sidebar a:hover{background:#9b1111}

    /* ===== CONTENT ===== */
    .content{flex:1;padding:30px;}

    .cards{
        display:flex;
        flex-direction:row;
        gap:55px;
        max-width:320%;
    }

    .card{
        background:#fff;
        border-radius:10px;
        padding:25px;
        text-align:center;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
        max-width:320%;
    }
    .card h3{margin:0;color:#555;font-size:18px}
    .card .value{font-size:28px;color:#8b0000;font-weight:bold;margin-top:10px}
    .exit{color:#b00000;font-weight:bold}
</style>

</head>
<body><!-- ===== HEADER ===== --><div class="header">
    <img src="logo.png" alt="Logo">
    <h1>Smart Ration Shop – Queue and Delivery Management System</h1>
</div><div class="container">
    <!-- ===== SIDEBAR ===== -->
<div class="sidebar"><br><br>
    <a href="dashboard.php">Dashboard</a><br><br>
    <a href="total_application.php">Total Application</a><br><br>
    <a href="today_application.php">Today Application</a><br><br>
    <a href="delivery_management.php" onclick="openModal()">Delivery Management</a><br><br>
    <a href="stock_updates.php">Stock updates</a><br><br>
    <a href="notification.php">Notification</a><br><br>
    <a href="logout.php">Logout</a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <div class="cards">
        <div class="card">
            <h3>Dashboard</h3>
            <div class="value">Admin</div>
        </div>
        <div class="card">
            <h3>Total Application</h3>
            <!-- <div class="value">5</div> -->
             <div class="value"><?php echo $total; ?></div>
        </div>
        <div class="card">
            <h3>Today Application</h3>
            <!-- <div class="value">0</div> -->
             <div class="value"><?php echo $todayCount; ?></div>
        </div>
        <div class="card">
            <h3>Logout</h3>
            <div class="value exit">Exit</div>
        </div>
    </div>
</div>
        
</body>
</html>