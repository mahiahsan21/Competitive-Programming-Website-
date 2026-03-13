<footer>
        <div class="foot-panel1" onclick="scrollToTop()" style="cursor: pointer;">
            Back to Top
        </div>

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
                <a href="https://facebook.com" target="_blank">Facebook</a>
                <a href="https://twitter.com" target="_blank">Twitter</a>
                <a href="https://linkedin.com" target="_blank">LinkedIn</a>
            </ul>
            <ul>
                <p>Make Money with Us</p>
                <a>Sell on Bytewars</a>
                <a>Affiliate Program</a>
            </ul>
            <ul>
                <p>Let Us Help You</p>
                <a href="help.html">Support</a>
                <a href="help.html">FAQ</a>
                <a href="help.html">Terms</a>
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