<?php
include 'config.php';

// 1. Get total votes cast to calculate percentages
$total_rs = $conn->query("SELECT COUNT(id) as total FROM votes");
$total_data = $total_rs->fetch_assoc();
$total_cast = $total_data['total'] > 0 ? $total_data['total'] : 1; // Avoid division by zero

// 2. Get candidates and their vote counts
$sql = "SELECT candidates.name, candidates.position, COUNT(votes.id) as total_votes
        FROM candidates
        LEFT JOIN votes ON candidates.id = votes.candidate_id
        GROUP BY candidates.id 
        ORDER BY total_votes DESC";
$result = $conn->query($sql);
?>

<link rel="stylesheet" href="assets/style.css">
<div class="container" style="max-width: 600px;"> <h2>Election Results</h2>
    
    <table class="results-table">
        <thead>
            <tr>
                <th>Candidate</th>
                <th>Position</th>
                <th style="width: 40%;">Tally</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): 
                $percent = ($row['total_votes'] / $total_cast) * 100;
            ?>
            <tr>
                <td>
                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                </td>
                <td><small><?php echo htmlspecialchars($row['position']); ?></small></td>
                <td>
                    <span class="vote-count"><?php echo $row['total_votes']; ?> votes</span>
                    <div class="bar-container">
                        <div class="bar-fill" style="width: <?php echo $percent; ?>%;"></div>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" class="admin-link">← Back to Dashboard</a>
    </div>
</div>