<?php

namespace PHPMaker2024\Gym;

// Page object
$PlanPagoView = &$Page;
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
<form name="fPlan_Pagoview" id="fPlan_Pagoview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Plan_Pago: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fPlan_Pagoview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fPlan_Pagoview")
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
<input type="hidden" name="t" value="Plan_Pago">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <tr id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Nombre"><?= $Page->Nombre->caption() ?></span></td>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Plan_Pago_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Periocidad->Visible) { // Periocidad ?>
    <tr id="r_Periocidad"<?= $Page->Periocidad->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Periocidad"><?= $Page->Periocidad->caption() ?></span></td>
        <td data-name="Periocidad"<?= $Page->Periocidad->cellAttributes() ?>>
<span id="el_Plan_Pago_Periocidad">
<span<?= $Page->Periocidad->viewAttributes() ?>>
<?= $Page->Periocidad->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Precio_Actual->Visible) { // Precio_Actual ?>
    <tr id="r_Precio_Actual"<?= $Page->Precio_Actual->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Precio_Actual"><?= $Page->Precio_Actual->caption() ?></span></td>
        <td data-name="Precio_Actual"<?= $Page->Precio_Actual->cellAttributes() ?>>
<span id="el_Plan_Pago_Precio_Actual">
<span<?= $Page->Precio_Actual->viewAttributes() ?>>
<?= $Page->Precio_Actual->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
    <tr id="r_Precio_Divisa"<?= $Page->Precio_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Precio_Divisa"><?= $Page->Precio_Divisa->caption() ?></span></td>
        <td data-name="Precio_Divisa"<?= $Page->Precio_Divisa->cellAttributes() ?>>
<span id="el_Plan_Pago_Precio_Divisa">
<span<?= $Page->Precio_Divisa->viewAttributes() ?>>
<?= $Page->Precio_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
    <tr id="r_Tasa_Divisa"<?= $Page->Tasa_Divisa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Tasa_Divisa"><?= $Page->Tasa_Divisa->caption() ?></span></td>
        <td data-name="Tasa_Divisa"<?= $Page->Tasa_Divisa->cellAttributes() ?>>
<span id="el_Plan_Pago_Tasa_Divisa">
<span<?= $Page->Tasa_Divisa->viewAttributes() ?>>
<?= $Page->Tasa_Divisa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
    <tr id="r_Dia_Pago"<?= $Page->Dia_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Dia_Pago"><?= $Page->Dia_Pago->caption() ?></span></td>
        <td data-name="Dia_Pago"<?= $Page->Dia_Pago->cellAttributes() ?>>
<span id="el_Plan_Pago_Dia_Pago">
<span<?= $Page->Dia_Pago->viewAttributes() ?>>
<?= $Page->Dia_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
    <tr id="r_Suma_Periocidad"<?= $Page->Suma_Periocidad->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Suma_Periocidad"><?= $Page->Suma_Periocidad->caption() ?></span></td>
        <td data-name="Suma_Periocidad"<?= $Page->Suma_Periocidad->cellAttributes() ?>>
<span id="el_Plan_Pago_Suma_Periocidad">
<span<?= $Page->Suma_Periocidad->viewAttributes() ?>>
<?= $Page->Suma_Periocidad->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <tr id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></td>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Plan_Pago_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <tr id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Plan_Pago_Anulado"><?= $Page->Anulado->caption() ?></span></td>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Plan_Pago_Anulado">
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
