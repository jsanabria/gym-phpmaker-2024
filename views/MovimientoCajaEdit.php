<?php

namespace PHPMaker2024\Gym;

// Page object
$MovimientoCajaEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fMovimiento_Cajaedit" id="fMovimiento_Cajaedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Movimiento_Caja: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fMovimiento_Cajaedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMovimiento_Cajaedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Numero_Movimiento", [fields.Numero_Movimiento.visible && fields.Numero_Movimiento.required ? ew.Validators.required(fields.Numero_Movimiento.caption) : null], fields.Numero_Movimiento.isInvalid],
            ["Numero_Cobro_Pago", [fields.Numero_Cobro_Pago.visible && fields.Numero_Cobro_Pago.required ? ew.Validators.required(fields.Numero_Cobro_Pago.caption) : null, ew.Validators.integer], fields.Numero_Cobro_Pago.isInvalid],
            ["Tipo_Cuenta", [fields.Tipo_Cuenta.visible && fields.Tipo_Cuenta.required ? ew.Validators.required(fields.Tipo_Cuenta.caption) : null, ew.Validators.integer], fields.Tipo_Cuenta.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Hora", [fields.Hora.visible && fields.Hora.required ? ew.Validators.required(fields.Hora.caption) : null, ew.Validators.time(fields.Hora.clientFormatPattern)], fields.Hora.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null, ew.Validators.integer], fields.Moneda.isInvalid],
            ["Signo", [fields.Signo.visible && fields.Signo.required ? ew.Validators.required(fields.Signo.caption) : null, ew.Validators.integer], fields.Signo.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null, ew.Validators.integer], fields.Metodo_Pago.isInvalid],
            ["Monto", [fields.Monto.visible && fields.Monto.required ? ew.Validators.required(fields.Monto.caption) : null, ew.Validators.float], fields.Monto.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Banco", [fields.Banco.visible && fields.Banco.required ? ew.Validators.required(fields.Banco.caption) : null, ew.Validators.integer], fields.Banco.isInvalid],
            ["Nota", [fields.Nota.visible && fields.Nota.required ? ew.Validators.required(fields.Nota.caption) : null], fields.Nota.isInvalid],
            ["Fecha_Registro", [fields.Fecha_Registro.visible && fields.Fecha_Registro.required ? ew.Validators.required(fields.Fecha_Registro.caption) : null, ew.Validators.datetime(fields.Fecha_Registro.clientFormatPattern)], fields.Fecha_Registro.isInvalid],
            ["Usuario", [fields.Usuario.visible && fields.Usuario.required ? ew.Validators.required(fields.Usuario.caption) : null, ew.Validators.integer], fields.Usuario.isInvalid],
            ["Anulado", [fields.Anulado.visible && fields.Anulado.required ? ew.Validators.required(fields.Anulado.caption) : null, ew.Validators.integer], fields.Anulado.isInvalid],
            ["ID_Pago_Contrato", [fields.ID_Pago_Contrato.visible && fields.ID_Pago_Contrato.required ? ew.Validators.required(fields.ID_Pago_Contrato.caption) : null, ew.Validators.integer], fields.ID_Pago_Contrato.isInvalid],
            ["Tipo_Movimiento", [fields.Tipo_Movimiento.visible && fields.Tipo_Movimiento.required ? ew.Validators.required(fields.Tipo_Movimiento.caption) : null, ew.Validators.integer], fields.Tipo_Movimiento.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_USD", [fields.Monto_USD.visible && fields.Monto_USD.required ? ew.Validators.required(fields.Monto_USD.caption) : null, ew.Validators.float], fields.Monto_USD.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null, ew.Validators.float], fields.Tasa_USD.isInvalid]
        ])

        // Form_CustomValidate
        .setCustomValidate(
            function (fobj) { // DO NOT CHANGE THIS LINE! (except for adding "async" keyword)!
                    // Your custom validation code in JAVASCRIPT here, return false if invalid.
                    return true;
                }
        )

        // Use JavaScript validation or not
        .setValidateRequired(ew.CLIENT_VALIDATE)

        // Dynamic selection lists
        .setLists({
        })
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
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Movimiento_Caja">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
    <div id="r_Numero_Movimiento"<?= $Page->Numero_Movimiento->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Numero_Movimiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Numero_Movimiento->caption() ?><?= $Page->Numero_Movimiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Numero_Movimiento->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Numero_Movimiento">
