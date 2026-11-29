<?php

namespace App\Controller;

use App\Model\Estado;

$estado = new Estado();
$solicitud = $_POST['tipoSolicitud'] ?? '';

switch ($solicitud) {
    case 'registrar':

        $datosAjax = json_decode(json_encode($_POST['datos']), true);

        $patronesAUsar = ['solo-letras'];
        $resultado = $estado->regDatosEstado([$datosAjax['nombre_estado']], $patronesAUsar);
        echo $resultado;
        exit();

        break;
    case 'actualizar':

        $datosAjax = json_decode(json_encode($_POST['datos']), true);

        $patronesAUsar = ['solo-letras','solo-numeros'];
        $resultado = $estado->actDatosEstado([$datosAjax['nombre_estado'],$datosAjax['cod_estado']],$patronesAUsar);
        echo $resultado;
        exit();
        break;
    case 'eliminar':

        $resultado = $estado->elmDatosEstado([$_POST['datos']['cod_estado']]);

        echo $resultado;
        exit();
        break;

    case 'consultar':

        $registros = $estado->obt_RegistrosEstado();
        echo $registros;
        exit();
        break;
}

include 'app/view/layout/header.php';
include 'app/view/estado/estadoView.php';
include 'app/view/layout/footer.php';
