<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "bytewars", 3306);
if ($conn->connect_error) {
    die("Database connection failed");
}

$user_id = $_SESSION["user_id"];
$success = $error = "";

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $upload_dir = "uploads/";
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 2 * 1024 * 1024;

    $file_name = basename($_FILES['profile_pic']['name']);
    $file_tmp = $_FILES['profile_pic']['tmp_name'];
    $file_size = $_FILES['profile_pic']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_types)) {
        $error = "Only JPG, JPEG, PNG, GIF files allowed.";
    } elseif ($file_size > $max_size) {
        $error = "File exceeds 2MB limit.";
    } else {
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $new_file_name = "profile_" . $user_id . "_" . time() . "." . $file_ext;
        $target_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $target_path)) {
            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $target_path, $user_id);
            if ($stmt->execute()) {
                $success = "Profile picture updated!";
            } else {
                $error = "Database update failed.";
            }
            $stmt->close();
        } else {
            $error = "File upload failed.";
        }
    }
}

// Fetch user data
$stmt = $conn->prepare("SELECT username, email, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

$username = $user['username'];
$email = $user['email'];
$profile_pic = $user['profile_pic'] ?? 'uploads/default.png';

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
<?php include 'header.php'; ?>

<div class="profile-container">
    <div class="profile-info">
        <h2>Unrated</h2>
        <p><span class="username"><?php echo htmlspecialchars($username); ?></span></p>
        <p><a href="mailto:<?php echo htmlspecialchars($email); ?>" class="email"><?php echo htmlspecialchars($email); ?></a> (not visible)</p>
        <p>Last visit: <span class="online-status">Online now</span></p>
    </div>

    <div class="profile-picture">
        <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture">
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
        <form action="profile.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_pic" accept="image/*" required>
            <button type="submit">Upload</button>
        </form>
        <p>Profile Change</p>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
