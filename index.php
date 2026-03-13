<?php
// Start session if needed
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
    <header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>
            <div class="panel-deals border">
                <a href="login.html">Login</a> | <a href="register.html">Register</a>
            </div>
        </div>
        <div class="panel">
            <div class="panel-all" onclick="toggleDropdown()">
                <i class="fas fa-bars"></i> All
            </div>

            <!-- Dropdown menu -->
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="index.php">Home</a>
                <a href="contest.php">Contest</a>
                <a href="problemset.php">Problem Set</a>
                <a href="rating.php">Rating</a>
                <a href="calendar.php">Calendar</a>
                <a href="help.php">Help</a>
            </div>

            <div class="panel-ops">
                <p><a href="index.php">Home</a></p>
                <p><a href="contest.php">Contest</a></p>
                <p>Problem Set</p>
                <p>Rating</p>
                <p>Calendar</p>
                <p><a href="help.php">Help</a> </p>
            </div>
            <div class="nav-search border">
                <input placeholder="Search" class="search-input">
                <div class="search-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="hero-section"> 
            <div class="hero-msg">
                <p style="text-align: center;">You are on Bytewars. You can do contest and solve practice problems on Bytewars.</p>
            </div> 
        </div> 

        <div class="shop-section">
            <div class="box1 box">
                <div class="box-content">
                    <h2><b>Weekly Coding Challenge</b></h2>
                     <p>Tuesday, July 1 — Time: 3.00PM - 6.00PM</p>
                    <p>Wednesday, July 8 — Time: 3.00PM - 6.00PM</p>
                </div>
            </div>
            <div class="box2 box">
                <div class="box-content">
                    <h2><b>Beginners Marathon</b></h2>
                    <p>Sunday, March 9 — Time: 2.00PM - 5.00PM</p>
                    <p>Monday, March 9 — Time: 2.00PM - 5.00PM</p>
                    <p>Tuesday, March 9 — Time: 2.00PM - 5.00PM</p>
                </div>
            </div>
            <div class="box3 box">
                <div class="box-content">
                    <h2><b>Recent Activity</b></h2>
                    <p>2 hr ago: User “Bytewars 8-Problem Contest” solved “Two Sum” (Difficulty: Easy)</p>
                    <p>4 hr ago: User “Bytewars Contest of July” failed “Palindrome” (Difficulty: Medium)</p>
                    <p>6 hr ago: User “Bytewars June Contest no 2 ” solved “Dynamic Programming” (Difficulty: Hard)</p>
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
                            <td>Jakir Ali</td>
                            <td>1260</td>
                            <td style="color: brown;">Red</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>mno21</td>
                            <td>1240</td>
                            <td style="color: green;">Green</td>
                        </tr>  
                        <tr>
                            <td>3</td>
                            <td>modi</td>
                            <td>1230</td>
                            <td style="color: gray;">Gray</td>
                        </tr>
                    </table>
                </div>
            </div>   
        </div>
    </main>

    <footer>
        <div class="foot-panel1">Back to Top</div>
        <div class="foot-panel2">
            <ul>
                <p>Get to Know Us</p>
                <a>Careers</a>
                <a>Blog</a>
                <a>About Bytewars</a>
                <a>Investor Relations</a>
                <a>Devices</a>
                <a>Research</a>
            </ul>
            <ul>
                <p>Connect With Us</p>
                <a>Facebook</a>
                <a>Twitter</a>
                <a>LinkedIn</a>
            </ul>
            <ul>
                <p>Make Money with Us</p>
                <a>Sell on Bytewars</a>
                <a>Affiliate Program</a>
            </ul>
            <ul>
                <p>Let Us Help You</p>
                <a>Support</a>
                <a>FAQ</a>
                <a>Terms</a>
            </ul>
        </div>
        <div class="foot-panel4">
            <div class="pages">
                <a>Conditions of Use</a>
                <a>Privacy Notice</a>
                <a>Your Ads Privacy Choices</a>
            </div>
            <div class="copyright">
                © 2025 Bytewars, All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById("dropdownMenu");
            menu.classList.toggle("show");
        }

        // Optional: close dropdown if clicked outside
        window.onclick = function(event) {
            if (!event.target.matches('.panel-all') && !event.target.closest('#dropdownMenu')) {
                const dropdown = document.getElementById("dropdownMenu");
                dropdown.classList.remove("show");
            }
        }

         
        function toggleDropdown() {
            const menu = document.getElementById("dropdownMenu");
            menu.classList.toggle("show");
        }

        window.onclick = function(event) {
            if (!event.target.matches('.panel-all') && !event.target.closest('#dropdownMenu')) {
                const dropdown = document.getElementById("dropdownMenu");
                dropdown.classList.remove("show");
            }
        }

        
        function scrollToTop() {
          window.scrollTo({
          top: 0,
          behavior: 'smooth'
          });
        }


    </script>
    </scrip>
</body>
</html>