<?php

namespace App\Model;

use App\Config\Conexion;
use App\Traits\ValidadorTraitAjax;
use App\Traits\ExpRegexTrait;

class Estado extends Conexion
{
    use ValidadorTraitAjax;
    use ExpRegexTrait;

    private $cod_estado;
    private $nombre;
    private $estado;

    function __construct()
    {
        parent::__construct();
    }

    private function verificarEstadoDuplicado($nombre, $cod_estado = null)
    {
        if ($cod_estado !== null) {
            $sentencia = "SELECT COUNT(*) FROM Estado WHERE nombre = ? AND cod_estado != ? AND estado = 1;";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $nombre);
            $count->bindValue(2, $cod_estado);
        } else {
            $sentencia = "SELECT COUNT(*) FROM Estado WHERE nombre = ? AND estado = 1;";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $nombre);
        }
        $count->execute();
        return $count->fetchColumn() > 0;
    }


    public function obt_RegistrosEstado()
    {
        try {
            $sentencia = "SELECT * FROM Estado WHERE estado = 1";
            $consulta = $this->conexion->prepare($sentencia);
            $consulta->execute();
            $registros = json_encode($consulta->fetchAll(\PDO::FETCH_ASSOC));
            return $registros;
        } catch (\PDOException $e) {
            echo "Error al obtener los registros de estado: " . $e->getMessage();
            return [];
        }
    }

    public function regDatosEstado(array $campos, array $patrones)
    {

        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {
                if ($this->verificarEstadoDuplicado($this->formatearPalabra($datosLimpiados[0]))) {
                    return json_encode(['status' => 'exists', 'message' => 'El Estado se encuentra registrado']);
                }

                $this->nombre = $this->formatearPalabra($datosLimpiados[0]);
                $this->estado = 1;
            }
        }
        return $this->registrarEstado();
    }

    private function registrarEstado()
    {
        try {
            $sentencia = "INSERT INTO Estado (nombre,estado) VALUES (?,?)";

            $insert = $this->conexion->prepare($sentencia);

            $insert->bindValue(1, $this->nombre);
            $insert->bindValue(2, $this->estado);
            $insert->execute();

            return json_encode(['status' => 'success', 'message' => 'El Estado ha sido registrado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }

    public function actDatosEstado(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {

                if ($this->verificarEstadoDuplicado($this->formatearPalabra($datosLimpiados[0]),$datosLimpiados[1])) {
                    return json_encode(['status' => 'exists', 'message' => 'El Estado se encuentra registrado']);
                }
                $this->nombre = $this->formatearPalabra($datosLimpiados[0]);
                $this->cod_estado = $datosLimpiados[1];
            }
        }
        return $this->actualizarEstado();
    }

    private function actualizarEstado()
    {
        try {
            $sentencia = "UPDATE `Estado` SET nombre = ? WHERE cod_estado = ?";
            $update = $this->conexion->prepare($sentencia);

            $update->bindValue(1, $this->nombre);
            $update->bindValue(2, $this->cod_estado);

            $update->execute();

            return json_encode(['status' => 'updated', 'message' => 'El Estado ha sido actualizado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }

    public function elmDatosEstado(array $campos)
    {
        $resultadoTrait = $this->validarPost($campos);
        if (is_array($resultadoTrait)) {

            $this->cod_estado = $resultadoTrait[0];
        } else {
            return $resultadoTrait;
        }

        return $this->eliminarEstado();
    }

    private function eliminarEstado()
    {
        try {
            $sentencia = "UPDATE `Estado` SET estado = 0 WHERE cod_estado = ?";
            $delete = $this->conexion->prepare($sentencia);

            $delete->bindValue(1, $this->cod_estado);
            $delete->execute();

            return json_encode(['status' => 'deleted', 'message' => 'El Estado ha sido eliminado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }
}
