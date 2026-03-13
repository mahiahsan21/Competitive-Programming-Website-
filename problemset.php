<?php
session_start();
require_once "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$cf_id = 1529; // You can rotate this or randomize for variety

// Fetch problems from Codeforces API
$url = "https://codeforces.com/api/contest.standings?contestId=$cf_id&from=1&count=8&showUnofficial=true";
$data = json_decode(file_get_contents($url), true);
$problems = $data['status'] === 'OK' ? $data['result']['problems'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Problem Set - Bytewars</title>
    <link rel="stylesheet" href="problemset.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
            <p><strong>Problem Set</strong></p>
            <p><a href="rating.php">Rating</a></p>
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
        <li><a href="#" style="text-decoration: underline;">Problems</a></li>
        <li><a href="submitsolution2.html">Submit Code</a></li>
        <li><a href="contestleaderboard.php">Leaderboard</a></li>
        <li><a href="status.html">Status</a></li>
    </ul>
</div>

<div class="contest-section">
    <h2>Practice Problems from Bytewars Contest <?= $cf_id ?></h2>
    <table>
        <thead>
            <tr>
                <th>Index</th>
                <th>Name</th>
                <th>Tags</th>
                <th>Solve</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($problems as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['index']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars(implode(', ', $p['tags'])) ?></td>
                    <td>
                        <a href="viewproblem.php?contest_id=<?= $cf_id ?>&problem_index=<?= $p['index'] ?>&problem_name=<?= urlencode($p['name']) ?>">Solve</a>
                    </td>
                    
                </tr>
            <?php endforeach; ?>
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