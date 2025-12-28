<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$user = $_SESSION['user'];
$userCheck = mysqli_query($conn, "SELECT voted FROM users WHERE username='$user'");
$row = mysqli_fetch_assoc($userCheck);

if ($row['voted'] == 1) {
    echo "You have already voted.<br>";
    echo "<a href='result.php'>View Results</a>";
    exit;
}

if (isset($_POST['vote'])) {
    $cid = $_POST['candidate'];

    mysqli_query($conn, "UPDATE candidates SET votes=votes+1 WHERE id=$cid");
    mysqli_query($conn, "UPDATE users SET voted=1 WHERE username='$user'");

    header("Location: result.php");
}
?>

<h2>Vote</h2>
<form method="post">
<?php
$candidates = mysqli_query($conn, "SELECT * FROM candidates");
while ($c = mysqli_fetch_assoc($candidates)) {
    echo "<input type='radio' name='candidate' value='{$c['id']}' required> {$c['name']}<br>";
}
?>
<br>
<button name="vote">Submit Vote</button>
</form>
