
<?php
include 'config.php';
if(isset($_POST['verify'])){
$phone=$_POST['phone'];
$otp=$_POST['otp'];
$result=$conn->query("SELECT * FROM users WHERE phone='$phone' AND otp='$otp'");
if($result->num_rows>0){
$conn->query("UPDATE users SET verified=1 WHERE phone='$phone'");
echo "Verified successfully. Redirecting...";
header("refresh:3;url=login.php");
}else{
echo "Invalid OTP";
}
}
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
<h2>Verify OTP</h2>
<form method="POST">
<input type="text" name="phone" placeholder="Phone">
<input type="text" name="otp" placeholder="OTP">
<button name="verify">Verify</button>
</form>
</div>
