<?php
require_once("../../database/connection.php");
$db = new database;
$con = $db-> conectar();

if (isset($_POST['id_enfermedad'])) {
    $id_enfermedad = $_POST['id_enfermedad'];

    $sql = $con->prepare("SELECT eo.id_enf_ori, e.nombre AS enfermedad, o.tipo_origen
                                FROM enfermedad_origen eo
                                INNER JOIN enfermedad e ON eo.id_enfermedad = e.id_enfermedad
                                INNER JOIN origen o ON eo.id_origen = o.id_origen
                                WHERE eo.id_enfermedad = :id_enfermedad");
    $sql->bindParam(':id_enfermedad', $id_enfermedad);
    $sql->execute();
    $origenes = $sql->fetchAll(PDO::FETCH_ASSOC);
    echo "<option value='' disabled>Seleccione un origen</option>";
    foreach ($origenes as $o) {
        echo "<option value='".$o['id_enf_ori']."'>".$o['tipo_origen']."</option>";
    }
}
?>