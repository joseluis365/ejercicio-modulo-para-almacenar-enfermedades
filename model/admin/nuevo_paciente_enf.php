<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registrar Paciente-Enfermedad</title>
</head>
<body>
<div class="container mt-4">
    <div class="card p-4 shadow">
        <h3 class="text-center text-primary mb-4">Registrar relación Paciente – Enfermedad</h3>

        <form id="form-pac-enf">
            <!-- Paciente -->
            <div class="mb-3">
                <label for="doc_paciente" class="form-label">Paciente</label>
                <select class="form-select" name="doc_paciente" id="doc_paciente" required>
                    <option value="">Seleccione Paciente</option>
                    <?php
                        $control = $con->prepare("SELECT doc, nombre FROM pacientes");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['doc']."'>".$tp['nombre']." (".$tp['doc'].")</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Enfermedad -->
            <div class="mb-3">
                <label for="id_enfermedad" class="form-label">Enfermedad</label>
                <select class="form-select" name="id_enfermedad" id="id_enfermedad" required>
                    <option value="">Seleccione Enfermedad</option>
                    <?php
                        $control = $con->prepare("SELECT id_enfermedad, nombre FROM enfermedad");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['id_enfermedad']."'>".$tp['nombre']."</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Origen -->
            <div class="mb-3">
                <label for="id_enf_ori" class="form-label">Origen</label>
                <select class="form-select" name="id_enf_ori" id="id_enf_ori" required>
                    
                </select>
            </div>

            <!-- Propagación -->
            <div class="mb-3">
                <label for="id_propagacion" class="form-label">Propagación</label>
                <select class="form-select" name="id_propagacion" id="id_propagacion" required>
                    <option value="">Seleccione Propagación</option>
                    <?php
                        $control = $con->prepare("SELECT id_propagacion, tipo_propagacion FROM propagacion");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['id_propagacion']."'>".$tp['tipo_propagacion']."</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Evolución -->
            <div class="mb-3">
                <label for="id_evolucion" class="form-label">Evolución</label>
                <select class="form-select" name="id_evolucion" id="id_evolucion" required>
                    <option value="">Seleccione Evolución</option>
                    <?php
                        $control = $con->prepare("SELECT id_evolucion, tipo_evolucion FROM evolucion");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['id_evolucion']."'>".$tp['tipo_evolucion']."</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Severidad -->
            <div class="mb-3">
                <label for="id_severidad" class="form-label">Severidad</label>
                <select class="form-select" name="id_severidad" id="id_severidad" required>
                    <option value="">Seleccione Severidad</option>
                    <?php
                        $control = $con->prepare("SELECT id_severidad, severidad FROM severidad");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['id_severidad']."'>".$tp['severidad']."</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Estado -->
            <div class="mb-3">
                <label for="id_estado" class="form-label">Estado</label>
                <select class="form-select" name="id_estado" id="id_estado" required>
                    <option value="">Seleccione Estado</option>
                    <?php
                        $control = $con->prepare("SELECT id_estado, estado FROM estado");
                        $control->execute();
                        while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='".$tp['id_estado']."'>".$tp['estado']."</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Fecha diagnóstico -->
            <div class="mb-3">
                <label for="fecha_diag" class="form-label">Fecha de Diagnóstico</label>
                <input type="date" class="form-control" id="fecha_diag" name="fecha_diag" required>
            </div>

            <!-- Observaciones -->
            <div class="mb-3">
                <label for="observaciones" class="form-label">Observaciones</label>
                <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </form>
    </div>
</div>

<script>
    const formPacEnf = document.getElementById('form-pac-enf');
    formPacEnf.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData();
        formData.append('doc_paciente',   document.getElementById('doc_paciente').value);
        formData.append('id_enfermedad',  document.getElementById('id_enfermedad').value);
        formData.append('id_enf_ori',     document.getElementById('id_enf_ori').value);
        formData.append('id_propagacion', document.getElementById('id_propagacion').value);
        formData.append('id_evolucion',   document.getElementById('id_evolucion').value);
        formData.append('id_severidad',   document.getElementById('id_severidad').value);
        formData.append('id_estado',      document.getElementById('id_estado').value);
        formData.append('fecha_diag',     document.getElementById('fecha_diag').value);
        formData.append('observaciones',  document.getElementById('observaciones').value);

        try {
            const response = await fetch('crud_pac_enf.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if(data.message){
                alert(data.message);
                formPacEnf.reset();   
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        recargarLista();

        $('#id_enfermedad').change(function(){
            recargarLista();
        });
    });

    function recargarLista(){
        $.ajax({
            type: "POST",
            url: "origenes.php",
            data: "id_enfermedad=" + $('#id_enfermedad').val(),
            success: function(r){
                $('#id_enf_ori').html(r)
            }
        });
    }
</script>
</body>
</html>

