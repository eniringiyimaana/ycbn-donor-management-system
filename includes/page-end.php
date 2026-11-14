<?php
/**
 * YCBN DMS - Page End Wrapper
 */
?>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="app-footer">
            <div class="container-fluid">
                <div class="footer-content">
                    <span><?= e(APP_NAME) ?> v<?= e(APP_VERSION) ?></span>
                    <span>&copy; <?= date('Y') ?> Youth Capacity Building Network. All rights reserved.</span>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<!-- Custom JS -->
<script src="<?= ASSETS_URL ?>/js/custom.js?v=<?= e(APP_VERSION) ?>"></script>

<script>
// CSRF Token for AJAX
const CSRF_TOKEN = '<?= e(generateCsrfToken()) ?>';

// Auto-hide flash messages
setTimeout(() => {
    document.querySelectorAll('.toast').forEach(t => {
        t.classList.add('toast-hiding');
        setTimeout(() => t.remove(), 400);
    });
}, 5000);
</script>

</body>
</html>
