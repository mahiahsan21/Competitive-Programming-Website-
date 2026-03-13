<?php  
session_start();
require_once "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in.");
}

$user_id = $_SESSION['user_id'];

// Get POST values safely
$contest_id = $_POST['contest_id'] ?? '';
$problem_index = $_POST['problem_index'] ?? '';
$language = $_POST['language'] ?? '';
$code = $_POST['code'] ?? '';
$stdin = $_POST['stdin'] ?? '';

// If file uploaded, override source code
if (isset($_FILES['code_file']) && $_FILES['code_file']['error'] === 0) {
    $code = file_get_contents($_FILES['code_file']['tmp_name']);
}

// Validate required fields
if (empty($contest_id) || empty($problem_index) || empty($language) || empty($code)) {
    die("Missing input. Make sure your problem link includes ?contest_id=...&problem_index=...");
}

// Language mapping
$language_map = [
    "cpp" => 54,
    "python" => 71,
    "java" => 62
];

if (!isset($language_map[$language])) {
    die("Unsupported language.");
}

$language_id = $language_map[$language];

// Judge0 API submission
$rapidapi_key = "24f8fbfa2cmsh41033f2f323d974p1f13a7jsnf2c53adcb6d6";
$endpoint = "https://judge0-ce.p.rapidapi.com/submissions?base64_encoded=true&wait=false";

$submit_payload = json_encode([
    "language_id" => $language_id,
    "source_code" => base64_encode($code),
    "stdin" => base64_encode($stdin),
    "base64_encoded" => true
]);

$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $submit_payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "content-type: application/json",
    "X-RapidAPI-Host: judge0-ce.p.rapidapi.com",
    "X-RapidAPI-Key: $rapidapi_key"
]);
$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    die("Failed to connect to Judge0 API.");
}

$submit_result = json_decode($response, true);
$token = $submit_result['token'] ?? null;
if (!$token) {
    die("Judge0 submission token not returned.");
}

// Poll for result
$max_attempts = 10;
$attempt = 0;
$result = null;
while ($attempt++ < $max_attempts) {
    sleep(2);
    $status_ch = curl_init("https://judge0-ce.p.rapidapi.com/submissions/$token?base64_encoded=true");
    curl_setopt($status_ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($status_ch, CURLOPT_HTTPHEADER, [
        "X-RapidAPI-Host: judge0-ce.p.rapidapi.com",
        "X-RapidAPI-Key: $rapidapi_key"
    ]);
    $status_response = curl_exec($status_ch);
    curl_close($status_ch);

    $result = json_decode($status_response, true);
    $status_id = $result['status']['id'] ?? 0;
    if ($status_id >= 3) break;
}

// Extract result
$status = $result['status']['description'] ?? "Unknown";
$raw_output = $result['stdout'] ?? $result['compile_output'] ?? $result['stderr'] ?? "No output";
$output = base64_decode($raw_output);
$correct = (stripos($status, 'accepted') !== false) ? 1 : 0;
$execution_time = isset($result['time']) ? floatval($result['time']) : null;

// Save to DB (without submission_time, let MySQL fill it)
$stmt = $conn->prepare("INSERT INTO submissions (user_id, contest_id, problem_index, language, code, output, correct, execution_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("iisissid", $user_id, $contest_id, $problem_index, $language_id, $code, $output, $correct, $execution_time);

if (!$stmt->execute()) {
    error_log("Execute failed: " . $stmt->error);
    die("Failed to save submission.");
}

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submission Result</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        pre { background: #f0f0f0; padding: 15px; border-radius: 5px; }
        .status { font-weight: bold; color: green; }
    </style>
</head>
<body>
    <h3>Submission Result:</h3>
    <p><strong>Status:</strong> <span style='color:blue'><?= htmlspecialchars($status) ?></span></p>
    <p><strong>Execution Time:</strong>
    <?= $execution_time !== null
        ? sprintf("%.3f sec (%s)", $execution_time, gmdate("H:i:s", $execution_time))
        : "--"
    ?>
</p>
    <p><strong>Output:</strong></p>
    <pre><?= htmlspecialchars($output) ?></pre>
    <a href="contestproblem.php?contest_id=<?= urlencode($contest_id) ?>">&larr; Back to Problems</a>
</body>
</html>
