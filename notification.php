<?php
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
die("DB Error");
}

if(isset($_POST['open'])){

$title="Ration Shop Open";
$msg="Dear customer, Ration shop is now OPEN. Please come and collect your items.";

$conn->query("INSERT INTO notifications(title,message) VALUES('$title','$msg')");
}

if(isset($_POST['items'])){

$title="Items Reminder";
$msg="Reminder: Please collect your ration items (Rice, Sugar, Oil etc) from the shop.";

$conn->query("INSERT INTO notifications(title,message) VALUES('$title','$msg')");
}

if(isset($_POST['close'])){

$title="Shop Closing Soon";
$msg="Ration shop will close in 5 minutes. Please come quickly if you have not collected items.";

$conn->query("INSERT INTO notifications(title,message) VALUES('$title','$msg')");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Notification</title>

<style>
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
        font-size:large;
        /* border-bottom:1px solid rgba(255,255,255,0.2); */
    }
    .sidebar a:hover{background:#9b1111}



.box{
margin-top:80px;
}

button{
width:300px;
padding:15px;
margin:15px;
font-size:18px;
background:#b30000;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#800000;
}

</style>

</head>

<body>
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

<h2>Send Notification to Users</h2>

<div class="box">

<form method="post">

<button name="open">
Shop Open Notification
</button>

<br>

<button name="items">
Items Reminder Notification
</button>

<br>

<button name="close">
Shop Closing (5 min before)
</button>

</form>

</div>

</body>
</html>