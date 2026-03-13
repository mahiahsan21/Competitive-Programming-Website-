<?php
session_start();
require_once "db_connection.php";

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$contest_id = $_GET['contest_id'] ?? null;

if (!$contest_id) {
    die("Contest ID is missing.");
}

// Check if already registered
$stmt = $conn->prepare("SELECT * FROM contest_registrations WHERE user_id = ? AND contest_id = ?");
$stmt->bind_param("is", $user_id, $contest_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $message = "You are already registered for this contest.";
} else {
    // Register the user
    $stmt = $conn->prepare("INSERT INTO contest_registrations (user_id, contest_id, registered_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("is", $user_id, $contest_id);
    if ($stmt->execute()) {
        $message = " Successfully registered for contest <strong>$contest_id</strong>!";
    } else {
        $message = "Registration failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Confirmation</title>
    <link rel="stylesheet" href="contest.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<header>
    <div class="navbar">
        <div class="nav-logo border">
            <div class="logo"></div>
        </div>
        <div class="panel-deals border">
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="panel">
        <div class="panel-all">
            <i class="fa-solid fa-bars"></i> All
        </div>
        <div class="panel-ops">
            <p><a href="index.html">Home</a></p>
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

<div class="contest-container">
    <div class="contest-section" style="text-align: center; padding: 50px;">
        <h2><?php echo $message; ?></h2>
        <?php if (strpos($message, 'Successfully') !== false): ?>
            <p><a href="contestproblem.php?contest_id=<?= htmlspecialchars($contest_id) ?>" class="register">➡ Go to Contest</a></p>
        <?php endif; ?>
    </div>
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