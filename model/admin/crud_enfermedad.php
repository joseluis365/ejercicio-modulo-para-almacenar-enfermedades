<?php
header('Content-Type: application/json; charset=utf-8');
$host = 'localhost';
$dbname = 'clinica-enfermedades';
$username = 'root';
$password = '';
$port = 33065;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $accion = $_POST['accion'] ?? 'create'; 

        //CREAR
        if ($accion === 'create') {
            $nombre       = trim($_POST['nombre']);
            $descripcion  = trim($_POST['descripcion']);
            $codigo_cie   = trim($_POST['codigo_cie']);
            $sintomas     = trim($_POST['sintomas']);
            $tratamiento  = trim($_POST['tratamiento']);
            $id_sis_afec  = trim($_POST['id_sis_afec']);

            // Inserción en la tabla de enfermedades
            $sql = $pdo->prepare("INSERT INTO enfermedad 
                (nombre, descripcion, codigoCIE, sintomas, tratamiento, id_sis_afec) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $sql->execute([
                $nombre,
                $descripcion,
                $codigo_cie,
                $sintomas,
                $tratamiento,
                $id_sis_afec
            ]);

            echo json_encode(['message' => 'Enfermedad registrada correctamente.']);
            exit;
        }

        //ACTUALIZAR
        if ($accion === 'update') {
            $id           = trim($_POST['id']); 
            $nombre       = trim($_POST['nombre']);
            $descripcion  = trim($_POST['descripcion']);
            $codigo_cie   = trim($_POST['codigoCIE']);
            $sintomas     = trim($_POST['sintomas']);
            $tratamiento  = trim($_POST['tratamiento']);
            $id_sis_afec  = trim($_POST['id_sis_afec']);

            $sql = "UPDATE enfermedad
                    SET nombre = ?, descripcion = ?, codigoCIE = ?, sintomas = ?, tratamiento = ?, id_sis_afec = ?
                    WHERE id_enfermedad = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nombre,
                $descripcion,
                $codigo_cie,
                $sintomas,
                $tratamiento,
                $id_sis_afec,
                $id
            ]);

            echo json_encode(['message' => 'Enfermedad actualizada correctamente.']);
            exit;
        }

        //ELIMINAR
        if ($accion === 'delete') {
            $id = trim($_POST['id']);
            $sql = $pdo->prepare("DELETE FROM enfermedad WHERE id_enfermedad = ?");
            $sql->execute([$id]);
            echo json_encode(['message' => 'Enfermedad eliminada correctamente.']);
            exit;
        }

        echo json_encode(['error' => 'Acción no reconocida.']);
    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}
