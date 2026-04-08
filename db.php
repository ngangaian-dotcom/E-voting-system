<?php

$conn = new mysqli("localhost","root","","evoting_db");

if($conn->connect_error){
die("Database error");
}

?>