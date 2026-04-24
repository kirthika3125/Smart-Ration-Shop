<?php
$conn = mysqli_connect("localhost","root","","ration_db");
if(!$conn){
    die("DB Error");
}

if(!isset($_GET['id'])){
    header("Location: total_application.php");
    exit;
}

$id = $_GET['id'];
$q = mysqli_query($conn,"SELECT * FROM bookings WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
    <title>SMART RATION SHOP - View Application</title>
    <style>
        *{
            box-sizing:border-box;
        }
        body{
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background:#f4f6f9;
            height:100vh;
            overflow:hidden; /* ❌ NO SCROLL */
        }

        /* HEADER */
        .header{
            height:70px;
            background:linear-gradient(to bottom,#8b0000,#b22222);
            color:#fff;
            padding:0 25px;
            display:flex;
            align-items:center;
        }
        .header img{
            height:40px;
            margin-right:15px;
        }
        .header h1{
            font-size:18px;
            margin:0;
        }

        /* SIDEBAR */
        .sidebar{
            position:fixed;
            top:70px;
            left:0;
            width:220px;
            height:calc(100vh - 70px);
            background:#7a0000;
        }
        .sidebar a{
            display:block;
            padding:15px 20px;
            color:#fff;
            text-decoration:none;
            
        }
        .sidebar a:hover{
            background:#a40000;
        }

        /* CONTENT CENTER */
        .content{
            margin-left:220px;
            height:calc(100vh - 70px);
            display:flex;
            justify-content:center;
            align-items:center; /* 🔥 PERFECT CENTER */
        }

        .card{
            background:#fff;
            padding:30px;
            width:480px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .card h2{
            text-align:center;
            color:#7a0000;
            margin-bottom:25px;
        }

        .card p{
            font-size:15px;
            margin:12px 0;
            display:flex;
            justify-content:space-between;
        }

        .card p b{
            color:#333;
        }

        .back-btn{
            display:block;
            margin-top:25px;
            text-align:center;
            padding:12px;
            background:#7a0000;
            color:#fff;
            text-decoration:none;
            border-radius:8px;
        }
        .back-btn:hover{
            background:#a40000;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="logo.png" alt="Logo">
    <h1>SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM</h1>
</div>

<!-- SIDEBAR -->
<div class="sidebar"><br><br>
    <a href="dashboard.php">Dashboard</a><br><br>
    <a href="total_application.php">Total Application</a><br><br>
    <a href="today_application.php">Today Application</a><br><br>
    <a href="delivery_management.php" onclick="openModal()">Delivery Management</a><br><br>
    <a href="stock_updates.php">Stock updates</a><br><br>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="card">
        <h2>Application Details</h2>

        <p><b>ID</b> <span><?php echo $data['id']; ?></span></p>
        <p><b>Ration No</b> <span><?php echo $data['ration_no']; ?></span></p>
        <p><b>Name</b> <span><?php echo $data['family_head']; ?></span></p>
        <p><b>Mobile</b> <span><?php echo $data['mobile']; ?></span></p>
        <p><b>Email</b> <span><?php echo $data['email']; ?></span></p>
        <p><b>City</b> <span><?php echo $data['city']; ?></span></p>
        <p><b>Village</b> <span><?php echo $data['village']; ?></span></p>
        <p><b>Date</b> <span><?php echo $data['booking_date']; ?></span></p>
        <p><b>Time</b> <span><?php echo $data['time_slot']; ?></span></p>

        <a href="total_application.php" class="back-btn">⬅ Back</a>
    </div>
</div>

</body>
</html>