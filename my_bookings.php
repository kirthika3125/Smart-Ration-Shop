<?php
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("Database Connection Failed");
}

$ration = "";
$result = null;

/* FORM SUBMIT */
if(isset($_POST['submit'])){
    $ration = $_POST['ration_no'];

    $stmt = $conn->prepare("SELECT family_head, ration_no, booking_date, time_slot 
                            FROM bookings 
                            WHERE ration_no=? 
                            ORDER BY id DESC");
    $stmt->bind_param("s",$ration);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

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
/* MAIN */
.main{
margin-left:220px;
padding:30px;
}

/* SEARCH BOX */
.search-box{
background:white;
padding:20px;
width:400px;
border-radius:10px;
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:10px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
}

button{
margin-top:10px;
padding:10px;
background:#8b0000;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;
}

th,td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#8b0000;
color:white;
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
<div class="main">

<h2>My Bookings</h2>

<div class="search-box">
<form method="post">
<label>Enter Ration Card Number</label>
<input type="text" name="ration_no" required>
<button type="submit" name="submit">View Bookings</button>
</form>
</div>

<?php if($result): ?>

<table>
<tr>
<th>Name</th>
<th>Ration No</th>
<th>Date</th>
<th>Time Slot</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>".$row['family_head']."</td>
        <td>".$row['ration_no']."</td>
        <td>".$row['booking_date']."</td>
        <td>".$row['time_slot']."</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='4'>No bookings found</td></tr>";
}
?>

</table>

<?php endif; ?>

</div>

</body>
</html>