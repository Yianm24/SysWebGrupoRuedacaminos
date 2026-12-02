<?php

namespace App\Config;

class Permisos
{
    public const ROL_ADMINISTRADOR = 6;
    public const ROL_RECEPCIONISTA = 2;

    /**
     * Módulos a los que el Recepcionista puede ingresar directamente por URL
     * y operar con normalidad (CRUD completo del módulo).
     */
    public const MODULOS_RECEPCIONISTA = [
        'login',
        'dashboard',
        'cliente',
        'envio',
        'pago',
        'despacho',
        'gastodespacho',
        'cambiomoneda',
        // 'seguimiento',
    ];

    /**
     * Módulos restringidos en navegación, pero permitidos únicamente vía AJAX
     * para cargar selects/datos foráneos en módulos operativos (ej. despacho, envio).
     * Deben coincidir exactamente en mayúsculas/minúsculas con el parámetro ?url=...
     */
    public const MODULOS_FORANEOS_RECEPCIONISTA = [
        'vehiculo',
        'chofer',
        'marca',
        'modelo',
        'estado',
        'municipio',
        'kilometraje',
        'envio',
    ];

    /**
     * Acciones de solo lectura permitidas en peticiones AJAX foráneas.
     * Deben coincidir exactamente con el valor enviado en tipoSolicitud / accion / operacion.
     */
    public const ACCIONES_FORANEAS_PERMITIDAS = [
        'consultar',
        'consultarToSelect',
        'registrar',
        'listar',
        'datosforaneos',
        'obtener',
        'buscar',
        'select',
        '', // Permitir si el controlador devuelve datos por defecto sin parámetro de acción
    ];

    /**
     * Verifica si un rol tiene permiso para ingresar a un módulo completo.
     */
    public static function tieneAcceso(string $modulo, int|string $rol): bool
    {
        $rol = (int) $rol;
        $modulo = trim($modulo);

        if ($rol === self::ROL_ADMINISTRADOR) {
            return true;
        }

        if ($rol === self::ROL_RECEPCIONISTA) {
            return in_array($modulo, self::MODULOS_RECEPCIONISTA, true);
        }

        return false;
    }

    /**
     * Verifica si un rol puede consumir datos de un módulo vía AJAX (datos foráneos).
     */
    public static function tieneAccesoAjaxForaneo(string $modulo, int|string $rol, string $accion = ''): bool
    {
        $rol = (int) $rol;
        $modulo = trim($modulo);
        $accion = trim($accion);

        if ($rol === self::ROL_ADMINISTRADOR) {
            return true;
        }

        if ($rol === self::ROL_RECEPCIONISTA) {
            $moduloPermitido = in_array($modulo, self::MODULOS_FORANEOS_RECEPCIONISTA, true);
            $accionPermitida = in_array($accion, self::ACCIONES_FORANEAS_PERMITIDAS, true);

            return $moduloPermitido && $accionPermitida;
        }

        return false;
    }
}