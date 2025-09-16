<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();

$mysqli = new mysqli("localhost", "root", "", "clinica-enfermedades","33065");


$salida = "";

$query = "SELECT * FROM pacientes INNER JOIN rol ON pacientes.id_rol = rol.id_rol ORDER BY pacientes.doc ";

if(isset($_POST['consulta'])){
    $q = $mysqli -> real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM pacientes INNER JOIN rol ON pacientes.id_rol = rol.id_rol WHERE pacientes.nombre LIKE '%".$q."%' 
                OR pacientes.doc LIKE '%".$q."%' ORDER BY pacientes.doc 
                ";
}
$resul = $mysqli ->query($query);
if($resul ->num_rows > 0){
    $salida.="<br><br> <form  method='GET'>
            <table class=' table table-bordered '>
                <thead class='table-primary text-white'>
                    <tr class='#'>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Sexo</th>
                        <th>Telefono</th>
                        <th>Direccion</th>
                        <th class='col-2'>Correo</th>
                        <th>Nombre de la Foto</th>
                        <th class='col-2'>Fecha de Nacimiento</th>
                        <th>ROL</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida.="<tr >
    <td align='center'>" . $fila['doc'] . "</td>
    <td align='center'>" . $fila['nombre'] . "</td>
    <td align='center'>" . $fila['sexo']. "</td>
    <td align='center'>" . $fila['telefono']. "</td>
    <td align='center'>" . $fila['direccion']. "</td>
    <td align='center'>" . $fila['email']. "</td>
    <td align='center'>" . basename($fila['foto']). "</td>
    <td align='center'>" . $fila['fech_naci']. "</td>
    <td align='center'>" . $fila['rol']. "</td>
    <td>
<a href=\"javascript:void(0);\" 
    onclick=\"window.open('update_paciente.php?doc=".$fila['doc']."','','width=700,height=500,toolbar=no');\">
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