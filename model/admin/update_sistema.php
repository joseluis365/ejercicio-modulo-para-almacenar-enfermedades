<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db-> conectar();

$id = $_GET['id'];
$sql = $con->prepare("SELECT * FROM sistema_afectado WHERE id_sis_afec = ?");
$sql->execute([$id]);
$resultado = $sql->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
    <script>
        function centrar() {
            iz=(screen.width-document.body.clientWidth) / 2;
            de=(screen.height-document.body.clientHeight) / 2;
            moveTo(iz,de);
        }

        async function enviarFormulario(e,accion){
            e.preventDefault();
            const datos = new FormData(document.getElementById('form-sistema'));
            datos.append('accion', accion);
            try{
                const resp = await fetch('crud_sistema.php',{method:'POST',body:datos});
                const json = await resp.json();
                alert(json.message || json.error || 'Operación completada');
                if(!json.error){ window.close(); }
            }catch(error){ console.error(error);
            alert('Error: '+ error); }
        }
    </script>
<head>
    <meta charset="utf-8">
    <title>Editar Sistema</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="centrar();">
    <h1 class="mx-3">Datos del Sistema</h1>
    <div class="mx-3">
        <table>
        <form method="POST" id="form-sistema" enctype="multipart/form-data" autocomplete="off">
            <tr>
                <td>ID</td>
                <td><input class="form-control" type="number" name="id_sistema" id="id_sistema" value="<?php echo $resultado['id_sis_afec']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Tipo de Sistema</td>
                <td><input class="form-control" type="text" name="tipo_sistema" id="tipo_sistema" value="<?php echo $resultado['sistema_afec']; ?>" required></td>
            </tr>
            <tr>
                <td><button class="btn btn-primary my-3 mx-1" onclick="enviarFormulario(event,'update')">Actualizar Datos</button></td>
                <td><button class="btn btn-danger my-3" onclick="enviarFormulario(event,'delete')">Eliminar</button></td>
            </tr>
        </form>
        </table>
    </div>
</body>
</html>