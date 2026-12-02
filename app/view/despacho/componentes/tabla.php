<div class="card-body p-0">
    <div class="table-responsive">
        <table id="tablaDespacho" class="table table-hover align-middle mb-0">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4">CODIGO</th>
                    <th class="ps-4">FECHA DESPACHO</th>
                    <th class="text-center">NUM.ENVIOS</th>
                    <th class="text-center">CHOFER</th>
                    <th class="text-center">VEHICULO</th>
                    <th class="text-center">ESTATUS</th>
                    <?php if ($_SESSION['usuario']['rol'] == '6'): ?>
                        <th class="text-start pe-4">ACCIONES</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>