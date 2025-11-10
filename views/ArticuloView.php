<?php

namespace PHPMaker2024\Gym;

// Page object
$ArticuloView = &$Page;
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
<form name="fArticuloview" id="fArticuloview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Articulo: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fArticuloview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fArticuloview")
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
<input type="hidden" name="t" value="Articulo">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Id->Visible) { // Id ?>
    <tr id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Id"><?= $Page->Id->caption() ?></span></td>
        <td data-name="Id"<?= $Page->Id->cellAttributes() ?>>
<span id="el_Articulo_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Codigo_de_Barra->Visible) { // Codigo_de_Barra ?>
    <tr id="r_Codigo_de_Barra"<?= $Page->Codigo_de_Barra->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Codigo_de_Barra"><?= $Page->Codigo_de_Barra->caption() ?></span></td>
        <td data-name="Codigo_de_Barra"<?= $Page->Codigo_de_Barra->cellAttributes() ?>>
<span id="el_Articulo_Codigo_de_Barra">
<span<?= $Page->Codigo_de_Barra->viewAttributes() ?>>
<?= $Page->Codigo_de_Barra->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <tr id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Nombre"><?= $Page->Nombre->caption() ?></span></td>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Articulo_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Categoria->Visible) { // Categoria ?>
    <tr id="r_Categoria"<?= $Page->Categoria->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Categoria"><?= $Page->Categoria->caption() ?></span></td>
        <td data-name="Categoria"<?= $Page->Categoria->cellAttributes() ?>>
<span id="el_Articulo_Categoria">
<span<?= $Page->Categoria->viewAttributes() ?>>
<?= $Page->Categoria->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->De_Inventario->Visible) { // De_Inventario ?>
    <tr id="r_De_Inventario"<?= $Page->De_Inventario->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_De_Inventario"><?= $Page->De_Inventario->caption() ?></span></td>
        <td data-name="De_Inventario"<?= $Page->De_Inventario->cellAttributes() ?>>
<span id="el_Articulo_De_Inventario">
<span<?= $Page->De_Inventario->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->De_Inventario->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Cantidad_en_Mano->Visible) { // Cantidad_en_Mano ?>
    <tr id="r_Cantidad_en_Mano"<?= $Page->Cantidad_en_Mano->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Cantidad_en_Mano"><?= $Page->Cantidad_en_Mano->caption() ?></span></td>
        <td data-name="Cantidad_en_Mano"<?= $Page->Cantidad_en_Mano->cellAttributes() ?>>
<span id="el_Articulo_Cantidad_en_Mano">
<span<?= $Page->Cantidad_en_Mano->viewAttributes() ?>>
<?= $Page->Cantidad_en_Mano->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
    <tr id="r_Costo"<?= $Page->Costo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Costo"><?= $Page->Costo->caption() ?></span></td>
        <td data-name="Costo"<?= $Page->Costo->cellAttributes() ?>>
<span id="el_Articulo_Costo">
<span<?= $Page->Costo->viewAttributes() ?>>
<?= $Page->Costo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
    <tr id="r_Precio"<?= $Page->Precio->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Precio"><?= $Page->Precio->caption() ?></span></td>
        <td data-name="Precio"<?= $Page->Precio->cellAttributes() ?>>
<span id="el_Articulo_Precio">
<span<?= $Page->Precio->viewAttributes() ?>>
<?= $Page->Precio->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
    <tr id="r_Alicuota"<?= $Page->Alicuota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Alicuota"><?= $Page->Alicuota->caption() ?></span></td>
        <td data-name="Alicuota"<?= $Page->Alicuota->cellAttributes() ?>>
<span id="el_Articulo_Alicuota">
<span<?= $Page->Alicuota->viewAttributes() ?>>
<?= $Page->Alicuota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <tr id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Articulo_Activo"><?= $Page->Activo->caption() ?></span></td>
        <td data-name="Activo"<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Articulo_Activo">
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
