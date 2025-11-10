<?php

namespace PHPMaker2024\Gym;

// Page object
$ArticuloDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Articulo: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fArticulodelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fArticulodelete")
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
<form name="fArticulodelete" id="fArticulodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Articulo">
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
        <th class="<?= $Page->Id->headerCellClass() ?>"><span id="elh_Articulo_Id" class="Articulo_Id"><?= $Page->Id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Codigo_de_Barra->Visible) { // Codigo_de_Barra ?>
        <th class="<?= $Page->Codigo_de_Barra->headerCellClass() ?>"><span id="elh_Articulo_Codigo_de_Barra" class="Articulo_Codigo_de_Barra"><?= $Page->Codigo_de_Barra->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th class="<?= $Page->Nombre->headerCellClass() ?>"><span id="elh_Articulo_Nombre" class="Articulo_Nombre"><?= $Page->Nombre->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Categoria->Visible) { // Categoria ?>
        <th class="<?= $Page->Categoria->headerCellClass() ?>"><span id="elh_Articulo_Categoria" class="Articulo_Categoria"><?= $Page->Categoria->caption() ?></span></th>
<?php } ?>
<?php if ($Page->De_Inventario->Visible) { // De_Inventario ?>
        <th class="<?= $Page->De_Inventario->headerCellClass() ?>"><span id="elh_Articulo_De_Inventario" class="Articulo_De_Inventario"><?= $Page->De_Inventario->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Cantidad_en_Mano->Visible) { // Cantidad_en_Mano ?>
        <th class="<?= $Page->Cantidad_en_Mano->headerCellClass() ?>"><span id="elh_Articulo_Cantidad_en_Mano" class="Articulo_Cantidad_en_Mano"><?= $Page->Cantidad_en_Mano->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
        <th class="<?= $Page->Costo->headerCellClass() ?>"><span id="elh_Articulo_Costo" class="Articulo_Costo"><?= $Page->Costo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
        <th class="<?= $Page->Precio->headerCellClass() ?>"><span id="elh_Articulo_Precio" class="Articulo_Precio"><?= $Page->Precio->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <th class="<?= $Page->Alicuota->headerCellClass() ?>"><span id="elh_Articulo_Alicuota" class="Articulo_Alicuota"><?= $Page->Alicuota->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <th class="<?= $Page->Activo->headerCellClass() ?>"><span id="elh_Articulo_Activo" class="Articulo_Activo"><?= $Page->Activo->caption() ?></span></th>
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
<?php if ($Page->Codigo_de_Barra->Visible) { // Codigo_de_Barra ?>
        <td<?= $Page->Codigo_de_Barra->cellAttributes() ?>>
<span id="">
<span<?= $Page->Codigo_de_Barra->viewAttributes() ?>>
<?= $Page->Codigo_de_Barra->getViewValue() ?></span>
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
<?php if ($Page->Categoria->Visible) { // Categoria ?>
        <td<?= $Page->Categoria->cellAttributes() ?>>
<span id="">
<span<?= $Page->Categoria->viewAttributes() ?>>
<?= $Page->Categoria->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->De_Inventario->Visible) { // De_Inventario ?>
        <td<?= $Page->De_Inventario->cellAttributes() ?>>
<span id="">
<span<?= $Page->De_Inventario->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->De_Inventario->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
<?php } ?>
<?php if ($Page->Cantidad_en_Mano->Visible) { // Cantidad_en_Mano ?>
        <td<?= $Page->Cantidad_en_Mano->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cantidad_en_Mano->viewAttributes() ?>>
<?= $Page->Cantidad_en_Mano->getViewValue() ?></span>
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
