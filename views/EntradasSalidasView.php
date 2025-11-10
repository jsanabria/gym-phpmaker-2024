<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasSalidasView = &$Page;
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
<form name="fEntradas_Salidasview" id="fEntradas_Salidasview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fEntradas_Salidasview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Salidasview")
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
<input type="hidden" name="t" value="Entradas_Salidas">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Articulo->Visible) { // Articulo ?>
    <tr id="r_Articulo"<?= $Page->Articulo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Articulo"><?= $Page->Articulo->caption() ?></span></td>
        <td data-name="Articulo"<?= $Page->Articulo->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Articulo">
<span<?= $Page->Articulo->viewAttributes() ?>>
<?= $Page->Articulo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
    <tr id="r_Cantidad_Movimiento"<?= $Page->Cantidad_Movimiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Cantidad_Movimiento"><?= $Page->Cantidad_Movimiento->caption() ?></span></td>
        <td data-name="Cantidad_Movimiento"<?= $Page->Cantidad_Movimiento->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Cantidad_Movimiento">
<span<?= $Page->Cantidad_Movimiento->viewAttributes() ?>>
<?= $Page->Cantidad_Movimiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
    <tr id="r_Costo_Unidad"<?= $Page->Costo_Unidad->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Costo_Unidad"><?= $Page->Costo_Unidad->caption() ?></span></td>
        <td data-name="Costo_Unidad"<?= $Page->Costo_Unidad->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Costo_Unidad">
<span<?= $Page->Costo_Unidad->viewAttributes() ?>>
<?= $Page->Costo_Unidad->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
    <tr id="r_Costo"<?= $Page->Costo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Costo"><?= $Page->Costo->caption() ?></span></td>
        <td data-name="Costo"<?= $Page->Costo->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Costo">
<span<?= $Page->Costo->viewAttributes() ?>>
<?= $Page->Costo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
    <tr id="r_Precio_Unidad"<?= $Page->Precio_Unidad->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Precio_Unidad"><?= $Page->Precio_Unidad->caption() ?></span></td>
        <td data-name="Precio_Unidad"<?= $Page->Precio_Unidad->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Precio_Unidad">
<span<?= $Page->Precio_Unidad->viewAttributes() ?>>
<?= $Page->Precio_Unidad->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
    <tr id="r_Precio"<?= $Page->Precio->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Precio"><?= $Page->Precio->caption() ?></span></td>
        <td data-name="Precio"<?= $Page->Precio->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Precio">
<span<?= $Page->Precio->viewAttributes() ?>>
<?= $Page->Precio->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
    <tr id="r_Alicuota"<?= $Page->Alicuota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Entradas_Salidas_Alicuota"><?= $Page->Alicuota->caption() ?></span></td>
        <td data-name="Alicuota"<?= $Page->Alicuota->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Alicuota">
<span<?= $Page->Alicuota->viewAttributes() ?>>
<?= $Page->Alicuota->getViewValue() ?></span>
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
