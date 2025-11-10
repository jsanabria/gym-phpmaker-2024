<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fRegistro_Diariodelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fRegistro_Diariodelete")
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
<form name="fRegistro_Diariodelete" id="fRegistro_Diariodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Registro_Diario">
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
<?php if ($Page->Cliente->Visible) { // Cliente ?>
        <th class="<?= $Page->Cliente->headerCellClass() ?>"><span id="elh_Registro_Diario_Cliente" class="Registro_Diario_Cliente"><?= $Page->Cliente->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
        <th class="<?= $Page->Contrato->headerCellClass() ?>"><span id="elh_Registro_Diario_Contrato" class="Registro_Diario_Contrato"><?= $Page->Contrato->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
        <th class="<?= $Page->Plan_Entrenamiento->headerCellClass() ?>"><span id="elh_Registro_Diario_Plan_Entrenamiento" class="Registro_Diario_Plan_Entrenamiento"><?= $Page->Plan_Entrenamiento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Registro_Diario_Fecha" class="Registro_Diario_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><span id="elh_Registro_Diario_Hora" class="Registro_Diario_Hora"><?= $Page->Hora->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
        <th class="<?= $Page->Pago_Vencido->headerCellClass() ?>"><span id="elh_Registro_Diario_Pago_Vencido" class="Registro_Diario_Pago_Vencido"><?= $Page->Pago_Vencido->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio_Bs->Visible) { // Precio_Bs ?>
        <th class="<?= $Page->Precio_Bs->headerCellClass() ?>"><span id="elh_Registro_Diario_Precio_Bs" class="Registro_Diario_Precio_Bs"><?= $Page->Precio_Bs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <th class="<?= $Page->Precio_Divisa->headerCellClass() ?>"><span id="elh_Registro_Diario_Precio_Divisa" class="Registro_Diario_Precio_Divisa"><?= $Page->Precio_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th class="<?= $Page->Nota->headerCellClass() ?>"><span id="elh_Registro_Diario_Nota" class="Registro_Diario_Nota"><?= $Page->Nota->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <th class="<?= $Page->Fecha_Creacion->headerCellClass() ?>"><span id="elh_Registro_Diario_Fecha_Creacion" class="Registro_Diario_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora_Salida->Visible) { // Hora_Salida ?>
        <th class="<?= $Page->Hora_Salida->headerCellClass() ?>"><span id="elh_Registro_Diario_Hora_Salida" class="Registro_Diario_Hora_Salida"><?= $Page->Hora_Salida->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Registro_Diario_Anulado" class="Registro_Diario_Anulado"><?= $Page->Anulado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Numero_Registro->Visible) { // Numero_Registro ?>
        <th class="<?= $Page->Numero_Registro->headerCellClass() ?>"><span id="elh_Registro_Diario_Numero_Registro" class="Registro_Diario_Numero_Registro"><?= $Page->Numero_Registro->caption() ?></span></th>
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
<?php if ($Page->Cliente->Visible) { // Cliente ?>
        <td<?= $Page->Cliente->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
        <td<?= $Page->Contrato->cellAttributes() ?>>
<span id="">
<span<?= $Page->Contrato->viewAttributes() ?>>
<?= $Page->Contrato->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
        <td<?= $Page->Plan_Entrenamiento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Plan_Entrenamiento->viewAttributes() ?>>
<?= $Page->Plan_Entrenamiento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td<?= $Page->Fecha->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <td<?= $Page->Hora->cellAttributes() ?>>
<span id="">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
        <td<?= $Page->Pago_Vencido->cellAttributes() ?>>
<span id="">
<span<?= $Page->Pago_Vencido->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pago_Vencido->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio_Bs->Visible) { // Precio_Bs ?>
        <td<?= $Page->Precio_Bs->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio_Bs->viewAttributes() ?>>
<?= $Page->Precio_Bs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <td<?= $Page->Precio_Divisa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Precio_Divisa->viewAttributes() ?>>
<?= $Page->Precio_Divisa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <td<?= $Page->Nota->cellAttributes() ?>>
<span id="">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <td<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Hora_Salida->Visible) { // Hora_Salida ?>
        <td<?= $Page->Hora_Salida->cellAttributes() ?>>
<span id="">
<span<?= $Page->Hora_Salida->viewAttributes() ?>>
<?= $Page->Hora_Salida->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td<?= $Page->Anulado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Anulado->viewAttributes() ?>>
<?= $Page->Anulado->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Numero_Registro->Visible) { // Numero_Registro ?>
        <td<?= $Page->Numero_Registro->cellAttributes() ?>>
<span id="">
<span<?= $Page->Numero_Registro->viewAttributes() ?>>
<?= $Page->Numero_Registro->getViewValue() ?></span>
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
