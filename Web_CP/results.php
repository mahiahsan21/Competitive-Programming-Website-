<?php
if (!isset($_GET['contest_id'])) {
    echo "No contest selected.";
    exit();
}

$contest_id = intval($_GET['contest_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contest Results</title>
</head>
<body>
    <h2>Results for Contest #<?= $contest_id ?></h2>
    <p>Results will be shown here. (You can implement leaderboard, standings, etc.)</p>
    <a href="contest.php">Back to Contest List</a>
</body>
</html>