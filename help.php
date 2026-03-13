<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Help | ByteWars</title>
    <link rel="stylesheet" href="help.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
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
                <p>Help</p>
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
        <h2>Frequently Asked Questions (FAQs)</h2>

        <section>
            <h3>General Questions</h3>
            <ol>
                <li><strong>What is ByteWars?</strong><br>
                    ByteWars is an online platform for competitive programming and problem-solving contests.
                </li>
                <li><strong>How do I participate in a contest?</strong><br>
                    You can join a contest by navigating to the "Contests" section, selecting an active contest,
                    and solving problems within the given time.
                </li>
                <li><strong>Is ByteWars free to use?</strong><br>
                    Yes! ByteWars is completely free for all users.
                </li>
            </ol>
        </section>

        <section>
            <h3>Account & Profile</h3>
            <ol>
                <li><strong>How do I create an account?</strong><br>
                    Click on the “Sign Up” button and provide your username, email, and password. You can also sign up using Google or GitHub.
                </li>
                <li><strong>Can I change my username?</strong><br>
                    No, usernames cannot be changed after registration. However, you can update other profile details.
                </li>
                <li><strong>How do I reset my password?</strong><br>
                    Click on “Forgot Password” on the login page and follow the instructions to reset your password via email.
                </li>
            </ol>
        </section>

        <section class="contact">
            <h3><i class="fa fa-phone"></i> Contact Us</h3>
            <p>If you have any questions, issues, or feedback, feel free to reach out to us!</p>
            <ul>
                <li>📧 Email: <a href="mailto:support@bytewars.com">support@bytewars.com</a></li>
                <li>🌐 Website: <a href="#">www.bytewars.com</a></li>
                <li>💬 Community Forum: <a href="#">forum.bytewars.com</a></li>
                <li>🐦 Twitter: <a href="#">@ByteWars</a></li>
                <li>📘 Facebook: <a href="#">ByteWarsOfficial</a></li>
                <li>💬 Discord: <a href="#">Join our Discord</a></li>
            </ul>
        </section>

        <section class="address">
            <p><i class="fa fa-building"></i> Office Address:<br>
            ByteWars HQ,<br>
            100 feet, Vatara, Dhaka-1212, Bangladesh.</p>
        </section>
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
    </script>

</body>
</html>
