
<?php
include 'config.php';
if(isset($_POST['login'])){
$email = $_POST['email'];
$password = md5($_POST['password']);
$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password' AND verified=1");
if($result->num_rows>0){
$user = $result->fetch_assoc();
$_SESSION['user_id']=$user['id'];
header("Location: dashboard.php");
}else{
echo "Invalid login or not verified";
}
}
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
<a href="register.php">Register</a>
</div>
