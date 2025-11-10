<?php

namespace PHPMaker2024\Gym;

// Page object
$MetodoPagoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Metodo_Pago: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fMetodo_Pagodelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMetodo_Pagodelete")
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
<form name="fMetodo_Pagodelete" id="fMetodo_Pagodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Metodo_Pago">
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
<?php if ($Page->Codigo->Visible) { // Codigo ?>
        <th class="<?= $Page->Codigo->headerCellClass() ?>"><span id="elh_Metodo_Pago_Codigo" class="Metodo_Pago_Codigo"><?= $Page->Codigo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Metodo_Pago_Nombre" class="Metodo_Pago_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <th class="<?= $Page->Fecha_Creacion->headerCellClass() ?>"><span id="elh_Metodo_Pago_Fecha_Creacion" class="Metodo_Pago_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Metodo_Pago_Anulado" class="Metodo_Pago_Anulado"><?= $Page->Anulado->caption() ?></span></th>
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
<?php if ($Page->Codigo->Visible) { // Codigo ?>
        <td<?= $Page->Codigo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Codigo->viewAttributes() ?>>
<?= $Page->Codigo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <td<?= $Page->Nombre->cellAttributes() ?>>
<span id="">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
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
<?= $Page->Anulado->getViewValue() ?></span>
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
