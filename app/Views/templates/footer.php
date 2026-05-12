</div>
    </main>

    <!-- ====================== FOOTER BIEN PERRÓN ====================== -->
    <footer class="mt-auto py-4" id="main-footer" 
            style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(12px); border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container">
            <div class="row align-items-center">

                <!-- Izquierda: Créditos -->
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-light">
                        <i class="fas fa-temperature-high text-warning"></i> 
                        <strong>Estación Climática DHT11</strong>
                    </p>
                    <small class="text-muted">Internet of Things • CodeIgniter</small>
                </div>

                <!-- Centro: Información del proyecto -->
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <p class="mb-1 text-white">
                        Proyecto de <strong>André Santamarai Arce</strong>
                    </p>
                    <small class="text-muted">
                        Monitoreo en Tiempo Real • 
                        <span id="footer-year"></span>
                    </small>
                </div>

                <!-- Derecha: Iconos sociales / Enlaces -->
                <div class="col-md-4 text-center text-md-end">
                    <div class="d-flex justify-content-center justify-content-md-end gap-3">
                        <a href="#" class="text-muted hover-text-white"><i class="fab fa-github fa-lg"></i></a>
                        <a href="#" class="text-muted hover-text-white"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="text-muted hover-text-white"><i class="fas fa-envelope fa-lg"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </footer>

    <script src="<?= base_url('js/script.js') ?>"></script>
</body>
</html>