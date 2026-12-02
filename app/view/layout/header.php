<?php use App\Config\Permisos; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupo RuedaCaminos C.A - Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="vendor/twbs/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/datatables.min.css" rel="stylesheet">
    <!--Estilos custom-->
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<?php if (isset($_SESSION['usuario'])): ?>

    <body>

        <?php
        $current_url = (isset($_GET['url']) && !empty($_GET['url'])) ? $_GET['url'] : 'dashboard';
        $rol_actual = $_SESSION['usuario']['rol'] ?? 0;
        ?>
        <div class="d-flex" id="wrapper">
            <!-- Sidebar -->
            <div id="sidebar-wrapper" class="shadow-sm">
                <div class="sidebar-heading">
                    <img src="app/view/img/logo2.png" alt="Logo" class="img-fluid mt-2" style="max-width: 50px;">RuedaCaminos
                </div>

                <div class="list-group list-group-flush mt-2">

                    <?php if (Permisos::tieneAcceso('dashboard', $rol_actual)): ?>
                        <a href="?url=dashboard" class="list-group-item list-group-item-action <?= $current_url == 'dashboard' ? 'active' : '' ?>">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('cliente', $rol_actual)): ?>
                        <a href="?url=cliente" class="list-group-item list-group-item-action <?= $current_url == 'cliente' ? 'active' : '' ?>">
                            <i class="bi bi-people-fill me-2"></i> Cliente
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('envio', $rol_actual)): ?>
                        <a href="?url=envio" class="list-group-item list-group-item-action <?= $current_url == 'envio' ? 'active' : '' ?>">
                            <i class="bi bi-box-seam me-2"></i> Envío
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('pago', $rol_actual)): ?>
                        <a href="?url=pago" class="list-group-item list-group-item-action <?= $current_url == 'pago' ? 'active' : '' ?>">
                            <i class="bi bi-wallet2 me-2"></i> Pago
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('despacho', $rol_actual)): ?>
                        <a href="?url=despacho" class="list-group-item list-group-item-action <?= $current_url == 'despacho' ? 'active' : '' ?>">
                            <i class="bi bi-boxes me-2"></i> Despacho
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('gastodespacho', $rol_actual)): ?>
                        <a href="?url=gastodespacho" class="list-group-item list-group-item-action <?= $current_url == 'gastodespacho' ? 'active' : '' ?>">
                            <i class="bi bi-coin me-2"></i> Gasto Despacho
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('reporte', $rol_actual)): ?>
                        <a href="?url=reporte" class="list-group-item list-group-item-action <?= $current_url == 'reporte' ? 'active' : '' ?>">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i> Reporte
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('empleado', $rol_actual)): ?>
                        <a href="?url=empleado" class="list-group-item list-group-item-action <?= $current_url == 'empleado' ? 'active' : '' ?>">
                            <i class="bi bi-person-fill me-2"></i> Empleado
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('vehiculo', $rol_actual)): ?>
                        <a href="?url=vehiculo" class="list-group-item list-group-item-action <?= $current_url == 'vehiculo' ? 'active' : '' ?>">
                            <i class="bi bi-truck me-2"></i> Vehículo
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('cambiomoneda', $rol_actual)): ?>
                        <a href="?url=cambiomoneda" class="list-group-item list-group-item-action <?= $current_url == 'cambiomoneda' ? 'active' : '' ?>">
                            <i class="bi bi-currency-exchange me-2"></i> Cambio Moneda
                        </a>
                    <?php endif; ?>

                    <?php if (Permisos::tieneAcceso('usuario', $rol_actual)): ?>
                        <a href="?url=usuario" class="list-group-item list-group-item-action <?= $current_url == 'usuario' ? 'active' : '' ?>">
                            <i class="bi bi-person-fill me-2"></i> Usuario
                        </a>
                    <?php endif; ?>

                    <!-- Menú desplegable de Configuración (solo visible para Administrador) -->
                    <?php if ((int)$rol_actual === Permisos::ROL_ADMINISTRADOR): ?>
                        <div class="dropdown-center">
                            <button type="button" class="btn list-group-item dropdown-toggle text-start w-100" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-gear-fill me-2"></i> Configuración
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end w-100">
                                <li>
                                    <a href="?url=kilometraje" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'kilometraje' ? 'active' : '' ?>">
                                        <i class="bi bi-currency-dollar me-2"></i> Precio Kilometraje
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=unidadesmedida" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'unidadesmedida' ? 'active' : '' ?>">
                                        <i class="bi bi-rulers me-2"></i> Unidad de Medida
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=estado" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'estado' ? 'active' : '' ?>">
                                        <i class="bi bi-map me-2"></i> Estado
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=municipio" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'municipio' ? 'active' : '' ?>">
                                        <i class="bi bi-geo-alt me-2"></i> Municipio
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a href="?url=cargo" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'cargo' ? 'active' : '' ?>">
                                        <i class="bi bi-person-vcard me-2"></i> Cargo
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=rol" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'rol' ? 'active' : '' ?>">
                                        <i class="bi bi-person-badge me-2"></i> Rol
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a href="?url=marca" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'marca' ? 'active' : '' ?>">
                                        <i class="bi bi-ev-front me-2"></i> Marca
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=modelo" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'modelo' ? 'active' : '' ?>">
                                        <i class="bi bi-car-front me-2"></i> Modelo
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a href="?url=metodopago" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'metodopago' ? 'active' : '' ?>">
                                        <i class="bi bi-credit-card me-2"></i> Método de Pago
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=moneda" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'moneda' ? 'active' : '' ?>">
                                        <i class="bi bi-coin me-2"></i> Moneda
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=banco" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'banco' ? 'active' : '' ?>">
                                        <i class="bi bi-bank me-2"></i> Banco
                                    </a>
                                </li>
                                <li>
                                    <a href="?url=cuenta" class="dropdown-item list-group-item list-group-item-action <?= $current_url == 'cuenta' ? 'active' : '' ?>">
                                        <i class="bi bi-cash-coin me-2"></i> Cuenta
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
            <!-- /#sidebar-wrapper -->

            <!-- Page Content -->
            <div id="page-content-wrapper" class="d-flex flex-column min-vh-100 w-100">
                <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
                    <div class="container-fluid">
                        <button class="btn btn-light border" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
                        <div class="ms-auto d-flex align-items-center">
                            <form action="?url=login" method="post">
                                <button type="submit" class="btn btn-outline-primary" name="Solicitud" value="cerrar">
                                    Cerrar Sesión <i class="bi bi-box-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>

                <main class="container-fluid">
                <?php endif; ?>