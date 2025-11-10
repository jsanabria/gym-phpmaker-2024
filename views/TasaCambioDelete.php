<?php

namespace PHPMaker2024\Gym;

// Page object
$TasaCambioDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Tasa_Cambio: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fTasa_Cambiodelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fTasa_Cambiodelete")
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
<form name="fTasa_Cambiodelete" id="fTasa_Cambiodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Tasa_Cambio">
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
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Moneda" class="Tasa_Cambio_Moneda"><?= $Page->Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Fecha" class="Tasa_Cambio_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Hora" class="Tasa_Cambio_Hora"><?= $Page->Hora->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa->Visible) { // Tasa ?>
        <th class="<?= $Page->Tasa->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Tasa" class="Tasa_Cambio_Tasa"><?= $Page->Tasa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <th class="<?= $Page->Fecha_Registro->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Fecha_Registro" class="Tasa_Cambio_Fecha_Registro"><?= $Page->Fecha_Registro->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Tasa_Cambio_Anulado" class="Tasa_Cambio_Anulado"><?= $Page->Anulado->caption() ?></span></th>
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
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <td<?= $Page->Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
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
<?php if ($Page->Tasa->Visible) { // Tasa ?>
        <td<?= $Page->Tasa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa->viewAttributes() ?>>
<?= $Page->Tasa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <td<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Registro->viewAttributes() ?>>
<?= $Page->Fecha_Registro->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td<?= $Page->Anulado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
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
