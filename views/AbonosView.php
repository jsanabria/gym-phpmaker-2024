<?php

namespace PHPMaker2024\Gym;

// Page object
$AbonosView = &$Page;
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
<form name="fAbonosview" id="fAbonosview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Abonos: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fAbonosview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fAbonosview")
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
<input type="hidden" name="t" value="Abonos">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Id->Visible) { // Id ?>
    <tr id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Id"><?= $Page->Id->caption() ?></span></td>
        <td data-name="Id"<?= $Page->Id->cellAttributes() ?>>
<span id="el_Abonos_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <tr id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Cliente"><?= $Page->Cliente->caption() ?></span></td>
        <td data-name="Cliente"<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Abonos_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Abonos_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <tr id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></td>
        <td data-name="Metodo_Pago"<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Abonos_Metodo_Pago">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <tr id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Referencia"><?= $Page->Referencia->caption() ?></span></td>
        <td data-name="Referencia"<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Abonos_Referencia">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Reverso->Visible) { // Reverso ?>
    <tr id="r_Reverso"<?= $Page->Reverso->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Reverso"><?= $Page->Reverso->caption() ?></span></td>
        <td data-name="Reverso"<?= $Page->Reverso->cellAttributes() ?>>
<span id="el_Abonos_Reverso">
<span<?= $Page->Reverso->viewAttributes() ?>>
<?= $Page->Reverso->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <tr id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Monto_Moneda"><?= $Page->Monto_Moneda->caption() ?></span></td>
        <td data-name="Monto_Moneda"<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Abonos_Monto_Moneda">
<span<?= $Page->Monto_Moneda->viewAttributes() ?>>
<?= $Page->Monto_Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <tr id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Moneda"><?= $Page->Moneda->caption() ?></span></td>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Abonos_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <tr id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></td>
        <td data-name="Tasa_Moneda"<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Abonos_Tasa_Moneda">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_bs->Visible) { // Monto_bs ?>
    <tr id="r_Monto_bs"<?= $Page->Monto_bs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Monto_bs"><?= $Page->Monto_bs->caption() ?></span></td>
        <td data-name="Monto_bs"<?= $Page->Monto_bs->cellAttributes() ?>>
<span id="el_Abonos_Monto_bs">
<span<?= $Page->Monto_bs->viewAttributes() ?>>
<?= $Page->Monto_bs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_usd->Visible) { // Tasa_usd ?>
    <tr id="r_Tasa_usd"<?= $Page->Tasa_usd->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Tasa_usd"><?= $Page->Tasa_usd->caption() ?></span></td>
        <td data-name="Tasa_usd"<?= $Page->Tasa_usd->cellAttributes() ?>>
<span id="el_Abonos_Tasa_usd">
<span<?= $Page->Tasa_usd->viewAttributes() ?>>
<?= $Page->Tasa_usd->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_usd->Visible) { // Monto_usd ?>
    <tr id="r_Monto_usd"<?= $Page->Monto_usd->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Monto_usd"><?= $Page->Monto_usd->caption() ?></span></td>
        <td data-name="Monto_usd"<?= $Page->Monto_usd->cellAttributes() ?>>
<span id="el_Abonos_Monto_usd">
<span<?= $Page->Monto_usd->viewAttributes() ?>>
<?= $Page->Monto_usd->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Saldo->Visible) { // Saldo ?>
    <tr id="r_Saldo"<?= $Page->Saldo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Saldo"><?= $Page->Saldo->caption() ?></span></td>
        <td data-name="Saldo"<?= $Page->Saldo->cellAttributes() ?>>
<span id="el_Abonos_Saldo">
<span<?= $Page->Saldo->viewAttributes() ?>>
<?= $Page->Saldo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <tr id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos_Nota"><?= $Page->Nota->caption() ?></span></td>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Abonos_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
    <tr id="r__Username"<?= $Page->_Username->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Abonos__Username"><?= $Page->_Username->caption() ?></span></td>
        <td data-name="_Username"<?= $Page->_Username->cellAttributes() ?>>
<span id="el_Abonos__Username">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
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