<span<?= $Page->Numero_Movimiento->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Numero_Movimiento->getDisplayValue($Page->Numero_Movimiento->EditValue))) ?>"></span>
<input type="hidden" data-table="Movimiento_Caja" data-field="x_Numero_Movimiento" data-hidden="1" name="x_Numero_Movimiento" id="x_Numero_Movimiento" value="<?= HtmlEncode($Page->Numero_Movimiento->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
    <div id="r_Numero_Cobro_Pago"<?= $Page->Numero_Cobro_Pago->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Numero_Cobro_Pago" for="x_Numero_Cobro_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Numero_Cobro_Pago->caption() ?><?= $Page->Numero_Cobro_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Numero_Cobro_Pago->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Numero_Cobro_Pago">
<input type="<?= $Page->Numero_Cobro_Pago->getInputTextType() ?>" name="x_Numero_Cobro_Pago" id="x_Numero_Cobro_Pago" data-table="Movimiento_Caja" data-field="x_Numero_Cobro_Pago" value="<?= $Page->Numero_Cobro_Pago->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Numero_Cobro_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Numero_Cobro_Pago->formatPattern()) ?>"<?= $Page->Numero_Cobro_Pago->editAttributes() ?> aria-describedby="x_Numero_Cobro_Pago_help">
<?= $Page->Numero_Cobro_Pago->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Numero_Cobro_Pago->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
    <div id="r_Tipo_Cuenta"<?= $Page->Tipo_Cuenta->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Tipo_Cuenta" for="x_Tipo_Cuenta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo_Cuenta->caption() ?><?= $Page->Tipo_Cuenta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo_Cuenta->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tipo_Cuenta">
