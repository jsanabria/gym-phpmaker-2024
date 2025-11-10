<?php

namespace PHPMaker2024\Gym;

// Page object
$ClienteDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fClientedelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fClientedelete")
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
<form name="fClientedelete" id="fClientedelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Cliente">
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
<?php if ($Page->Cedula->Visible) { // Cedula ?>
        <th class="<?= $Page->Cedula->headerCellClass() ?>"><span id="elh_Cliente_Cedula" class="Cliente_Cedula"><?= $Page->Cedula->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
        <th class="<?= $Page->Nacionalidad->headerCellClass() ?>"><span id="elh_Cliente_Nacionalidad" class="Cliente_Nacionalidad"><?= $Page->Nacionalidad->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
        <th class="<?= $Page->Pais_Origen->headerCellClass() ?>"><span id="elh_Cliente_Pais_Origen" class="Cliente_Pais_Origen"><?= $Page->Pais_Origen->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
        <th class="<?= $Page->Sexo->headerCellClass() ?>"><span id="elh_Cliente_Sexo" class="Cliente_Sexo"><?= $Page->Sexo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Cliente_Nombre" class="Cliente_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
        <th class="<?= $Page->Apellido->headerCellClass() ?>"><span id="elh_Cliente_Apellido" class="Cliente_Apellido"><?= $Page->Apellido->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
        <th class="<?= $Page->Telefono->headerCellClass() ?>"><span id="elh_Cliente_Telefono" class="Cliente_Telefono"><?= $Page->Telefono->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
        <th class="<?= $Page->Plan_Inicial->headerCellClass() ?>"><span id="elh_Cliente_Plan_Inicial" class="Cliente_Plan_Inicial"><?= $Page->Plan_Inicial->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <th class="<?= $Page->Objetivo->headerCellClass() ?>"><span id="elh_Cliente_Objetivo" class="Cliente_Objetivo"><?= $Page->Objetivo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <th class="<?= $Page->Activo->headerCellClass() ?>"><span id="elh_Cliente_Activo" class="Cliente_Activo"><?= $Page->Activo->caption() ?></span></th>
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
<?php if ($Page->Cedula->Visible) { // Cedula ?>
        <td<?= $Page->Cedula->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cedula->viewAttributes() ?>>
<?= $Page->Cedula->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
        <td<?= $Page->Nacionalidad->cellAttributes() ?>>
<span id="">
<span<?= $Page->Nacionalidad->viewAttributes() ?>>
<?= $Page->Nacionalidad->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
        <td<?= $Page->Pais_Origen->cellAttributes() ?>>
<span id="">
<span<?= $Page->Pais_Origen->viewAttributes() ?>>
<?= $Page->Pais_Origen->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
        <td<?= $Page->Sexo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Sexo->viewAttributes() ?>>
<?= $Page->Sexo->getViewValue() ?></span>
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
<?php if ($Page->Apellido->Visible) { // Apellido ?>
        <td<?= $Page->Apellido->cellAttributes() ?>>
<span id="">
<span<?= $Page->Apellido->viewAttributes() ?>>
<?= $Page->Apellido->getViewValue() ?></span>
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
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
        <td<?= $Page->Plan_Inicial->cellAttributes() ?>>
<span id="">
<span<?= $Page->Plan_Inicial->viewAttributes() ?>>
<?= $Page->Plan_Inicial->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <td<?= $Page->Objetivo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Objetivo->viewAttributes() ?>>
<?= $Page->Objetivo->getViewValue() ?></span>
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
