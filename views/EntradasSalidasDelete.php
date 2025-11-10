<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasSalidasDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fEntradas_Salidasdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Salidasdelete")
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
<form name="fEntradas_Salidasdelete" id="fEntradas_Salidasdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Entradas_Salidas">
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
<?php if ($Page->Articulo->Visible) { // Articulo ?>
        <th class="<?= $Page->Articulo->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Articulo" class="Entradas_Salidas_Articulo"><?= $Page->Articulo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <th class="<?= $Page->Cantidad_Movimiento->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Cantidad_Movimiento" class="Entradas_Salidas_Cantidad_Movimiento"><?= $Page->Cantidad_Movimiento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <th class="<?= $Page->Costo_Unidad->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Costo_Unidad" class="Entradas_Salidas_Costo_Unidad"><?= $Page->Costo_Unidad->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
        <th class="<?= $Page->Costo->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Costo" class="Entradas_Salidas_Costo"><?= $Page->Costo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <th class="<?= $Page->Precio_Unidad->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Precio_Unidad" class="Entradas_Salidas_Precio_Unidad"><?= $Page->Precio_Unidad->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
        <th class="<?= $Page->Precio->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Precio" class="Entradas_Salidas_Precio"><?= $Page->Precio->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <th class="<?= $Page->Alicuota->headerCellClass() ?>"><span id="elh_Entradas_Salidas_Alicuota" class="Entradas_Salidas_Alicuota"><?= $Page->Alicuota->caption() ?></span></th>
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
<?php if ($Page->Articulo->Visible) { // Articulo ?>
        <td<?= $Page->Articulo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Articulo->viewAttributes() ?>>
<?= $Page->Articulo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <td<?= $Page->Cantidad_Movimiento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cantidad_Movimiento->viewAttributes() ?>>
<?= $Page->Cantidad_Movimiento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <td<?= $Page->Costo_Unidad->cellAttributes() ?>>
<span id="">
<span<?= $Page->Costo_Unidad->viewAttributes() ?>>
<?= $Page->Costo_Unidad->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
        <td<?= $Page->Costo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Costo->viewAttributes() ?>>
<?= $Page->Costo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <td<?= $Page->Precio_Unidad->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio_Unidad->viewAttributes() ?>>
<?= $Page->Precio_Unidad->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
        <td<?= $Page->Precio->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio->viewAttributes() ?>>
<?= $Page->Precio->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <td<?= $Page->Alicuota->cellAttributes() ?>>
<span id="">
<span<?= $Page->Alicuota->viewAttributes() ?>>
<?= $Page->Alicuota->getViewValue() ?></span>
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
