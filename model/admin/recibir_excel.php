<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db->conectar();
    if (!$con) {
        die("Error de conexión a la base de datos: " . mysqli_connect_error());
    }

$tipo = $_FILES['archivo_excel']['type'];
$tamanio = $_FILES['archivo_excel']['size'];
$archivoTmp = $_FILES['archivo_excel']['tmp_name'];
$lineas = file($archivoTmp);  


$i = 0;

foreach ($lineas as $linea) {
    $cantidadRegistros = count($lineas);
    $cantidadRegistrosAgregados = $cantidadRegistros - 1;

    if ($i != 0) {
        $datos = explode(";", $linea);

        $id = !empty($datos[0]) ? ($datos[0]) : '';
        $nombre = !empty($datos[1]) ? ($datos[1]) : '';
        $descripcion = !empty($datos[2]) ? ($datos[2]) : '';
        $codigoCIE = !empty($datos[3]) ? ($datos[3]) : '';
        $sintomas = !empty($datos[4]) ? ($datos[4]) : '';
        $tratamiento = !empty($datos[5]) ? ($datos[5]) : '';
        $idSistema = !empty($datos[6]) ? ($datos[6]) : '';
    }

if( !empty($id)){
    $checkIdDuplicate = ("SELECT id_enfermedad FROM enfermedades WHERE id_enfermedad ='" . ($id) . "'");
        $ca_dupli = mysqli_query($con, $checkIdDuplicate);
        $cant_duplicidad = mysqli_num_rows($ca_dupli);
}


if( $cant_duplicidad == 0 ) {

    $insertarData = "INSERT INTO enfermedad (id_enfermedad, nombre, descripcion, codigoCIE, sintomas, tratamiento, id_sis_afec) 
                    VALUES ('$id', '$nombre', '$descripcion', '$codigoCIE', '$sintomas', '$tratamiento', '$idSistema')";
                    mysqli_query($con, $insertarData);
} else {
    $updateData = "UPDATE enfermedad SET 
                    nombre = '$nombre', 
                    descripcion = '$descripcion', 
                    codigoCIE = '$codigoCIE', 
                    sintomas = '$sintomas', 
                    tratamiento = '$tratamiento', 
                    id_sis_afec = '$idSistema' 
                    WHERE id_enfermedad = '$id'";
        $result_update = mysqli_query($con, $updateData);
        }
    
    $i++;
}

?>