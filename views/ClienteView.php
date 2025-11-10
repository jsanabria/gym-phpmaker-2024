<?php

namespace PHPMaker2024\Gym;

// Page object
$ClienteView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="fClienteview" id="fClienteview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fClienteview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fClienteview")
        .setPageId("view")
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Cliente">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Cedula->Visible) { // Cedula ?>
    <tr id="r_Cedula"<?= $Page->Cedula->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Cedula"><?= $Page->Cedula->caption() ?></span></td>
        <td data-name="Cedula"<?= $Page->Cedula->cellAttributes() ?>>
<span id="el_Cliente_Cedula">
<span<?= $Page->Cedula->viewAttributes() ?>>
<?= $Page->Cedula->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
    <tr id="r_Nacionalidad"<?= $Page->Nacionalidad->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Nacionalidad"><?= $Page->Nacionalidad->caption() ?></span></td>
        <td data-name="Nacionalidad"<?= $Page->Nacionalidad->cellAttributes() ?>>
<span id="el_Cliente_Nacionalidad">
<span<?= $Page->Nacionalidad->viewAttributes() ?>>
<?= $Page->Nacionalidad->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
    <tr id="r_Pais_Origen"<?= $Page->Pais_Origen->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Pais_Origen"><?= $Page->Pais_Origen->caption() ?></span></td>
        <td data-name="Pais_Origen"<?= $Page->Pais_Origen->cellAttributes() ?>>
<span id="el_Cliente_Pais_Origen">
<span<?= $Page->Pais_Origen->viewAttributes() ?>>
<?= $Page->Pais_Origen->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Nacimiento->Visible) { // Fecha_Nacimiento ?>
    <tr id="r_Fecha_Nacimiento"<?= $Page->Fecha_Nacimiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Fecha_Nacimiento"><?= $Page->Fecha_Nacimiento->caption() ?></span></td>
        <td data-name="Fecha_Nacimiento"<?= $Page->Fecha_Nacimiento->cellAttributes() ?>>
<span id="el_Cliente_Fecha_Nacimiento">
<span<?= $Page->Fecha_Nacimiento->viewAttributes() ?>>
<?= $Page->Fecha_Nacimiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
    <tr id="r_Sexo"<?= $Page->Sexo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Sexo"><?= $Page->Sexo->caption() ?></span></td>
        <td data-name="Sexo"<?= $Page->Sexo->cellAttributes() ?>>
<span id="el_Cliente_Sexo">
<span<?= $Page->Sexo->viewAttributes() ?>>
<?= $Page->Sexo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <tr id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Nombre"><?= $Page->Nombre->caption() ?></span></td>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Cliente_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
    <tr id="r_Apellido"<?= $Page->Apellido->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Apellido"><?= $Page->Apellido->caption() ?></span></td>
        <td data-name="Apellido"<?= $Page->Apellido->cellAttributes() ?>>
<span id="el_Cliente_Apellido">
<span<?= $Page->Apellido->viewAttributes() ?>>
<?= $Page->Apellido->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Direccion_Hab->Visible) { // Direccion_Hab ?>
    <tr id="r_Direccion_Hab"<?= $Page->Direccion_Hab->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Direccion_Hab"><?= $Page->Direccion_Hab->caption() ?></span></td>
        <td data-name="Direccion_Hab"<?= $Page->Direccion_Hab->cellAttributes() ?>>
<span id="el_Cliente_Direccion_Hab">
<span<?= $Page->Direccion_Hab->viewAttributes() ?>>
<?= $Page->Direccion_Hab->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <tr id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Telefono"><?= $Page->Telefono->caption() ?></span></td>
        <td data-name="Telefono"<?= $Page->Telefono->cellAttributes() ?>>
<span id="el_Cliente_Telefono">
<span<?= $Page->Telefono->viewAttributes() ?>>
<?= $Page->Telefono->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
    <tr id="r_Telefono2"<?= $Page->Telefono2->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Telefono2"><?= $Page->Telefono2->caption() ?></span></td>
        <td data-name="Telefono2"<?= $Page->Telefono2->cellAttributes() ?>>
<span id="el_Cliente_Telefono2">
<span<?= $Page->Telefono2->viewAttributes() ?>>
<?= $Page->Telefono2->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Peso_Inicial_Kilos->Visible) { // Peso_Inicial_Kilos ?>
    <tr id="r_Peso_Inicial_Kilos"<?= $Page->Peso_Inicial_Kilos->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Peso_Inicial_Kilos"><?= $Page->Peso_Inicial_Kilos->caption() ?></span></td>
        <td data-name="Peso_Inicial_Kilos"<?= $Page->Peso_Inicial_Kilos->cellAttributes() ?>>
<span id="el_Cliente_Peso_Inicial_Kilos">
<span<?= $Page->Peso_Inicial_Kilos->viewAttributes() ?>>
<?= $Page->Peso_Inicial_Kilos->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
    <tr id="r_Plan_Inicial"<?= $Page->Plan_Inicial->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Plan_Inicial"><?= $Page->Plan_Inicial->caption() ?></span></td>
        <td data-name="Plan_Inicial"<?= $Page->Plan_Inicial->cellAttributes() ?>>
<span id="el_Cliente_Plan_Inicial">
<span<?= $Page->Plan_Inicial->viewAttributes() ?>>
<?= $Page->Plan_Inicial->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Inscripcion->Visible) { // Fecha_Inscripcion ?>
    <tr id="r_Fecha_Inscripcion"<?= $Page->Fecha_Inscripcion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Fecha_Inscripcion"><?= $Page->Fecha_Inscripcion->caption() ?></span></td>
        <td data-name="Fecha_Inscripcion"<?= $Page->Fecha_Inscripcion->cellAttributes() ?>>
<span id="el_Cliente_Fecha_Inscripcion">
<span<?= $Page->Fecha_Inscripcion->viewAttributes() ?>>
<?= $Page->Fecha_Inscripcion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <tr id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></td>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Cliente_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
    <tr id="r_Objetivo"<?= $Page->Objetivo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Objetivo"><?= $Page->Objetivo->caption() ?></span></td>
        <td data-name="Objetivo"<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el_Cliente_Objetivo">
<span<?= $Page->Objetivo->viewAttributes() ?>>
<?= $Page->Objetivo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <tr id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cliente_Activo"><?= $Page->Activo->caption() ?></span></td>
        <td data-name="Activo"<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Cliente_Activo">
<span<?= $Page->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php
    if (in_array("Documentos", explode(",", $Page->getCurrentDetailTable())) && $Documentos->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Documentos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "DocumentosGrid.php" ?>
<?php } ?>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
