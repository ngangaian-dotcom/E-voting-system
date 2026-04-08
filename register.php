
<?php
include 'config.php';
if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
if(!preg_match('/^[0-9]+$/', $phone)){
    die("Phone number must contain only numbers");
}
$password=md5($_POST['password']);
$otp=rand(100000,999999);
$conn->query("INSERT INTO users(name,email,phone,password,otp) VALUES('$name','$email','$phone','$password','$otp')");
echo "Your OTP is: ".$otp;
header("refresh:3;url=otp_verify.php");
}
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
<h2>Register</h2>
<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" id="phone"
oninput="this.value = this.value.replace(/[^0-9]/g, '')"
pattern="07[0-9]{8}"
placeholder="07XXXXXXXX" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
</div>
