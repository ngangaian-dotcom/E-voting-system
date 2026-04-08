<?php
include 'config.php';

// SHOW ERRORS
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// HANDLE VOTING
if(isset($_POST['submit_votes'])){

    $positions = ["President","Governor","Senator"];

    foreach($positions as $position){

        if(isset($_POST[$position])){

            $candidate = $_POST[$position];

            // Check if already voted in this category
            $check = $conn->query("
                SELECT * FROM votes 
                WHERE user_id='$user_id' 
                AND position='$position'
            ");

            if(!$check){
                die("SQL Error: " . $conn->error);
            }

            if($check->num_rows == 0){

                $insert = $conn->query("
                    INSERT INTO votes(user_id, candidate_id, position)
                    VALUES('$user_id', '$candidate', '$position')
                ");

                if(!$insert){
                    die("Insert Error: " . $conn->error);
                }
            }
        }
    }

    echo "<script>alert('Votes submitted successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote</title>
<link rel="stylesheet" href="assets/style.css">

<style>
/* Inline styling for clean UI */
.candidate {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    margin-bottom: 8px;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
}
.candidate:hover {
    background-color: #f0f4ff;
}
.candidate input[type="radio"] {
    transform: scale(1.2);
}
h3 {
    margin-top: 20px;
    color: #2a5298;
}
</style>

</head>

<body>

<div class="container">

<h2>Cast Your Vote</h2>

<form method="POST">

<?php

$positions = ["President","Governor","Senator"];

foreach($positions as $position){

    echo "<h3>$position</h3>";

    $result = $conn->query("SELECT * FROM candidates WHERE position='$position'");

    if(!$result){
        die("SQL Error: " . $conn->error);
    }

    if($result->num_rows == 0){
        echo "No candidates available<br>";
    }

    while($row = $result->fetch_assoc()){

        echo "
        <label class='candidate'>
            <input type='radio' name='$position' value='".$row['id']."' required>
            <span>".$row['name']."</span>
        </label>
        ";
    }

    echo "<hr>";
}
?>

<button type="submit" name="submit_votes">Submit Votes</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>