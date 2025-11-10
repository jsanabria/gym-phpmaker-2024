<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoClienteDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fContrato_Clientedelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Clientedelete")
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
<form name="fContrato_Clientedelete" id="fContrato_Clientedelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Contrato_Cliente">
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
        <th class="<?= $Page->Cliente->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Cliente" class="Contrato_Cliente_Cliente"><?= $Page->Cliente->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
        <th class="<?= $Page->Contrato->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Contrato" class="Contrato_Cliente_Contrato"><?= $Page->Contrato->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Fecha" class="Contrato_Cliente_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Plan_Pago->Visible) { // Plan_Pago ?>
        <th class="<?= $Page->Plan_Pago->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Plan_Pago" class="Contrato_Cliente_Plan_Pago"><?= $Page->Plan_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Dias_Pagados->Visible) { // Dias_Pagados ?>
        <th class="<?= $Page->Dias_Pagados->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Dias_Pagados" class="Contrato_Cliente_Dias_Pagados"><?= $Page->Dias_Pagados->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Vencimiento->Visible) { // Fecha_Vencimiento ?>
        <th class="<?= $Page->Fecha_Vencimiento->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Fecha_Vencimiento" class="Contrato_Cliente_Fecha_Vencimiento"><?= $Page->Fecha_Vencimiento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <th class="<?= $Page->Fecha_Creacion->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Fecha_Creacion" class="Contrato_Cliente_Fecha_Creacion"><?= $Page->Fecha_Creacion->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <th class="<?= $Page->Monto_Bs->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Monto_Bs" class="Contrato_Cliente_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <th class="<?= $Page->Monto_Divisa->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Monto_Divisa" class="Contrato_Cliente_Monto_Divisa"><?= $Page->Monto_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <th class="<?= $Page->Activo->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Activo" class="Contrato_Cliente_Activo"><?= $Page->Activo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Pagado->Visible) { // Pagado ?>
        <th class="<?= $Page->Pagado->headerCellClass() ?>"><span id="elh_Contrato_Cliente_Pagado" class="Contrato_Cliente_Pagado"><?= $Page->Pagado->caption() ?></span></th>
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
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td<?= $Page->Fecha->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Plan_Pago->Visible) { // Plan_Pago ?>
        <td<?= $Page->Plan_Pago->cellAttributes() ?>>
<span id="">
<span<?= $Page->Plan_Pago->viewAttributes() ?>>
<?= $Page->Plan_Pago->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Dias_Pagados->Visible) { // Dias_Pagados ?>
        <td<?= $Page->Dias_Pagados->cellAttributes() ?>>
<span id="">
<span<?= $Page->Dias_Pagados->viewAttributes() ?>>
<?= $Page->Dias_Pagados->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha_Vencimiento->Visible) { // Fecha_Vencimiento ?>
        <td<?= $Page->Fecha_Vencimiento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Vencimiento->viewAttributes() ?>>
<?= $Page->Fecha_Vencimiento->getViewValue() ?></span>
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
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <td<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <td<?= $Page->Monto_Divisa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_Divisa->viewAttributes() ?>>
<?= $Page->Monto_Divisa->getViewValue() ?></span>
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
<?php if ($Page->Pagado->Visible) { // Pagado ?>
        <td<?= $Page->Pagado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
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
