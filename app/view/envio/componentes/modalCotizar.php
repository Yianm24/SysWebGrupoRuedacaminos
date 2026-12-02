<div class="modal fade" id="cotizarEnvio" tabindex="-1" aria-labelledby="cotizarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <header class="modal-header">
                <h1 class="modal-title fs-5" id="cotizarModalLabel"><i class="bi bi-currency-dollar"></i> Cotizar Envío</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>

            <form id="formCotizar">
                <div class="modal-body">
                    <fieldset class="mb-2">
                        <legend class="h5 fw-bold text-secondary mb-3 pb-2 border-bottom">Datos de la Cotización</legend>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="cotizar_kilometraje" class="form-label small fw-semibold">Distancia Total</label>
                                <div class="input-group">
                                    <input type="number" class="form-control text-end bg-white" id="cotizar_kilometraje" placeholder="0.0" step="0.1" min="0">
                                    <span class="input-group-text fw-semibold text-secondary">km</span>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="cotizar_precio_kilometraje" class="form-label small fw-semibold">Precio por Kilometraje</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-semibold text-secondary">$</span>
                                    <select id="cotizar_precio_kilometraje" class="form-select bg-white">
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="alert alert-success d-flex align-items-center justify-content-between shadow-sm mb-0 py-3 px-4" role="alert">
                                    <div>
                                        <span class="d-block small fw-bold text-uppercase opacity-75">Costo Estimado del Envío</span>
                                    </div>
                                    <h3 class="mb-0 fw-bold">$<span id="cotizar_precio_envio">0.00</span></h3>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" id="btnCrearDesdeCotizacion" title="crear" class="btn btn-primary">
                        <i class="bi bi-dropbox"></i> Crear Envío
                    </button>
                </footer>
            </form>
        </div>
    </div>
</div>
