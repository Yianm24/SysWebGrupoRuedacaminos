<?php

namespace App\Controller;

use App\Model\Cliente;

$cliente = new Cliente();
$solicitud = $_POST['tipoSolicitud'] ?? '';

switch ($solicitud) {

    case 'registrar':
        $datosAjax = json_decode(json_encode($_POST['datos']), true);

        $resultado = $cliente->regDatosCliente([
            $datosAjax['doc_identidad'],
            $datosAjax['razon_social'],
            $datosAjax['tipo_documento'],
            $datosAjax['telefono'],
            $datosAjax['email'],
            $datosAjax['apellido']
        ]);

        echo $resultado;
        exit();
        break;

    case 'eliminar':
        $resultado = $cliente->elmDatosCliente([$_POST['datos']['cod_cliente']]);
        echo $resultado;
        exit();
        break;

    case 'editar':
        $datosAjax = json_decode(json_encode($_POST['datos']), true);

        $resultado = $cliente->editDatosCliente([
            $datosAjax['cod_cliente'],
            $datosAjax['doc_identidad'],
            $datosAjax['razon_social'],
            $datosAjax['tipo_documento'],
            $datosAjax['telefono'],
            $datosAjax['email'],
            $datosAjax['apellido']
        ]);

        echo $resultado;
        exit();
        break;

    case 'consultar':
        $registros = $cliente->obt_RegistrosClientes();
        echo $registros;
        exit();
        break;
}

$registros = $cliente->obt_RegistrosClientes();

include 'app/view/layout/header.php';
include 'app/view/cliente/clienteView.php';
include 'app/view/layout/footer.php';
