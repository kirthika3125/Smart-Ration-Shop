<?php
function status($value){
    if($value == 1){
        return "<span class='tick'>✔</span>";
    }else{
        return "<span class='cross'>✖</span>";
    }
}

session_start();
if(!isset($_SESSION['user'])){
    header("Location:user_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("DB Error");
}

$user = $_SESSION['user'];

/* SEARCH LOGIC */
$search_month = $_GET['month'] ?? '';
$search_year  = $_GET['year'] ?? '';

if($search_month && $search_year){
    $stmt = $conn->prepare("SELECT * FROM ration_items WHERE username=? AND month=? AND year=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("sss",$user,$search_month,$search_year);
}else{
    $stmt = $conn->prepare("SELECT * FROM ration_items WHERE username=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s",$user);
}

$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

/* DEFAULT */
if(!$data){
    $data = [
        "rice"=>0,
        "sugar"=>0,
        "oil"=>0,
        "dal"=>0,
        "wheat"=>0,
        "kerosene"=>0,
        "month"=>date("F"),
        "year"=>date("Y")
    ];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM</title>

<style>
body{
margin:0;
font-family:Arial;
background:#f5f5f5;
}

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
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 0 5px rgba(0,0,0,0.2);
}

th,td{
padding:15px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#8b0000;
color:white;
}

.tick{
color:green;
font-size:22px;
}

.cross{
color:red;
font-size:22px;
}

/* SEARCH BOX (small add only) */
.search-box{
margin-bottom:20px;
background:white;
padding:15px;
box-shadow:0 0 5px rgba(0,0,0,0.2);
}

select,button{
padding:8px;
margin-right:10px;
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
<a href="#">Dashboard</a><br><br>
<a href="book_slot.php">Book Slot</a><br><br>
<a href="delivery_request.php">Delivery Request</a><br><br>
<a href="my_bookings.php">My Bookings</a><br><br>
<a href="queue_status.php">Queue Status</a><br><br>
<a href="user_notification.php">Notifications</a><br><br>
<a href="user_logout.php">Logout</a><br><br>
</div>

<div class="content">

<h2>Monthly Ration Status</h2>

<!-- SEARCH FORM -->
<div class="search-box">
<form method="GET">
<select name="month" required>
<option value="">Select Month</option>
<?php
$months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
foreach($months as $m){
    $selected = ($search_month == $m) ? "selected" : "";
    echo "<option value='$m' $selected>$m</option>";
}
?>
</select>

<select name="year" required>
<option value="">Select Year</option>
<?php
for($y = date("Y"); $y >= 2023; $y--){
    $selected = ($search_year == $y) ? "selected" : "";
    echo "<option value='$y' $selected>$y</option>";
}
?>
</select>

<button type="submit">Search</button>
</form>
</div>

<table>

<tr>
<th>Rice</th>
<th>Sugar</th>
<th>Oil</th>
<th>Dal</th>
<th>Wheat</th>
<th>Kerosene</th>
<th>Month</th>
<th>Year</th>
</tr>

<tr>
<td><?php echo status($data['rice'] ?? 0); ?></td>
<td><?php echo status($data['sugar'] ?? 0); ?></td>
<td><?php echo status($data['oil'] ?? 0); ?></td>
<td><?php echo status($data['dal'] ?? 0); ?></td>
<td><?php echo status($data['wheat'] ?? 0); ?></td>
<td><?php echo status($data['kerosene'] ?? 0); ?></td>
<td><?php echo $data['month']; ?></td>
<td><?php echo $data['year']; ?></td>
</tr>

</table>

</div>

</body>
</html>