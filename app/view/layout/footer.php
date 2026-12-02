<footer class="bg-white text-center py-3 mt-auto border-top w-100 shadow-sm">
    <div class="container-fluid">
        <p class="mb-0 text-muted fw-semibold">&copy; <?= date('Y') ?> Grupo RuedaCaminos C.A.</p>
        <small class="text-muted">Sistema para Empresa de Envíos - Creado por Seccion 2103, Grupo 2</small>
    </div>
</footer>
</div>
<!-- /#page-content-wrapper -->
</div>
<!-- /#wrapper -->

<!-- Componentes externos -->
<script src="assets/js/componentes/externos/jquery-4.0.0.min.js"></script>
<!--Plugin JQ para validar inputs-->
<script src="assets/js/componentes/externos/jquery.validate.min.js"></script>
<!--Bootstrap JS-->
<script src="assets/js/componentes/externos/bootstrap.bundle.min.js"></script>
<script src="assets/js/componentes/externos/autoNumeric.min.js"></script>
<!--Alertar personalizadas-->
<script src="assets/js/componentes/externos/sweetalert2.all.min.js"></script>
<?php if (isset($_SESSION['error_acceso'])): ?>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Acceso Restringido',
            text: <?= json_encode($_SESSION['error_acceso']) ?>,
            confirmButtonText: 'Entendido'
        });
    </script>
    <?php unset($_SESSION['error_acceso']); ?>
<?php endif; ?>
<script src="assets/js/componentes/externos/datatables.min.js"></script>

<!-- Componentes internos -->
<script src="assets/js/componentes/internos/sidebar.js"></script>

<?php $moduloUrl = $_GET['url'] ?? 'login'; ?>

<?php if ($moduloUrl !== 'envio'): ?>
    <script src="assets/js/componentes/internos/expreg2.js"></script>
<?php else: ?>
    <script src="assets/js/componentes/internos/rulesValidateEnvio.js"></script>
<?php endif; ?>

<script src="assets/js/componentes/internos/busqueda.js"></script>
<script src="assets/js/componentes/internos/ajaxMaster.js"></script>

<script>
    const ROL_USUARIO = <?= json_encode($_SESSION['usuario']['rol'] ?? null) ?>;
</script>

<script src="assets/js/<?= htmlspecialchars($moduloUrl, ENT_QUOTES, 'UTF-8') ?>.js"></script>

</body>

</html>