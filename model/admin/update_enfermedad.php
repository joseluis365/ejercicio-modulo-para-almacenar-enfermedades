<?php 
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();

$id = $_GET['id'];

$sql = $con->prepare(
    "SELECT * from enfermedad INNER JOIN sistema_afectado ON enfermedad.id_sis_afec = sistema_afectado.id_sis_afec WHERE id_enfermedad = ?"
);
$sql->execute([$id]);
$resultado = $sql->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<script>
    function centrar() {
        iz=(screen.width-document.body.clientWidth)/2;
        de=(screen.height-document.body.clientHeight)/2;
        moveTo(iz,de);
    }
    async function enviarFormulario(e,accion){
        e.preventDefault();
        const datos = new FormData(document.getElementById('form-enfermedad'));
        datos.append('accion', accion);
        try{
            const resp = await fetch('crud_enfermedad.php',{method:'POST',body:datos});
            const json = await resp.json();
            alert(json.message || json.error || 'Operación completada');
            if(!json.error){ window.close(); }
        }catch(err){ alert('Error: '+err); }
    }
</script>
<head>
    <meta charset="utf-8">
    <title>Editar Enfermedad</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="centrar();">
<h1 class="mx-3">Editar Enfermedad</h1>
<div class="mx-3">
<form method="POST" id="form-enfermedad" enctype="multipart/form-data" autocomplete="off">
<table>
    <tr>
        <td>ID Enfermedad</td>
        <td><input class="form-control" type="number" name="id_enfermedad" id="id_enfermedad" value="<?php echo $resultado['id_enfermedad']; ?>" readonly></td>
    </tr>
    <tr>
        <td>Nombre</td>
        <td><input class="form-control" type="text" name="nombre" id="nombre" value="<?php echo $resultado['nombre']; ?>" required></td>
    </tr>
    <tr>
        <td>descripcion</td>
        <td><input class="form-control" type="text" name="descripcion" id="descripcion" value="<?php echo $resultado['descripcion']; ?>" required></td>
    </tr>
    <tr>
        <td>Codigo CIE</td>
        <td><input class="form-control" type="text" name="codigo_cie" id="codigo_cie" value="<?php echo $resultado['codigoCIE']; ?>" required></td>
    </tr>
    <tr>
        <td>sintomas</td>
        <td><input class="form-control" type="text" name="sintomas" id="sintomas" value="<?php echo $resultado['sintomas']; ?>" required></td>
    </tr>
    <tr>
        <td>Tratamiento</td>
        <td><input class="form-control" type="text" name="tratamiento" id="tratamiento" value="<?php echo $resultado['tratamiento']; ?>" required></td>
    </tr>
    <tr>
        <td>Sistema Afectado</td>
        <td><select class="ms-2 mb-5 form-select input" name="id_sis_afec" id="id_sis_afec" required>
                <option value="<?php echo $resultado['id_sis_afec']; ?>"><?php echo $resultado['sistema_afec']; ?></option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM sistema_afectado");
                        $control -> execute();

                        while ($tp = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $tp['id_sis_afec'] . ">" . $tp['sistema_afec'] . "</option>";
                        }
                    ?>
            </select></td>
    </tr>
    <tr>
        <td><button class="btn btn-primary my-3 mx-1" 
            onclick="enviarFormulario(event,'update')">Actualizar Datos</button></td>
        <td><button class="btn btn-danger my-3" 
            onclick="enviarFormulario(event,'delete')">Eliminar</button></td>
    </tr>
</table>
</form>
</div>
</body>
</html>

