<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check for contest ID
if (!isset($_GET['contest_id'])) {
    die("Invalid contest ID.");
}

$contest_id = htmlspecialchars($_GET['contest_id']);
$is_codeforces = false;
$contest_name = "Unknown Contest";

// Detect Codeforces contests
if (strpos($contest_id, 'cf') === 0) {
    $is_codeforces = true;
    $cf_id = substr($contest_id, 2);

    // Fetch contest list from Codeforces API
    $cf_api_url = "https://codeforces.com/api/contest.list";
    $cf_data = json_decode(file_get_contents($cf_api_url), true);

    if ($cf_data && $cf_data['status'] === 'OK') {
        foreach ($cf_data['result'] as $contest) {
            if ($contest['id'] == $cf_id) {
                $contest_name = $contest['name'];
                break;
            }
        }
    }
} else {
    // Local contest (in your database)
    include 'db_connection.php';
    $stmt = $conn->prepare("SELECT name FROM contests WHERE id = ?");
    $stmt->bind_param("i", $contest_id);
    $stmt->execute();
    $stmt->bind_result($contest_name);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register for Contest</title>
    <link rel="stylesheet" href="registercontest.css">
</head>
<body>

<div class="parent">
    <h2>Register for: <?= htmlspecialchars($contest_name) ?></h2>

    <div class="agreement-container">
        <textarea class="txtarea" readonly>
        Welcome to the contest. Please agree to the rules before registering.
        </textarea>
    </div>

    <form action="registercontest.php" method="POST" onsubmit="return validateForm();">
        <input type="hidden" name="contest_id" value="<?= htmlspecialchars($contest_id) ?>">
        <input type="hidden" name="is_codeforces" value="<?= $is_codeforces ? 1 : 0 ?>">
        
        <div class="check-section">
            <label class="chk">
                <input type="checkbox" name="agree" id="agree">
                <span>I agree to the above Terms and Conditions</span>
            </label>
            <button type="submit" class="register">
                <?= $is_codeforces ? 'Register (Codeforces)' : 'Register' ?>
            </button>
        </div>
    </form>
</div>

<script>
function validateForm() {
    const checkbox = document.getElementById("agree");
    if (!checkbox.checked) {
        alert("You must agree to the terms to register.");
        return false;
    }
    return true;
}
</script>

</body>
</html>