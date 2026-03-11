      </div><!-- end content-wrapper -->
    </div><!-- end main-panel -->
  </div><!-- end page-body-wrapper -->
</div><!-- end container-scroller -->

<footer style="background:#f8f9fa; padding:14px 24px; text-align:center; font-size:13px; color:#6c757d; border-top:1px solid #e9ecef;">
  <span>Copyright &copy; Xclusive IT-Info 2025</span>
  <span style="margin:0 12px;">|</span>
  <a href="#" style="color:#6c757d; text-decoration:none;">Help Center</a>
  <span style="margin:0 8px;">·</span>
  <a href="#" style="color:#6c757d; text-decoration:none;">FAQ</a>
</footer>

<!-- ══ Vendor JS ══ -->
<script src="assets/vendors/js/vendor.bundle.base.js"></script>
<script src="assets/vendors/chart.js/Chart.min.js"></script>
<script src="assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

<!-- ══ App JS ══ -->
<script src="assets/js/off-canvas.js"></script>
<script src="assets/js/hoverable-collapse.js"></script>
<script src="assets/js/misc.js"></script>
<script src="assets/js/settings.js"></script>

<!-- ══ Mobile sidebar toggle fix ══
     Replaces the broken data-toggle="offcanvas" approach with direct JS.
     Works on ALL pages that include header.php + footer.php             ══ -->
<script>
(function () {
  var sidebar  = document.getElementById('sidebar');
  var overlay  = document.getElementById('sidebarOverlay');
  var toggleBtn = document.getElementById('mobileMenuToggle');

  if (!sidebar || !overlay || !toggleBtn) return;

  function openSidebar() {
    sidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden'; // prevent bg scroll
  }

  function closeSidebar() {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  toggleBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    sidebar.classList.contains('active') ? closeSidebar() : openSidebar();
  });

  // Close when clicking overlay
  overlay.addEventListener('click', closeSidebar);

  // Close when a sidebar link is clicked (smooth UX on mobile)
  sidebar.querySelectorAll('a.nav-link[href]').forEach(function (link) {
    if (link.getAttribute('href') !== '#') {
      link.addEventListener('click', closeSidebar);
    }
  });

  // Close on ESC key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSidebar();
  });
})();
</script>

</body>
</html>
