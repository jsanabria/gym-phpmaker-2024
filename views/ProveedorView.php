<?php

namespace PHPMaker2024\Gym;

// Page object
$ProveedorView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="fProveedorview" id="fProveedorview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Proveedor: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fProveedorview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fProveedorview")
        .setPageId("view")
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
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Proveedor">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Tipo->Visible) { // Tipo ?>
    <tr id="r_Tipo"<?= $Page->Tipo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Tipo"><?= $Page->Tipo->caption() ?></span></td>
        <td data-name="Tipo"<?= $Page->Tipo->cellAttributes() ?>>
<span id="el_Proveedor_Tipo">
<span<?= $Page->Tipo->viewAttributes() ?>>
<?= $Page->Tipo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Rif->Visible) { // Rif ?>
    <tr id="r_Rif"<?= $Page->Rif->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Rif"><?= $Page->Rif->caption() ?></span></td>
        <td data-name="Rif"<?= $Page->Rif->cellAttributes() ?>>
<span id="el_Proveedor_Rif">
<span<?= $Page->Rif->viewAttributes() ?>>
<?= $Page->Rif->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <tr id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Nombre"><?= $Page->Nombre->caption() ?></span></td>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Proveedor_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Direccion->Visible) { // Direccion ?>
    <tr id="r_Direccion"<?= $Page->Direccion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Direccion"><?= $Page->Direccion->caption() ?></span></td>
        <td data-name="Direccion"<?= $Page->Direccion->cellAttributes() ?>>
<span id="el_Proveedor_Direccion">
<span<?= $Page->Direccion->viewAttributes() ?>>
<?= $Page->Direccion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <tr id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Telefono"><?= $Page->Telefono->caption() ?></span></td>
        <td data-name="Telefono"<?= $Page->Telefono->cellAttributes() ?>>
<span id="el_Proveedor_Telefono">
<span<?= $Page->Telefono->viewAttributes() ?>>
<?= $Page->Telefono->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
    <tr id="r_Telefono2"<?= $Page->Telefono2->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Telefono2"><?= $Page->Telefono2->caption() ?></span></td>
        <td data-name="Telefono2"<?= $Page->Telefono2->cellAttributes() ?>>
<span id="el_Proveedor_Telefono2">
<span<?= $Page->Telefono2->viewAttributes() ?>>
<?= $Page->Telefono2->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <tr id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></td>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Proveedor_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <tr id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Proveedor_Activo"><?= $Page->Activo->caption() ?></span></td>
        <td data-name="Activo"<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Proveedor_Activo">
<span<?= $Page->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
