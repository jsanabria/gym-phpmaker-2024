<?php

namespace PHPMaker2024\Gym;

// Page object
$AbonosDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Abonos: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fAbonosdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fAbonosdelete")
        .setPageId("delete")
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fAbonosdelete" id="fAbonosdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Abonos">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid <?= $Page->TableGridClass ?>">
<div class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<table class="<?= $Page->TableClass ?>">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->Id->Visible) { // Id ?>
        <th class="<?= $Page->Id->headerCellClass() ?>"><span id="elh_Abonos_Id" class="Abonos_Id"><?= $Page->Id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
        <th class="<?= $Page->Cliente->headerCellClass() ?>"><span id="elh_Abonos_Cliente" class="Abonos_Cliente"><?= $Page->Cliente->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Abonos_Fecha" class="Abonos_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><span id="elh_Abonos_Metodo_Pago" class="Abonos_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <th class="<?= $Page->Referencia->headerCellClass() ?>"><span id="elh_Abonos_Referencia" class="Abonos_Referencia"><?= $Page->Referencia->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Reverso->Visible) { // Reverso ?>
        <th class="<?= $Page->Reverso->headerCellClass() ?>"><span id="elh_Abonos_Reverso" class="Abonos_Reverso"><?= $Page->Reverso->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <th class="<?= $Page->Monto_Moneda->headerCellClass() ?>"><span id="elh_Abonos_Monto_Moneda" class="Abonos_Monto_Moneda"><?= $Page->Monto_Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><span id="elh_Abonos_Moneda" class="Abonos_Moneda"><?= $Page->Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <th class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><span id="elh_Abonos_Tasa_Moneda" class="Abonos_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_bs->Visible) { // Monto_bs ?>
        <th class="<?= $Page->Monto_bs->headerCellClass() ?>"><span id="elh_Abonos_Monto_bs" class="Abonos_Monto_bs"><?= $Page->Monto_bs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_usd->Visible) { // Tasa_usd ?>
        <th class="<?= $Page->Tasa_usd->headerCellClass() ?>"><span id="elh_Abonos_Tasa_usd" class="Abonos_Tasa_usd"><?= $Page->Tasa_usd->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_usd->Visible) { // Monto_usd ?>
        <th class="<?= $Page->Monto_usd->headerCellClass() ?>"><span id="elh_Abonos_Monto_usd" class="Abonos_Monto_usd"><?= $Page->Monto_usd->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Saldo->Visible) { // Saldo ?>
        <th class="<?= $Page->Saldo->headerCellClass() ?>"><span id="elh_Abonos_Saldo" class="Abonos_Saldo"><?= $Page->Saldo->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while ($Page->fetch()) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = RowType::VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->CurrentRow);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->Id->Visible) { // Id ?>
        <td<?= $Page->Id->cellAttributes() ?>>
<span id="">
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
        <td<?= $Page->Cliente->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td<?= $Page->Fecha->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <td<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <td<?= $Page->Referencia->cellAttributes() ?>>
<span id="">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Reverso->Visible) { // Reverso ?>
        <td<?= $Page->Reverso->cellAttributes() ?>>
<span id="">
<span<?= $Page->Reverso->viewAttributes() ?>>
<?= $Page->Reverso->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <td<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_Moneda->viewAttributes() ?>>
<?= $Page->Monto_Moneda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <td<?= $Page->Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <td<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_bs->Visible) { // Monto_bs ?>
        <td<?= $Page->Monto_bs->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_bs->viewAttributes() ?>>
<?= $Page->Monto_bs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tasa_usd->Visible) { // Tasa_usd ?>
        <td<?= $Page->Tasa_usd->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_usd->viewAttributes() ?>>
<?= $Page->Tasa_usd->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_usd->Visible) { // Monto_usd ?>
        <td<?= $Page->Monto_usd->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_usd->viewAttributes() ?>>
<?= $Page->Monto_usd->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Saldo->Visible) { // Saldo ?>
        <td<?= $Page->Saldo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Saldo->viewAttributes() ?>>
<?= $Page->Saldo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
}
$Page->Recordset?->free();
?>
</tbody>
</table>
</div>
</div>
<div class="ew-buttons ew-desktop-buttons">
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
