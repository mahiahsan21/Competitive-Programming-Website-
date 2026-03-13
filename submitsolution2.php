<?php
session_start();
require_once "db_connection.php";

if (!isset($_POST['contest_id'], $_POST['problem_index'], $_POST['code'], $_POST['language_id'])) {
    die("Missing input.");
}

$user_id = $_SESSION['user_id'] ?? 0;
$contest_id = $_POST['contest_id'];
$problem_index = $_POST['problem_index'];
$problem_name = $_POST['problem_name'] ?? '';
$code = $_POST['code'];
$language_id = $_POST['language_id'];
$stdin = $_POST['custom_input'] ?? "";
$time = date('Y-m-d H:i:s');

// 1. Submit to Judge0 to get token
$api_url = "https://judge0-ce.p.rapidapi.com/submissions?base64_encoded=false&wait=false";

$data = array(
    "source_code" => $code,
    "language_id" => (int)$language_id,
    "stdin" => $stdin,
);

$headers = [
    "content-type: application/json",
    "X-RapidAPI-Host: judge0-ce.p.rapidapi.com",
    "X-RapidAPI-Key: 24f8fbfa2cmsh41033f2f323d974p1f13a7jsnf2c53adcb6d6"
];

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);
if (curl_errno($ch)) die("Curl error: " . curl_error($ch));
curl_close($ch);
$submission = json_decode($response, true);

$token = $submission['token'] ?? null;
if (!$token) die("Judge0 submission failed.");

// 2. Poll for result (wait loop)
$status = "Queue";
$output = "";
$execution_time = null;
for ($i = 0; $i < 10; $i++) {
    sleep(2);
    $status_url = "https://judge0-ce.p.rapidapi.com/submissions/{$token}?base64_encoded=false";
    $ch = curl_init($status_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = json_decode(curl_exec($ch), true);
    curl_close($ch);

    $status = $result['status']['description'] ?? 'Unknown';
    if ($status !== 'In Queue' && $status !== 'Processing') {
        $output = $result['stdout'] ?? $result['stderr'] ?? $result['compile_output'] ?? 'No output';
        $execution_time = isset($result['time']) ? floatval($result['time']) : null;
        break;
    }
}

$correct = (stripos($status, 'accepted') !== false) ? 1 : 0;

// Save to DB with execution_time
$stmt = $conn->prepare("INSERT INTO practice_submissions (user_id, contest_id, problem_index, problem_name, language, code, output, correct, submission_time, execution_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisssssisd", $user_id, $contest_id, $problem_index, $problem_name, $language_id, $code, $output, $correct, $time, $execution_time);
$stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submission Result</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        pre { background: #f0f0f0; padding: 15px; border-radius: 5px; }
        .status { font-weight: bold; color: green; }
    </style>
    <link rel="stylesheet" href="submitsolution2.css">
</head>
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
            <p><a href="rating.php">Rating</a></p>
            <p><a href="calender.html">Calender</a></p>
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
        <li><a href="#">Submit Code</a></li>
        <li><a href="contestleaderboard.php">Leaderboard</a></li>
        <li><a href="status.php">Status</a></li>
    </ul>
</div>

<body>
    <h2>Submission Result</h2>
    <p class="status">Verdict: <?= htmlspecialchars($status) ?></p>
    <h4>Output:</h4>
    <pre><?= htmlspecialchars($output) ?></pre>
    <p><strong>Execution Time:</strong> <?= $execution_time !== null ? htmlspecialchars($execution_time . ' sec') : '--' ?></p>
    <a href="problemset.php">← Back to Problem Set</a>
</body>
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
</html>
