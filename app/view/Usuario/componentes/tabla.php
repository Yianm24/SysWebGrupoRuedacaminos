<div class="card-body p-0">
    <div class="table-responsive">
        <table id="tablaUsuario" class="table table-hover align-middle mb-0">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4">CEDULA DEL USUARIO</th>
                    <th class="ps-4">NOMBRE DEL USUARIO</th>
                    <th class="ps-4">ROL DEL USUARIO</th>
                    <?php if ($_SESSION['usuario']['rol'] == '6'): ?>
                        <th class="text-end pe-4">ACCIONES</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
            </tbody>
        </table>
    </div>
</div>