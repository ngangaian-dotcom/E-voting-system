<!DOCTYPE html>
<html>
<head>
<title>USSD Simulator</title>
<style>
body{
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.phone{
background:#000;
padding:20px;
width:300px;
border-radius:20px;
color:white;
}

.screen{
background:#e6ffe6;
color:black;
padding:10px;
height:150px;
margin-bottom:10px;
}

input{
width:100%;
padding:10px;
}
</style>
</head>

<body>

<div class="phone">

<div class="screen">

<?php

if(!isset($_POST['text'])){

echo "Welcome to E-Voting\n";
echo "<br>1. Register";
echo "<br>2. Vote";
echo "<br>3. Results";

}

else if($_POST['text']=="2"){

echo "Select Candidate<br>";
echo "1. Candidate A<br>";
echo "2. Candidate B";

}

else if($_POST['text']=="2*1"){

echo "Vote submitted successfully.";

}

?>

</div>

<form method="POST">
<input type="text" name="text" placeholder="Enter option e.g 2">
</form>

</div>

</body>
</html>