<?php

$conn = new mysqli("localhost","root","","ration_db");

$msg="";

if(isset($_POST['reset']))
{

$username=$_POST['username'];
$newpass=$_POST['newpass'];

$sql="UPDATE users SET password='$newpass' WHERE username='$username'";

if($conn->query($sql)==TRUE){
$msg="Password Updated Successfully";
}else{
$msg="User Not Found";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
</head>

<body style="font-family:Arial;text-align:center;margin-top:100px;">

<h2>Reset Password</h2>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username" required><br><br>

<input type="password" name="newpass" placeholder="New Password" required><br><br>

<button type="submit" name="reset">Reset Password</button>

</form>

<p><?php echo $msg; ?></p>

</body>
</html>