<?php
include 'db_connection.php';

$codeforcesProblems = [
    ['contest_id' => 'cf1001', 'codeforces_id' => '231A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '231B'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '263A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '282A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '69A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '158A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '339A'],
    ['contest_id' => 'cf1001', 'codeforces_id' => '112A']
];

$response = file_get_contents("https://codeforces.com/api/problemset.problems");
$data = json_decode($response, true);

if (!$data || $data['status'] !== 'OK') {
    die("❌ Failed to fetch from Codeforces API.");
}

foreach ($codeforcesProblems as $entry) {
    $cf_id = $entry['codeforces_id'];
    $contestId = $entry['contest_id'];

    if (preg_match('/^(\d+)([A-Z])$/i', $cf_id, $matches)) {
        $contestNumber = $matches[1];
        $index = strtoupper($matches[2]);

        $found = false;
        foreach ($data['result']['problems'] as $problem) {
            if ($problem['contestId'] == $contestNumber && $problem['index'] == $index) {
                $title = $problem['name'];
                $tags = isset($problem['tags']) ? implode(', ', $problem['tags']) : '';

                $stmt = $conn->prepare("INSERT INTO problems (contest_id, title, codeforces_id, is_codeforces, tags) VALUES (?, ?, ?, 1, ?)");
                $stmt->bind_param("ssss", $contestId, $title, $cf_id, $tags);
                $stmt->execute();
                $stmt->close();

                echo "✔ Inserted: $cf_id - $title with tags [$tags]<br>";
                $found = true;
                break;
            }
        }

        if (!$found) {
            echo "❌ Problem not found in API: $cf_id<br>";
        }
    } else {
        echo "❌ Invalid Codeforces problem format: $cf_id<br>";
    }
}

$conn->close();
?>