<?php
/**
 * PHP View Template: Admin Footer
 * Menutup main-content, includes Bootstrap JS, SweetAlert, dan flash messages
 */
?>
    </div> <!-- Close Content Wrapper -->
</main> <!-- Close Main Content -->

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 Plugin -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Core Admin JS -->
<script>
const BASEURL = '<?= BASEURL ?>';
</script>

<!-- Flash Alerts Injector -->
<?php Flasher::flash(); ?>

</body>
</html>
