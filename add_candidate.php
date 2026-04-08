<?php
include 'db.php';

$elections = $conn->query("SELECT * FROM elections");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $position = $_POST['position'];
    $election_id = $_POST['election_id'];

    $conn->query("INSERT INTO candidates (name,position,election_id)
                  VALUES ('$name','$position','$election_id')");
}
?>

<form method="POST">
    <h2>Add Candidate</h2>

    <select name="election_id">
        <?php while($row=$elections->fetch_assoc()){ ?>
            <option value="<?= $row['id'] ?>">
                <?= $row['title'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="text" name="name" placeholder="Candidate Name" required><br><br>
    <input type="text" name="position" placeholder="Position" required><br><br>
    <button name="add">Add</button>
</form>