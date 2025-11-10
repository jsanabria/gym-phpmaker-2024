<?php

namespace PHPMaker2024\Gym;

// Page object
$ProveedorDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Proveedor: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fProveedordelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fProveedordelete")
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
<form name="fProveedordelete" id="fProveedordelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Proveedor">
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
<?php if ($Page->Tipo->Visible) { // Tipo ?>
        <th class="<?= $Page->Tipo->headerCellClass() ?>"><span id="elh_Proveedor_Tipo" class="Proveedor_Tipo"><?= $Page->Tipo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Rif->Visible) { // Rif ?>
        <th class="<?= $Page->Rif->headerCellClass() ?>"><span id="elh_Proveedor_Rif" class="Proveedor_Rif"><?= $Page->Rif->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Proveedor_Nombre" class="Proveedor_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Direccion->Visible) { // Direccion ?>
        <th class="<?= $Page->Direccion->headerCellClass() ?>"><span id="elh_Proveedor_Direccion" class="Proveedor_Direccion"><?= $Page->Direccion->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
        <th class="<?= $Page->Telefono->headerCellClass() ?>"><span id="elh_Proveedor_Telefono" class="Proveedor_Telefono"><?= $Page->Telefono->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
        <th class="<?= $Page->Telefono2->headerCellClass() ?>"><span id="elh_Proveedor_Telefono2" class="Proveedor_Telefono2"><?= $Page->Telefono2->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <th class="<?= $Page->Activo->headerCellClass() ?>"><span id="elh_Proveedor_Activo" class="Proveedor_Activo"><?= $Page->Activo->caption() ?></span></th>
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
<?php if ($Page->Tipo->Visible) { // Tipo ?>
        <td<?= $Page->Tipo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tipo->viewAttributes() ?>>
<?= $Page->Tipo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Rif->Visible) { // Rif ?>
        <td<?= $Page->Rif->cellAttributes() ?>>
<span id="">
<span<?= $Page->Rif->viewAttributes() ?>>
<?= $Page->Rif->getViewValue() ?></span>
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
<?php if ($Page->Direccion->Visible) { // Direccion ?>
        <td<?= $Page->Direccion->cellAttributes() ?>>
<span id="">
<span<?= $Page->Direccion->viewAttributes() ?>>
<?= $Page->Direccion->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
        <td<?= $Page->Telefono->cellAttributes() ?>>
<span id="">
<span<?= $Page->Telefono->viewAttributes() ?>>
<?= $Page->Telefono->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
        <td<?= $Page->Telefono2->cellAttributes() ?>>
<span id="">
<span<?= $Page->Telefono2->viewAttributes() ?>>
<?= $Page->Telefono2->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <td<?= $Page->Activo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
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
