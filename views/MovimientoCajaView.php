<?php

namespace PHPMaker2024\Gym;

// Page object
$MovimientoCajaView = &$Page;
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
<form name="fMovimiento_Cajaview" id="fMovimiento_Cajaview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Movimiento_Caja: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fMovimiento_Cajaview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMovimiento_Cajaview")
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
<input type="hidden" name="t" value="Movimiento_Caja">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
    <tr id="r_Numero_Movimiento"<?= $Page->Numero_Movimiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Numero_Movimiento"><?= $Page->Numero_Movimiento->caption() ?></span></td>
        <td data-name="Numero_Movimiento"<?= $Page->Numero_Movimiento->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Numero_Movimiento">
<span<?= $Page->Numero_Movimiento->viewAttributes() ?>>
<?= $Page->Numero_Movimiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
    <tr id="r_Numero_Cobro_Pago"<?= $Page->Numero_Cobro_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Numero_Cobro_Pago"><?= $Page->Numero_Cobro_Pago->caption() ?></span></td>
        <td data-name="Numero_Cobro_Pago"<?= $Page->Numero_Cobro_Pago->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Numero_Cobro_Pago">
<span<?= $Page->Numero_Cobro_Pago->viewAttributes() ?>>
<?= $Page->Numero_Cobro_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
    <tr id="r_Tipo_Cuenta"<?= $Page->Tipo_Cuenta->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Tipo_Cuenta"><?= $Page->Tipo_Cuenta->caption() ?></span></td>
        <td data-name="Tipo_Cuenta"<?= $Page->Tipo_Cuenta->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tipo_Cuenta">
<span<?= $Page->Tipo_Cuenta->viewAttributes() ?>>
<?= $Page->Tipo_Cuenta->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <tr id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Fecha"><?= $Page->Fecha->caption() ?></span></td>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <tr id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Hora"><?= $Page->Hora->caption() ?></span></td>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <tr id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Moneda"><?= $Page->Moneda->caption() ?></span></td>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Signo->Visible) { // Signo ?>
    <tr id="r_Signo"<?= $Page->Signo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Signo"><?= $Page->Signo->caption() ?></span></td>
        <td data-name="Signo"<?= $Page->Signo->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Signo">
<span<?= $Page->Signo->viewAttributes() ?>>
<?= $Page->Signo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <tr id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Metodo_Pago"><?= $Page->Metodo_Pago->caption() ?></span></td>
        <td data-name="Metodo_Pago"<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Metodo_Pago">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
    <tr id="r_Monto"<?= $Page->Monto->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Monto"><?= $Page->Monto->caption() ?></span></td>
        <td data-name="Monto"<?= $Page->Monto->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <tr id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Monto_Bs"><?= $Page->Monto_Bs->caption() ?></span></td>
        <td data-name="Monto_Bs"<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto_Bs">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <tr id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Referencia"><?= $Page->Referencia->caption() ?></span></td>
        <td data-name="Referencia"<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Referencia">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <tr id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Banco"><?= $Page->Banco->caption() ?></span></td>
        <td data-name="Banco"<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Banco">
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <tr id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Nota"><?= $Page->Nota->caption() ?></span></td>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
    <tr id="r_Fecha_Registro"<?= $Page->Fecha_Registro->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Fecha_Registro"><?= $Page->Fecha_Registro->caption() ?></span></td>
        <td data-name="Fecha_Registro"<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Fecha_Registro">
<span<?= $Page->Fecha_Registro->viewAttributes() ?>>
<?= $Page->Fecha_Registro->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Usuario->Visible) { // Usuario ?>
    <tr id="r_Usuario"<?= $Page->Usuario->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Usuario"><?= $Page->Usuario->caption() ?></span></td>
        <td data-name="Usuario"<?= $Page->Usuario->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Usuario">
<span<?= $Page->Usuario->viewAttributes() ?>>
<?= $Page->Usuario->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <tr id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Anulado"><?= $Page->Anulado->caption() ?></span></td>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<?= $Page->Anulado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
    <tr id="r_ID_Pago_Contrato"<?= $Page->ID_Pago_Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_ID_Pago_Contrato"><?= $Page->ID_Pago_Contrato->caption() ?></span></td>
        <td data-name="ID_Pago_Contrato"<?= $Page->ID_Pago_Contrato->cellAttributes() ?>>
<span id="el_Movimiento_Caja_ID_Pago_Contrato">
<span<?= $Page->ID_Pago_Contrato->viewAttributes() ?>>
<?= $Page->ID_Pago_Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
    <tr id="r_Tipo_Movimiento"<?= $Page->Tipo_Movimiento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Tipo_Movimiento"><?= $Page->Tipo_Movimiento->caption() ?></span></td>
        <td data-name="Tipo_Movimiento"<?= $Page->Tipo_Movimiento->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tipo_Movimiento">
<span<?= $Page->Tipo_Movimiento->viewAttributes() ?>>
<?= $Page->Tipo_Movimiento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <tr id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Tasa_Moneda"><?= $Page->Tasa_Moneda->caption() ?></span></td>
        <td data-name="Tasa_Moneda"<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tasa_Moneda">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <tr id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Monto_USD"><?= $Page->Monto_USD->caption() ?></span></td>
        <td data-name="Monto_USD"<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto_USD">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <tr id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Movimiento_Caja_Tasa_USD"><?= $Page->Tasa_USD->caption() ?></span></td>
        <td data-name="Tasa_USD"<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tasa_USD">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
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
