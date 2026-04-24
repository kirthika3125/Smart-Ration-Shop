<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location:user_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","ration_db");

$user=$_SESSION['user'];

/* GET LATEST TOKEN */
$sql="SELECT * FROM queue_bookings 
WHERE username=? 
ORDER BY booking_date DESC LIMIT 1";

$stmt=$conn->prepare($sql);
$stmt->bind_param("s",$user);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows > 0){

$row=$result->fetch_assoc();

$token=$row['token_no'];
$date=$row['booking_date'];

/* FIND POSITION */
$pos_sql="SELECT COUNT(*) AS position 
FROM queue_bookings 
WHERE booking_date=? AND token_no <= ?";

$pos_stmt=$conn->prepare($pos_sql);
$pos_stmt->bind_param("si",$date,$token);
$pos_stmt->execute();
$pos_result=$pos_stmt->get_result();
$pos_row=$pos_result->fetch_assoc();

$position=$pos_row['position'];

}else{
$token="No Booking";
$date="-";
$position="-";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Queue Status</title>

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
font-size:20px;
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

.content{
margin-left:220px;
padding:30px;
background:white;
border-radius:10px;
width:400px;
margin-top:50px;
}
</style>

<!-- 🔥 AUTO REFRESH -->
<script>
setInterval(function(){
    location.reload();
}, 5000); // 5 seconds refresh
</script>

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

<div class="content">

<h2>My Queue Status</h2>

<p><b>Date :</b> <?php echo $date; ?></p>

<p><b>Your Token Number :</b> <?php echo $token; ?></p>

<p><b>Your Queue Position :</b> <?php echo $position; ?></p>

</div>

</body>
</html>