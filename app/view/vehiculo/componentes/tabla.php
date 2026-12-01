<div class="card-body p-0">
    <div class="table-responsive">
        <table id="tablaVehiculo" class="table table-hover align-middle mb-0">
            <thead class="table-light table-header-custom">
                <tr>
                    <th class="ps-4">PLACA</th>
                    <th>COLOR</th>
                    <th>MODELO</th>
                    <th class="text-center">AÑO</th>
                    <th class="text-center">ANCHURA</th>
                    <th class="text-center">ALTURA</th>
                    <th class="text-center">PESO MÁXIMO</th>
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