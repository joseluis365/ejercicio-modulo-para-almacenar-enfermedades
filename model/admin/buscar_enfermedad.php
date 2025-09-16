<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();

$mysqli = new mysqli("localhost", "root", "", "clinica-enfermedades","33065");


$salida = "";

$query = "SELECT * FROM enfermedad INNER JOIN sistema_afectado ON enfermedad.id_sis_afec = sistema_afectado.id_sis_afec ORDER BY enfermedad.id_enfermedad";

if(isset($_POST['consulta'])){
    $q = $mysqli -> real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM enfermedad INNER JOIN sistema_afectado ON enfermedad.id_sis_afec = sistema_afectado.id_sis_afec WHERE enfermedad.nombre LIKE '%".$q."%' 
                OR enfermedad.codigoCIE LIKE '%".$q."%' ORDER BY enfermedad.id_enfermedad 
                ";
}
$resul = $mysqli ->query($query);
if($resul ->num_rows > 0){
    $salida.="<br><br> <form  method='GET'>
            <table class=' table table-bordered '>
                <thead class='table-primary text-white'>
                    <tr class='#'>
                        <th>ID enfermedad</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Codigo CIE</th>
                        <th>Sintomas</th>
                        <th class='col-2'>Tratamiento</th>
                        <th>Sistema Afectado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida.="<tr >
    <td align='center'>" . $fila['id_enfermedad'] . "</td>
    <td align='center'>" . $fila['nombre'] . "</td>
    <td align='center'>" . $fila['descripcion']. "</td>
    <td align='center'>" . $fila['codigoCIE']. "</td>
    <td align='center'>" . $fila['sintomas']. "</td>
    <td align='center'>" . $fila['tratamiento']. "</td>
    <td align='center'>" . $fila['sistema_afec']. "</td>
    <td>
<a href=\"javascript:void(0);\" 
    onclick=\"window.open('update_enfermedad.php?id=".$fila['id_enfermedad']."','','width=700,height=500,toolbar=no');\">
    <button type='button' class='btn btn-warning mx-3'>Editar/Eliminar</button>
</a>
</td>
</tr>";
    }
    $salida.="</tbody></table>";
} else {
    $salida.="No hay datos";
}

echo $salida;
$mysqli->close();
?>