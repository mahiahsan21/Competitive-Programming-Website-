<?php
session_start();
include 'db_connection.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch Codeforces contest data
$codeforces_api = 'https://codeforces.com/api/contest.list';
    $api_response = file_get_contents($codeforces_api);
    $contest_data = json_decode($api_response, true)['result'];
    
    $upcoming_contests = [];
    $past_contests = [];
    
    foreach ($contest_data as $contest) {
        if ($contest['phase'] === 'BEFORE') {
            $upcoming_contests[] = $contest;
        } elseif ($contest['phase'] === 'FINISHED') {
            $past_contests[] = $contest;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bytewars - Contest</title>
    <link rel="stylesheet" href="contest.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<header>
    <div class="navbar">
        <div class="nav-logo border">
            <div class="logo"></div>
        </div>
        <div class="panel-deals border">
        <a href="/Web_CP/logout.php">Logout</a>
        </div>
    </div>
    <div class="panel">
        
        <div class="panel-ops">
            <p><a href="index.php">Home</a></p>
            <p><a href="contest.php">Contest</a></p>
            <p><a href="problemset.html">Problem Set</a></p>
            <p><a href="rating.html">Rating</a></p>
            <p><a href="calender.html">Calendar</a></p>
            <p><a href="help.html">Help</a></p>
        </div>
        <div class="nav-search border">
                <input placeholder="Search" class="search-input">
                <div class="search-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>
    </div>
</header>

<h2>Upcoming Contests (From Codeforces)</h2>
<table border="1">
    <tr>
        <th>Name</th>
        <th>Start</th>
        <th>Duration</th>
        <th>Register</th>
    </tr>
    <?php foreach ($upcoming_contests as $contest): ?>
        <tr>
            <td><?= htmlspecialchars($contest['name']) ?></td>
            <td><?= date('M d, Y H:i', $contest['startTimeSeconds']) ?></td>
            <td><?= gmdate("H:i", $contest['durationSeconds']) ?></td>
            <td><a href="agreement.php?contest_id=cf2101">Register</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Past Contests (From Codeforces)</h2>
<table border="1">
    <tr>
        <th>Name</th>
        <th>Start</th>
        <th>Duration</th>
        <th>Results</th>
    </tr>
    <?php foreach ($past_contests as $contest): ?>
        <tr>
            <td><?= htmlspecialchars($contest['name']) ?></td>
            <td><?= date('M d, Y H:i', $contest['startTimeSeconds']) ?></td>
            <td><?= gmdate("H:i", $contest['durationSeconds']) ?></td>
            <td><a href="https://codeforces.com/contest/<?= $contest['id'] ?>" target="_blank">View</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'footer.php'; ?>

</body>
</html>