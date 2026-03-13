<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$username = null;

if (isset($_SESSION["user_id"])) {
    $conn = new mysqli("localhost", "root", "", "bytewars", 3306);
    if (!$conn->connect_error) {
        $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION["user_id"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $username = $user['username'] ?? null;
        $stmt->close();
        $conn->close();
    }
}
?>
<header>
    <div class="navbar">
        <div class="nav-logo border">
            <a href="index.php">
                <div class="logo"></div>
            </a>
        </div>
        <div class="panel-deals border">
            <?php if ($username): ?>
                <a href="profile.php" style="color:white; text-decoration:none;">
                    Hello, <?php echo htmlspecialchars($username); ?>
                </a> | <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a> | <a href="register.html">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="panel">
        <div class="panel-ops">
            <p><a href="index.php">Home</a></p>
            <p><a href="contest.php">Contest</a></p>
            <p><a href="problemset.html">Problem Set</a></p>
            <p><a href="rating.php">Rating</a></p>
            <p>Calendar</p>
            <p><a href="help.php">Help</a></p>
        </div>
        <div class="nav-search border">
            <input placeholder="Search" class="search-input">
            <div class="search-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>
    </div>
</header>
