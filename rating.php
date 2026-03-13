<?php
require_once "db_connection.php";

// Fetch user solve count and calculate rating
$sql = "
    SELECT u.username, COUNT(s.id) AS solve, 
           COALESCE(SUM(s.correct), 0) * 10 + 1200 AS rating
    FROM users u
    LEFT JOIN submissions s ON u.id = s.user_id AND s.correct = 1
    GROUP BY u.id
    ORDER BY rating DESC
";

$result = $conn->query($sql);
$rank = 1;
$rows = "";

while ($row = $result->fetch_assoc()) {
    $rows .= "<tr>
        <td>{$rank}</td>
        <td>{$row['username']}</td>
        <td>{$row['solve']}</td>
        <td>{$row['rating']}</td>
    </tr>";
    $rank++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rating - Bytewars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="rating.css">
</head>
<body>
<header>
    <div class="navbar">
        <div class="nav-logo border"><div class="logo"></div></div>
        <div class="panel-deals border"><a href="logout.php">Logout</a></div>
    </div>
    <div class="panel">
        <div class="panel-all"><i class="fa-solid fa-bars"></i> All</div>
        <div class="panel-ops">
            <p><a href="index.php">Home</a></p>
            <p><a href="contest.php">Contest</a></p>
            <p><a href="problemset.php">Problem Set</a></p>
            <p>Rating</p>
            <p><a href="calender.html">Calendar</a></p>
            <p><a href="help.html">Help</a></p>
        </div>
        <div class="nav-search border">
            <input placeholder="Search" class="search-input">
            <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        </div>
    </div>
</header>

<div class="navbar2">
    <ul>
        <li><a href="problemset.php">Problems</a></li>
        <li><a href="submitsolution.php">Submit code</a></li>
        <li><a href="contestleaderboard.php">Leaderboard</a></li>
        <li><a href="status.html">Status</a></li>
    </ul>
</div>

<div class="contest-section">
    <!-- <div style="margin-bottom: 20px;">
        <label for="country">Country :</label>
        <select id="country"><option>Any country</option></select>
    </div>
    <div style="margin-bottom: 20px;">
        <label for="organization">Organization:</label>
        <select id="organization"><option>Any Organization</option></select>
    </div> -->

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Username</th>
                <th>Solved</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            <?= $rows ?>
        </tbody>
    </table>
</div>

<footer>
    <div class="foot-panel1">Back to Top</div>
    <div class="foot-panel2">
        <ul>
            <p>Get to Know Us</p>
            <a>Careers</a><a>Blog</a><a>About Bytewars</a><a>Investor Relations</a><a>Devices</a><a>Research</a>
        </ul>
        <ul>
            <p>Connect With Us</p>
            <a>Facebook</a><a>Twitter</a><a>LinkedIn</a>
        </ul>
        <ul>
            <p>Make Money with Us</p>
            <a>Sell on Bytewars</a><a>Affiliate Program</a>
        </ul>
        <ul>
            <p>Let Us Help You</p>
            <a>Support</a><a>FAQ</a><a>Terms</a>
        </ul>
    </div>
    <div class="foot-panel4">
        <div class="pages">
            <a>Conditions of Use</a><a>Privacy Notice</a><a>Your Ads Privacy Choices</a>
        </div>
        <div class="copyright">© 2025 Bytewars, All rights reserved.</div>
    </div>
</footer>
</body>
</html>