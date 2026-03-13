<?php
session_start();
include 'db_connection.php'; // ← make sure this connects $conn to MySQL

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Validate input
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $problem_id = intval($_POST['problem']);
    $language = $_POST['language'];
    $code = trim($_POST['code']);

    if (empty($problem_id) || empty($language) || empty($code)) {
        die("All fields except file are required.");
    }

    // Optional file upload
    $filename = "";
    if (!empty($_FILES['file']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = $target_dir . basename($_FILES["file"]["name"]);

        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $filename)) {
            die("File upload failed.");
        }
    }

    // Save submission
    $stmt = $conn->prepare("INSERT INTO submissions (user_id, problem_id, language, code, file_path, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iisss", $user_id, $problem_id, $language, $code, $filename);
    if ($stmt->execute()) {
        echo "<script>alert('Submission successful!'); window.location.href='contestproblem.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>