<?php
namespace Gabriel\SistemaFarmovet\controller;

use Gabriel\SistemaFarmovet\model\PlanSanitarioModel;
use function Gabriel\SistemaFarmovet\helpers\verificarRol;

    $modelo = new PlanSanitarioModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['obtenerPorId'])) {
            verificarRol([1,2,3]);
            header('Content-Type: application/json');

            $idPlan = $_POST['id_plan'] ?? null;

            
            if ($idPlan === false || $idPlan === null || $idPlan < 1) {
               
                echo json_encode(["status" => "error", "mensaje" => "El ID del plan no es válido."]);
                exit;
            }

            try {
                $plan = $modelo->consultarPlanPorId($idPlan);
                if (!$plan) {
                    
                    echo json_encode(["status" => "error", "mensaje" => "No se encontró el plan sanitario."]);
                    exit;
                }
                echo json_encode(["status" => "success", "data" => $plan]);
            } catch (\Throwable $error) {
                
                echo json_encode(["status" => "error", "mensaje" => "No se pudo consultar el plan sanitario."]);
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['obtenerCatalogos'])) {
            verificarRol([1,2,3]);
            header('Content-Type: application/json');

            try {
                echo json_encode(["status" => "success", "data" => $modelo->obtenerCatalogos()]);
            } catch (\Throwable $error) {
           
                echo json_encode(["status" => "error", "mensaje" => "No se pudieron cargar los catálogos."]);
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['obtener']) || isset($_POST['action_form']) || isset($_POST['eliminar']))) {

         verificarRol([1,2,3]);

            header('Content-Type: application/json');

            if (isset($_POST['obtener'])) {
                try {
                    $draw = (int) ($_POST['draw'] ?? 1);
                    $start = max(0, (int) ($_POST['start'] ?? 0));
                    $length = (int) ($_POST['length'] ?? 10);
                    $length = in_array($length, [5, 10, 20], true) ? $length : 10;
                    $busqueda = trim((string) ($_POST['search']['value'] ?? ''));
                    $recordsTotal = $modelo->contarPlanesSanitarios();
                    $planes = $modelo->consultarPlanes($busqueda, $start, $length);
                    echo json_encode([
                        "draw" => $draw,
                        "recordsTotal" => $recordsTotal,
                        "recordsFiltered" => $busqueda !== ''
                            ? $modelo->contarPlanesSanitarios($busqueda)
                            : $recordsTotal,
                        "data" => $planes,
                        "pendingCount" => $modelo->contarPlanesPendientes()
                    ]);
                } catch (\Throwable $error) {
                    error_log("No se pudieron consultar los planes sanitarios: " . $error->getMessage());
                    http_response_code(500);
                    echo json_encode([
                        "draw" => (int) ($_POST['draw'] ?? 1),
                        "recordsTotal" => 0,
                        "recordsFiltered" => 0,
                        "data" => [],
                        "error" => "No se pudieron cargar los planes sanitarios."
                    ]);
                }
                exit;
            }

            if (isset($_POST['action_form']) && $_POST['action_form'] === 'registrar') {

            verificarRol([1,2]);


                $idMascota = $_POST['id_mascota'] ?? '';
                $idMedicamento = $_POST['id_medicamento'] ?? '';
                $fechaAplicacion = trim($_POST['fecha_aplicacion'] ?? '');
                $proximoRefuerzo = trim($_POST['proximo_refuerzo'] ?? '');

                $modelo->clearErrors();
                $modelo->validateIdPlanSanitario($idMascota, 'id_mascota');
                $modelo->validateIdPlanSanitario($idMedicamento, 'id_medicamento');
                $modelo->validateFechaPlanSanitario($fechaAplicacion, 'fecha_aplicacion');
                $modelo->validateFechaPlanSanitario($proximoRefuerzo, 'proximo_refuerzo');
                $modelo->validateRangoFechasPlanSanitario($fechaAplicacion, $proximoRefuerzo);

                if (!empty($modelo->getErrors())) {
                    echo json_encode(["status" => "error", "errors" => $modelo->getErrors()]);
                    exit;
                }
                $res = $modelo->registrarPlan($_POST);
                echo json_encode([
                    "status" => $res ? "success" : "error",
                    "mensaje" => $res ? "" : "No se pudo guardar el plan sanitario."
                ]);
                exit;
            }

            if (isset($_POST['action_form']) && $_POST['action_form'] === 'actualizar') {

            verificarRol([1,2]);

                $idPlan = $_POST['id_plan'] ?? '';
                $idMascota = $_POST['id_mascota'] ?? '';
                $idMedicamento = $_POST['id_medicamento'] ?? '';
                $fechaAplicacion = trim($_POST['fecha_aplicacion'] ?? '');
                $proximoRefuerzo = trim($_POST['proximo_refuerzo'] ?? '');

                $modelo->clearErrors();
                $modelo->validateIdPlanSanitario($idPlan, 'id_plan');
                $modelo->validateIdPlanSanitario($idMascota, 'id_mascota');
                $modelo->validateIdPlanSanitario($idMedicamento, 'id_medicamento');
                $modelo->validateFechaPlanSanitario($fechaAplicacion, 'fecha_aplicacion');
                $modelo->validateFechaPlanSanitario($proximoRefuerzo, 'proximo_refuerzo');
                $modelo->validateRangoFechasPlanSanitario($fechaAplicacion, $proximoRefuerzo);

                if (!empty($modelo->getErrors())) {
                    echo json_encode(["status" => "error", "errors" => $modelo->getErrors()]);
                    exit;
                }
                $res = $modelo->actualizarPlan($_POST);
                echo json_encode([
                    "status" => $res ? "success" : "error",
                    "mensaje" => $res ? "" : "No se pudo actualizar el plan sanitario."
                ]);
                exit;
            }

           if (isset($_POST['eliminar'])) {

           verificarRol([1,2]);

                $res = $modelo->eliminarPlan($_POST['id_plan']);
                echo json_encode(["status" => $res ? "success" : "error"]);
                exit;
            }
        }

        require_once __DIR__ . '/../view/Plan_sanitarioView.php';
