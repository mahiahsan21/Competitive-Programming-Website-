<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION["user_id"];
$upload_dir = "uploads/";

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (isset($_FILES["profile_pic"]) && $_FILES["profile_pic"]["error"] === 0) {
    $file_tmp = $_FILES["profile_pic"]["tmp_name"];
    $file_name = basename($_FILES["profile_pic"]["name"]);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ["jpg", "jpeg", "png", "gif"];

    if (in_array($file_ext, $allowed_ext)) {
        $new_file_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        $destination = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $destination)) {
            // Save file path in DB
            $conn = new mysqli("localhost", "root", "", "bytewars", 3307);
            if ($conn->connect_error) {
                die("Database connection failed");
            }

            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $destination, $user_id);
            $stmt->execute();
            $stmt->close();
            $conn->close();

            header("Location: profile.php");
            exit;
        } else {
            echo "Failed to upload file.";
        }
    } else {
        echo "Invalid file type. Allowed: jpg, jpeg, png, gif.";
    }
} else {
    echo "No file uploaded or upload error.";
}
?>