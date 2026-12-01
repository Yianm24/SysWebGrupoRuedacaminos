<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tablaPrecios">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4">CODIGO</th>
                    <th>KILOMETRAJE</th>
                    <th>PRECIO ($)</th>
                    <th class="text-center">ESTADO</th>
                    <?php if ($_SESSION['usuario']['rol'] == '6'): ?>
                        <th class="pe-4 text-center">ACCIONES</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>