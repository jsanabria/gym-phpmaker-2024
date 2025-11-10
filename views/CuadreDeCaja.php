<?php

namespace PHPMaker2024\Gym;

// Page object
$CuadreDeCaja = &$Page;
?>
<?php
$Page->showMessage();
?>
<div class="container">
    <h2 class="mb-4">Cuadre de Caja</h2>
    <hr>
    
    <form id="formCuadreCaja" action="" method="post" class="needs-validation" novalidate>
        <div class="row mb-3">
            <label for="fechaD" class="col-sm-3 col-form-label">Fecha Desde (FechaD):</label>
            <div class="col-sm-4">
                <input type="date" class="form-control" id="fechaD" name="FechaD" required>
                <div class="invalid-feedback">
                    Por favor, ingrese la fecha de inicio.
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <label for="fechaH" class="col-sm-3 col-form-label">Fecha Hasta (FechaH):</label>
            <div class="col-sm-4">
                <input type="date" class="form-control" id="fechaH" name="FechaH" required>
                <div class="invalid-feedback">
                    Por favor, ingrese la fecha de fin.
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-7 offset-sm-3">
                <button type="button" id="btnEjecutarReporte" class="btn btn-primary">
                    <i class="fa fa-print"></i> Ejecutar Reporte
                </button>
            </div>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    $("#btnEjecutarReporte").click(function() {
        var form = document.getElementById('formCuadreCaja');
        
        // Validación básica de Bootstrap
        if (form.checkValidity() === false) {
            form.classList.add('was-validated');
            return;
        }

        var fechaD = $("#fechaD").val();
        var fechaH = $("#fechaH").val();

        // ----------------------------------------------------------------------------------
        // Configura la URL de tu Reporte de Crystal Reports aquí.
        // Asumiendo que usas un visor o manejador en tu aplicación web (ej. CrystalReportViewer.aspx o un script PHP)
        // La URL debe incluir tus dos parámetros: FechaD y FechaH
        // ----------------------------------------------------------------------------------
        
        // EJEMPLO de URL que podrías usar para un visor de Crystal Reports:
        // var urlReporte = "Reportes/CuadreCaja.aspx?FechaD=" + fechaD + "&FechaH=" + fechaH;
        
        // O si usas un script PHP personalizado para generar el reporte:
        // var urlReporte = "includes/ejecutar_reporte.php?nombre=CuadreCaja&FechaD=" + fechaD + "&FechaH=" + fechaH;

        // EJEMPLO: Si tu visor está en un subdominio .NET o una página ASPX
        var urlReporte = "https://tu-servidor-reportes/VisorReportes.aspx";

        // Pasar los parámetros como query string (asegúrate de que el formato de fecha sea compatible con Crystal)
        urlReporte += "?Reporte=CuadreCaja.rpt&FechaD=" + fechaD + "&FechaH=" + fechaH;

        // Abrir el reporte en una nueva ventana/pestaña
        window.open(urlReporte, '_blank');
    });
});
</script>
<?= GetDebugMessage() ?>
