<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fEntradasdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradasdelete")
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
<form name="fEntradasdelete" id="fEntradasdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Entradas">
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
        <th class="<?= $Page->Id->headerCellClass() ?>"><span id="elh_Entradas_Id" class="Entradas_Id"><?= $Page->Id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
        <th class="<?= $Page->Tipo_Documento->headerCellClass() ?>"><span id="elh_Entradas_Tipo_Documento" class="Entradas_Tipo_Documento"><?= $Page->Tipo_Documento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
        <th class="<?= $Page->_Username->headerCellClass() ?>"><span id="elh_Entradas__Username" class="Entradas__Username"><?= $Page->_Username->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Entradas_Fecha" class="Entradas_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <th class="<?= $Page->Proveedor->headerCellClass() ?>"><span id="elh_Entradas_Proveedor" class="Entradas_Proveedor"><?= $Page->Proveedor->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nro_Documento->Visible) { // Nro_Documento ?>
        <th class="<?= $Page->Nro_Documento->headerCellClass() ?>"><span id="elh_Entradas_Nro_Documento" class="Entradas_Nro_Documento"><?= $Page->Nro_Documento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Total->Visible) { // Total ?>
        <th class="<?= $Page->Total->headerCellClass() ?>"><span id="elh_Entradas_Total" class="Entradas_Total"><?= $Page->Total->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><span id="elh_Entradas_Moneda" class="Entradas_Moneda"><?= $Page->Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <th class="<?= $Page->Tasa_Divisa->headerCellClass() ?>"><span id="elh_Entradas_Tasa_Divisa" class="Entradas_Tasa_Divisa"><?= $Page->Tasa_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <th class="<?= $Page->Tasa_USD->headerCellClass() ?>"><span id="elh_Entradas_Tasa_USD" class="Entradas_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Pagado->Visible) { // Pagado ?>
        <th class="<?= $Page->Pagado->headerCellClass() ?>"><span id="elh_Entradas_Pagado" class="Entradas_Pagado"><?= $Page->Pagado->caption() ?></span></th>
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
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
        <td<?= $Page->Tipo_Documento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tipo_Documento->viewAttributes() ?>>
<?= $Page->Tipo_Documento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_Username->Visible) { // Username ?>
        <td<?= $Page->_Username->cellAttributes() ?>>
<span id="">
<span<?= $Page->_Username->viewAttributes() ?>>
<?= $Page->_Username->getViewValue() ?></span>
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
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <td<?= $Page->Proveedor->cellAttributes() ?>>
<span id="">
<span<?= $Page->Proveedor->viewAttributes() ?>>
<?= $Page->Proveedor->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Nro_Documento->Visible) { // Nro_Documento ?>
        <td<?= $Page->Nro_Documento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Nro_Documento->viewAttributes() ?>>
<?= $Page->Nro_Documento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Total->Visible) { // Total ?>
        <td<?= $Page->Total->cellAttributes() ?>>
<span id="">
<span<?= $Page->Total->viewAttributes() ?>>
<?= $Page->Total->getViewValue() ?></span>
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
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <td<?= $Page->Tasa_Divisa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_Divisa->viewAttributes() ?>>
<?= $Page->Tasa_Divisa->getViewValue() ?></span>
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
<?php if ($Page->Pagado->Visible) { // Pagado ?>
        <td<?= $Page->Pagado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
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
