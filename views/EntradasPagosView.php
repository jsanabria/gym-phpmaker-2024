<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasPagosView = &$Page;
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
<form name="fEntradas_Pagosview" id="fEntradas_Pagosview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Pagos: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fEntradas_Pagosview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Pagosview")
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
<input type="hidden" name="t" value="Entradas_Pagos">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Id->Visible) { // Id ?>
    <tr id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Id"><?= $Page->Id->caption() ?></span></td>
        <td data-name="Id"<?= $Page->Id->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <tr id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Hora"><?= $Page->Hora->caption() ?></span></td>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
    <tr id="r_Entrada"<?= $Page->Entrada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Entrada"><?= $Page->Entrada->caption() ?></span></td>
        <td data-name="Entrada"<?= $Page->Entrada->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Entrada">
<span<?= $Page->Entrada->viewAttributes() ?>>
<?= $Page->Entrada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <tr id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></td>
        <td data-name="Metodo_Pago"<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Metodo_Pago">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <tr id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Referencia"><?= $Page->Referencia->caption() ?></span></td>
        <td data-name="Referencia"<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Referencia">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <tr id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Monto_Moneda"><?= $Page->Monto_Moneda->caption() ?></span></td>
        <td data-name="Monto_Moneda"<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_Moneda">
<span<?= $Page->Monto_Moneda->viewAttributes() ?>>
<?= $Page->Monto_Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <tr id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Moneda"><?= $Page->Moneda->caption() ?></span></td>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <tr id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></td>
        <td data-name="Tasa_Moneda"<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Tasa_Moneda">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <tr id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></td>
        <td data-name="Monto_Bs"<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_Bs">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <tr id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></td>
        <td data-name="Tasa_USD"<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Tasa_USD">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <tr id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Monto_USD"><?= $Page->Monto_USD->caption() ?></span></td>
        <td data-name="Monto_USD"<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_USD">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <tr id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Pagos_Banco"><?= $Page->Banco->caption() ?></span></td>
        <td data-name="Banco"<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Banco">
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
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
