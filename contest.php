<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "bytewars";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

date_default_timezone_set('Asia/Dhaka'); // adjust if needed
$current_time = date("Y-m-d H:i:s");

// Fetch upcoming/current contests
$upcoming_sql = "SELECT * FROM contests WHERE end_time > ? ORDER BY start_time ASC";
$stmt_up = $conn->prepare($upcoming_sql);
$stmt_up->bind_param("s", $current_time);
$stmt_up->execute();
$upcoming = $stmt_up->get_result();

// Fetch past contests
$past_sql = "SELECT * FROM contests WHERE end_time <= ? ORDER BY start_time DESC";
$stmt_past = $conn->prepare($past_sql);
$stmt_past->bind_param("s", $current_time);
$stmt_past->execute();
$past = $stmt_past->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bytewars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="contest.css">
</head>
<body>
    <!-- header here as before -->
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
                <p><a href="index.php">Home</a></p>
                <p><a href="contest.php">Contest</a></p>
                <p><a href="problemset.php">Problem Set</a></p>
                <p><a href="rating.php">Rating</a></p>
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
        <!-- Current or Upcoming Contests -->
        <div class="contest-section">
            <h2>Current or upcoming contests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Start</th>
                        <th>Duration</th>
                        <th>Remaining time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $upcoming->fetch_assoc()): ?>
                        <?php
                            $start = new DateTime($row['start_time']);
                            $end = new DateTime($row['end_time']);
                            $now = new DateTime();
                            $duration = $start->diff($end);
                            $remaining = $now->diff($start);
                            $remaining_str = $start > $now
                                ? $remaining->format('%hh %im %ss')
                                : "Started";
                        ?>
                        <tr>
                            <td><a href="contestproblem.php?contest_id=<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a></td>
                            <td><?= date("M/d/Y H:i", strtotime($row['start_time'])) ?> UTC+6</td>
                            <td><?= $duration->format('%H:%I') ?></td>
                            <td><?= $remaining_str ?> 
                                <a href="registercontest.php?contest_id=<?= $row['id'] ?>" class="register">Register</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Past Contests -->
        <div class="contest-section">
            <h2>Past contests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Started</th>
                        <th>Duration</th>
                        <th>Total Participants</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $past->fetch_assoc()): ?>
                        <?php
                            $start = new DateTime($row['start_time']);
                            $end = new DateTime($row['end_time']);
                            $duration = $start->diff($end);

                            // Count registered participants (correct table name)
                            $contest_id = $row['id'];
                            $count_sql = "SELECT COUNT(*) as total FROM contest_registrations WHERE contest_id = ?";
                            $count_stmt = $conn->prepare($count_sql);
                            $count_stmt->bind_param("i", $contest_id);
                            $count_stmt->execute();
                            $count_result = $count_stmt->get_result()->fetch_assoc();
                            $total_participants = $count_result['total'];
                        ?>
                        <tr>
                            <td><a href="contestproblem.php?contest_id=<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a></td>
                            <td><?= date("M/d/Y H:i", strtotime($row['start_time'])) ?> UTC+6</td>
                            <td><?= $duration->format('%H:%I') ?></td>
                            <td><?= $total_participants ?></td>
                            <td><a href="contestleaderboard.php?contest_id=<?= $row['id'] ?>" class="result">Final standings</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- footer here as before -->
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

<?php
$stmt_up->close();
$stmt_past->close();
$conn->close();
?>
