<?php
// PATH: careconnect/includes/admin_footer.php
?>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/careconnect/assets/js/security-v2.js?v=final-fix"></script>
  <script>
    $(function() {
      // Inject navbar
      $('#navbar-placeholder').load('/careconnect/includes/navigation.html?v=2', function() {
        if (typeof loadUserInfo === "function") loadUserInfo();
        if (typeof setupLogout === "function") setupLogout();
        $('#nav-admin').addClass('active'); // admin pages highlight Admin
      });

      // Inject sidebar + wire up toggles + highlight current link
      $('#sidebar-placeholder').load('/careconnect/includes/admin_sidebar.html?v=1', function() {
        document.querySelectorAll(".menu-header").forEach(header => {
          header.addEventListener("click", () => {
            const menu = header.nextElementSibling;
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
          });
        });

        <?php if (isset($activePage)): ?>
          $("a[href$='<?= $activePage ?>']").addClass('active')
            .closest('.menu-items').show();
        <?php else: ?>
          // Optional: start with first section expanded on the Admin dashboard
          const firstMenu = document.querySelector(".menu-section .menu-items");
          if (firstMenu) firstMenu.style.display = "block";
        <?php endif; ?>
      });
    });
  </script>
</body>
</html>
