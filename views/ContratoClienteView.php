<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoClienteView = &$Page;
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
<form name="fContrato_Clienteview" id="fContrato_Clienteview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fContrato_Clienteview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Clienteview")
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
<input type="hidden" name="t" value="Contrato_Cliente">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <tr id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Cliente"><?= $Page->Cliente->caption() ?></span></td>
        <td data-name="Cliente"<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
    <tr id="r_Contrato"<?= $Page->Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Contrato"><?= $Page->Contrato->caption() ?></span></td>
        <td data-name="Contrato"<?= $Page->Contrato->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Contrato">
<span<?= $Page->Contrato->viewAttributes() ?>>
<?= $Page->Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Plan_Pago->Visible) { // Plan_Pago ?>
    <tr id="r_Plan_Pago"<?= $Page->Plan_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Plan_Pago"><?= $Page->Plan_Pago->caption() ?></span></td>
        <td data-name="Plan_Pago"<?= $Page->Plan_Pago->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Plan_Pago">
<span<?= $Page->Plan_Pago->viewAttributes() ?>>
<?= $Page->Plan_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Dias_Pagados->Visible) { // Dias_Pagados ?>
    <tr id="r_Dias_Pagados"<?= $Page->Dias_Pagados->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Dias_Pagados"><?= $Page->Dias_Pagados->caption() ?></span></td>
        <td data-name="Dias_Pagados"<?= $Page->Dias_Pagados->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Dias_Pagados">
<span<?= $Page->Dias_Pagados->viewAttributes() ?>>
<?= $Page->Dias_Pagados->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Vencimiento->Visible) { // Fecha_Vencimiento ?>
    <tr id="r_Fecha_Vencimiento"<?= $Page->Fecha_Vencimiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Fecha_Vencimiento"><?= $Page->Fecha_Vencimiento->caption() ?></span></td>
        <td data-name="Fecha_Vencimiento"<?= $Page->Fecha_Vencimiento->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha_Vencimiento">
<span<?= $Page->Fecha_Vencimiento->viewAttributes() ?>>
<?= $Page->Fecha_Vencimiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <tr id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></td>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <tr id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></td>
        <td data-name="Monto_Bs"<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Monto_Bs">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
    <tr id="r_Monto_Divisa"<?= $Page->Monto_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Monto_Divisa"><?= $Page->Monto_Divisa->caption() ?></span></td>
        <td data-name="Monto_Divisa"<?= $Page->Monto_Divisa->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Monto_Divisa">
<span<?= $Page->Monto_Divisa->viewAttributes() ?>>
<?= $Page->Monto_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <tr id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Activo"><?= $Page->Activo->caption() ?></span></td>
        <td data-name="Activo"<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Activo">
<span<?= $Page->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Pagado->Visible) { // Pagado ?>
    <tr id="r_Pagado"<?= $Page->Pagado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Contrato_Cliente_Pagado"><?= $Page->Pagado->caption() ?></span></td>
        <td data-name="Pagado"<?= $Page->Pagado->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Pagado">
<span<?= $Page->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php
    if (in_array("Contrato_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Contrato_Pagos->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Contrato_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "ContratoPagosGrid.php" ?>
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
