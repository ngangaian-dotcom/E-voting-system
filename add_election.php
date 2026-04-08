<?php
include 'db.php';

if(isset($_POST['create'])){
    $title = $_POST['title'];
    $start = $_POST['start'];
    $end = $_POST['end'];

    $conn->query("INSERT INTO elections (title,start_date,end_date)
                  VALUES ('$title','$start','$end')");
}
?>

<form method="POST">
    <h2>Create Election</h2>
    <input type="text" name="title" placeholder="Election Title" required><br><br>
    <input type="date" name="start" required><br><br>
    <input type="date" name="end" required><br><br>
    <button name="create">Create</button>
</form>