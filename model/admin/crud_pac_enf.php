<?php
header('Content-Type: application/json; charset=utf-8');

$host     = 'localhost';
$dbname   = 'clinica-enfermedades';
$username = 'root';
$password = '';
$port     = 33065;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $accion = $_POST['accion'] ?? 'create';

        //CREAR
        if ($accion === 'create') {

            $doc_paciente   = trim($_POST['doc_paciente']);
            $id_enfermedad  = trim($_POST['id_enfermedad']);
            $id_enf_ori     = trim($_POST['id_enf_ori']);
            $id_propagacion = trim($_POST['id_propagacion']);
            $id_evolucion   = trim($_POST['id_evolucion']);
            $id_severidad   = trim($_POST['id_severidad']);
            $id_estado      = trim($_POST['id_estado']);
            $fecha_diag     = trim($_POST['fecha_diag']);
            $observaciones  = trim($_POST['observaciones']);

            $sql = $pdo->prepare(
                "INSERT INTO paciente_enfermedad
                (doc_paciente, id_enfermedad, id_enf_ori, id_propagacion, id_evolucion, id_severidad, id_estado, fecha_diag, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $sql->execute([
                $doc_paciente,
                $id_enfermedad,
                $id_enf_ori,
                $id_propagacion,
                $id_evolucion,
                $id_severidad,
                $id_estado,
                $fecha_diag,
                $observaciones
            ]);

            echo json_encode(['message' => 'Paciente con enfermedad registrado correctamente.']);
            exit;
        }

        //ACTUALIZAR
        if ($accion === 'update') {
            $id_pac_enf     = trim($_POST['id_pac_enf']);
            $doc_paciente   = trim($_POST['doc_paciente']);
            $id_enfermedad  = trim($_POST['id_enfermedad']);
            $id_enf_ori     = trim($_POST['id_enf_ori']);
            $id_propagacion = trim($_POST['id_propagacion']);
            $id_evolucion   = trim($_POST['id_evolucion']);
            $id_severidad   = trim($_POST['id_severidad']);
            $id_estado      = trim($_POST['id_estado']);
            $fecha_diag     = trim($_POST['fecha_diag']);
            $observaciones  = trim($_POST['observaciones']);

            $sql = $pdo->prepare(
                "UPDATE paciente_enfermedad
                SET doc_paciente = ?, id_enfermedad = ?, id_enf_ori = ?, id_propagacion = ?, 
                id_evolucion = ?, id_severidad = ?, id_estado = ?, fecha_diag = ?, observaciones = ?
                WHERE id_pac_enf = ?"
            );
            $sql->execute([
                $doc_paciente,
                $id_enfermedad,
                $id_enf_ori,
                $id_propagacion,
                $id_evolucion,
                $id_severidad,
                $id_estado,
                $fecha_diag,
                $observaciones,
                $id_pac_enf
            ]);

            echo json_encode(['message' => 'Paciente con enfermedad actualizado correctamente.']);
            exit;
        }

        //ELIMINAR
        if ($accion === 'delete') {
            $id_pac_enf = trim($_POST['id_pac_enf']);
            $sql = $pdo->prepare("DELETE FROM paciente_enfermedad WHERE id_pac_enf = ?");
            $sql->execute([$id_pac_enf]);

            echo json_encode(['message' => 'Paciente con enfermedad eliminada correctamente.']);
            exit;
        }

        echo json_encode(['error' => 'Acción no reconocida.']);

    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }

} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}
