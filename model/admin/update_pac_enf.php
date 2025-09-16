<<?php 
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();

$id = $_GET['id'];

$sql = $con->prepare(
    "SELECT pe.*, 
            p.nombre AS paciente,
            e.nombre AS enfermedad,
            o.tipo_origen AS origen,
            pr.tipo_propagacion AS propagacion,
            ev.tipo_evolucion AS evolucion,
            s.severidad AS severidad,
            es.estado AS estado
        FROM paciente_enfermedad pe
        INNER JOIN pacientes p      ON pe.doc_paciente   = p.doc
        INNER JOIN enfermedad e     ON pe.id_enfermedad  = e.id_enfermedad
        INNER JOIN enfermedad_origen eo ON pe.id_enf_ori = eo.id_enf_ori
        INNER JOIN origen o         ON eo.id_origen      = o.id_origen
        INNER JOIN propagacion pr   ON pe.id_propagacion = pr.id_propagacion
        INNER JOIN evolucion ev     ON pe.id_evolucion   = ev.id_evolucion
        INNER JOIN severidad s      ON pe.id_severidad   = s.id_severidad
        INNER JOIN estado es        ON pe.id_estado      = es.id_estado
        WHERE pe.id_pac_enf = ?"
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
        const datos = new FormData(document.getElementById('form-pac-enf'));
        datos.append('accion', accion);
        try{
            const resp = await fetch('crud_pac_enf.php',{method:'POST',body:datos});
            const json = await resp.json();
            alert(json.message || json.error || 'Operación completada');
            if(!json.error){ window.close(); }
        }catch(err){ alert('Error: '+err); }
    }
</script>
<head>
    <meta charset="utf-8">
    <title>Editar Relación Paciente–Enfermedad</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="centrar();">
<h1 class="mx-3">Editar Paciente–Enfermedad</h1>
<div class="mx-3">
<form method="POST" id="form-pac-enf" enctype="multipart/form-data" autocomplete="off">
<table>
    <tr>
        <td>ID Relación</td>
        <td><input class="form-control" type="number" name="id_pac_enf" id="id_pac_enf" 
            value="<?php echo $resultado['id_pac_enf']; ?>" readonly></td>
    </tr>
    <tr>
        <td>Paciente</td>
        <td>
            <select class="form-select" name="doc_paciente" id="doc_paciente" required>
                <option value="<?php echo $resultado['doc_paciente']; ?>">
                    <?php echo $resultado['paciente']; ?>
                </option>
                <?php
                $pac = $con->query("SELECT doc,nombre FROM pacientes");
                while ($p = $pac->fetch(PDO::FETCH_ASSOC)){
                    if($p['doc'] != $resultado['doc_paciente']){
                        echo "<option value='" . $p['doc'] . "'>" . $p['nombre'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Enfermedad</td>
        <td>
            <select class="form-select" name="id_enfermedad" id="id_enfermedad" required>
                <option value="<?php echo $resultado['id_enfermedad']; ?>">
                    <?php echo $resultado['enfermedad']; ?>
                </option>
                <?php
                $enf = $con->query("SELECT id_enfermedad,nombre FROM enfermedad");
                while ($e = $enf->fetch(PDO::FETCH_ASSOC)){
                    if($e['id_enfermedad'] != $resultado['id_enfermedad']){
                        echo "<option value='" . $e['id_enfermedad'] . "'>" . $e['nombre'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
    <td>Origen</td>
    <td>
        <select class="form-select" name="id_enf_ori" id="id_enf_ori" required>
            <option value="<?php echo $resultado['id_enf_ori']; ?>">
                <?php echo $resultado['origen']; ?>
            </option>
            <?php
            // Traer id_enf_ori y el nombre legible del origen
            $ori = $con->prepare("SELECT eo.id_enf_ori, o.tipo_origen
                FROM enfermedad_origen eo
                INNER JOIN origen o ON eo.id_origen = o.id_origen WHERE eo.id_enfermedad = ?
            ");
            $ori->execute([$resultado['id_enfermedad']]);
            while ($o = $ori->fetch(PDO::FETCH_ASSOC)) {
                if ($o['id_enf_ori'] != $resultado['id_enf_ori']) {
                    echo "<option value='" . $o['id_enf_ori'] . "'>" . $o['tipo_origen'] . "</option>";
                }
            }
            ?>
        </select>
    </td>
</tr>

    <tr>
        <td>Propagación</td>
        <td>
            <select class="form-select" name="id_propagacion" id="id_propagacion" required>
                <option value="<?php echo $resultado['id_propagacion']; ?>">
                    <?php echo $resultado['propagacion']; ?>
                </option>
                <?php
                $prop = $con->query("SELECT id_propagacion,tipo_propagacion FROM propagacion");
                while ($pr = $prop->fetch(PDO::FETCH_ASSOC)){
                    if($pr['id_propagacion'] != $resultado['id_propagacion']){
                        echo "<option value='" . $pr['id_propagacion'] . "'>" . $pr['tipo_propagacion'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Evolución</td>
        <td>
            <select class="form-select" name="id_evolucion" id="id_evolucion" required>
                <option value="<?php echo $resultado['id_evolucion']; ?>">
                    <?php echo $resultado['evolucion']; ?>
                </option>
                <?php
                $evo = $con->query("SELECT id_evolucion,tipo_evolucion FROM evolucion");
                while ($ev = $evo->fetch(PDO::FETCH_ASSOC)){
                    if($ev['id_evolucion'] != $resultado['id_evolucion']){
                        echo "<option value='" . $ev['id_evolucion'] . "'>" . $ev['tipo_evolucion'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Severidad</td>
        <td>
            <select class="form-select" name="id_severidad" id="id_severidad" required>
                <option value="<?php echo $resultado['id_severidad']; ?>">
                    <?php echo $resultado['severidad']; ?>
                </option>
                <?php
                $sev = $con->query("SELECT id_severidad,severidad FROM severidad");
                while ($s = $sev->fetch(PDO::FETCH_ASSOC)){
                    if($s['id_severidad'] != $resultado['id_severidad']){
                        echo "<option value='" . $s['id_severidad'] . "'>" . $s['severidad'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Estado</td>
        <td>
            <select class="form-select" name="id_estado" id="id_estado" required>
                <option value="<?php echo $resultado['id_estado']; ?>">
                    <?php echo $resultado['estado']; ?>
                </option>
                <?php
                $est = $con->query("SELECT id_estado,estado FROM estado");
                while ($es = $est->fetch(PDO::FETCH_ASSOC)){
                    if($es['id_estado'] != $resultado['id_estado']){
                        echo "<option value='" . $es['id_estado'] . "'>" . $es['estado'] . "</option>";
                    }
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Fecha Diagnóstico</td>
        <td><input class="form-control" type="date" name="fecha_diag" id="fecha_diag"
            value="<?php echo $resultado['fecha_diag']; ?>" required></td>
    </tr>
    <tr>
        <td>Observaciones</td>
        <td><input class="form-control" type="text" name="observaciones" id="observaciones"
            value="<?php echo $resultado['observaciones']; ?>"></td>
    </tr>
    <tr>
        <td><button type="button" class="btn btn-primary my-3 mx-1" 
            onclick="enviarFormulario(event,'update')">Actualizar Datos</button></td>
        <td><button type="button" class="btn btn-danger my-3" 
            onclick="enviarFormulario(event,'delete')">Eliminar</button></td>
    </tr>
</table>
</form>
</div>
</body>
</html>

