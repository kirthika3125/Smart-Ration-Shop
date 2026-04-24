<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","ration_db");
if ($conn->connect_error) {
    die("DB Error");
}
$result = $conn->query("SELECT * FROM bookings");
?>

<!DOCTYPE html>
<html>
<head>
<title>Total Applications</title>

<!-- ===== DATATABLE CSS ===== -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
*{
    box-sizing:border-box;
}
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f2f2f2;
    height:100vh;
    overflow:hidden; /* ❌ NO SCROLL */
}

/* ===== HEADER ===== */
.header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:70px;
    background:linear-gradient(to right,#8b0000,#b22222);
    color:#fff;
    display:flex;
    align-items:center;
    padding:0 20px;
    z-index:1000;
}
.header img{
    width:45px;
    margin-right:15px;
}
.header h2{
    font-size:18px;
    margin:0;
}

/* ===== SIDEBAR ===== */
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

/* ===== CONTENT ===== */
.main{
    position:fixed;
    top:70px;
    left:220px;
    width:calc(100% - 220px);
    height:calc(100vh - 70px);
    padding:25px;
    background:#f2f2f2;
    overflow:hidden; /* ❌ NO SCROLL */
}

.main h3{
    margin-top:0;
    color:#8b0000;
}

/* ===== TABLE ===== */
table{
    width:100%;
    background:#fff;
    border-collapse:collapse;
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
    padding:6px 14px;
    text-decoration:none;
    border-radius:6px;
}
.view-btn:hover{
    background:#a40000;
}

</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <img src="logo.png">
    <h2>SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM</h2>
</div>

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
<div class="main">
    <h3>Total Applications</h3>

    <table id="applicationTable">
        <thead>
        <tr>
            <th>Name</th>
            <th>Ration No</th>
            <th>Mobile No</th>
            <th>Date</th>
            <th>Time Slot</th>
            <th>View</th>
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
                <a class="view-btn" href="view_application.php?id=<?= $row['id'] ?>">View</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- ===== DATATABLE JS ===== -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- ===== EXPORT BUTTONS ===== -->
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
        buttons: ['excel', 'pdf', 'print'],
        pageLength: 10,
        scrollY: false,
        scrollX: false
    });
});
</script>

</body>
</html>