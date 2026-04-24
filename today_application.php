<?php
session_start();
date_default_timezone_set("Asia/kolkata");
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","ration_db");
if ($conn->connect_error) {
    die("DB Error");
}

/* CHECK-IN ACTION */
if (isset($_GET['checkin_id'])) {
    $id = $_GET['checkin_id'];
    $conn->query("UPDATE bookings SET checkin = 1 WHERE id = '$id'");
    header("Location: today_application.php");
    exit();
}

/* TODAY APPLICATION ONLY */
$result = $conn->query("
    SELECT * FROM bookings 
    WHERE DATE(booking_date) = CURDATE()
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Today Applications</title>

<!-- DATATABLE CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f2f2f2;
}
.header{
    height:70px;
    background:linear-gradient(to bottom,#8b0000,#b22222);
    color:#fff;
    display:flex;
    align-items:center;
    padding:0 20px;
}
.header img{ width:45px; margin-right:15px; }
.header h2{ font-size:18px; margin:0; }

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
.sidebar a:hover{ background:#a40000; }

.main{
    margin-left:220px;
    margin-top:70px;
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th{
    background:#8b0000;
    color:#fff;
    padding:10px;
}
td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
.view-btn{
    background:#8b0000;
    color:#fff;
    padding:6px 12px;
    text-decoration:none;
    border-radius:4px;
}
.checked{
    color:green;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="header">
    <img src="logo.png">
    <h2>SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM</h2>
</div>

<div class="sidebar"><br><br>
    <a href="dashboard.php">Dashboard</a><br><br>
    <a href="total_application.php">Total Application</a><br><br>
    <a href="today_application.php">Today Application</a><br><br>
    <a href="delivery_management.php" onclick="openModal()">Delivery Management</a><br><br>
    <a href="stock_updates.php">Stock updates</a><br><br>
    <a href="notification.php">Notification</a><br><br>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
<h3>Today Applications</h3>

<table id="applicationTable">
<thead>
<tr>
    <th>Name</th>
    <th>Ration No</th>
    <th>Mobile</th>
    <th>Date</th>
    <th>Time Slot</th>
    <th>Check-In</th>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $row['family_head'] ?></td>
    <td><?= $row['ration_no'] ?></td>
    <td><?= $row['mobile'] ?></td>
    <td><?= $row['booking_date'] ?></td>
    <td><?= $row['time_slot'] ?></td>
    <td>
        <?php if($row['checkin'] == 0){ ?>
            <a class="view-btn"
               href="today_application.php?checkin_id=<?= $row['id'] ?>">
               Check In
            </a>
        <?php } else { ?>
            <span class="checked">Checked In</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {
    $('#applicationTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['excel','pdf','print'],
        pageLength: 10
    });
});
</script>

</body>
</html>