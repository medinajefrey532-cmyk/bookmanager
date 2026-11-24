<?php
/**
 * ============================================================================
 * PIE DE PÁGINA Y SCRIPTS (footer.php)
 * ============================================================================
 * Cierra las etiquetas principales, incluye Bootstrap Bundle JS
 * y el control del menú responsivo para teléfonos y tablets.
 */
?>
            </main>

            <!-- Este bloque imprime el pie de página discreto -->
            <footer class="py-3 px-4 text-center text-muted small border-top bg-white mt-auto">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
                    <!-- Esta línea muestra el copyright y nombre del proyecto -->
                    <span>BookManager &copy; <?php echo date('Y'); ?></span>
                    <!-- Esta línea muestra las tecnologías base del proyecto -->
                    <span class="text-secondary opacity-75">PHP 8 &bull; MySQL &bull; POO</span>
                </div>
            </footer>
        </div><!-- Fin de #main-wrapper -->
    </div><!-- Fin de #app-layout -->

    <!-- Esta línea carga el script de Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Este bloque contiene los scripts de interacción y el buscador en tiempo real -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Esta línea captura el botón de menú para móviles
            const menuBtn = document.getElementById('mobileMenuBtn');
            // Esta línea captura la barra lateral
            const sidebar = document.getElementById('sidebar');
            // Esta línea captura el fondo oscuro de móviles
            const backdrop = document.getElementById('backdrop');

            // Esta función abre y cierra el menú lateral en pantallas táctiles
            function toggleMenu() {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('active');
            }

            if (menuBtn && sidebar) {
                // Esta línea escucha el clic en el botón de hamburguesa
                menuBtn.addEventListener('click', toggleMenu);
                // Esta línea cierra el menú si se toca fuera de él
                backdrop.addEventListener('click', toggleMenu);
            }

            // ================================================================
            // INNOVACIÓN: Buscador dinámico en tiempo real para las tablas
            // ================================================================
            // Esta línea busca cualquier campo de búsqueda configurado en la página
            const searchInputs = document.querySelectorAll('[data-table-search]');
            searchInputs.forEach(function(input) {
                // Esta línea obtiene la tabla a la que debe filtrar
                const targetSelector = input.getAttribute('data-table-search');
                const targetTable = document.querySelector(targetSelector);

                if (targetTable) {
                    // Esta línea escucha cada letra que escribe el usuario
                    input.addEventListener('keyup', function() {
                        const term = this.value.toLowerCase().trim();
                        // Esta línea obtiene todas las filas del cuerpo de la tabla
                        const rows = targetTable.querySelectorAll('tbody tr');

                        rows.forEach(function(row) {
                            // Esta línea obtiene todo el texto visible de la fila
                            const rowText = row.textContent.toLowerCase();
                            // Esta línea oculta o muestra la fila si contiene la palabra buscada
                            if (rowText.indexOf(term) > -1) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });
                    });
                }
            });
        });
    </script>
</body>
</html>
