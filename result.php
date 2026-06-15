<?php
include("../db.php");

$query = "SELECT candidates.name,
candidates.party,
COUNT(votes.candidate_id) as total

FROM votes

JOIN candidates
ON votes.candidate_id=candidates.id

GROUP BY candidate_id
ORDER BY total DESC";

$result = mysqli_query($conn,$query);

$winner = mysqli_fetch_assoc($result);
?>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<h1>Election Results</h1>

<h2>🏆 Winner: <?php echo $winner['name']; ?></h2>
<h3>Party: <?php echo $winner['party']; ?></h3>
<h3>Total Votes: <?php echo $winner['total']; ?></h3>

<hr>

<h2>All Results</h2>

<?php

$result2 = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result2)){

echo "<div class='result-box'>";
echo "<h3>".$row['name']."</h3>";
echo "<p>".$row['party']."</p>";
echo "<b>".$row['total']." votes</b>";
echo "</div>";

}
?>