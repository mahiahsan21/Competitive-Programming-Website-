<?php
session_start();
require_once "db_connection.php";

// Fetch contest submissions
$contest_sql = "SELECT u.username, s.submission_time, s.problem_index, s.language, s.execution_time, s.correct
                FROM submissions s
                JOIN users u ON s.user_id = u.id
                ORDER BY s.submission_time DESC";
$contest_result = $conn->query($contest_sql);

// Fetch practice submissions
$practice_sql = "SELECT u.username, ps.submission_time, ps.problem_index, ps.problem_name, ps.language, ps.execution_time, ps.correct
                 FROM practice_submissions ps
                 JOIN users u ON ps.user_id = u.id
                 ORDER BY ps.submission_time DESC";
$practice_result = $conn->query($practice_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status - Bytewars</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .accepted { color: green; font-weight: bold; }
        .wrong { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h2>Contest Submissions</h2>
<table>
    <tr>
        <th>Username</th>
        <th>Problem</th>
        <th>Submission Time</th>
        <th>Execution Time</th>
        <th>Verdict</th>
    </tr>
    <?php if ($contest_result->num_rows > 0): ?>
        <?php while($row = $contest_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['problem_index']) ?></td>
                <td><?= date("M/d/Y H:i:s", strtotime($row['submission_time'])) ?></td>
                <td><?= $row['execution_time'] !== null ? $row['execution_time'] . 's' : '--' ?></td>
                <td class="<?= $row['correct'] ? 'accepted' : 'wrong' ?>">
                    <?= $row['correct'] ? 'Accepted' : 'Wrong' ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No contest submissions found.</td></tr>
    <?php endif; ?>
</table>

<h2>Practice Submissions</h2>
<table>
    <tr>
        <th>Username</th>
        <th>Problem</th>
        <th>Problem Name</th>
        <th>Submission Time</th>
        <th>Execution Time</th>
        <th>Verdict</th>
    </tr>
    <?php if ($practice_result->num_rows > 0): ?>
        <?php while($row = $practice_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['problem_index']) ?></td>
                <td><?= htmlspecialchars($row['problem_name']) ?></td>
                <td><?= date("M/d/Y H:i:s", strtotime($row['submission_time'])) ?></td>
                <td><?= $row['execution_time'] !== null ? $row['execution_time'] . 's' : '--' ?></td>
                <td class="<?= $row['correct'] ? 'accepted' : 'wrong' ?>">
                    <?= $row['correct'] ? 'Accepted' : 'Wrong' ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">No practice submissions found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
