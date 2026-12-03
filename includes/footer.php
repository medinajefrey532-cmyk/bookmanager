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

            <!-- Este bloque imprime el pie de página alineado a la derecha -->
            <footer class="py-3 px-4 text-end text-muted small border-top bg-white mt-auto" role="contentinfo">
                <div class="d-flex justify-content-end align-items-center">
                    <!-- Esta línea muestra el nombre del proyecto alineado a la derecha -->
                    <span>BookManager</span>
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

            // Esta función abre y cierra el menú lateral actualizando el estado ARIA
            function toggleMenu(forceClose = false) {
                const isOpen = forceClose ? false : !sidebar.classList.contains('open');
                sidebar.classList.toggle('open', isOpen);
                backdrop.classList.toggle('active', isOpen);
                if (menuBtn) {
                    menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
            }

            if (menuBtn && sidebar) {
                // Esta línea escucha el clic en el botón de hamburguesa
                menuBtn.addEventListener('click', function() { toggleMenu(false); });
                // Esta línea cierra el menú si se toca fuera de él
                backdrop.addEventListener('click', function() { toggleMenu(true); });
                // Esta línea permite cerrar el menú lateral con la tecla Escape para accesibilidad
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                        toggleMenu(true);
                        menuBtn.focus();
                    }
                });
            }

            // ================================================================
            // Buscador dinámico en tiempo real para filtrar filas de tablas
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
