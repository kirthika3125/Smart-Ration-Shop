<?php
session_start();
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){ die("DB Error"); }

$currentMonth = date('n');
$currentYear  = date('Y');

/* ===== ADD STOCK ===== */
if(isset($_POST['save_stock'])){
    $item     = $_POST['item_name'];
    $total    = $_POST['total_stock'];
    $consumed = $_POST['consumed_stock'];
    $current  = $total - $consumed;
    $month    = $_POST['month'];
    $year     = $_POST['year'];
    $unit     = $_POST['unit'];

    // $stmt = $conn->prepare(
    //     "INSERT INTO stock_updates
    //     (item_name,total_stock,consumed_stock,current_stock, unit,month,year)
    //     VALUES (?,?,?,?,?,?)"
    // );
    // $stmt->bind_param("siiisii",$item,$total,$consumed,$current, $unit,$month,$year);
    // 
    $stmt = $conn->prepare(
    "INSERT INTO stock_updates
    (item_name,total_stock,consumed_stock,current_stock,unit,month,year)
    VALUES (?,?,?,?,?,?,?)"
);
$stmt->bind_param("siiisii",$item,$total,$consumed,$current,$unit,$month,$year);
$stmt->execute();
$stmt->close();
}

/* ===== UPDATE STOCK ===== */
if(isset($_POST['update_stock'])){
    $id       = $_POST['id'];
    $item     = $_POST['item_name'];
    $total    = $_POST['total_stock'];
    $consumed = $_POST['consumed_stock'];
    $current  = $total - $consumed;
    $unit     = $_POST['unit'];

    $stmt = $conn->prepare(
        "UPDATE stock_updates
         SET item_name=?, total_stock=?, consumed_stock=?, current_stock=?, unit=?
         WHERE id=?"
    );
    $stmt->bind_param("siiisi",$item,$total,$consumed,$current, $unit,$id);
    $stmt->execute();
}

/* ===== FETCH CURRENT MONTH ===== */
$stocks = [];
$res = $conn->query(
    "SELECT * FROM stock_updates");
    //  WHERE month=$currentMonth AND year=$currentYear"

if($res){
    while($row=$res->fetch_assoc()){
        $stocks[]=$row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Smart Ration Shop – Stock Updates</title>
<style>
body{margin:0;font-family:Arial;background:#f2f2f2;overflow:hidden;}
.header{
    background:linear-gradient(to bottom,#8b0000,#b22222);
    color:#fff;padding:0px 20px;font-size:20px;font-weight:bold;
    display:flex;align-items:center;height: 70px;
}
.header img{ width:45px; margin-right:15px; }
.header h2{ font-size:18px; margin:0; }
.container{display:flex;}
.sidebar{width:250px;background:#7a0000;color:#fff;min-height:100vh;}
.sidebar a{display:block;color:#fff;padding:15px;text-decoration:none;}
.sidebar a:hover{background:#a40000;}
.main{flex:1;padding:30px;background:#fff;}
.btn{background:#7b0000;color:#fff;border:none;padding:7px 14px;border-radius:4px;cursor:pointer;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ccc;padding:8px;text-align:center;}
th{background:#7b0000;color:#fff;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);}
.modal-content{background:#fff;width:420px;margin:8% auto;padding:20px;border-radius:6px;}
input,select{width:100%;padding:8px;margin:6px 0;}
.norec{color:#b00000;font-weight:bold;margin-top:20px;}
</style>
</head>

<body>
<div class="header">
    <img src="logo.png">
    <h2>SMART RATION SHOP – QUEUE AND DELIVERY MANAGEMENT SYSTEM</h2>
</div>

<div class="container">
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
<h2>Stock Updates</h2>
<button class="btn" onclick="openAdd()">Add Stocks</button>

<?php if(count($stocks)==0){ ?>
<div class="norec">No records found for this month</div>
<?php } else { ?>

<table>
<tr>
<th>Item Name</th>
<th>Total Stock</th>
<th>Stock Consumed</th>
<th>Current Stock</th>
<th>Unit</th>
<th>Action</th>
</tr>

<?php foreach($stocks as $s){ ?>
<tr>
<td><?= $s['item_name'] ?></td>
<td><?= $s['total_stock'] ?></td>
<td><?= $s['consumed_stock'] ?></td>
<td><?= $s['current_stock'] ?></td>
<td><?= $s['unit'] ?></td>
<td>
<button class="btn"
onclick="openUpdate(
'<?= $s['id'] ?>',
'<?= $s['item_name'] ?>',
'<?= $s['total_stock'] ?>',
'<?= $s['consumed_stock'] ?>'
)">Update</button>
</td>
</tr>
<?php } ?>
</table>

<?php } ?>
</div>
</div>

<!-- MODAL -->
<div class="modal" id="stockModal">
<div class="modal-content">
<h3 id="modalTitle"></h3>

<form method="post">
<input type="hidden" name="id" id="sid">

<label>Item Name</label>
<input type="text" name="item_name" id="sitem" required>

<label>Unit</label>
<input type="text" name="unit" id="sunit" readonly>

<label>Total Stock</label>
<input type="number" name="total_stock" id="stotal" required>

<label>Stock Consumed</label>
<input type="number" name="consumed_stock" id="sconsumed" value="0" required>

<div id="monthYear">
<label>Month</label>
<select name="month"><?php for($m=1;$m<=12;$m++) echo "<option>$m</option>"; ?></select>
<label>Year</label>
<select name="year"><?php for($y=2024;$y<=2030;$y++) echo "<option>$y</option>"; ?></select>
</div>

<button class="btn" name="save_stock" id="saveBtn">Save</button>
<button class="btn" name="update_stock" id="updateBtn" style="display:none;">Update</button>
<button type="button" class="btn" onclick="closeModal()">Cancel</button>
</form>
</div>
</div>

<script>

const unitMap = {
    rice: "Kg",
    sugar: "Kg",
    dal: "Kg",
    wheat: "Kg",
    oil: "Litre",
    kerosene: "Litre"
};

document.getElementById("sitem").addEventListener("input", function(){
    let item = this.value.toLowerCase().trim();
    sunit.value = unitMap[item] ?? "";
});

function openAdd(){
document.getElementById('modalTitle').innerText='Add Stock';
saveBtn.style.display='inline-block';
updateBtn.style.display='none';
monthYear.style.display='block';
stockModal.style.display='block';
}

function openUpdate(id,item,total,consumed){
modalTitle.innerText='Update Stock';
sid.value=id;
sitem.value=item;
stotal.value=total;
sconsumed.value=consumed;
saveBtn.style.display='none';
updateBtn.style.display='inline-block';
monthYear.style.display='none';
stockModal.style.display='block';
}

function closeModal(){ stockModal.style.display='none'; }
</script>
</body>
</html>