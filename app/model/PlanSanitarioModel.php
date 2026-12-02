<?php
namespace Gabriel\SistemaFarmovet\model;

use Gabriel\SistemaFarmovet\config\ConexionBD;
use Gabriel\SistemaFarmovet\helpers\traits\Validation;
use Gabriel\SistemaFarmovet\helpers\traits\PlanSanitarioValidation;
use PDO;
use Exception;


class PlanSanitarioModel extends ConexionBD {

     use Validation;
     use PlanSanitarioValidation;

    public function registrarPlan($datos) {
        try {
            $db = $this->getConexion(); 
            $sql = "INSERT INTO plan_sanitario (id_mascota, id_medicamento, fecha_aplicacion, proximo_refuerzo, estado) VALUES (?, ?, ?, ?, 1)";
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                $datos['id_mascota'],
                $datos['id_medicamento'],
                $datos['fecha_aplicacion'],
                $datos['proximo_refuerzo']
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function consultarPlanes(?string $busqueda = null, int $start = 0, ?int $length = null): array {
        try {
            $db = $this->getConexion();
            $sql = "SELECT p.id_plan, p.id_mascota, m.nombre AS nombre_mascota,
                           p.id_medicamento, med.nombre_medicamento,
                           p.fecha_aplicacion, p.proximo_refuerzo
                    FROM plan_sanitario p
                    INNER JOIN mascota m ON p.id_mascota = m.id_mascota
                    INNER JOIN medicamento med ON p.id_medicamento = med.id_medicamento
                    WHERE p.estado = 1";
            if ($busqueda !== null && $busqueda !== '') {
                $sql .= " AND (CAST(p.id_plan AS CHAR) LIKE :param
                           OR CAST(p.id_mascota AS CHAR) LIKE :mascota_id
                           OR m.nombre LIKE :mascota_nombre
                           OR CAST(p.id_medicamento AS CHAR) LIKE :medicamento_id
                           OR med.nombre_medicamento LIKE :medicamento_nombre
                           OR p.fecha_aplicacion LIKE :fecha_aplicacion
                           OR p.proximo_refuerzo LIKE :proximo_refuerzo)";
            }
            $sql .= " ORDER BY p.id_plan DESC";
            if ($length !== null) {
                $sql .= " LIMIT :limite OFFSET :offset";
            }
            $stmt = $db->prepare($sql);
            if ($busqueda !== null && $busqueda !== '') {
                $valorBusqueda = '%' . $busqueda . '%';
                foreach ([':param', ':mascota_id', ':mascota_nombre', ':medicamento_id', ':medicamento_nombre', ':fecha_aplicacion', ':proximo_refuerzo'] as $parametro) {
                    $stmt->bindValue($parametro, $valorBusqueda, PDO::PARAM_STR);
                }
            }
            if ($length !== null) {
                $stmt->bindValue(':limite', $length, PDO::PARAM_INT);
                $stmt->bindValue(':offset', $start, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw $e;
        }
    }
    public function consultarPlanPorId($id_plan) {
        try {
            $db = $this->getConexion();
            $sql = "SELECT p.id_plan, p.id_mascota, m.nombre AS nombre_mascota,";
            $sql .= " p.id_medicamento, med.nombre_medicamento,";
            $sql .= " p.fecha_aplicacion, p.proximo_refuerzo
                      FROM plan_sanitario p
                      INNER JOIN mascota m ON p.id_mascota = m.id_mascota
                      INNER JOIN medicamento med ON p.id_medicamento = med.id_medicamento
                      WHERE p.estado = 1 AND p.id_plan = :id_plan";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_plan', $id_plan, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function actualizarPlan($datos) {
        try {
            $db = $this->getConexion();
            $sql = "UPDATE plan_sanitario SET id_mascota = ?, id_medicamento = ?, fecha_aplicacion = ?, proximo_refuerzo = ? WHERE id_plan = ?";
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                $datos['id_mascota'],
                $datos['id_medicamento'],
                $datos['fecha_aplicacion'],
                $datos['proximo_refuerzo'],
                $datos['id_plan']
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function eliminarPlan($id_plan) {
        try {
            $db = $this->getConexion();
            $sql = "UPDATE plan_sanitario SET estado = 0 WHERE id_plan = ?";
            $stmt = $db->prepare($sql);
            return $stmt->execute([$id_plan]);
        } catch (Exception $e) {
            return false;
        }
    }

     public function contarPlanesSanitarios(?string $busqueda = null): int {
        $conex = $this->getConexion();
        if ($busqueda === null || $busqueda === '') {
            $query = $conex->query("SELECT COUNT(*) FROM plan_sanitario WHERE estado = 1");
        } else {
            $query = $conex->prepare(
                "SELECT COUNT(*)
                 FROM plan_sanitario p
                 INNER JOIN mascota m ON p.id_mascota = m.id_mascota
                 INNER JOIN medicamento med ON p.id_medicamento = med.id_medicamento
                 WHERE p.estado = 1
                   AND (CAST(p.id_plan AS CHAR) LIKE :param
                        OR CAST(p.id_mascota AS CHAR) LIKE :mascota_id
                        OR m.nombre LIKE :mascota_nombre
                        OR CAST(p.id_medicamento AS CHAR) LIKE :medicamento_id
                        OR med.nombre_medicamento LIKE :medicamento_nombre
                        OR p.fecha_aplicacion LIKE :fecha_aplicacion
                        OR p.proximo_refuerzo LIKE :proximo_refuerzo)"
            );
            $valorBusqueda = '%' . $busqueda . '%';
            foreach ([':param', ':mascota_id', ':mascota_nombre', ':medicamento_id', ':medicamento_nombre', ':fecha_aplicacion', ':proximo_refuerzo'] as $parametro) {
                $query->bindValue($parametro, $valorBusqueda, PDO::PARAM_STR);
            }
            $query->execute();
        }

        return (int) $query->fetchColumn();
    }

    public function contarPlanesPendientes(): int {
        $query = $this->getConexion()->query(
            "SELECT COUNT(*) FROM plan_sanitario
             WHERE estado = 1 AND proximo_refuerzo <= CURRENT_DATE"
        );

        return (int) $query->fetchColumn();
	}

    public function obtenerCatalogos(){

        try {
            $db = $this->getConexion();
            $mascotas = $db->query("SELECT id_mascota, nombre FROM mascota WHERE estado = 1")->fetchAll(PDO::FETCH_ASSOC);
            $medicamentos = $db->query("SELECT id_medicamento, nombre_medicamento FROM medicamento WHERE estado = 1")->fetchAll(PDO::FETCH_ASSOC);
            return [
                'mascotas' => $mascotas,
                'medicamentos' => $medicamentos
            ];
        } catch (Exception $e) {
            throw $e;
        }
    }
}
