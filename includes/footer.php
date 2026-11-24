            </main>

            <!-- Pie de página minimalista -->
            <footer class="py-3 px-4 text-center text-muted small border-top bg-white mt-auto">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
                    <span>BookManager &copy; <?php echo date('Y'); ?></span>
                    <span class="text-secondary opacity-75">PHP 8 &bull; MySQL &bull; POO</span>
                </div>
            </footer>
        </div><!-- /#main-wrapper -->
    </div><!-- /#app-layout -->

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('show');
                });

                document.addEventListener('click', function(e) {
                    if (window.innerWidth < 992 && !sidebar.contains(e.target) && e.target !== toggleBtn) {
                        sidebar.classList.remove('show');
                    }
                });
            }

            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) bsAlert.close();
                }, 4000);
            });
        });
    </script>
</body>
</html>
