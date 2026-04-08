
<?php
include '../config.php';
$sql="SELECT users.name,candidates.name as candidate
FROM votes
JOIN users ON votes.user_id = users.id
JOIN candidates ON votes.candidate_id = candidates.id";
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
echo $row['name']." voted for ".$row['candidate']."<br>";
}
?>
