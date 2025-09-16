<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();

$mysqli = new mysqli("localhost", "root", "", "clinica-enfermedades","33065");

$salida = "";
$query = "SELECT 
            pe.id_pac_enf,
            p.doc AS documento,
            p.nombre AS paciente,
            e.nombre AS enfermedad,
            o.tipo_origen AS origen,
            pr.tipo_propagacion AS propagacion,
            ev.tipo_evolucion AS evolucion,
            s.severidad AS severidad,
            es.estado AS estado,
            pe.fecha_diag,
            pe.observaciones,
            pe.fech_registro
            FROM paciente_enfermedad pe
            INNER JOIN pacientes p            ON pe.doc_paciente   = p.doc
            INNER JOIN enfermedad e           ON pe.id_enfermedad  = e.id_enfermedad
            INNER JOIN propagacion pr         ON pe.id_propagacion = pr.id_propagacion
            INNER JOIN evolucion ev           ON pe.id_evolucion   = ev.id_evolucion
            INNER JOIN severidad s            ON pe.id_severidad   = s.id_severidad
            INNER JOIN estado es              ON pe.id_estado      = es.id_estado
            INNER JOIN enfermedad_origen eo   ON pe.id_enf_ori     = eo.id_enf_ori
            INNER JOIN origen o               ON eo.id_origen      = o.id_origen
            ORDER BY pe.id_pac_enf";

if(isset($_POST['consulta'])){
    $q = $mysqli->real_escape_string($_POST['consulta']);
    $query = "SELECT 
                pe.id_pac_enf,
                p.doc AS documento,
                p.nombre AS paciente,
                e.nombre AS enfermedad,
                o.tipo_origen AS origen,
                pr.tipo_propagacion AS propagacion,
                ev.tipo_evolucion AS evolucion,
                s.severidad AS severidad,
                es.estado AS estado,
                pe.fecha_diag,
                pe.observaciones,
                pe.fech_registro
            FROM paciente_enfermedad pe
            INNER JOIN pacientes p            ON pe.doc_paciente   = p.doc
            INNER JOIN enfermedad e           ON pe.id_enfermedad  = e.id_enfermedad
            INNER JOIN propagacion pr         ON pe.id_propagacion = pr.id_propagacion
            INNER JOIN evolucion ev           ON pe.id_evolucion   = ev.id_evolucion
            INNER JOIN severidad s            ON pe.id_severidad   = s.id_severidad
            INNER JOIN estado es              ON pe.id_estado      = es.id_estado
            INNER JOIN enfermedad_origen eo   ON pe.id_enf_ori     = eo.id_enf_ori
            INNER JOIN origen o               ON eo.id_origen      = o.id_origen
            WHERE p.nombre LIKE '%".$q."%' 
                OR e.nombre LIKE '%".$q."%'
                OR s.severidad LIKE '%".$q."%'
            ORDER BY pe.id_pac_enf";
}

$resul = $mysqli->query($query);

if($resul->num_rows > 0){
    $salida .= "<br><br>
        <table class='table table-bordered'>
            <thead class='table-primary text-white'>
                <tr>
                    <th colspan='2'>Paciente</th>
                    <th>Enfermedad</th>
                    <th>Origen Seleccionado</th>
                    <th>Propagación</th>
                    <th>Evolución</th>
                    <th>Severidad</th>
                    <th>Estado</th>
                    <th>Fecha Diagnóstico</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida .= "<tr>
            <td colspan='2' align='center'>" . $fila['paciente']    . "</td>
            <td align='center'>" . $fila['enfermedad']  . "</td>
            <td align='center'>" . $fila['origen']      . "</td>
            <td align='center'>" . $fila['propagacion'] . "</td>
            <td align='center'>" . $fila['evolucion']   . "</td>
            <td align='center'>" . $fila['severidad']   . "</td>
            <td align='center'>" . $fila['estado']      . "</td>
            <td align='center'>" . $fila['fecha_diag']  . "</td>
            <td align='center'>" . $fila['observaciones'] . "</td>
            <td>
                <a href=\"javascript:void(0);\" 
                    onclick=\"window.open('update_pac_enf.php?id=" . $fila['id_pac_enf'] . "','','width=800,height=600,toolbar=no');\">
                    <button type='button' class='btn btn-warning mx-3'>Editar/Eliminar</button>
                </a>
            </td>
        </tr>";
    }

    $salida .= "</tbody></table>";
} else {
    $salida .= "No hay datos";
}


echo $salida;
$mysqli->close();
?>
