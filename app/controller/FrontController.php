<?php

namespace App\Controller;

use App\Config\Permisos;

class FrontController
{
    private $dir;
    private $controller;
    private $url;

    public function __construct()
    {
        if (!isset($_SESSION['usuario'])) {
            $this->url = 'login';
        } else {
            $rawUrl = (!empty($_REQUEST['url'])) ? $_REQUEST['url'] : 'dashboard';
            // Sanitizar para permitir solo caracteres alfanuméricos y evitar path traversal
            $this->url = preg_replace('/[^a-zA-Z0-9]/', '', $rawUrl);
        }

        $this->dir = 'app/controller/';
        $this->controller = 'Controller.php';

        $this->validarPermiso();
        $this->getURL();
    }

    private function validarPermiso(): void
    {
        // Si no hay sesión activa, solo se permite 'login'
        if (!isset($_SESSION['usuario'])) {
            if ($this->url !== 'login') {
                header('Location: ?url=login');
                exit();
            }
            return;
        }

        $rolUsuario = $_SESSION['usuario']['rol'] ?? 0;

        // 1. Si tiene acceso directo al módulo, permitir todo (navegación y AJAX)
        if (Permisos::tieneAcceso($this->url, $rolUsuario)) {
            return;
        }

        // 2. Detectar si la petición viene de $.ajax() / fetch con cabecera X-Requested-With
        $esAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($esAjax) {
            // Capturar la acción solicitada
            $accion = $_REQUEST['accion'] ?? $_REQUEST['tipoSolicitud'] ?? $_REQUEST['operacion'] ?? '';

            if (Permisos::tieneAccesoAjaxForaneo($this->url, $rolUsuario, (string) $accion)) {
                return; // Permitir que el controlador responda el JSON con los datos foráneos
            }

            // Si es AJAX hacia un módulo o acción no permitida, responder 403 JSON
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => 'error',
                'message' => 'Acceso denegado: no tiene permisos para realizar esta operación.'
            ]);
            exit();
        }

        // 3. Si intentó entrar escribiendo la URL en el navegador, bloquear y redirigir
        $_SESSION['error_acceso'] = 'No tiene permisos para acceder al módulo solicitado.';
        header('Location: ?url=dashboard');
        exit();
    }

    private function getURL(): void
    {
        $rutaControlador = $this->dir . $this->url . $this->controller;

        if (file_exists($rutaControlador)) {
            require_once($rutaControlador);
        } else {
            echo "<h2>Error 404: Módulo no encontrado</h2>";
            echo "<p>El controlador para '{$this->url}' no existe.</p>";
            echo "<a href='?url=dashboard'>Volver al inicio</a>";
        }
    }
}