<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();

$mysqli = new mysqli("localhost", "root", "", "clinica-enfermedades","33065");


$salida = "";

$query = "SELECT * FROM sistema_afectado ORDER BY id_sis_afec";

if(isset($_POST['consulta'])){
    $q = $mysqli -> real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM sistema_afectado WHERE sistema_afec LIKE '%".$q."%' OR id_sis_afec LIKE '%".$q."%' ORDER BY id_sis_afec";
}
$resul = $mysqli ->query($query);
if($resul ->num_rows > 0){
    $salida.="<br><br> <form  method='GET'>
            <table class=' table table-bordered '>
                <thead class='table-primary text-white'>
                    <tr class='#'>
                        <th>ID</th>
                        <th>Tipo de Sistema Afectado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida.="<tr >
    <td align='center'>" . $fila['id_sis_afec'] . "</td>
    <td align='center'>" . $fila['sistema_afec'] . "</td>
    <td>
<a href=\"javascript:void(0);\" 
    onclick=\"window.open('update_sistema.php?id=".$fila['id_sis_afec']."','','width=700,height=500,toolbar=no');\">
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