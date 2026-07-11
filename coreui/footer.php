      <footer class="footer px-4">
        <div>
          <!--a href="https://coreui.io">CoreUI</a-->
          <!--a href="https://coreui.io/product/free-bootstrap-admin-template/">Chisha</a-->
          Chisha UI &copy; 2026 creativeLabs.
        </div>
        <div class="ms-auto">
          Powered by&nbsp; Chisha UI Components
          <!--a href="https://coreui.io/bootstrap/docs/"></a-->
        </div>
      </footer>
    </div>
    <!-- CoreUI and necessary plugins-->
    <script src="vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
    <script src="vendors/simplebar/js/simplebar.min.js"></script>
    <script>
      const header = document.querySelector("header.header");

      document.addEventListener("scroll", () => {
        if (header) {
          header.classList.toggle("shadow-sm", document.documentElement.scrollTop > 0);
        }
      });
    </script>
    <!-- Plugins and scripts required by this view-->
    <script src="vendors/chart.js/js/chart.umd.js"></script>
    <script src="vendors/@coreui/chartjs/js/coreui-chartjs.js"></script>
    <script src="vendors/@coreui/utils/js/index.js"></script>
    <script src="js/main.js"></script>