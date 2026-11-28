<?php

namespace App\Controller;

use App\Model\Marca;

$marca = new Marca();
$solicitud = $_POST['tipoSolicitud'] ?? '';
switch ($solicitud) {
    case 'registrar':

        /* if ($marca->verificarMarcaDuplicada($_POST['nombre_marca'], $_POST['cod_marca'])) {
            header("Location: ?url=marca&status=exists");
            exit();
        } */
        $datosAjax = json_decode(json_encode($_POST['datos']),true);
        $patronesAUsar = ['solo-letras'];
        $resultado = $marca->regDatosMarca([$datosAjax['nombre_marca']],$patronesAUsar);

        echo $resultado;
        exit();
        break;
    case 'actualizar':

        /* if ($marca->verificarMarcaDuplicada($_POST['nombre_marca'], $_POST['cod_marca'])) {
            header("Location: ?url=marca&status=exists");
            exit();
        } */
        $datosAjax = json_decode(json_encode($_POST['datos']),true);
        $patronesAUsar = ['solo-numeros','solo-letras'];
        $resultado = $marca->actMarca([$datosAjax['cod_marca'],$datosAjax['nombre_marca']],$patronesAUsar);

        echo $resultado;
        exit();
        break;
    case 'eliminar':
        $patronesAUsar = ['solo-numeros'];
        $resultado = $marca->elmDatosMarca([$_POST['datos']['cod_marca']],$patronesAUsar);
        
        echo $resultado;
        exit();        
        break;
    case 'consultar':
        $registros = $marca->obt_RegistrosMarca();
        echo $registros;
        exit();
        break;
}

include 'app/view/layout/header.php';
include 'app/view/marca/marcaView.php';
include 'app/view/layout/footer.php';