
<?php
include '../config.php';
if(isset($_POST['login'])){
$username=$_POST['username'];
$password=md5($_POST['password']);
$result=$conn->query("SELECT * FROM admins WHERE username='$username' AND password='$password'");
if($result->num_rows>0){
$_SESSION['admin']=1;
header("Location: admin_dashboard.php");
}else echo "Invalid admin login";
}
?>
<form method="POST">
<input type="text" name="username" placeholder="Admin username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
