<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "bytewars";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get contest_id from query parameter
$contest_id = isset($_GET['contest_id']) ? intval($_GET['contest_id']) : 0;

// Get contest start time
$start_time = null;
$start_sql = "SELECT start_time FROM contests WHERE id = ?";
$stmt = $conn->prepare($start_sql);
$stmt->bind_param("i", $contest_id);
$stmt->execute();
$stmt->bind_result($start_time);
$stmt->fetch();
$stmt->close();

if (!$start_time) {
    die("Invalid contest ID or missing start time.");
}

// Fetch leaderboard data with rating and correct time calculation
$sql = "
SELECT 
    u.username,
    u.rating,
    COUNT(*) AS total_solved,
    SUM(TIMESTAMPDIFF(SECOND, c.start_time, s.first_correct_submission)) AS total_time_sec
FROM (
    SELECT user_id, problem_index, MIN(submission_time) AS first_correct_submission
    FROM submissions
    WHERE correct = 1 AND contest_id = ?
    GROUP BY user_id, problem_index
) s
JOIN users u ON s.user_id = u.id
JOIN contests c ON c.id = ?
WHERE s.first_correct_submission >= c.start_time AND (c.end_time IS NULL OR s.first_correct_submission <= c.end_time)
GROUP BY s.user_id
ORDER BY total_solved DESC, total_time_sec ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $contest_id, $contest_id);
$stmt->execute();
$result = $stmt->get_result();

$rank = 1;
$leaderboardRows = "";

while ($row = $result->fetch_assoc()) {
    $total_time_sec = isset($row['total_time_sec']) ? (int)$row['total_time_sec'] : 0;
    $timeMin = floor($total_time_sec / 60);
    $timeSec = $total_time_sec % 60;
    $rating = htmlspecialchars($row['rating']);

    $leaderboardRows .= "<tr>
        <td>$rank</td>
        <td>" . htmlspecialchars($row['username']) . "</td>
        <td>$rating</td>
        <td>{$row['total_solved']}</td>
        <td>{$timeMin} mins {$timeSec} sec</td>
    </tr>";
    $rank++;
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contest Leaderboard</title>
    <link rel="stylesheet" href="contestleaderboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<header>
    <div class="navbar">
        <div class="nav-logo border">
            <div class="logo"></div>
        </div>
        <div class="panel-deals border">
            <a href="index.php">Logout</a>
        </div>
    </div>
    <div class="panel">
        <div class="panel-all">
            <i class="fa-solid fa-bars"></i> All
        </div>
        <div class="panel-ops">
            <p><a href="index.html">Home</a></p>
            <p><a href="contest.php">Contest</a></p>
            <p><a href="problemset.php">Problem Set</a></p>
            <p><a href="rating.php">Rating</a></p>
            <p><a></a>Calendar</p>
            <p>Help</p>
        </div>
        <div class="nav-search border">
            <input placeholder="Search" class="search-input">
            <div class="search-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>
    </div>
</header>

<div class="navbar2">
    <ul>
        <li><a href="contestproblem.php?contest_id=<?= $contest_id ?>">Problems</a></li>
        <li><a href="submitsolution.html?contest_id=<?= $contest_id ?>">Submit Code</a></li>
        <li><a href="contestleaderboard.php?contest_id=<?= $contest_id ?>" style="text-decoration: underline;">Leaderboard</a></li>
        <li><a href="status.html">Status</a></li>
    </ul>
</div>

<div class="contest-section">
    <h2>Contest Leaderboard</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Rating</th>
                <th>Total Problems Solved</th>
                <th>Total Time</th>
            </tr>
        </thead>
        <tbody>
            <?= $leaderboardRows ?: "<tr><td colspan='5'>No submissions yet.</td></tr>" ?>
        </tbody>
    </table>
</div>

<footer>
    <div class="foot-panel1">Back to Top</div>
    <div class="foot-panel2">
        <ul>
            <p>Get to Know Us</p>
            <a>Careers</a>
            <a>Blog</a>
            <a>About Bytewars</a>
            <a>Investor Relations</a>
            <a>Devices</a>
            <a>Research</a>
        </ul>
        <ul>
            <p>Connect With Us</p>
            <a>Facebook</a>
            <a>Twitter</a>
            <a>LinkedIn</a>
        </ul>
        <ul>
            <p>Make Money with Us</p>
            <a>Sell on Bytewars</a>
            <a>Affiliate Program</a>
        </ul>
        <ul>
            <p>Let Us Help You</p>
            <a>Support</a>
            <a>FAQ</a>
            <a>Terms</a>
        </ul>
    </div>
    <div class="foot-panel4">
        <div class="pages">
            <a>Conditions of Use</a>
            <a>Privacy Notice</a>
            <a>Your Ads Privacy Choices</a>
        </div>
        <div class="copyright">
            © 2025 Bytewars, All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>