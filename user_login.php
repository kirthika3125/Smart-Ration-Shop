<?php
session_start();

$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
die("Database Error");
}

$error="";

if(isset($_POST['login']))
{

$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE username='$username' AND password='$password'";
$result=$conn->query($sql);

if($result->num_rows>0){

$row=$result->fetch_assoc();
$_SESSION['user']=$row['username'];

header("Location: user_dashboard.php");
exit();

}else{
$error="Invalid Username or Password";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Login</title>

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(to right,#f6c48f,#f39c6b);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.login-box{
background:white;
padding:30px;
width:320px;
border-radius:10px;
text-align:center;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

.login-box img{
width:70px;
margin-bottom:10px;
}

h3{
margin-bottom:20px;
font-size:18px;
}

input{
width:100%;
padding:10px;
margin:8px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#e74c3c;
border:none;
color:white;
font-size:16px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#c0392b;
}

a{
text-decoration:none;
font-size:14px;
}

.error{
color:red;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="login-box">

<img src="logo.png">

<h3>SMART RATION SHOP QUEUE AND DELIVERY MANAGEMENT <br> 
SYSTEM</h3>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">LOGIN</button>

<br><br>

<a href="forgot_password.php">Forgot Password?</a>

</form>

</div>

</body>
</html>