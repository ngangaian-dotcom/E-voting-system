<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
    <h2>Admin Dashboard</h2>

    <a class="button-link" href="add_election.php">Create Election</a>
    <a class="button-link" href="add_candidate.php">Add Candidate</a>
    <a class="button-link" href="results.php">View Results</a>
    <a class="button-link" href="logout.php">Logout</a>
</div>
</body>
</html>