<input type="<?= $Page->Tipo_Cuenta->getInputTextType() ?>" name="x_Tipo_Cuenta" id="x_Tipo_Cuenta" data-table="Movimiento_Caja" data-field="x_Tipo_Cuenta" value="<?= $Page->Tipo_Cuenta->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tipo_Cuenta->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tipo_Cuenta->formatPattern()) ?>"<?= $Page->Tipo_Cuenta->editAttributes() ?> aria-describedby="x_Tipo_Cuenta_help">
<?= $Page->Tipo_Cuenta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tipo_Cuenta->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Movimiento_Caja" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fMovimiento_Cajaedit", "datetimepicker"], function () {
    let format = "<?= DateFormat(0) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fMovimiento_Cajaedit", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <div id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Hora" for="x_Hora" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Hora->caption() ?><?= $Page->Hora->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Hora">
<input type="<?= $Page->Hora->getInputTextType() ?>" name="x_Hora" id="x_Hora" data-table="Movimiento_Caja" data-field="x_Hora" value="<?= $Page->Hora->EditValue ?>" placeholder="<?= HtmlEncode($Page->Hora->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Hora->formatPattern()) ?>"<?= $Page->Hora->editAttributes() ?> aria-describedby="x_Hora_help">
<?= $Page->Hora->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Hora->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Moneda">
<input type="<?= $Page->Moneda->getInputTextType() ?>" name="x_Moneda" id="x_Moneda" data-table="Movimiento_Caja" data-field="x_Moneda" value="<?= $Page->Moneda->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Moneda->formatPattern()) ?>"<?= $Page->Moneda->editAttributes() ?> aria-describedby="x_Moneda_help">
<?= $Page->Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Signo->Visible) { // Signo ?>
    <div id="r_Signo"<?= $Page->Signo->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Signo" for="x_Signo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Signo->caption() ?><?= $Page->Signo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Signo->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Signo">
<input type="<?= $Page->Signo->getInputTextType() ?>" name="x_Signo" id="x_Signo" data-table="Movimiento_Caja" data-field="x_Signo" value="<?= $Page->Signo->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Signo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Signo->formatPattern()) ?>"<?= $Page->Signo->editAttributes() ?> aria-describedby="x_Signo_help">
<?= $Page->Signo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Signo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <div id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Metodo_Pago" for="x_Metodo_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Metodo_Pago->caption() ?><?= $Page->Metodo_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Metodo_Pago">
<input type="<?= $Page->Metodo_Pago->getInputTextType() ?>" name="x_Metodo_Pago" id="x_Metodo_Pago" data-table="Movimiento_Caja" data-field="x_Metodo_Pago" value="<?= $Page->Metodo_Pago->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Metodo_Pago->formatPattern()) ?>"<?= $Page->Metodo_Pago->editAttributes() ?> aria-describedby="x_Metodo_Pago_help">
<?= $Page->Metodo_Pago->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Metodo_Pago->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
    <div id="r_Monto"<?= $Page->Monto->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Monto" for="x_Monto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto->caption() ?><?= $Page->Monto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto">
<input type="<?= $Page->Monto->getInputTextType() ?>" name="x_Monto" id="x_Monto" data-table="Movimiento_Caja" data-field="x_Monto" value="<?= $Page->Monto->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto->formatPattern()) ?>"<?= $Page->Monto->editAttributes() ?> aria-describedby="x_Monto_help">
<?= $Page->Monto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <div id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Monto_Bs" for="x_Monto_Bs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Bs->caption() ?><?= $Page->Monto_Bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto_Bs">
<input type="<?= $Page->Monto_Bs->getInputTextType() ?>" name="x_Monto_Bs" id="x_Monto_Bs" data-table="Movimiento_Caja" data-field="x_Monto_Bs" value="<?= $Page->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Bs->formatPattern()) ?>"<?= $Page->Monto_Bs->editAttributes() ?> aria-describedby="x_Monto_Bs_help">
<?= $Page->Monto_Bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Bs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <div id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Referencia" for="x_Referencia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Referencia->caption() ?><?= $Page->Referencia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Referencia">
<input type="<?= $Page->Referencia->getInputTextType() ?>" name="x_Referencia" id="x_Referencia" data-table="Movimiento_Caja" data-field="x_Referencia" value="<?= $Page->Referencia->EditValue ?>" size="30" maxlength="30" placeholder="<?= HtmlEncode($Page->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Referencia->formatPattern()) ?>"<?= $Page->Referencia->editAttributes() ?> aria-describedby="x_Referencia_help">
<?= $Page->Referencia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Referencia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <div id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Banco" for="x_Banco" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Banco->caption() ?><?= $Page->Banco->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Banco">
<input type="<?= $Page->Banco->getInputTextType() ?>" name="x_Banco" id="x_Banco" data-table="Movimiento_Caja" data-field="x_Banco" value="<?= $Page->Banco->EditValue ?>" size="30" maxlength="6" placeholder="<?= HtmlEncode($Page->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Banco->formatPattern()) ?>"<?= $Page->Banco->editAttributes() ?> aria-describedby="x_Banco_help">
<?= $Page->Banco->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Banco->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <div id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Nota">
<input type="<?= $Page->Nota->getInputTextType() ?>" name="x_Nota" id="x_Nota" data-table="Movimiento_Caja" data-field="x_Nota" value="<?= $Page->Nota->EditValue ?>" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nota->formatPattern()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help">
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
    <div id="r_Fecha_Registro"<?= $Page->Fecha_Registro->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Fecha_Registro" for="x_Fecha_Registro" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha_Registro->caption() ?><?= $Page->Fecha_Registro->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Fecha_Registro">
<input type="<?= $Page->Fecha_Registro->getInputTextType() ?>" name="x_Fecha_Registro" id="x_Fecha_Registro" data-table="Movimiento_Caja" data-field="x_Fecha_Registro" value="<?= $Page->Fecha_Registro->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Registro->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Registro->formatPattern()) ?>"<?= $Page->Fecha_Registro->editAttributes() ?> aria-describedby="x_Fecha_Registro_help">
<?= $Page->Fecha_Registro->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Registro->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Registro->ReadOnly && !$Page->Fecha_Registro->Disabled && !isset($Page->Fecha_Registro->EditAttrs["readonly"]) && !isset($Page->Fecha_Registro->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fMovimiento_Cajaedit", "datetimepicker"], function () {
    let format = "<?= DateFormat(0) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fMovimiento_Cajaedit", "x_Fecha_Registro", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Usuario->Visible) { // Usuario ?>
    <div id="r_Usuario"<?= $Page->Usuario->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Usuario" for="x_Usuario" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Usuario->caption() ?><?= $Page->Usuario->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Usuario->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Usuario">
<input type="<?= $Page->Usuario->getInputTextType() ?>" name="x_Usuario" id="x_Usuario" data-table="Movimiento_Caja" data-field="x_Usuario" value="<?= $Page->Usuario->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Usuario->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Usuario->formatPattern()) ?>"<?= $Page->Usuario->editAttributes() ?> aria-describedby="x_Usuario_help">
<?= $Page->Usuario->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Usuario->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Anulado" for="x_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Anulado">
<input type="<?= $Page->Anulado->getInputTextType() ?>" name="x_Anulado" id="x_Anulado" data-table="Movimiento_Caja" data-field="x_Anulado" value="<?= $Page->Anulado->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Anulado->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Anulado->formatPattern()) ?>"<?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
<?= $Page->Anulado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
    <div id="r_ID_Pago_Contrato"<?= $Page->ID_Pago_Contrato->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_ID_Pago_Contrato" for="x_ID_Pago_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->ID_Pago_Contrato->caption() ?><?= $Page->ID_Pago_Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->ID_Pago_Contrato->cellAttributes() ?>>
<span id="el_Movimiento_Caja_ID_Pago_Contrato">
<input type="<?= $Page->ID_Pago_Contrato->getInputTextType() ?>" name="x_ID_Pago_Contrato" id="x_ID_Pago_Contrato" data-table="Movimiento_Caja" data-field="x_ID_Pago_Contrato" value="<?= $Page->ID_Pago_Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->ID_Pago_Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->ID_Pago_Contrato->formatPattern()) ?>"<?= $Page->ID_Pago_Contrato->editAttributes() ?> aria-describedby="x_ID_Pago_Contrato_help">
<?= $Page->ID_Pago_Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->ID_Pago_Contrato->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
    <div id="r_Tipo_Movimiento"<?= $Page->Tipo_Movimiento->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Tipo_Movimiento" for="x_Tipo_Movimiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo_Movimiento->caption() ?><?= $Page->Tipo_Movimiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo_Movimiento->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tipo_Movimiento">
<input type="<?= $Page->Tipo_Movimiento->getInputTextType() ?>" name="x_Tipo_Movimiento" id="x_Tipo_Movimiento" data-table="Movimiento_Caja" data-field="x_Tipo_Movimiento" value="<?= $Page->Tipo_Movimiento->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tipo_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tipo_Movimiento->formatPattern()) ?>"<?= $Page->Tipo_Movimiento->editAttributes() ?> aria-describedby="x_Tipo_Movimiento_help">
<?= $Page->Tipo_Movimiento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tipo_Movimiento->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <div id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Tasa_Moneda" for="x_Tasa_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Moneda->caption() ?><?= $Page->Tasa_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tasa_Moneda">
<input type="<?= $Page->Tasa_Moneda->getInputTextType() ?>" name="x_Tasa_Moneda" id="x_Tasa_Moneda" data-table="Movimiento_Caja" data-field="x_Tasa_Moneda" value="<?= $Page->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_Moneda->formatPattern()) ?>"<?= $Page->Tasa_Moneda->editAttributes() ?> aria-describedby="x_Tasa_Moneda_help">
<?= $Page->Tasa_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <div id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Monto_USD" for="x_Monto_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_USD->caption() ?><?= $Page->Monto_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Monto_USD">
<input type="<?= $Page->Monto_USD->getInputTextType() ?>" name="x_Monto_USD" id="x_Monto_USD" data-table="Movimiento_Caja" data-field="x_Monto_USD" value="<?= $Page->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_USD->formatPattern()) ?>"<?= $Page->Monto_USD->editAttributes() ?> aria-describedby="x_Monto_USD_help">
<?= $Page->Monto_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Movimiento_Caja_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Movimiento_Caja_Tasa_USD">
<input type="<?= $Page->Tasa_USD->getInputTextType() ?>" name="x_Tasa_USD" id="x_Tasa_USD" data-table="Movimiento_Caja" data-field="x_Tasa_USD" value="<?= $Page->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_USD->formatPattern()) ?>"<?= $Page->Tasa_USD->editAttributes() ?> aria-describedby="x_Tasa_USD_help">
<?= $Page->Tasa_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fMovimiento_Cajaedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fMovimiento_Cajaedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("Movimiento_Caja");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
