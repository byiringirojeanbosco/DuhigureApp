<?php if (is_logged_in()) { ?>
        </div>
        </main>
        <footer class="admin-footer">
            <span>DUHIGURE MU MIRYANGO Application — Gatunda Sector</span>
            <span>Designed by_ 25RP00721</span>
        </footer>
    </div>
</div>
<?php } else { ?>
<?php if (basename($_SERVER['PHP_SELF']) !== 'index.php') { ?></div><?php } ?>
</main>
<footer class="app-footer">
    <div class="footer-inner">
        <div class="footer-brand">
          
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <span>DUHIGURE MU MIRYANGO Application — Gatunda Sector</span>
            <span class="footer-credit">Designed by_ 25RP00721</span>
        </div>
    </div>
</footer>
<?php } ?>
</div>
<script>
(function () {
    var navToggle = document.getElementById('nav-toggle');
    var publicNav = document.getElementById('public-nav');
    if (navToggle && publicNav) {
        navToggle.addEventListener('click', function () {
            var open = publicNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    var menuBtn = document.getElementById('menu-btn');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    if (menuBtn && sidebar && overlay) {
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            menuBtn.setAttribute('aria-expanded', 'false');
        }
        menuBtn.addEventListener('click', function () {
            var open = sidebar.classList.toggle('open');
            overlay.classList.toggle('open', open);
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        overlay.addEventListener('click', closeSidebar);
        sidebar.addEventListener('click', function (event) {
            if (event.target.tagName === 'A') {
                closeSidebar();
            }
        });
    }
})();
</script>
</body>
</html>
