<?php
// Start session (to access session data if needed)
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bytewars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <style>
        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            padding: 12px 16px;
            z-index: 1;
        }

        .dropdown-menu a {
            display: block;
            padding: 6px 0;
            color: black;
            text-decoration: none;
        }

        .dropdown-menu a:hover {
            background-color: #ddd;
        }

        .dropdown-menu.show {
            display: block;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="hero-section"> 
            <div class="hero-msg">
                <p style="text-align: center;">You are on Bytewars. You can do contests and solve practice problems on Bytewars.</p>
            </div> 
        </div> 

        <div class="shop-section">
            <div class="box1 box">
                <div class="box-content">
                    <h2><b>Weekly Coding Challenge</b></h2>
                    <p>Saturday, March 8 — Time: 3.00PM - 6.00PM</p>
                </div>
            </div>
            <div class="box2 box">
                <div class="box-content">
                    <h2><b>Beginners Marathon</b></h2>
                    <p>Sunday, March 9 — Time: 2.00PM - 5.00PM</p>
                </div>
            </div>
            <div class="box3 box">
                <div class="box-content">
                    <h2><b>Recent Activity</b></h2>
                    <p>2 hr ago: User “Codemaster” solved “Two Sum” (Difficulty: Easy)</p>
                    <p>4 hr ago: User “AlogNewbie” failed “Palindrome” (Difficulty: Medium)</p>
                    <p>6 hr ago: User “PythonPro” solved “Dynamic Programming” (Difficulty: Hard)</p>
                </div>
            </div> 
            <div class="box4 box">
                <div class="box-content">
                    <table border="1">
                        <tr>
                            <th>Top Participants</th>
                            <th>Username</th>  
                            <th>Rating</th>                                                 
                            <th>Color</th> 
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>RedWarrior</td>
                            <td>1700</td>
                            <td style="color: brown;">Red</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>GreenHero</td>
                            <td>1600</td>
                            <td style="color: green;">Green</td>
                        </tr>  
                        <tr>
                            <td>3</td>
                            <td>GrayCoder</td>
                            <td>800</td>
                            <td style="color: gray;">Gray</td>
                        </tr>
                    </table>
                </div>
            </div>   
        </div>
    </main>
  <?php include 'footer.php'; ?>
    
</body>
</html>
