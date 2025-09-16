<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();

$mysqli = new mysqli("localhost", "root", "", "clinica-enfermedades","33065");


$salida = "";

$query = "SELECT * FROM propagacion ORDER BY id_propagacion";

if(isset($_POST['consulta'])){
    $q = $mysqli -> real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM propagacion WHERE tipo_propagacion LIKE '%".$q."%' OR id_propagacion LIKE '%".$q."%' ORDER BY id_propagacion";
}
$resul = $mysqli ->query($query);
if($resul ->num_rows > 0){
    $salida.="<br><br> <form  method='GET'>
            <table class=' table table-bordered '>
                <thead class='table-primary text-white'>
                    <tr class='#'>
                        <th>ID</th>
                        <th>Tipo de Propagación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida.="<tr >
    <td align='center'>" . $fila['id_propagacion'] . "</td>
    <td align='center'>" . $fila['tipo_propagacion'] . "</td>
    <td>
<a href=\"javascript:void(0);\" 
    onclick=\"window.open('update_propagacion.php?id=".$fila['id_propagacion']."','','width=700,height=500,toolbar=no');\">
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