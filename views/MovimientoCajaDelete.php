<?php

namespace PHPMaker2024\Gym;

// Page object
$MovimientoCajaDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Movimiento_Caja: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fMovimiento_Cajadelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMovimiento_Cajadelete")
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
<form name="fMovimiento_Cajadelete" id="fMovimiento_Cajadelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Movimiento_Caja">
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
<?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
        <th class="<?= $Page->Numero_Movimiento->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Numero_Movimiento" class="Movimiento_Caja_Numero_Movimiento"><?= $Page->Numero_Movimiento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
        <th class="<?= $Page->Numero_Cobro_Pago->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Numero_Cobro_Pago" class="Movimiento_Caja_Numero_Cobro_Pago"><?= $Page->Numero_Cobro_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
        <th class="<?= $Page->Tipo_Cuenta->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Tipo_Cuenta" class="Movimiento_Caja_Tipo_Cuenta"><?= $Page->Tipo_Cuenta->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Fecha" class="Movimiento_Caja_Fecha"><?= $Page->Fecha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Hora" class="Movimiento_Caja_Hora"><?= $Page->Hora->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Moneda" class="Movimiento_Caja_Moneda"><?= $Page->Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Signo->Visible) { // Signo ?>
        <th class="<?= $Page->Signo->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Signo" class="Movimiento_Caja_Signo"><?= $Page->Signo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Metodo_Pago" class="Movimiento_Caja_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <th class="<?= $Page->Monto->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Monto" class="Movimiento_Caja_Monto"><?= $Page->Monto->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <th class="<?= $Page->Monto_Bs->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Monto_Bs" class="Movimiento_Caja_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <th class="<?= $Page->Referencia->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Referencia" class="Movimiento_Caja_Referencia"><?= $Page->Referencia->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <th class="<?= $Page->Banco->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Banco" class="Movimiento_Caja_Banco"><?= $Page->Banco->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th class="<?= $Page->Nota->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Nota" class="Movimiento_Caja_Nota"><?= $Page->Nota->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <th class="<?= $Page->Fecha_Registro->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Fecha_Registro" class="Movimiento_Caja_Fecha_Registro"><?= $Page->Fecha_Registro->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Usuario->Visible) { // Usuario ?>
        <th class="<?= $Page->Usuario->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Usuario" class="Movimiento_Caja_Usuario"><?= $Page->Usuario->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th class="<?= $Page->Anulado->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Anulado" class="Movimiento_Caja_Anulado"><?= $Page->Anulado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
        <th class="<?= $Page->ID_Pago_Contrato->headerCellClass() ?>"><span id="elh_Movimiento_Caja_ID_Pago_Contrato" class="Movimiento_Caja_ID_Pago_Contrato"><?= $Page->ID_Pago_Contrato->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <th class="<?= $Page->Tipo_Movimiento->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Tipo_Movimiento" class="Movimiento_Caja_Tipo_Movimiento"><?= $Page->Tipo_Movimiento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <th class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Tasa_Moneda" class="Movimiento_Caja_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <th class="<?= $Page->Monto_USD->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Monto_USD" class="Movimiento_Caja_Monto_USD"><?= $Page->Monto_USD->caption() ?></span></th>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <th class="<?= $Page->Tasa_USD->headerCellClass() ?>"><span id="elh_Movimiento_Caja_Tasa_USD" class="Movimiento_Caja_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></th>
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
<?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
        <td<?= $Page->Numero_Movimiento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Numero_Movimiento->viewAttributes() ?>>
<?= $Page->Numero_Movimiento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
        <td<?= $Page->Numero_Cobro_Pago->cellAttributes() ?>>
<span id="">
<span<?= $Page->Numero_Cobro_Pago->viewAttributes() ?>>
<?= $Page->Numero_Cobro_Pago->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
        <td<?= $Page->Tipo_Cuenta->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tipo_Cuenta->viewAttributes() ?>>
<?= $Page->Tipo_Cuenta->getViewValue() ?></span>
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
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <td<?= $Page->Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Signo->Visible) { // Signo ?>
        <td<?= $Page->Signo->cellAttributes() ?>>
<span id="">
<span<?= $Page->Signo->viewAttributes() ?>>
<?= $Page->Signo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <td<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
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
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <td<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <td<?= $Page->Referencia->cellAttributes() ?>>
<span id="">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <td<?= $Page->Banco->cellAttributes() ?>>
<span id="">
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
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
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <td<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="">
<span<?= $Page->Fecha_Registro->viewAttributes() ?>>
<?= $Page->Fecha_Registro->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Usuario->Visible) { // Usuario ?>
        <td<?= $Page->Usuario->cellAttributes() ?>>
<span id="">
<span<?= $Page->Usuario->viewAttributes() ?>>
<?= $Page->Usuario->getViewValue() ?></span>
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
<?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
        <td<?= $Page->ID_Pago_Contrato->cellAttributes() ?>>
<span id="">
<span<?= $Page->ID_Pago_Contrato->viewAttributes() ?>>
<?= $Page->ID_Pago_Contrato->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <td<?= $Page->Tipo_Movimiento->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tipo_Movimiento->viewAttributes() ?>>
<?= $Page->Tipo_Movimiento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <td<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <td<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <td<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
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
