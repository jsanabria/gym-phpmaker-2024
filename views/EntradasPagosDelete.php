<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasPagosDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Pagos: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fEntradas_Pagosdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Pagosdelete")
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
<form name="fEntradas_Pagosdelete" id="fEntradas_Pagosdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Entradas_Pagos">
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
        <th class="<?= $Page->Id->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Id" class="Entradas_Pagos_Id"><?= $Page->Id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Fecha" class="Entradas_Pagos_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Hora" class="Entradas_Pagos_Hora"><?= $Page->Hora->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
        <th class="<?= $Page->Entrada->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Entrada" class="Entradas_Pagos_Entrada"><?= $Page->Entrada->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Metodo_Pago" class="Entradas_Pagos_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <th class="<?= $Page->Referencia->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Referencia" class="Entradas_Pagos_Referencia"><?= $Page->Referencia->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <th class="<?= $Page->Monto_Moneda->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Monto_Moneda" class="Entradas_Pagos_Monto_Moneda"><?= $Page->Monto_Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Moneda" class="Entradas_Pagos_Moneda"><?= $Page->Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <th class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Tasa_Moneda" class="Entradas_Pagos_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <th class="<?= $Page->Monto_Bs->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Monto_Bs" class="Entradas_Pagos_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <th class="<?= $Page->Tasa_USD->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Tasa_USD" class="Entradas_Pagos_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <th class="<?= $Page->Monto_USD->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Monto_USD" class="Entradas_Pagos_Monto_USD"><?= $Page->Monto_USD->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <th class="<?= $Page->Banco->headerCellClass() ?>"><span id="elh_Entradas_Pagos_Banco" class="Entradas_Pagos_Banco"><?= $Page->Banco->caption() ?></span></th>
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
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td<?= $Page->Fecha->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <td<?= $Page->Hora->cellAttributes() ?>>
<span id="">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
        <td<?= $Page->Entrada->cellAttributes() ?>>
<span id="">
<span<?= $Page->Entrada->viewAttributes() ?>>
<?= $Page->Entrada->getViewValue() ?></span>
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
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <td<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <td<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <td<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <td<?= $Page->Banco->cellAttributes() ?>>
<span id="">
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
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
