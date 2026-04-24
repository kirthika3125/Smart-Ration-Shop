<?php
$conn = new mysqli("localhost","root","","ration_db");

$result = $conn->query("SELECT * FROM notifications ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Notifications</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f5f5f5;
/* overflow:hidden; */
}

/* HEADER */

.header{
background:linear-gradient(to bottom,#8b0000,#b22222);
color:white;
padding:15px;
font-size:22px;
display:flex;
align-items:center;
position:fixed;
top:0;
left:0;
width:100%;
z-index:1000;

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
top:70px;
left:0;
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

.box{
width:70%;
margin-left:260px;
margin-top:90px;
padding-top:20px;
height:80vh;
/* overflow-y:auto; */

}

.note{
background:white;
padding:15px;
margin-bottom:15px;
border-left:5px solid red;
}

</style>

</head>

<body>
    
<div class="header">
<img src="logo.png">
SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM
</div>

<div class="sidebar">
<br><br>
<a href="user_dashboard.php">Dashboard</a><br><br>
<a href="book_slot.php">Book Slot</a><br><br>
<a href="delivery_request.php">Delivery Request</a><br><br>
<a href="my_bookings.php">My Bookings</a><br><br>
<a href="queue_status.php">Queue Status</a><br><br>
<a href="user_notification.php">Notifications</a><br><br>
<a href="user_logout.php">Logout</a><br><br>

</div>


<div class="box">

<h2>Notifications</h2>

<?php

while($row=$result->fetch_assoc()){
?>

<div class="note">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['message']; ?></p>

<small><?php echo $row['created_at']; ?></small>

</div>

<?php
}
?>

</div>

</body>
</html>