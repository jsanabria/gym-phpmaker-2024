<?php

namespace PHPMaker2024\Gym;

// Page object
$PlanPagoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Plan_Pago: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fPlan_Pagodelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fPlan_Pagodelete")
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
<form name="fPlan_Pagodelete" id="fPlan_Pagodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Plan_Pago">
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
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Plan_Pago_Nombre" class="Plan_Pago_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Periocidad->Visible) { // Periocidad ?>
        <th class="<?= $Page->Periocidad->headerCellClass() ?>"><span id="elh_Plan_Pago_Periocidad" class="Plan_Pago_Periocidad"><?= $Page->Periocidad->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio_Actual->Visible) { // Precio_Actual ?>
        <th class="<?= $Page->Precio_Actual->headerCellClass() ?>"><span id="elh_Plan_Pago_Precio_Actual" class="Plan_Pago_Precio_Actual"><?= $Page->Precio_Actual->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <th class="<?= $Page->Precio_Divisa->headerCellClass() ?>"><span id="elh_Plan_Pago_Precio_Divisa" class="Plan_Pago_Precio_Divisa"><?= $Page->Precio_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <th class="<?= $Page->Tasa_Divisa->headerCellClass() ?>"><span id="elh_Plan_Pago_Tasa_Divisa" class="Plan_Pago_Tasa_Divisa"><?= $Page->Tasa_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
        <th class="<?= $Page->Dia_Pago->headerCellClass() ?>"><span id="elh_Plan_Pago_Dia_Pago" class="Plan_Pago_Dia_Pago"><?= $Page->Dia_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
        <th class="<?= $Page->Suma_Periocidad->headerCellClass() ?>"><span id="elh_Plan_Pago_Suma_Periocidad" class="Plan_Pago_Suma_Periocidad"><?= $Page->Suma_Periocidad->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <th class="<?= $Page->Fecha_Creacion->headerCellClass() ?>"><span id="elh_Plan_Pago_Fecha_Creacion" class="Plan_Pago_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Plan_Pago_Anulado" class="Plan_Pago_Anulado"><?= $Page->Anulado->caption() ?></span></th>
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
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <td<?= $Page->Nombre->cellAttributes() ?>>
<span id="">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Periocidad->Visible) { // Periocidad ?>
        <td<?= $Page->Periocidad->cellAttributes() ?>>
<span id="">
<span<?= $Page->Periocidad->viewAttributes() ?>>
<?= $Page->Periocidad->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio_Actual->Visible) { // Precio_Actual ?>
        <td<?= $Page->Precio_Actual->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio_Actual->viewAttributes() ?>>
<?= $Page->Precio_Actual->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <td<?= $Page->Precio_Divisa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio_Divisa->viewAttributes() ?>>
<?= $Page->Precio_Divisa->getViewValue() ?></span>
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
<?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
        <td<?= $Page->Dia_Pago->cellAttributes() ?>>
<span id="">
<span<?= $Page->Dia_Pago->viewAttributes() ?>>
<?= $Page->Dia_Pago->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
        <td<?= $Page->Suma_Periocidad->cellAttributes() ?>>
<span id="">
<span<?= $Page->Suma_Periocidad->viewAttributes() ?>>
<?= $Page->Suma_Periocidad->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <td<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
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
