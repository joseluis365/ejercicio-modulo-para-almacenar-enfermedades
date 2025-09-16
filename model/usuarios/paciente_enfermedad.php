<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
?>



<?php
if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("location:../../index.html");
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    
    <link rel="icon" type="image/x-icon" href="../../controller/image/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../controller/css/style.css">
    <title>Modulo de Administración - MediRegistro</title>
</head>
<body class="body2">
      <header class="header d-flex justify-content-between align-items-center">
        <div class="d-flex">
        <img src="../../controller/image/logo.png" alt="Logo MediRegistro" class="logo">
          <div>
            <h2 class="m-0">MediRegistro</h2>
            <p class="m-0">Tu salud, nuestra prioridad</p>
          </div>
        </div>
          <form class="cerrar-sesion" method="POST">
          <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
    </form>
    </header>
        <div class="container-navbar d-flex">
      <!-- Sidebar -->
      <div class="menu bg-dark text-white sidebar pt-2   vh-100">
        <h4 class="mb-4 texto px-3 py-3">Menú</h4>
        <ul class="nav flex-column">
          <li class="nav-item py-1 fs-5">
            <a href="index.php" class="nav-link text-white">Inicio</a>
          </li>
          <li class="nav-item py-2 fs-5 activo">
            <a href="paciente_enfermedad.php" class="nav-link text-white">Enfermedades</a>
          </li>

      </div>

      <!-- Contenido -->
      <div class="flex-grow-1 p-3">
        <h1>Aquí estan Todas las Enfermedades que Registras</h1>
      <div class="mt-3">
        <a href="" onclick="window.open('nueva_enfermedad.php','','width= 700,height=600, toolbar=NO'); 
                        void(null);"><button class="btn btn-primary">Registrar nueva Enfermedad</button></a>
        </div>
        <br><br>
      <div class="col-11 m-0 ">
        <div id="datos"> </div>
        </div>


    </div>
    </div>




<script>
  $(buscar_datos());

function buscar_datos(consulta){
    $.ajax({
        url: 'buscar_pac_enf.php',
        type: 'POST',
        dataType: 'html',
        data: {consulta:consulta},
        })
    .done(function(respuesta){
        $("#datos").html(respuesta);
        })
    .fail(function(){
        console.log("Error")
    })
}

$(document).on('keyup', '#caja-busqueda', function(){
    var valor = $(this).val();
    if(valor != ""){
        buscar_datos(valor);
    } else {
        buscar_datos();
    }
});
</script>
</body>
</html>