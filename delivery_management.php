<?php  
session_start();  
$conn = new mysqli("localhost","root","","ration_db");  
if($conn->connect_error){ die("DB Error"); }  

// ===== ADD DELIVERY =====  
if(isset($_POST['add_delivery'])){  
  $name = $_POST['name'];  
  $ration = $_POST['ration_no'];  
  $age = $_POST['age'];  
  $mobile = $_POST['mobile'];  
  $alt = $_POST['alt_mobile'];  
  $category = $_POST['category'];  
  $address = $_POST['address'];  
  $items = $_POST['items'];  

  $stmt = $conn->prepare(
    "INSERT INTO delivery_management
     (name,ration_no,age,mobile_no,alt_mobile,category,address,items,checkin)
     VALUES (?,?,?,?,?,?,?,?,0)"
  );
  $stmt->bind_param("ssisssss",$name,$ration,$age,$mobile,$alt,$category,$address,$items);
  $stmt->execute();
}

// ===== UPDATE DELIVERY =====  
if(isset($_POST['update_delivery'])){  
  $id = $_POST['id'];  
  $name = $_POST['name'];  
  $ration = $_POST['ration_no'];  
  $age = $_POST['age'];  
  $mobile = $_POST['mobile'];  
  $alt = $_POST['alt_mobile'];  
  $category = $_POST['category'];  
  $address = $_POST['address'];  
  $items = $_POST['items'];  

  $stmt = $conn->prepare(
    "UPDATE delivery_management
     SET name=?, ration_no=?, age=?, mobile_no=?, alt_mobile=?, category=?, address=?, items=?
     WHERE id=?"
  );
  $stmt->bind_param("ssisssssi",$name,$ration,$age,$mobile,$alt,$category,$address,$items,$id);
  $stmt->execute();
}

// ===== CHECK IN =====  
if(isset($_POST['update_checkin'])){  
  $id = $_POST['id'];  
  $conn->query("UPDATE delivery_management SET checkin=1 WHERE id=$id");  
}  

$data = $conn->query("SELECT * FROM delivery_management ORDER BY id DESC");  
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Ration Shop</title>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
body{margin:0;font-family:Arial;background:#f5f5f5}

.header{position:fixed;top:0;left:0;width:100%;z-index:1000;}
.sidebar{position:fixed;top:70px;left:0;height:100%;overflow-y:auto;}
.content{margin-left:220px;margin-top:70px;height:calc(100vh - 70px);overflow-y:auto;}

.header{
height:70px;
background:linear-gradient(to bottom,#8b0000,#b22222);
color:#fff;
display:flex;
align-items:center;
padding:0 20px
}

.header img{width:45px;margin-right:15px}
.header h2{font-size:18px;margin:0}

.container{display:flex}

.sidebar{
width:220px;
background:#7a0000;
color:#fff;
min-height:100vh
}

.sidebar a{
display:block;
color:#fff;
padding:12px;
text-decoration:none
}

.sidebar a:hover{background:#a40000}

.content{flex:1;padding:20px}

.btn{
background:#8b1c1c;
color:#fff;
border:none;
padding:8px 14px;
border-radius:4px;
cursor:pointer
}

.top-bar{
display:flex;
align-items:center;
gap:20px;
margin-bottom:10px;
}

.table{
width:100%;
border-collapse:collapse;
margin-top:15px
}

.table th,.table td{
border:1px solid #ccc;
padding:8px;
text-align:center
}

.table th{
background:#8b1c1c;
color:#fff
}

.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.5)
}

.modal-content{
background:#fff;
width:500px;
margin:60px auto;
padding:20px;
border-radius:6px
}

input,select,textarea{
width:100%;
padding:6px;
margin-bottom:8px
}

.checked{
background:#2e8b57;
color:#fff;
padding:5px 10px;
border-radius:4px;
font-weight:bold
}

table.dataTable thead th{
background:#8b1c1c !important;
color:#fff !important
}

.dataTables_wrapper .dt-buttons button{
background:#8b1c1c !important;
color:#fff !important;
border:none;
border-radius:4px
}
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
<a href="#" onclick="openModal()">Delivery Management</a><br><br>
<a href="stock_updates.php">Stock Updates</a><br><br>
<a href="notification.php">Notification</a><br><br>
<a href="logout.php">Logout</a>
</div>

<div class="content">

<h2>Delivery Management</h2>

<div class="top-bar">
<button class="btn" onclick="openModal()">Add</button>
</div>

<table class="table" id="deliveryTable">
<thead>
<tr>
<th>Name</th>
<th>Ration No</th>
<th>Age</th>
<th>Mobile</th>
<th>Alt No</th>
<th>Category</th>
<th>Address</th>
<th>Items</th>
<th>Check In</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while($r=$data->fetch_assoc()){ ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['ration_no'] ?></td>
<td><?= $r['age'] ?></td>
<td><?= $r['mobile_no'] ?></td>
<td><?= $r['alt_mobile'] ?></td>
<td><?= $r['category'] ?></td>
<td><?= $r['address'] ?></td>
<td><?= $r['items'] ?></td>

<td>
<?php if($r['checkin']==0){ ?>
<form method="post">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<button class="btn" name="update_checkin">Check In</button>
</form>
<?php } else { ?>
<span class="checked">Checked In</span>
<?php } ?>
</td>

<td>
<button class="btn"
onclick="editDelivery(
'<?= $r['id'] ?>',
'<?= $r['name'] ?>',
'<?= $r['ration_no'] ?>',
'<?= $r['age'] ?>',
'<?= $r['mobile_no'] ?>',
'<?= $r['alt_mobile'] ?>',
'<?= $r['category'] ?>',
'<?= $r['address'] ?>',
'<?= $r['items'] ?>'
)">Update</button>
</td>

</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<!-- MODAL -->

<div class="modal" id="modal">
<div class="modal-content">

<h3>Add / Update Delivery</h3>

<form method="post">

<input type="hidden" name="id" id="edit_id">

<input name="name" placeholder="Name" required>
<input name="ration_no" placeholder="Ration No" required>
<input name="age" type="number" placeholder="Age" required>
<input name="mobile" placeholder="Mobile" required>
<input name="alt_mobile" placeholder="Alternative Mobile">

<select name="category" required>
<option>70+ Age</option>
<option>Pregnancy Woman</option>
<option>Differently Abled</option>
</select>

<textarea name="address" placeholder="Address"></textarea>

<input name="items" placeholder="Items (Rice, Sugar, Oil...)">

<button class="btn" name="add_delivery" id="saveBtn">Save</button>
<button class="btn" name="update_delivery" id="updateBtn" style="display:none;">Update</button>
<button type="button" class="btn" onclick="closeModal()">Close</button>

</form>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>

$('#deliveryTable').DataTable({
dom:'Bfrtip',
buttons:['excel','pdf','print']
});

function openModal(){
modal.style.display='block';
saveBtn.style.display='inline-block';
updateBtn.style.display='none';
}

function closeModal(){
modal.style.display='none';
}

function editDelivery(id,name,ration,age,mobile,alt,category,address,items){

openModal();

edit_id.value=id;
document.querySelector('[name=name]').value=name;
document.querySelector('[name=ration_no]').value=ration;
document.querySelector('[name=age]').value=age;
document.querySelector('[name=mobile]').value=mobile;
document.querySelector('[name=alt_mobile]').value=alt;
document.querySelector('[name=category]').value=category;
document.querySelector('[name=address]').value=address;
document.querySelector('[name=items]').value=items;

saveBtn.style.display='none';
updateBtn.style.display='inline-block';

}

</script>

</body>
</html>