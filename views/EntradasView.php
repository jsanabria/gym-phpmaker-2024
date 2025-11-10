<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasView = &$Page;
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
<form name="fEntradasview" id="fEntradasview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fEntradasview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradasview")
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
<input type="hidden" name="t" value="Entradas">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Id->Visible) { // Id ?>
    <tr id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Id"><?= $Page->Id->caption() ?></span></td>
        <td data-name="Id"<?= $Page->Id->cellAttributes() ?>>
<span id="el_Entradas_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
    <tr id="r_Tipo_Documento"<?= $Page->Tipo_Documento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Tipo_Documento"><?= $Page->Tipo_Documento->caption() ?></span></td>
        <td data-name="Tipo_Documento"<?= $Page->Tipo_Documento->cellAttributes() ?>>
<span id="el_Entradas_Tipo_Documento">
<span<?= $Page->Tipo_Documento->viewAttributes() ?>>
<?= $Page->Tipo_Documento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
    <tr id="r__Username"<?= $Page->_Username->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas__Username"><?= $Page->_Username->caption() ?></span></td>
        <td data-name="_Username"<?= $Page->_Username->cellAttributes() ?>>
<span id="el_Entradas__Username">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Entradas_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
    <tr id="r_Proveedor"<?= $Page->Proveedor->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Proveedor"><?= $Page->Proveedor->caption() ?></span></td>
        <td data-name="Proveedor"<?= $Page->Proveedor->cellAttributes() ?>>
<span id="el_Entradas_Proveedor">
<span<?= $Page->Proveedor->viewAttributes() ?>>
<?= $Page->Proveedor->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nro_Documento->Visible) { // Nro_Documento ?>
    <tr id="r_Nro_Documento"<?= $Page->Nro_Documento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Nro_Documento"><?= $Page->Nro_Documento->caption() ?></span></td>
        <td data-name="Nro_Documento"<?= $Page->Nro_Documento->cellAttributes() ?>>
<span id="el_Entradas_Nro_Documento">
<span<?= $Page->Nro_Documento->viewAttributes() ?>>
<?= $Page->Nro_Documento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Total->Visible) { // Monto_Total ?>
    <tr id="r_Monto_Total"<?= $Page->Monto_Total->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Monto_Total"><?= $Page->Monto_Total->caption() ?></span></td>
        <td data-name="Monto_Total"<?= $Page->Monto_Total->cellAttributes() ?>>
<span id="el_Entradas_Monto_Total">
<span<?= $Page->Monto_Total->viewAttributes() ?>>
<?= $Page->Monto_Total->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Alicuota_IVA->Visible) { // Alicuota_IVA ?>
    <tr id="r_Alicuota_IVA"<?= $Page->Alicuota_IVA->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Alicuota_IVA"><?= $Page->Alicuota_IVA->caption() ?></span></td>
        <td data-name="Alicuota_IVA"<?= $Page->Alicuota_IVA->cellAttributes() ?>>
<span id="el_Entradas_Alicuota_IVA">
<span<?= $Page->Alicuota_IVA->viewAttributes() ?>>
<?= $Page->Alicuota_IVA->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IVA->Visible) { // IVA ?>
    <tr id="r_IVA"<?= $Page->IVA->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_IVA"><?= $Page->IVA->caption() ?></span></td>
        <td data-name="IVA"<?= $Page->IVA->cellAttributes() ?>>
<span id="el_Entradas_IVA">
<span<?= $Page->IVA->viewAttributes() ?>>
<?= $Page->IVA->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Total->Visible) { // Total ?>
    <tr id="r_Total"<?= $Page->Total->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Total"><?= $Page->Total->caption() ?></span></td>
        <td data-name="Total"<?= $Page->Total->cellAttributes() ?>>
<span id="el_Entradas_Total">
<span<?= $Page->Total->viewAttributes() ?>>
<?= $Page->Total->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <tr id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Moneda"><?= $Page->Moneda->caption() ?></span></td>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Entradas_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
    <tr id="r_Tasa_Divisa"<?= $Page->Tasa_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Tasa_Divisa"><?= $Page->Tasa_Divisa->caption() ?></span></td>
        <td data-name="Tasa_Divisa"<?= $Page->Tasa_Divisa->cellAttributes() ?>>
<span id="el_Entradas_Tasa_Divisa">
<span<?= $Page->Tasa_Divisa->viewAttributes() ?>>
<?= $Page->Tasa_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <tr id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></td>
        <td data-name="Tasa_USD"<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Entradas_Tasa_USD">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <tr id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Nota"><?= $Page->Nota->caption() ?></span></td>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Entradas_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Estatus->Visible) { // Estatus ?>
    <tr id="r_Estatus"<?= $Page->Estatus->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Estatus"><?= $Page->Estatus->caption() ?></span></td>
        <td data-name="Estatus"<?= $Page->Estatus->cellAttributes() ?>>
<span id="el_Entradas_Estatus">
<span<?= $Page->Estatus->viewAttributes() ?>>
<?= $Page->Estatus->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Pagado->Visible) { // Pagado ?>
    <tr id="r_Pagado"<?= $Page->Pagado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagado"><?= $Page->Pagado->caption() ?></span></td>
        <td data-name="Pagado"<?= $Page->Pagado->cellAttributes() ?>>
<span id="el_Entradas_Pagado">
<span<?= $Page->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php
    if (in_array("Entradas_Salidas", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Salidas->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Salidas", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasSalidasGrid.php" ?>
<?php } ?>
<?php
    if (in_array("Entradas_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Pagos->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasPagosGrid.php" ?>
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
