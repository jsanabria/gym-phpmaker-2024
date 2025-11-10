<?php

namespace PHPMaker2024\Gym;

// Page object
$CuentasPorCobrarView = &$Page;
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
<form name="fCuentas_Por_Cobrarview" id="fCuentas_Por_Cobrarview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cuentas_Por_Cobrar: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fCuentas_Por_Cobrarview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fCuentas_Por_Cobrarview")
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
<input type="hidden" name="t" value="Cuentas_Por_Cobrar">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Numero_CxC->Visible) { // Numero_CxC ?>
    <tr id="r_Numero_CxC"<?= $Page->Numero_CxC->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Numero_CxC"><?= $Page->Numero_CxC->caption() ?></span></td>
        <td data-name="Numero_CxC"<?= $Page->Numero_CxC->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Numero_CxC">
<span<?= $Page->Numero_CxC->viewAttributes() ?>>
<?= $Page->Numero_CxC->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <tr id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Hora"><?= $Page->Hora->caption() ?></span></td>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <tr id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Cliente"><?= $Page->Cliente->caption() ?></span></td>
        <td data-name="Cliente"<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
    <tr id="r_Monto"<?= $Page->Monto->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Monto"><?= $Page->Monto->caption() ?></span></td>
        <td data-name="Monto"<?= $Page->Monto->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Monto">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Abonado->Visible) { // Abonado ?>
    <tr id="r_Abonado"<?= $Page->Abonado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Abonado"><?= $Page->Abonado->caption() ?></span></td>
        <td data-name="Abonado"<?= $Page->Abonado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Abonado">
<span<?= $Page->Abonado->viewAttributes() ?>>
<?= $Page->Abonado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Cancelado->Visible) { // Cancelado ?>
    <tr id="r_Cancelado"<?= $Page->Cancelado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Cancelado"><?= $Page->Cancelado->caption() ?></span></td>
        <td data-name="Cancelado"<?= $Page->Cancelado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Cancelado">
<span<?= $Page->Cancelado->viewAttributes() ?>>
<?= $Page->Cancelado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
    <tr id="r_Fecha_Cancelado"<?= $Page->Fecha_Cancelado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Fecha_Cancelado"><?= $Page->Fecha_Cancelado->caption() ?></span></td>
        <td data-name="Fecha_Cancelado"<?= $Page->Fecha_Cancelado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Fecha_Cancelado">
<span<?= $Page->Fecha_Cancelado->viewAttributes() ?>>
<?= $Page->Fecha_Cancelado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <tr id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Nota"><?= $Page->Nota->caption() ?></span></td>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <tr id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Anulado"><?= $Page->Anulado->caption() ?></span></td>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<?= $Page->Anulado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Numero_Contrato->Visible) { // Numero_Contrato ?>
    <tr id="r_Numero_Contrato"<?= $Page->Numero_Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Numero_Contrato"><?= $Page->Numero_Contrato->caption() ?></span></td>
        <td data-name="Numero_Contrato"<?= $Page->Numero_Contrato->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Numero_Contrato">
<span<?= $Page->Numero_Contrato->viewAttributes() ?>>
<?= $Page->Numero_Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
    <tr id="r_Monto_Divisa"<?= $Page->Monto_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Monto_Divisa"><?= $Page->Monto_Divisa->caption() ?></span></td>
        <td data-name="Monto_Divisa"<?= $Page->Monto_Divisa->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Monto_Divisa">
<span<?= $Page->Monto_Divisa->viewAttributes() ?>>
<?= $Page->Monto_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
    <tr id="r_Abonado_Divisa"<?= $Page->Abonado_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Cuentas_Por_Cobrar_Abonado_Divisa"><?= $Page->Abonado_Divisa->caption() ?></span></td>
        <td data-name="Abonado_Divisa"<?= $Page->Abonado_Divisa->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Abonado_Divisa">
<span<?= $Page->Abonado_Divisa->viewAttributes() ?>>
<?= $Page->Abonado_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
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
