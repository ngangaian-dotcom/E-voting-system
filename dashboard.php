
<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
    <span class="verified-badge">✓ Verified Voter</span>
<h2>Voting Dashboard</h2>
<a href="vote.php">Vote Now</a><br>
<a href="results.php">View Results</a><br>
<a href="logout.php">Logout</a>
</div>
