<?php
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<script>alert('✅ Profile picture updated successfully!');</script>";
}
?>
<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "bytewars", 3307);
if ($conn->connect_error) {
    die("Database connection failed");
}

// Fetch user data
$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT username, email, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$username = $user['username'];
$email = $user['email'];
$profile_pic = $user['profile_pic'] ?? 'uploads/default.png';

// Fetch rating
$rating_stmt = $conn->prepare("
    SELECT COALESCE(SUM(s.correct), 0) * 10 + 1200 AS rating
    FROM submissions s
    WHERE s.user_id = ? AND s.correct = 1
");
$rating_stmt->bind_param("i", $user_id);
$rating_stmt->execute();
$rating_result = $rating_stmt->get_result();
$rating_row = $rating_result->fetch_assoc();
$rating = $rating_row['rating'] ?? 'Unrated';

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Bytewars</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .profile-picture img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
    </style>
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
            <div class="panel-all"><i class="fa-solid fa-bars"></i> All</div>
            <div class="panel-ops">
                <p><a href="index.html">Home</a></p>
                <p><a href="contest.php">Contest</a></p>
                <p><a href="problemset.html">Problem Set</a></p>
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

    <div class="profile-container">
    <div class="profile-info">
        <h2><?php echo htmlspecialchars($rating); ?></h2>
        <p><span class="username"><?php echo htmlspecialchars($username); ?></span></p>
        <p><a href="mailto:<?php echo htmlspecialchars($email); ?>" class="email"><?php echo htmlspecialchars($email); ?></a> (not visible)</p>
        <p>Last visit: <span class="online-status">Online now</span></p>
    </div>

    <div class="profile-picture">
    <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture">
    
    <!-- Start fresh working form -->
    <form action="upload_profile.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_pic" accept="image/*" required><br><br>
        <button type="submit">Upload</button>
    </form>
    <p>Profile Change</p>
</div>
</div>


    <footer>
        <div class="foot-panel1">Back to Top</div>
        <div class="foot-panel2">
            <ul><p>Get to Know Us</p><a>Careers</a><a>Blog</a><a>About Bytewars</a></ul>
            <ul><p>Connect With Us</p><a>Facebook</a><a>Twitter</a><a>LinkedIn</a></ul>
            <ul><p>Make Money with Us</p><a>Sell on Bytewars</a><a>Affiliate Program</a></ul>
            <ul><p>Let Us Help You</p><a>Support</a><a>FAQ</a><a>Terms</a></ul>
        </div>
        <div class="foot-panel4">
            <div class="pages"><a>Conditions of Use</a><a>Privacy Notice</a></div>
            <div class="copyright">© 2025 Bytewars, All rights reserved.</div>
        </div>
    </footer>
</body>
</html>