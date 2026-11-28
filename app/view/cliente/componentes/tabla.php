<div class="card-body p-0">
    <div class="table-responsive">
        <table id="tablaCliente" class="table table-hover align-middle mb-0">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4">CÉDULA/DOCUMENTO</th>
                    <th>NOMBRE</th>
                    <th>CONTACTO</th>
                    <th>CORREO ELECTRÓNICO</th>
                    <th class="text-center">TIPO DOCUMENTO</th>
                    <?php if ($_SESSION['usuario']['rol'] == '6'): ?>
                        <th class="pe-4 text-center">ACCIONES</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>