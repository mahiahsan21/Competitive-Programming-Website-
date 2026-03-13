<?php
session_start();
require_once "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$contest_id = $_GET['contest_id'] ?? null;
if (!$contest_id) {
    echo "Contest ID is required.";
    exit();
}

// Fetch contest info from DB
$stmt = $conn->prepare("SELECT * FROM contests WHERE id = ?");
$stmt->bind_param("s", $contest_id);
$stmt->execute();
$result = $stmt->get_result();
$contest = $result->fetch_assoc();
$stmt->close();

if (!$contest) {
    echo "Invalid contest ID.";
    exit();
}

// Validate Codeforces contest ID
$cf_id = intval($contest['codeforces_id'] ?? 0);
if ($cf_id <= 0) {
    echo "This contest does not have a valid Codeforces contest ID.";
    exit();
}

$contest_name = $contest['name'];
$start_time = $contest['start_time'];

// Enforce contest start time
date_default_timezone_set("Asia/Dhaka");
if (strtotime($start_time) > time()) {
    echo "⏳ Contest has not started yet. Please come back at " . $start_time;
    exit();
}

// Prepare API URL to fetch up to 8 problems
$api_url = "https://codeforces.com/api/contest.standings?contestId=$cf_id&from=1&count=8&showUnofficial=true";

// Use cURL to fetch problems
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($response === false || $http_code != 200) {
    echo "Failed to fetch problems from Codeforces. ";
    if ($curl_error) {
        echo "cURL error: " . htmlspecialchars($curl_error);
    } else {
        echo "HTTP status code: " . $http_code;
    }
    exit();
}

$cf_problemset = json_decode($response, true);
if (!$cf_problemset || $cf_problemset['status'] !== 'OK') {
    echo "Invalid response from Codeforces API.";
    exit();
}

$problems = $cf_problemset['result']['problems'] ?? [];

// If less than 8 problems, show a note
if (count($problems) < 8) {
    $note = "⚠️ Note: This contest has only " . count($problems) . " problems available on Codeforces.";
} else {
    $note = "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($contest_name) ?> - Problems</title>
    <link rel="stylesheet" href="contestproblem.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
</head>
<body>
<header>
  <div class="navbar">
    <div class="nav-logo border"><div class="logo"></div></div>
    <div class="panel-deals border">
      <a href="login.html">Login</a> | <a href="register.html">Register</a>
    </div>
  </div>
  <div class="panel">
    <div class="panel-all"><i class="fa-solid fa-bars"></i> All</div>
    <div class="panel-ops">
      <p><a href="index.html">Home</a></p>
      <p><a href="contest.php">Contest</a></p>
      <p>Problem Set</p>
      <p>Rating</p>
      <p>Calendar</p>
      <p>Help</p>
    </div>
    <div class="nav-search border">
      <input placeholder="Search" class="search-input" />
      <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
    </div>
  </div>
</header>

<h2>Problems for Contest: <?= htmlspecialchars($contest_name) ?></h2>

<?php if ($note): ?>
    <p style="color: orange; font-weight: bold;"><?= htmlspecialchars($note) ?></p>
<?php endif; ?>

<p><a href="contestleaderboard.php?contest_id=<?= urlencode($contest_id) ?>">View Leaderboard</a></p>

<table border="1" cellpadding="10">
  <thead>
    <tr>
      <th>Index</th>
      <th>Name</th>
      <th>Tags</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($problems as $problem): ?>
    <tr>
      <td><?= htmlspecialchars($problem['index']) ?></td>
      <td><?= htmlspecialchars($problem['name']) ?></td>
      <td><?= htmlspecialchars(implode(", ", $problem['tags'])) ?></td>
      <td>
        <a href="https://codeforces.com/contest/<?= $cf_id ?>/problem/<?= $problem['index'] ?>" target="_blank">View</a> |
        <a href="submitsolution.html?contest_id=<?= urlencode($contest_id) ?>&problem_index=<?= urlencode($problem['index']) ?>">Submit</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<h3>Your Submissions for This Contest</h3>
<?php
$stmt = $conn->prepare("SELECT problem_index, language, correct, submission_time FROM submissions WHERE contest_id = ? AND user_id = ? ORDER BY submission_time DESC");
$stmt->bind_param("si", $contest_id, $_SESSION['user_id']);
$stmt->execute();
$submissions_result = $stmt->get_result();

if ($submissions_result->num_rows > 0): ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Problem</th>
                <th>Language</th>
                <th>Status</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $submissions_result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['problem_index']) ?></td>
                    <td><?= htmlspecialchars($row['language']) ?></td>
                    <td style="color:<?= $row['correct'] ? 'green' : 'red' ?>;">
                        <?= $row['correct'] ? 'Accepted' : 'Wrong Answer / Error' ?>
                    </td>
                    <td><?= htmlspecialchars($row['submission_time']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No submissions yet.</p>
<?php endif; ?>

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