<?php

namespace App\Model;

use App\Config\Conexion;
use App\Traits\ValidadorTraitAjax;
use App\Traits\ExpRegexTrait;

class Modelo extends Conexion
{
    use ValidadorTraitAjax;
    use ExpRegexTrait;

    private $cod_modelo;
    private $nombre;
    private $marca;
    private $estado;



    public function __construct()
    {
        parent::__construct();
    }

    private function verificarModeloDuplicado($nombre, $marca, $cod_modelo = null)
    {
        $this->formatearPalabra($nombre);
        if ($cod_modelo === null) {
            $sentencia = "SELECT COUNT(*) FROM modelo WHERE nombre = ? AND cod_marca = ?";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $nombre);
            $count->bindValue(2, $marca);
        } else {
            $sentencia = "SELECT COUNT(*) FROM modelo WHERE nombre = ? AND cod_marca = ? AND cod_modelo != ? AND estado = 1";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $nombre);
            $count->bindValue(2, $marca);
            $count->bindValue(3, $cod_modelo);
        }

        $count->execute();
        return $count->fetchColumn() > 0;
    }

    public function regDatosModelo(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {

                if ($this->verificarModeloDuplicado($datosLimpiados[0], $datosLimpiados[1])) {
                    return json_encode(['status' => 'exists', 'message' => 'El Metodo de Pago se encuentra registrado']);
                }
                $this->nombre = strtoupper($datosLimpiados[0]);
                $this->marca = $datosLimpiados[1];
                $this->estado = 1;
            }
        }
        return $this->registrarModelo();
    }

    private function registrarModelo()
    {
        try {
            $sentencia = "INSERT INTO modelo (nombre,cod_marca,estado) VALUES (?, ?, ?)";

            $insert = $this->conexion->prepare($sentencia);
            $insert->execute([$this->nombre, $this->marca, $this->estado]);

            return json_encode(['status' => 'success', 'message' => 'El Modelo ha sido registrado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }

    public function obt_RegistrosModelo()
    {
        try {
            $sentencia = "SELECT modelo.*, marca.nombre AS nombre_marca, 
            marca.cod_marca
            FROM modelo
            INNER JOIN marca 
            ON modelo.cod_marca= marca.cod_marca
            WHERE modelo.estado=1";

            $select = $this->conexion->prepare($sentencia);
            $select->execute();
            $modelos = $select->fetchAll(\PDO::FETCH_ASSOC);

            $sentencia = "SELECT cod_marca, nombre 
                        FROM marca
                        WHERE estado = 1;";
            $select = $this->conexion->prepare($sentencia);
            $select->execute();
            $marcas = $select->fetchAll(\PDO::FETCH_ASSOC);

            return json_encode(['modelos' => $modelos, 'marcas' => $marcas]);
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function actDatosModelo(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {

                if ($this->verificarModeloDuplicado(strtoupper($datosLimpiados[1]), $datosLimpiados[2], $datosLimpiados[0])) {
                    return json_encode(['status' => 'exists', 'message' => 'El Modelo se encuentra registrado']);
                }
                $this->cod_modelo = $datosLimpiados[0];
                $this->nombre = strtoupper($datosLimpiados[1]);
                $this->marca = $datosLimpiados[2];
            }
        }

        return $this->actualizarModelo();
    }


    private function actualizarModelo()
    {
        try {
            $sentencia = "UPDATE `modelo` SET nombre = ?, cod_marca = ? WHERE cod_modelo = ?";

            $update = $this->conexion->prepare($sentencia);
            $update->execute([$this->nombre, $this->marca, $this->cod_modelo]);

            return json_encode(['status' => 'updated', 'message' => 'El Modelo ha sido actualizado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }


    public function elmDatosModelo(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {
                $this->cod_modelo = $datosLimpiados[0];
            }
        }

        return $this->eliminarModelo();
    }

    private function eliminarModelo()
    {
        try {
            $sentencia = "UPDATE `modelo` SET estado = 0 WHERE cod_modelo = ?";

            $delete = $this->conexion->prepare($sentencia);
            $delete->execute([$this->cod_modelo]);

            return json_encode(['status' => 'deleted', 'message' => 'El Modelo ha sido eliminado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }
}
