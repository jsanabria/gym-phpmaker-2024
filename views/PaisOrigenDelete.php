<?php

namespace PHPMaker2024\Gym;

// Page object
$PaisOrigenDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Pais_Origen: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fPais_Origendelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fPais_Origendelete")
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
<form name="fPais_Origendelete" id="fPais_Origendelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Pais_Origen">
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
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Pais_Origen_Nombre" class="Pais_Origen_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Iniciales->Visible) { // Iniciales ?>
        <th class="<?= $Page->Iniciales->headerCellClass() ?>"><span id="elh_Pais_Origen_Iniciales" class="Pais_Origen_Iniciales"><?= $Page->Iniciales->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Pais_Origen_Anulado" class="Pais_Origen_Anulado"><?= $Page->Anulado->caption() ?></span></th>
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
<?php if ($Page->Iniciales->Visible) { // Iniciales ?>
        <td<?= $Page->Iniciales->cellAttributes() ?>>
<span id="">
<span<?= $Page->Iniciales->viewAttributes() ?>>
<?= $Page->Iniciales->getViewValue() ?></span>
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
