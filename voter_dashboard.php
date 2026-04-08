<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'voter'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$election = $conn->query("SELECT * FROM elections LIMIT 1")->fetch_assoc();
$candidates = $conn->query("SELECT * FROM candidates WHERE election_id=".$election['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voter Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
    <h2>Vote in <?= $election['title'] ?></h2>

    <form method="POST" action="vote.php">
        <div class="radio-group">
        <?php while($row=$candidates->fetch_assoc()){ ?>
            <label>
                <input type="radio" name="candidate_id" value="<?= $row['id'] ?>" required>
                <?= $row['name'] ?> (<?= $row['position'] ?>)
            </label>
        <?php } ?>
        </div>

        <button>Submit Vote</button>
    </form>

    <a class="button-link" href="logout.php">Logout</a>
</div>
</body>
</html>