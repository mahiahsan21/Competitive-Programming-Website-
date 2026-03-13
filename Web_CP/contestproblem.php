<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$contest_id = $_GET['contest_id'] ?? 'cf2101';
$user_id = $_SESSION['user_id'];

// Check user registration (VARCHAR contest_id)
$stmt = $conn->prepare("SELECT * FROM registrations WHERE user_id=? AND contest_id=?");
$stmt->bind_param("is", $user_id, $contest_id); // 'i' for user_id, 's' for contest_id
$stmt->execute();
if ($stmt->get_result()->num_rows == 0) {
    die("You are not registered for this contest.");
}

// Check contest start
$contest_query = $conn->prepare("SELECT * FROM contests WHERE id = ?");
$contest_query->bind_param("s", $contest_id); // 's' for string
$contest_query->execute();
$contest_data = $contest_query->get_result()->fetch_assoc();

$current_time = new DateTime("now", new DateTimeZone("Asia/Dhaka"));
$start_time = new DateTime($contest_data['start_time'], new DateTimeZone("Asia/Dhaka"));
if ($current_time < $start_time) {
    die("Contest hasn't started yet.");
}

// Fetch problems
$problems = $conn->prepare("SELECT * FROM problems WHERE contest_id=?");
$problems->bind_param("s", $contest_id); // 's' for string
$problems->execute();
$result = $problems->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bytewars Contest Problems</title>
    <link rel="stylesheet" href="contestproblem.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<body>
    <!-- Same navbar and layout as your HTML -->
    <header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>
            <div class="panel-deals border">
                <a href="login.html">Login</a> | <a href="register.html">Register</a>
            </div>
        </div>
        <div class="panel">
            <div class="panel-all">
                <i class="fa-solid fa-bars"></i> All
            </div>
            <div class="panel-ops">
                <p><a href="index.html">Home</a></p>
                <p><a href="contest.html">Contest</a></p>
                <p>Problem Set</p>
                <p>Rating</p>
                <p>Calendar</p>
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

    <div class="contest-container">
        <div class="contest-section">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Total Participants</th>
                        <th>Submit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><a href="problem.php?pid=<?= $row['id'] ?>"><?= $row['title'] ?></a></td>
                        <td><?= isset($row['tags']) ? htmlspecialchars($row['tags']) : 'No tags' ?></td>
<td><?= isset($row['total_participants']) ? $row['total_participants'] : 'N/A' ?></td>
                        <td><a href="submit.php?pid=<?= $row['id'] ?>"><i class="fa-solid fa-gear"></i></a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Same footer -->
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