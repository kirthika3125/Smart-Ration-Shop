<?php 
session_start();

$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("DB Error");
}

$user = $_SESSION['user'];

date_default_timezone_set("Asia/Kolkata");

$month = date("F");
$year  = date("Y");

/* SAVE RATION ITEMS */
if(isset($_POST['submit'])){
   $items = isset($_POST['items']) ? $_POST['items'] : [];

   $items = array_map('trim', $items);

   $rice = $sugar = $oil = $dal = $wheat = $kerosene = 0;

   foreach($items as $item){
    if(strcasecmp($item, "Rice") == 0) $rice = 1;
    if(strcasecmp($item, "Sugar") == 0) $sugar = 1;
    if(strcasecmp($item, "Cooking Oil") == 0) $oil = 1;
    if(strcasecmp($item, "Toor Dal") == 0) $dal = 1;
    if(strcasecmp($item, "Wheat") == 0) $wheat = 1;
    if(strcasecmp($item, "Kerosene") == 0) $kerosene = 1;
   }

   $conn->query("INSERT INTO ration_items
   (username,rice,sugar,oil,dal,wheat,kerosene,month,year)
   VALUES('$user','$rice','$sugar','$oil','$dal','$wheat','$kerosene','$month','$year')");

    /* SLOT BOOKING */
    $ration  = $_POST['ration_no'];
    $name    = $_POST['family_head'];
    $mobile  = $_POST['mobile'];
    $email   = $_POST['email'];
    $city    = $_POST['city'];
    $village = $_POST['village'];
    $date    = $_POST['date'];
    $slot    = $_POST['time_slot'];

    $itemsStr = implode(",", $items);

    $slotLimit = 3;

    $checkSlot = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE booking_date=? AND time_slot=?");
    $checkSlot->bind_param("ss",$date,$slot);
    $checkSlot->execute();
    $res = $checkSlot->get_result()->fetch_assoc();

    if($res['total'] >= $slotLimit){
        echo "<script>alert('Slot Full');</script>";
    }else{

        $stmt=$conn->prepare("INSERT INTO bookings
        (ration_no,family_head,mobile,email,city,village,booking_date,time_slot,items)
        VALUES (?,?,?,?,?,?,?,?,?)");

        $stmt->bind_param("sssssssss",
        $ration,$name,$mobile,$email,$city,$village,$date,$slot,$itemsStr);

        $stmt->execute();

        echo "<script>
        alert('Booking Successful');
        window.location.href=window.location.href;
        </script>";
    }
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
overflow:hidden;
}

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

.main{
margin-left:220px;
padding:30px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
max-width:900px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.form-group{
display:flex;
flex-direction:column;
}

label{
font-size:13px;
margin-bottom:5px;
}

input{
padding:8px;
border:1px solid #ccc;
border-radius:6px;
}

.dropdown-btn{
background:white;
color:#333;
padding:8px;
border-radius:6px;
cursor:pointer;
text-align:left;
border:1px solid #ccc;
}

.dropdown-content{
display:none;
background:white;
border:1px solid #ccc;
border-radius:6px;
margin-top:5px;
padding:10px;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
}

.dropdown-content label{
display:block;
}

.full{
grid-column:1/3;
}

.submit-btn{
grid-column:1/3;
padding:10px;
background:#8b0000;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
.submit-btn:hover{
background:#600000;
}

.seat-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:12px;
margin-top:10px;
}

.seat{
padding:12px;
text-align:center;
border-radius:8px;
font-size:13px;
font-weight:bold;
}

.available{
background:#28a745;
color:white;
cursor:pointer;
}

.booked{
background:#dc3545;
color:white;
cursor:not-allowed;
}

.available input:checked + span{
outline:3px solid yellow;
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
<a href="user_logout.php">Logout</a><br>
</div>

<div class="main">

<h2 style="text-align:center;">Book Ration Slot</h2>

<form method="post" class="form-grid">

<div class="form-group">
<label>Ration Card Number</label>
<input type="text" name="ration_no" required>
</div>

<div class="form-group">
<label>Family Head Name</label>
<input type="text" name="family_head" required>
</div>

<div class="form-group">
<label>Mobile</label>
<input type="text" name="mobile" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city" required>
</div>

<div class="form-group">
<label>Village</label>
<input type="text" name="village" required>
</div>

<div class="form-group">
<label>Date</label>
<input type="date" name="date" value="<?=date('Y-m-d')?>">
</div>

<div class="form-group">
<label>Select Items</label>

<div class="dropdown-btn" onclick="toggleDropdown()">Select Items</div>

<div class="dropdown-content" id="dropdownContent">
<label><input type="checkbox" name="items[]" value="Rice"> Rice</label>
<label><input type="checkbox" name="items[]" value="Sugar"> Sugar</label>
<label><input type="checkbox" name="items[]" value="Wheat"> Wheat</label>
<label><input type="checkbox" name="items[]" value="Toor Dal"> Toor Dal</label>
<label><input type="checkbox" name="items[]" value="Cooking Oil"> Cooking Oil</label>
<label><input type="checkbox" name="items[]" value="Kerosene"> Kerosene</label>
</div>

</div>

<div class="form-group full">
<label>Select Time Slot</label>

<div class="seat-grid">

<?php
$start=strtotime("15:00");
$end=strtotime("17:00");
$selectedDate=$_POST['date'] ?? date('Y-m-d');
$slotLimit = 3;

while($start<$end){

$slot=date("H:i",$start)."-".date("H:i",$start+900);

// COUNT BOOKINGS
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE booking_date=? AND time_slot=?");
$stmt->bind_param("ss",$selectedDate,$slot);
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['total'];

if($count >= $slotLimit){
    echo "<div class='seat booked'>$slot</div>";
}else{
    echo "<label class='seat available'>
    <input type='radio' name='time_slot' value='$slot' required hidden>
    <span>$slot</span>
    </label>";
}

$start+=900;
}
?>

</div>
</div>

<button type="submit" name="submit" class="submit-btn">SUBMIT</button>

</form>

</div>

<script>
function toggleDropdown(){
    var x = document.getElementById("dropdownContent");
    x.style.display = (x.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>