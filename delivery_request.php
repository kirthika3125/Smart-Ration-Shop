<?php
date_default_timezone_set("Asia/Kolkata");

/* DB CONNECTION */
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("Database Connection Failed");
}

/* FORM SUBMIT */
if(isset($_POST['submit'])){

$name      = $_POST['name'];
$ration    = $_POST['ration_no'];
$age       = $_POST['age'];
$mobile    = $_POST['mobile'];
$alt       = $_POST['alt_mobile'];
$category  = $_POST['category'];
$address   = $_POST['address'];
$family    = $_POST['family_members'];

$items = "";
if(isset($_POST['items'])){
    $items = implode(",", $_POST['items']);
}

/* INSERT INTO delivery_management */
$stmt = $conn->prepare("INSERT INTO delivery_management
(name,ration_no,age,mobile_no,alt_mobile,category,address,items,family_members)
VALUES (?,?,?,?,?,?,?,?,?)");

$stmt->bind_param("sssssssss",
$name,$ration,$age,$mobile,$alt,$category,$address,$items,$family);

if($stmt->execute()){
    echo "<script>alert('Request Submitted Successfully');</script>";
}else{
    echo "Error: ".$stmt->error;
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
padding:20px;
}

/* FORM GRID */
.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:15px;
}

.full{
grid-column:1 / span 2;
}

.form-group{
display:flex;
flex-direction:column;
}

input,select,textarea{
padding:8px;
border:1px solid #ccc;
border-radius:6px;
}

/* DROPDOWN */
.dropdown{
position:relative;
}

.dropdown-btn{
padding:10px;
border:1px solid #ccc;
border-radius:6px;
background:white;
cursor:pointer;
}

.dropdown-content{
display:none;
position:absolute;
background:white;
border:1px solid #ccc;
width:100%;
max-height:150px;
overflow-y:auto;
border-radius:6px;
z-index:1000;
}

.dropdown-content label{
display:block;
padding:8px;
}

.dropdown-content label:hover{
background:#f1f1f1;
}

/* BUTTON */
.submit-btn{
width:200px;
padding:10px;
background:#8b0000;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
margin-top:15px;
}
.submit-btn:hover{
background:#600000;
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

<h2>Delivery Request Form</h2>

<form method="post">

<div class="form-grid">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Ration Card Number</label>
<input type="text" name="ration_no" required>
</div>

<div class="form-group">
<label>Age</label>
<input type="number" name="age" required>
</div>

<div class="form-group">
<label>Mobile</label>
<input type="text" name="mobile" required>
</div>

<div class="form-group">
<label>Alternate Number</label>
<input type="text" name="alt_mobile">
</div>

<div class="form-group">
<label>Category</label>
<select name="category" required>
<option value="">Select</option>
<option value="70+ Age">70+ Age</option>
<option value="Pregnancy woman">Pregnancy woman</option>
<option value="Differently abled">Differently abled</option>
</select>
</div>

<div class="form-group">
<label>Family Members</label>
<input type="number" name="family_members" required>
</div>

<div class="form-group full">
<label>Address</label>
<textarea name="address" required></textarea>
</div>

<div class="form-group full">
<label>Select Items</label>

<div class="dropdown">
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

</div>

</div>

<button type="submit" name="submit" class="submit-btn">SUBMIT</button>

</form>

</div>

<script>
function toggleDropdown(){
    var box = document.getElementById("dropdownContent");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>