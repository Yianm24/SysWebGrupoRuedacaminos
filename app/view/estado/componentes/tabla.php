<div class="card-body p-0">
    <div class="table-responsive">
        <table id="tablaEstado" class="table table-hover align-middle mb-0">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4 text-center">NOMBRE DE LA ESTADO</th>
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