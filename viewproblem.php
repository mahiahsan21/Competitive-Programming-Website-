<?php
if (!isset($_GET['contest_id']) || !isset($_GET['problem_index'])) {
    echo "Missing input.";
    exit;
}

$contestId = $_GET['contest_id'];
$problemIndex = $_GET['problem_index'];
$problemName = $_GET['problem_name'] ?? '';

// Fetch problem list from Codeforces API
$url = "https://codeforces.com/api/contest.standings?contestId=$contestId&from=1&count=100&showUnofficial=true";
$response = file_get_contents($url);
$data = json_decode($response, true);

// Find the problem
$problem = null;
foreach ($data['result']['problems'] as $prob) {
    if ($prob['index'] == $problemIndex) {
        $problem = $prob;
        break;
    }
}

if (!$problem) {
    echo "Problem not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($problem['name']) ?> - Bytewars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="viewproblem.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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
                <p><a href="contest.html">Contest</a></p>
                <p><a href="problemset.php">Problem Set</a></p>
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

    <main class="container">
        <h2>Problem <?= htmlspecialchars($problem['index']) ?>: <?= htmlspecialchars($problem['name']) ?></h2>
        <p><strong>Tags:</strong> <?= htmlspecialchars(implode(", ", $problem['tags'])) ?></p>

        <p><strong>Note:</strong> View the full problem statement on Codeforces:<br>
        <a href="https://codeforces.com/contest/<?= $contestId ?>/problem/<?= $problemIndex ?>" target="_blank">
            Open on Codeforces
        </a></p>

        <div class="submit-form">
            <h3>Submit Your Solution</h3>
            <form method="post" action="submitsolution2.php">
                <input type="hidden" name="contest_id" value="<?= htmlspecialchars($contestId) ?>">
                <input type="hidden" name="problem_index" value="<?= htmlspecialchars($problemIndex) ?>">
                <input type="hidden" name="problem_name" value="<?= htmlspecialchars($problem['name']) ?>">

                <label>Language:</label>
                <select name="language_id" required>
                    <option value="54">C++</option>
                    <option value="50">C</option>
                    <option value="71">Python</option>
                    <option value="62">Java</option>
                    <option value="63">JavaScript</option>
                </select>

                <label>Your Code:</label>
                <textarea name="code" rows="12" placeholder="Write your solution here..." required></textarea>

                <label>Custom Input (optional):</label>
                <textarea name="custom_input" rows="5" placeholder="Paste input your code expects..."></textarea>

                <input type="submit" value="Submit Code">
            </form>
        </div>
    </main>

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
