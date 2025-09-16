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
            $id = trim($_POST['id_severidad']);
            $tipo = trim($_POST['severidad']);

            $sql = $pdo->prepare("INSERT INTO severidad 
                (id_severidad, severidad) 
                VALUES (?, ?)");
            $sql->execute([
                $id,
                $tipo
            ]);

            echo json_encode(['message' => 'Severidad registrada correctamente.']);
            exit;
        }

        //ACTUALIZAR
        if ($accion === 'update') {
            $id           = trim($_POST['id_severidad']); 
            $tipo  = trim($_POST['severidad']);

            $sql = "UPDATE severidad
                    SET severidad = ?
                    WHERE id_severidad = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $tipo,
                $id
            ]);

            echo json_encode(['message' => 'Severidad actualizada correctamente.']);
            exit;
        }

        //ELIMINAR
        if ($accion === 'delete') {
            $id = trim($_POST['id_severidad']);
            $sql = $pdo->prepare("DELETE FROM severidad WHERE id_severidad = ?");
            $sql->execute([$id]);
            echo json_encode(['message' => 'Severidad eliminada correctamente.']);
            exit;
        }

        echo json_encode(['error' => 'Acción no reconocida.']);
    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}