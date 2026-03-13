<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    die("Session expired. Please <a href='login.html'>log in</a> again.");
}

$user_id = $_SESSION["user_id"];

echo "<pre>"; // allow formatted debug output

if (!isset($_FILES['profile_pic'])) {
    die("No file sent.");
}

if ($_FILES['profile_pic']['error'] !== 0) {
    die("Upload error: " . $_FILES['profile_pic']['error']);
}

$target_dir = "uploads/";

if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

$filename = basename($_FILES["profile_pic"]["name"]);
$extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$allowed = ["jpg", "jpeg", "png", "gif"];

if (!in_array($extension, $allowed)) {
    die("Invalid file type: $extension");
}

$new_name = "user_" . $user_id . "_" . time() . "." . $extension;
$target_file = $target_dir . $new_name;

if (!move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
    die("Failed to move uploaded file.");
}

$conn = new mysqli("localhost", "root", "", "bytewars", 3307);
if ($conn->connect_error) {
    die(" Database connection failed.");
}

$stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
$stmt->bind_param("si", $target_file, $user_id);

if ($stmt->execute()) {
    echo "Upload and DB update successful.<br>";
    echo "New file path: $target_file<br>";
    echo "<a href='profile.php'>Go back to profile</a>";
} else {
    echo " DB update failed.";
}
?>