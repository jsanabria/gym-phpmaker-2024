<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioView = &$Page;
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
<form name="fRegistro_Diarioview" id="fRegistro_Diarioview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fRegistro_Diarioview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fRegistro_Diarioview")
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
<input type="hidden" name="t" value="Registro_Diario">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <tr id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Cliente"><?= $Page->Cliente->caption() ?></span></td>
        <td data-name="Cliente"<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Registro_Diario_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
    <tr id="r_Contrato"<?= $Page->Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Contrato"><?= $Page->Contrato->caption() ?></span></td>
        <td data-name="Contrato"<?= $Page->Contrato->cellAttributes() ?>>
<span id="el_Registro_Diario_Contrato">
<span<?= $Page->Contrato->viewAttributes() ?>>
<?= $Page->Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
    <tr id="r_Plan_Entrenamiento"<?= $Page->Plan_Entrenamiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Plan_Entrenamiento"><?= $Page->Plan_Entrenamiento->caption() ?></span></td>
        <td data-name="Plan_Entrenamiento"<?= $Page->Plan_Entrenamiento->cellAttributes() ?>>
<span id="el_Registro_Diario_Plan_Entrenamiento">
<span<?= $Page->Plan_Entrenamiento->viewAttributes() ?>>
<?= $Page->Plan_Entrenamiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
    <tr id="r_Objetivo"<?= $Page->Objetivo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Objetivo"><?= $Page->Objetivo->caption() ?></span></td>
        <td data-name="Objetivo"<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el_Registro_Diario_Objetivo">
<span<?= $Page->Objetivo->viewAttributes() ?>>
<?= $Page->Objetivo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Registro_Diario_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <tr id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Hora"><?= $Page->Hora->caption() ?></span></td>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Registro_Diario_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
    <tr id="r_Pago_Vencido"<?= $Page->Pago_Vencido->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Pago_Vencido"><?= $Page->Pago_Vencido->caption() ?></span></td>
        <td data-name="Pago_Vencido"<?= $Page->Pago_Vencido->cellAttributes() ?>>
<span id="el_Registro_Diario_Pago_Vencido">
<span<?= $Page->Pago_Vencido->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pago_Vencido->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <tr id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Nota"><?= $Page->Nota->caption() ?></span></td>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Registro_Diario_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <tr id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></td>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Registro_Diario_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora_Salida->Visible) { // Hora_Salida ?>
    <tr id="r_Hora_Salida"<?= $Page->Hora_Salida->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Hora_Salida"><?= $Page->Hora_Salida->caption() ?></span></td>
        <td data-name="Hora_Salida"<?= $Page->Hora_Salida->cellAttributes() ?>>
<span id="el_Registro_Diario_Hora_Salida">
<span<?= $Page->Hora_Salida->viewAttributes() ?>>
<?= $Page->Hora_Salida->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <tr id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Anulado"><?= $Page->Anulado->caption() ?></span></td>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Registro_Diario_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Numero_Registro->Visible) { // Numero_Registro ?>
    <tr id="r_Numero_Registro"<?= $Page->Numero_Registro->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Registro_Diario_Numero_Registro"><?= $Page->Numero_Registro->caption() ?></span></td>
        <td data-name="Numero_Registro"<?= $Page->Numero_Registro->cellAttributes() ?>>
<span id="el_Registro_Diario_Numero_Registro">
<span<?= $Page->Numero_Registro->viewAttributes() ?>>
<?= $Page->Numero_Registro->getViewValue() ?></span>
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
