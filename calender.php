<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bytewars Calendar</title>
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

        .calendar-section {
            padding: 40px;
            text-align: center;
        }

        .calendar-placeholder {
            border: 2px dashed #ccc;
            padding: 40px;
            font-size: 1.2em;
            color: #555;
            background: #f4f4f4;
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
                <p><a href="problemset.php">Problem Set</a></p>
                <p><a href="rating.php">Rating</a></p>
                <p><a href="calendar.php">Calendar</a></p>
                <p><a href="help.php">Help</a></p>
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
        <div class="calendar-section">
            <h2>📅 Contest & Event Calendar</h2>
            <div class="calendar-placeholder">
                <p>Here will be a dynamic calendar view of all upcoming contests and Bytewars events.</p>
                <p><i>Feature coming soon...</i></p>
            </div>
        </div>
    </main>

    <footer>
        <div class="foot-panel1" onclick="scrollToTop()">Back to Top</div>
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
</body>
</html>
