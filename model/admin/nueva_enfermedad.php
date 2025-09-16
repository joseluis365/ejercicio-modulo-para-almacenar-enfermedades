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
    <title>Registro Enfermedad - MediRegistro</title>
</head>
<body onload="centrar();">
    <div class="card2 p-4">
        <h3 class="text-center mb-3 text-primary">Registrar enfermedad</h3>
        <form id="form-enfermedad">
        <div class="row">
            <div class=" mb-3">
                <label for="nombre" class="form-label"> Nombre</label>
                <input type="text" class="form-control input" id="nombre" name="nombre" placeholder="Ingrese el nombre de la enfermedad" required>
            </div>
            <div class=" mb-3">
                <label for="descripcion" class="form-label"> Descripción</label>
                <input type="text" class="form-control input" id="descripcion" name="descripcion" placeholder="Ingrese la descripción de la enfermedad" required>
            </div>
            <div class="mb-3">
                <label for="codigo_cie" class="form-label"> Codigo CIE</label>
                <input type="text" class="form-control input" id="codigo_cie" name="codigo_cie" placeholder="Ingrese el código CIE de la OMS" required>
            </div>
            <div class=" mb-3">
                <label for="sintomas" class="form-label"> Sintomas</label>
                <input type="text" class="form-control input" id="sintomas" name="sintomas" placeholder="Ingrese los síntomas de la enfermedad" required>
            </div>
            <div class=" mb-3">
                <label for="tratamiento" class="form-label"> Tratamiento</label>
                <input type="text" class="form-control input" id="tratamiento" name="tratamiento" placeholder="Ingrese el tratamiento" required>
            </div>
            <label for="id_sis_afec" class="form-label"> Sistema Afectado</label>
            <select class="ms-2 mb-5 form-select input" name="id_sis_afec" id="id_sis_afec" required>
                <option value="">Seleccione un Sistema Afectado</option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM sistema_afectado");
                        $control -> execute();

                        while ($tp = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $tp['id_sis_afec'] . ">" . $tp['sistema_afec'] . "</option>";
                        }
                    ?>
            </select>
            <br>
            <br>
            <div class="d-grid d-flex justify-content-center" >
            <button type="submit" class="btn btn-custom2" style="width: 50%;">Agregar</button>
            </div>
        </form>
    </div>

    <script>
        const formEnfermedad = document.getElementById('form-enfermedad');
        formEnfermedad.addEventListener('submit', async function(event) {
            event.preventDefault();
            const formData = new FormData();
            formData.append('nombre', document.getElementById('nombre').value);
            formData.append('descripcion', document.getElementById('descripcion').value);
            formData.append('codigo_cie', document.getElementById('codigo_cie').value);
            formData.append('sintomas', document.getElementById('sintomas').value);
            formData.append('tratamiento', document.getElementById('tratamiento').value);
            formData.append('id_sis_afec', document.getElementById('id_sis_afec').value);
            try {
                const response = await fetch('crud_enfermedad.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if(data.message){
                    alert(data.message);
                    formEnfermedad.reset();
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