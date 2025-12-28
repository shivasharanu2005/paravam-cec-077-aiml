<?php
include 'db.php';
?>

<h2>Voting Results</h2>

<?php
$result = mysqli_query($conn, "SELECT * FROM candidates");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " - Votes: " . $row['votes'] . "<br>";
}
?>

<br>
<a href="logout.php">Logout</a>
