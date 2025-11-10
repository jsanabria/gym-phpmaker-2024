<?php

namespace PHPMaker2024\Gym;

// Page object
$TasaCambioView = &$Page;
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
<form name="fTasa_Cambioview" id="fTasa_Cambioview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Tasa_Cambio: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fTasa_Cambioview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fTasa_Cambioview")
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
<input type="hidden" name="t" value="Tasa_Cambio">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <tr id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Moneda"><?= $Page->Moneda->caption() ?></span></td>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <tr id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Hora"><?= $Page->Hora->caption() ?></span></td>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa->Visible) { // Tasa ?>
    <tr id="r_Tasa"<?= $Page->Tasa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Tasa"><?= $Page->Tasa->caption() ?></span></td>
        <td data-name="Tasa"<?= $Page->Tasa->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Tasa">
<span<?= $Page->Tasa->viewAttributes() ?>>
<?= $Page->Tasa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
    <tr id="r_Fecha_Registro"<?= $Page->Fecha_Registro->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Fecha_Registro"><?= $Page->Fecha_Registro->caption() ?></span></td>
        <td data-name="Fecha_Registro"<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Fecha_Registro">
<span<?= $Page->Fecha_Registro->viewAttributes() ?>>
<?= $Page->Fecha_Registro->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <tr id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Tasa_Cambio_Anulado"><?= $Page->Anulado->caption() ?></span></td>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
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
