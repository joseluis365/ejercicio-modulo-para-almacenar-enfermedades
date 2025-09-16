<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
?>
<!DOCTYPE html>
<html lang="es">
    <script>
        function centrar() {
            iz=(screen.width-document.body.clientWidth) / 2;
            de=(screen.height-document.body.clientHeight) / 2;
            moveTo(iz,de);
        }
    </script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../controller/css/style.css">
    <title>Registro Rol - MediRegistro</title>
</head>
<body onload="centrar();">
    <div class="card2 p-4" style="height: 450px;">
        <h3 class="text-center mb-3 text-primary">Registrar rol</h3>
        <form id="form-rol">
        <div class="row">
            <div class=" mb-3">
                <label for="id_rol" class="form-label"> ID</label>
                <input type="number" class="form-control input" id="id_rol" name="id_rol" placeholder="Ingrese el ID del rol" required>
            </div>
            <div class=" mb-3">
                <label for="tipo_rol" class="form-label"> Tipo</label>
                <input type="text" class="form-control input" id="tipo_rol" name="tipo_rol" placeholder="Ingrese el nuevo rol" required>
            </div>
            <br>
            <br>
            <div class="d-grid d-flex justify-content-center" >
            <button type="submit" class="btn btn-custom2" style="width: 50%;">Agregar</button>
            </div>
        </form>
    </div>

    <script>
        const formRol = document.getElementById('form-rol');
        formRol.addEventListener('submit', async function(event) {
            event.preventDefault(); 
            const formData = new FormData();
            formData.append('id_rol', document.getElementById('id_rol').value);
            formData.append('tipo_rol', document.getElementById('tipo_rol').value);
            try {
                const response = await fetch('crud_rol.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if(data.message){
                    alert(data.message);
                    formRol.reset(); 
                    window.close(); 
                } else if(data.error){
                    alert('Error: ' + data.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al Conectar con el Servidor');
            }
        });
    </script>
</body>
</html>