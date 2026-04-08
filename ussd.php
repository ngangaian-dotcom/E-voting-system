<?php
include 'config.php';
$phoneNumber = $_POST["phoneNumber"] ?? ""; // The phone number from the mobile network
$text = $_POST["text"] ?? "";
$level = explode("*", $text);

// 1. Verify if the phone number is registered and verified
$user_query = $conn->query("SELECT id, has_voted FROM users WHERE phone='$phoneNumber' AND verified=1");
$user = $user_query->fetch_assoc();

if(!$user) {
    $response = "END Your phone number is not registered or verified for voting.";
} 
elseif($user['has_voted'] == 1) {
    $response = "END You have already participated in this election.";
} 
else {
    // Standard USSD Menu
    if($text == "") {
        $response = "CON Welcome to eVoting\n1. Vote";
    }
    elseif($text == "1") {
        $candidates = $conn->query("SELECT * FROM candidates");
        $response = "CON Select Candidate\n";
        while($row = $candidates->fetch_assoc()){
            $response .= $row['id'].". ".$row['name']."\n";
        }
    }
    elseif(count($level) == 2 && $level[0] == "1") {
        $candidate_id = $level[1];
        $u_id = $user['id'];
        
        // Record vote and block future attempts
        $conn->query("INSERT INTO votes(user_id, candidate_id) VALUES('$u_id', '$candidate_id')");
        $conn->query("UPDATE users SET has_voted = 1 WHERE id = '$u_id'");
        
        $response = "END Vote submitted successfully. Thank you!";
    }
}

header('Content-type: text/plain');
echo $response;
?>