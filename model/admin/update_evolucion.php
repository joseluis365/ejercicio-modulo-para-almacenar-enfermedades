<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db-> conectar();

$id = $_GET['id'];
$sql = $con->prepare("SELECT * FROM evolucion WHERE id_evolucion = ?");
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
            const datos = new FormData(document.getElementById('form-evolucion'));
            datos.append('accion', accion);
            try{
                const resp = await fetch('crud_evolucion.php',{method:'POST',body:datos});
                const json = await resp.json();
                alert(json.message || json.error || 'Operación completada');
                if(!json.error){ window.close(); }
            }catch(error){ console.error(error);
            alert('Error: '+ error); }
        }
    </script>
<head>
    <meta charset="utf-8">
    <title>Editar Evolución</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="centrar();">
    <h1 class="mx-3">Datos de la Evolución</h1>
    <div class="mx-3">
        <table>
        <form method="POST" id="form-evolucion" enctype="multipart/form-data" autocomplete="off">
            <tr>
                <td>ID</td>
                <td><input class="form-control" type="number" name="id_evolucion" id="id_evolucion" value="<?php echo $resultado['id_evolucion']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Tipo de Evolución</td>
                <td><input class="form-control" type="text" name="tipo_evolucion" id="tipo_evolucion" value="<?php echo $resultado['tipo_evolucion']; ?>" required></td>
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