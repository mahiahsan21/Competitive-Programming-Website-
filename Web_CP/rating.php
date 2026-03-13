<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating | ByteWars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="rating.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
   
    <?php include 'header.php'; ?>

    <div class="navbar2">
        <ul>
            <li><a href="problemset.php">Problems</a></li>
            <li><a href="submitsolution.php">Submit code</a></li>
            <li><a href="#">Leaderboard</a></li>
            <li><a href="#">Status</a></li>
        </ul>
    </div>
    
    <div class="contest-section">
        <div style="margin-bottom: 20px;">
            <label for="country">Country :</label>
            <select id="country">
                <option>Any country</option>
                <option>Bangladesh</option>
                <option>India</option>
                <option>Pakistan</option>
            </select>
        </div>
    
        <div style="margin-bottom: 20px;">
            <label for="organization">Organization:</label>
            <select id="organization">
                <option>Any Organization</option>
            </select>
        </div>
    
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Username</th>
                    <th>Solved</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>CodeMasterX</td><td>120</td><td>2000</td></tr>
                <tr><td>2</td><td>ByteNinja</td><td>115</td><td>1900</td></tr>
                <tr><td>3</td><td>AlgoKing</td><td>110</td><td>1800</td></tr>
                <tr><td>4</td><td>DebugQueen</td><td>105</td><td>1700</td></tr>
                <tr><td>5</td><td>CyberKnight</td><td>100</td><td>1600</td></tr>
                <tr><td>6</td><td>CodeBlazer</td><td>95</td><td>1500</td></tr>
                <tr><td>7</td><td>LogicGuru</td><td>90</td><td>1400</td></tr>
            </tbody>
        </table>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
