<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_SESSION['user_id']);
    $contest_id = htmlspecialchars($_POST['contest_id']); // e.g., 'cf2101'
    $is_codeforces = isset($_POST['is_codeforces']) ? intval($_POST['is_codeforces']) : 0;

    // If it's a Codeforces contest, fetch and insert contest details
    if ($is_codeforces) {
        $cf_id = substr($contest_id, 2); // get numeric ID, e.g., 2101
        $cf_api = file_get_contents("https://codeforces.com/api/contest.list");
        $cf_data = json_decode($cf_api, true);
        $contest_name = null;

        if ($cf_data && $cf_data['status'] === 'OK') {
            foreach ($cf_data['result'] as $contest) {
                if ($contest['id'] == $cf_id) {
                    $contest_name = $contest['name'];
                    break;
                }
            }
        }

        if ($contest_name) {
            // Check if contest already exists in local database
            $check_stmt = $conn->prepare("SELECT id FROM contests WHERE id = ?");
            $check_stmt->bind_param("s", $contest_id);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows === 0) {
                // Insert contest
                $insert_cf = $conn->prepare("INSERT INTO contests (id, name) VALUES (?, ?)");
                $insert_cf->bind_param("ss", $contest_id, $contest_name);
                $insert_cf->execute();
                $insert_cf->close();
            }

            $check_stmt->close();
        } else {
            die("Failed to retrieve contest information from Codeforces.");
        }
    }

    // Check if user already registered
    $check_stmt = $conn->prepare("SELECT * FROM registrations WHERE user_id = ? AND contest_id = ?");
    $check_stmt->bind_param("is", $user_id, $contest_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo "Already registered. <a href='contest.php'>Go Back</a>";
        exit();
    }

    // Register the user for the contest
    $insert_stmt = $conn->prepare("INSERT INTO registrations (user_id, contest_id) VALUES (?, ?)");
    $insert_stmt->bind_param("is", $user_id, $contest_id);

    if ($insert_stmt->execute()) {
        echo "Successfully registered! <a href='contest.php'>Go Back to Contest</a>";
    } else {
        echo "Registration failed: " . $conn->error;
    }

    $insert_stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>