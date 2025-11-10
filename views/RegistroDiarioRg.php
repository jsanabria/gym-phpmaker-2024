<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioRg = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Asegúrate de que estás en la página correcta
// Si es una página de "Add" o "Edit", el código debería ir dentro de la sección que genera los campos.
// Este es un ejemplo básico.

// Por ejemplo, dentro de tu HTML
?>
<form name="frm" method="post" action="RegistroDiarioAdd">
    <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
    <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->

    <div class="card">
        <h5 class="card-header">Buscar Cliente</h5>
        <div class="card-body">
            <div class="col-sm-10">
                <select id="x_Cliente_ID" name="x_Cliente_ID" class="form-control" style="width: 100%;">
                    <option value=""></option>
                </select>
            </div> 
            <hr>
            <button class="btn btn-primary" name="entrada">Registrar Entrada/Salida</button>
            <!--<hr>
            <button class="btn btn-warning" name="salida">Registrar Salida.</button>-->
        </div>
    </div>

    <hr>
    <?php
    $Fecha = "";
    $Hora = ""; 
    $Nombre = "";
    $Apellido = "";
    $IdImagen = 0;
    $sql = "SELECT 
                DATE_FORMAT(a.Fecha, '%d/%m/%Y') AS Fecha, a.Hora, 
                b.Nombre, b.Apellido 
            FROM 
                Registro_Diario AS a 
                JOIN Cliente AS b ON b.Row_ID = a.Cliente 
            ORDER BY a.Numero_Registro DESC LIMIT 0, 1;";
    if($row = ExecuteRow($sql)) {
        $Fecha = $row["Fecha"];
        $Hora = $row["Hora"]; 
        $Nombre = $row["Nombre"];
        $Apellido = $row["Apellido"];
        $IdImagen = 0;
    }

    ?>
    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
            <img src="include/mostrarImagen.php?id=<?= $IdImagen ?>" class="img-fluid rounded-start" alt="Cliente" width="100" height="150">
            </div>
            <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">Ultimo en Ingresar</h5>
                <p class="card-text"><?= "Cliente: $Nombre $Apellido" ?></p>
                <p class="card-text"><?= "Fecha: $Fecha Hora: $Hora" ?></p>
            </div>
            </div>
        </div>
    </div>

    <hr>
    <?php
    $Fecha = "";
    $Hora = ""; 
    $Hora_Salida = "";
    $Nombre = "";
    $Apellido = "";
    $IdImagen = 0;
    $sql = "SELECT 
                DATE_FORMAT(a.Fecha, '%d/%m/%Y') AS Fecha, 
                a.Hora, a.Hora_Salida, 
                b.Nombre, b.Apellido 
            FROM 
                Registro_Diario AS a 
                JOIN Cliente AS b ON b.Row_ID = a.Cliente 
            WHERE Hora_Salida IS NOT NULL 
            ORDER BY Fecha DESC, Hora_salida DESC LIMIT 0, 1;";
    if($row = ExecuteRow($sql)) {
        $Fecha = $row["Fecha"];
        $Hora = $row["Hora"]; 
        $Hora_Salida = $row["Hora_Salida"]; 
        $Nombre = $row["Nombre"];
        $Apellido = $row["Apellido"];
        $IdImagen = 0;
    }
    ?>
    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
            <img src="include/mostrarImagen.php?id=<?= $IdImagen ?>" class="img-fluid rounded-start" alt="Cliente" width="100" height="150">
            </div>
            <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">Ultimo en Salir</h5>
                <p class="card-text"><?= "Cliente: $Nombre $Apellido" ?></p>
                <p class="card-text"><?= "(Entrada) Fecha: $Fecha Hora: $Hora" ?></p>
                <p class="card-text"><?= "(Salida) Fecha: $Fecha Hora: $Hora_Salida" ?></p>
            </div>
            </div>
        </div>
    </div>

    <input type="text" id="xCliente" name="xCliente" class="form-control" size="3" readonly="yes">
</form>


<?= GetDebugMessage() ?>
