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
            $id = trim($_POST['id_origen']);
            $tipo = trim($_POST['tipo_origen']);


            $sql = $pdo->prepare("INSERT INTO origen 
                (id_origen, tipo_origen) 
                VALUES (?, ?)");
            $sql->execute([
                $id,
                $tipo
            ]);

            echo json_encode(['message' => 'Origen registrado correctamente.']);
            exit;
        }

        //ACTUALIZAR
        if ($accion === 'update') {
            $id           = trim($_POST['id_origen']); 
            $tipo  = trim($_POST['tipo_origen']);

            $sql = "UPDATE origen
                    SET tipo_origen = ?
                    WHERE id_origen = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $tipo,
                $id
            ]);

            echo json_encode(['message' => 'Origen actualizado correctamente.']);
            exit;
        }

        //ELIMINAR
        if ($accion === 'delete') {
            $id = trim($_POST['id_origen']);
            $sql = $pdo->prepare("DELETE FROM origen WHERE id_origen = ?");
            $sql->execute([$id]);
            echo json_encode(['message' => 'Origen eliminado correctamente.']);
            exit;
        }

        echo json_encode(['error' => 'Acción no reconocida.']);
    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}