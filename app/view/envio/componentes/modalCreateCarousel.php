<div class="modal fade" id="carouselEnvio" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <header class="modal-header">
                <h1 class="modal-title fs-5" id="registerModalLabel"><i class="bi bi-box-seam"></i> Crear Envio</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>

            <form action="" method="POST" id="formEnvio">
                <div class="modal-body">
                    <input type="hidden" id="cod_envio" name="cod_envio">
                    <div id="carouselExampleCaptions" class="carousel slide">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <fieldset class="mb-4">
                                    <legend class="h5 fw-bold text-secondary mb-3 pb-2 border-bottom">Datos del Envío</legend>

                                    <div class="row g-3">
                                        <!-- Columna 1: Origen -->
                                        <div class="col-12 col-md-6">
                                            <div class="p-3 bg-light border rounded h-100">
                                                <label for="direccion_despacho" class="form-label small fw-semibold text-secondary text-uppercase mb-2">Dirección de Origen</label>

                                                <div class="row g-2 mb-2">
                                                    <div class="col-12 col-sm-6">
                                                        <label for="estado_despacho" class="form-label small text-muted mb-1">Estado</label>
                                                        <select id="estado_despacho" name="estado_despacho" class="form-select form-select-sm bg-white" aria-label="Seleccionar Estado de Origen">

                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <label for="municipio_despacho" class="form-label small text-muted mb-1">Municipio</label>
                                                        <select id="municipio_despacho" name="municipio_despacho" class="form-select form-select-sm bg-white" aria-label="Seleccionar Municipio">

                                                        </select>
                                                    </div>
                                                </div>

                                                <div>
                                                    <textarea id="direccion_despacho" name="direccion_despacho" class="form-control bg-white" rows="3" placeholder="Calle, número, punto de referencia..." required></textarea>
                                                </div>

                                                <input type="hidden" name="cod_ubi_despacho" id="cod_ubi_despacho_hidden" value="">
                                            </div>
                                        </div>

                                        <!-- Columna 2: Destino -->
                                        <div class="col-12 col-md-6">
                                            <div class="p-3 bg-light border rounded h-100">
                                                <label for="direccion_destino" class="form-label small fw-semibold text-secondary text-uppercase mb-2">Dirección de Destino</label>

                                                <div class="row g-2 mb-2">
                                                    <div class="col-12 col-sm-6">
                                                        <label for="estado_destino" class="form-label small text-muted mb-1">Estado</label>
                                                        <select id="estado_destino" name="estado_destino" class="form-select form-select-sm bg-white" aria-label="Seleccionar Estado de Destino">

                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <label for="municipio_destino" class="form-label small text-muted mb-1">Municipio</label>
                                                        <select name="municipio_destino" id="municipio_destino" class="form-select form-select-sm bg-white" aria-label="Seleccionar Municipio Destino">

                                                        </select>
                                                    </div>
                                                </div>

                                                <div>
                                                    <textarea id="direccion_destino" name="direccion_destino" class="form-control bg-white" rows="3" placeholder="Calle, número, punto de referencia..." required></textarea>
                                                </div>

                                                <input type="hidden" name="cod_ubi_destino" id="cod_ubi_destino_hidden" value="">
                                            </div>
                                        </div>

                                        <!-- Fila Inferior: Kilometraje, Precio Kilometraje y Costo Estimado -->
                                        <div class="col-12 col-md-3 d-flex flex-column justify-content-center">
                                            <label for="kilometraje" class="form-label small fw-semibold">Distancia del Recorrido</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control text-end bg-white" name="kilometraje" id="kilometraje" placeholder="0.0" step="0.1" min="0">
                                                <span class="input-group-text fw-semibold text-secondary">km</span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 d-flex flex-column justify-content-center">
                                            <label for="precio_kilometraje" class="form-label small fw-semibold">Precio por Kilometraje</label>
                                            <div class="input-group">
                                                <span class="input-group-text fw-semibold text-secondary">$</span>
                                                <select name="precio_kilometraje" id="precio_kilometraje" class="form-select bg-white">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="alert alert-success d-flex align-items-center justify-content-between shadow-sm mb-0 py-3 px-4" role="alert">
                                                <div>
                                                    <span class="d-block small fw-bold text-uppercase opacity-75">Costo Estimado del Envío</span>
                                                    <input type="hidden" name="precio_envio" id="precio_envio_hidden" value="0">
                                                </div>
                                                <h3 class="mb-0 fw-bold">$<span id="precio_envio">0.00</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="carousel-item">
                                <fieldset class="mb-4">
                                    <legend class="h5 fw-bold text-secondary mb-3 pb-2 border-bottom">Datos de los Clientes</legend>
                                    <div class="row g-4">
                                        <!-- Panel Remitente -->
                                        <div class="col-12 col-lg-6">
                                            <div class="card h-100 shadow-sm border-0 bg-light-subtle">
                                                <div class="card-body p-4">
                                                    <h6 class="card-title fw-bold mb-3 d-flex align-items-center">
                                                        Remitente
                                                    </h6>

                                                    <!-- Selector de Tipo de Persona -->
                                                    <div class="btn-group w-100 mb-3" role="group">
                                                        <div class="d-flex gap-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="tipo_persona_remitente" id="persona_natural_remitente" value="remitente_natural" checked>
                                                                <label class="form-check-label" for="persona_natural_remitente">
                                                                    Persona Natural
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="tipo_persona_remitente" id="persona_juridica_remitente" value="remitente_juridico">
                                                                <label class="form-check-label" for="persona_juridica_remitente">
                                                                    Persona Jurídica
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Campos Persona Natural (Remitente) -->
                                                    <div id="rem_campos_natural">
                                                        <div class="row g-3">
                                                            <div class="col-md-5">
                                                                <label for="rem_cedula" class="form-label small fw-semibold">Cédula</label>
                                                                <div class="input-group">
                                                                    <select class="form-select flex-grow-0" style="width: 75px;" id="rem_documento_natural" name="rem_documento_natural">
                                                                        <option value="V">V-</option>
                                                                        <option value="E">E-</option>
                                                                    </select>
                                                                    <input type="text" class="form-control" id="rem_cedula" name="rem_cedula" placeholder="12345678">
                                                                    <span class="mensaje-error"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-7">
                                                                <label for="rem_nombre" class="form-label small fw-semibold">Nombre Completo</label>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control" id="rem_nombre" name="rem_nombre" placeholder="Nombre">
                                                                    <input type="text" class="form-control" id="rem_apellido" name="rem_apellido" placeholder="Apellido">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Campos Persona Jurídica (Remitente) -->
                                                    <div id="rem_campos_juridico" class="d-none">
                                                        <div class="row g-3">
                                                            <div class="col-md-5">
                                                                <label for="rem_rif" class="form-label small fw-semibold">RIF</label>
                                                                <div class="input-group">
                                                                    <select class="form-select flex-grow-0" style="width: 75px;" id="rem_documento_juridico" name="rem_documento_juridico">
                                                                        <option value="J">J-</option>
                                                                        <option value="G">G-</option>
                                                                        <option value="G">P-</option>
                                                                        <option value="G">C-</option>
                                                                    </select>
                                                                    <input type="text" class="form-control" id="rem_rif" name="rem_rif" placeholder="12345678-0">
                                                                    <span class="mensaje-error"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-7">
                                                                <label for="rem_razon_social" class="form-label small fw-semibold">Razón Social</label>
                                                                <input type="text" class="form-control " id="rem_razon_social" name="rem_razon_social" placeholder="Nombre de la empresa">
                                                                <span class="mensaje-error"></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Contacto Remitente -->
                                                    <div class="row g-3 mt-1">
                                                        <div class="col-md-6">
                                                            <label for="rem_telefono" class="form-label small fw-semibold">Teléfono</label>
                                                            <input type="tel" class="form-control " id="rem_telefono" name="rem_telefono" placeholder="0414 1234567">
                                                            <span class="mensaje-error"></span>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="rem_correo" class="form-label small fw-semibold">Correo Electrónico</label>
                                                            <input type="email" class="form-control" id="rem_correo" name="rem_correo" placeholder="remitente@correo.com">
                                                            <span class="mensaje-error"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Panel Destinatario -->
                                        <div class="col-12 col-lg-6">
                                            <div class="card h-100 shadow-sm border-0 bg-light-subtle">
                                                <div class="card-body p-4">
                                                    <h6 class="card-title fw-bold mb-3 d-flex align-items-center">
                                                        Destinatario
                                                    </h6>

                                                    <div class="btn-group w-100 mb-3" role="group">
                                                        <div class="d-flex gap-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="tipo_persona_destinatario" id="persona_natural_destinatario" value="destinatario_natural" checked>
                                                                <label class="form-check-label" for="persona_natural_destinatario">
                                                                    Persona Natural
                                                                </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="tipo_persona_destinatario" id="persona_juridica_destinatario" value="destinatario_juridico">
                                                                <label class="form-check-label" for="persona_juridica_destinatario">
                                                                    Persona Jurídica
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Campos Persona Natural (Destinatario) -->
                                                    <div id="dest_campos_natural">
                                                        <div class="row g-3">
                                                            <div class="col-md-5">
                                                                <label for="dest_cedula" class="form-label small fw-semibold">Cédula</label>
                                                                <div class="input-group">
                                                                    <select class="form-select flex-grow-0" style="width: 75px;" id="dest_documento_natural" name="dest_documento_natural">
                                                                        <option value="V">V-</option>
                                                                        <option value="E">E-</option>
                                                                    </select>
                                                                    <input type="text" class="form-control" id="dest_cedula" name="dest_cedula" placeholder="12345678">
                                                                    <span class="mensaje-error"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-7">
                                                                <label for="dest_nombre" class="form-label small fw-semibold">Nombre Completo</label>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control" id="dest_nombre" name="dest_nombre" placeholder="Nombre">
                                                                    <input type="text" class="form-control" id="dest_apellido" name="dest_apellido" placeholder="Apellido">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Campos Persona Jurídica (Destinatario) -->
                                                    <div id="dest_campos_juridico" class="d-none">
                                                        <div class="row g-3">
                                                            <div class="col-md-5">
                                                                <label for="dest_rif" class="form-label small fw-semibold">RIF</label>
                                                                <div class="input-group">
                                                                    <select class="form-select flex-grow-0" style="width: 75px;" id="dest_documento_juridico" name="dest_documento_juridico">
                                                                        <option value="J">J-</option>
                                                                        <option value="G">G-</option>
                                                                        <option value="G">P-</option>
                                                                        <option value="G">C-</option>
                                                                    </select>
                                                                    <input type="text" class="form-control" id="dest_rif" name="dest_rif" placeholder="12345678-0">
                                                                    <span class="mensaje-error"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-7">
                                                                <label for="dest_razon_social" class="form-label small fw-semibold">Razón Social</label>
                                                                <input type="text" class="form-control" id="dest_razon_social" name="dest_razon_social" placeholder="Nombre de la empresa">
                                                                <span class="mensaje-error"></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Contacto Destinatario -->
                                                    <div class="row g-3 mt-1">
                                                        <div class="col-md-6">
                                                            <label for="dest_telefono" class="form-label small fw-semibold" required>Teléfono</label>
                                                            <input type="tel" class="form-control" id="dest_telefono" name="dest_telefono" placeholder="0414 1234567">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="dest_correo" class="form-label small fw-semibold" required>Correo Electrónico</label>
                                                            <input type="email" class="form-control" id="dest_correo" name="dest_correo" placeholder="destinatario@correo.com">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>

                            </div>
                            <div class="carousel-item">
                                <fieldset class="mb-4">
                                    <!-- Usamos un Card para unificar el diseño con el resto del sistema -->
                                    <div class="card shadow-sm border-0 bg-light-subtle">
                                        <div class="card-body p-4">
                                            <legend class="h5 fw-bold text-secondary mb-3 pb-2 border-bottom">Datos de Paquetería</legend>

                                            <!-- Descripción -->
                                            <div class="mb-4">
                                                <label for="descripcion" class="form-label small fw-semibold">Descripción del Contenido</label>
                                                <textarea class="form-control" id="descripcion" name="descripcion" rows="2" placeholder="Ej: Ropa, electrónicos, documentos..." required></textarea>
                                            </div>

                                            <!-- Dimensiones y Peso (Agregamos g-3 para separación vertical en móviles) -->
                                            <div class="row g-3 mb-4">

                                                <!-- Alto -->
                                                <div class="col-12 col-sm-6 col-md-3">
                                                    <label for="alto" class="form-label small fw-semibold">Alto</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" class="form-control" id="alto" name="alto" placeholder="0.00" required>
                                                        <span class="input-group-text text-muted">cm</span>
                                                    </div>
                                                </div>

                                                <!-- Ancho -->
                                                <div class="col-12 col-sm-6 col-md-3">
                                                    <label for="ancho" class="form-label small fw-semibold">Ancho</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" class="form-control" id="ancho" name="ancho" placeholder="0.00" required>
                                                        <span class="input-group-text text-muted">cm</span>
                                                    </div>
                                                </div>


                                                <!-- Peso interactivo -->
                                                <div class="col-12 col-sm-6 col-md-3">
                                                    <label for="peso_input" class="form-label small fw-semibold">Peso a sumar</label>
                                                    <!-- Input group con el botón de sumar integrado -->
                                                    <div class="input-group mb-2">
                                                        <input type="number" step="0.01" class="form-control" id="peso_sumar" placeholder="0.00">
                                                        <span class="input-group-text text-muted">kg</span>
                                                        <button class="btn btn-secondary" type="button" id="btn_sumar_peso">
                                                            <!-- Icono opcional de suma, o solo texto "+" -->
                                                            +
                                                        </button>
                                                    </div>

                                                    <!-- Fila inferior del peso con el total y el reset -->
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="input-group">
                                                            <span class="input-group-text" id="visible-addon">Total:</span>
                                                            <input type="text" name="peso_total" id="peso_total" class="form-control" placeholder="00.00" aria-label="Username" aria-describedby="visible-addon" style="width: 100px;" readonly>

                                                            <button class="btn btn-sm btn-outline-danger" type="button" id="btn_reset_pesoTotal">Reset</button>
                                                            <!-- Input oculto para enviar el peso total real en el form -->
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Switch de Frágil (En un contenedor con un poco de fondo para resaltar) -->
                                            <div class="p-3 bg-white rounded border border-danger-subtle d-inline-block w-100">
                                                <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                                    <input class="form-check-input fs-5 m-0" type="checkbox" role="switch" id="articulos_fragil" name="fragil" value="">
                                                    <label class="form-check-label text-danger fw-bold m-0" for="fragil">¿Contiene Artículos Frágiles?</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </fieldset>

                            </div>

                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-outline-secondary" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev"><i class="bi bi-arrow-left"></i>Anterior</button>
                        <button class="btn btn-outline-primary" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">Siguiente<i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <footer class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" name="tipoSolicitud" value="crear" class="btn btn-primary"><i class="bi bi-save"></i> Registrar</button>
                </footer>
            </form>
        </div>
    </div>
</div>