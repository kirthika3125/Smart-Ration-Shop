<?php
session_start();

// ================= DB CONNECTION =================
$conn = new mysqli("localhost","root","","ration_db");
if($conn->connect_error){
    die("DB Connection Failed");
}

// ================= LOGIN CHECK =================
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT password FROM admin_login WHERE username=?"
    );
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 1){
        $row = $res->fetch_assoc();

        // if(password_verify($password,$row['password']))
            if($password == $row['password']){
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
            exit();
        }else{
            echo "<script>alert('Wrong Password');</script>";
        }
    }else{
        echo "<script>alert('Invalid Username');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Smart ration shop queen and delevery management system</title>

<style>
*{box-sizing:border-box;font-family:Arial}
body{
  margin:0;
  height:100vh;
  background:linear-gradient(135deg,#f6d365,#fda085);
  display:flex;
  align-items:center;
  justify-content:center;
}
.card{
  width:420px;
  background:#fff;
  padding:20px;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(0,0,0,.2);
}
.logo{text-align:center}
.logo img{height:70px}
h2{
  text-align:center;
  margin:10px 0;
  font-size:18px;
}
label{
  font-size:13px;
  margin-top:10px;
  display:block;
}
input{
  width:100%;
  padding:8px;
  margin-top:4px;
  border:1px solid #ccc;
  border-radius:6px;
}
button{
  width:100%;
  margin-top:15px;
  padding:10px;
  background:#b71c1c;
  color:#fff;
  border:none;
  border-radius:6px;
  font-size:15px;
  cursor:pointer;
}
button:hover{background:#7f0000}
</style>
</head>

<body>
<div class="card">

  <div class="logo">
    <img src="logo.png" alt="Logo">
  </div>

  <h2>
    SMART RATION SHOP<br>
    QUEEN AND DELEVERY MANAGEMENT SYSTEM
  </h2>

  <form method="post">

    <label> Adminname</label>
    <input type="text" name="username" placeholder="admin name" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="create password" required>

    <button type="submit" name="login">LOGIN</button>

  </form>

</div>
</body>
</html>