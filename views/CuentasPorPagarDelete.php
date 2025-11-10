<?php

namespace PHPMaker2024\Gym;

// Page object
$CuentasPorPagarDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cuentas_Por_Pagar: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fCuentas_Por_Pagardelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fCuentas_Por_Pagardelete")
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
<form name="fCuentas_Por_Pagardelete" id="fCuentas_Por_Pagardelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Cuentas_Por_Pagar">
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
<?php if ($Page->Numero_CxP->Visible) { // Numero_CxP ?>
        <th class="<?= $Page->Numero_CxP->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Numero_CxP" class="Cuentas_Por_Pagar_Numero_CxP"><?= $Page->Numero_CxP->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Numero_Documento->Visible) { // Numero_Documento ?>
        <th class="<?= $Page->Numero_Documento->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Numero_Documento" class="Cuentas_Por_Pagar_Numero_Documento"><?= $Page->Numero_Documento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Fecha" class="Cuentas_Por_Pagar_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Hora" class="Cuentas_Por_Pagar_Hora"><?= $Page->Hora->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <th class="<?= $Page->Proveedor->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Proveedor" class="Cuentas_Por_Pagar_Proveedor"><?= $Page->Proveedor->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <th class="<?= $Page->Monto->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Monto" class="Cuentas_Por_Pagar_Monto"><?= $Page->Monto->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Abonado->Visible) { // Abonado ?>
        <th class="<?= $Page->Abonado->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Abonado" class="Cuentas_Por_Pagar_Abonado"><?= $Page->Abonado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <th class="<?= $Page->Monto_Divisa->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Monto_Divisa" class="Cuentas_Por_Pagar_Monto_Divisa"><?= $Page->Monto_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
        <th class="<?= $Page->Abonado_Divisa->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Abonado_Divisa" class="Cuentas_Por_Pagar_Abonado_Divisa"><?= $Page->Abonado_Divisa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Cancelado->Visible) { // Cancelado ?>
        <th class="<?= $Page->Cancelado->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Cancelado" class="Cuentas_Por_Pagar_Cancelado"><?= $Page->Cancelado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
        <th class="<?= $Page->Fecha_Cancelado->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Fecha_Cancelado" class="Cuentas_Por_Pagar_Fecha_Cancelado"><?= $Page->Fecha_Cancelado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th class="<?= $Page->Nota->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Nota" class="Cuentas_Por_Pagar_Nota"><?= $Page->Nota->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_Anulado" class="Cuentas_Por_Pagar_Anulado"><?= $Page->Anulado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->ID_Entrada->Visible) { // ID_Entrada ?>
        <th class="<?= $Page->ID_Entrada->headerCellClass() ?>"><span id="elh_Cuentas_Por_Pagar_ID_Entrada" class="Cuentas_Por_Pagar_ID_Entrada"><?= $Page->ID_Entrada->caption() ?></span></th>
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
<?php if ($Page->Numero_CxP->Visible) { // Numero_CxP ?>
        <td<?= $Page->Numero_CxP->cellAttributes() ?>>
<span id="">
<span<?= $Page->Numero_CxP->viewAttributes() ?>>
<?= $Page->Numero_CxP->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Numero_Documento->Visible) { // Numero_Documento ?>
        <td<?= $Page->Numero_Documento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Numero_Documento->viewAttributes() ?>>
<?= $Page->Numero_Documento->getViewValue() ?></span>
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
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <td<?= $Page->Proveedor->cellAttributes() ?>>
<span id="">
<span<?= $Page->Proveedor->viewAttributes() ?>>
<?= $Page->Proveedor->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <td<?= $Page->Monto->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Abonado->Visible) { // Abonado ?>
        <td<?= $Page->Abonado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Abonado->viewAttributes() ?>>
<?= $Page->Abonado->getViewValue() ?></span>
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
<?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
        <td<?= $Page->Abonado_Divisa->cellAttributes() ?>>
<span id="">
<span<?= $Page->Abonado_Divisa->viewAttributes() ?>>
<?= $Page->Abonado_Divisa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Cancelado->Visible) { // Cancelado ?>
        <td<?= $Page->Cancelado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Cancelado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Cancelado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
<?php } ?>
<?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
        <td<?= $Page->Fecha_Cancelado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Cancelado->viewAttributes() ?>>
<?= $Page->Fecha_Cancelado->getViewValue() ?></span>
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
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td<?= $Page->Anulado->cellAttributes() ?>>
<span id="">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
<?php } ?>
<?php if ($Page->ID_Entrada->Visible) { // ID_Entrada ?>
        <td<?= $Page->ID_Entrada->cellAttributes() ?>>
<span id="">
<span<?= $Page->ID_Entrada->viewAttributes() ?>>
<?= $Page->ID_Entrada->getViewValue() ?></span>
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
