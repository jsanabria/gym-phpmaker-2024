<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasPagosEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fEntradas_Pagosedit" id="fEntradas_Pagosedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Pagos: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fEntradas_Pagosedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Pagosedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Hora", [fields.Hora.visible && fields.Hora.required ? ew.Validators.required(fields.Hora.caption) : null, ew.Validators.time(fields.Hora.clientFormatPattern)], fields.Hora.isInvalid],
            ["Entrada", [fields.Entrada.visible && fields.Entrada.required ? ew.Validators.required(fields.Entrada.caption) : null, ew.Validators.integer], fields.Entrada.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null, ew.Validators.integer], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null, ew.Validators.float], fields.Tasa_USD.isInvalid],
            ["Monto_USD", [fields.Monto_USD.visible && fields.Monto_USD.required ? ew.Validators.required(fields.Monto_USD.caption) : null, ew.Validators.float], fields.Monto_USD.isInvalid],
            ["Banco", [fields.Banco.visible && fields.Banco.required ? ew.Validators.required(fields.Banco.caption) : null], fields.Banco.isInvalid]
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
<input type="hidden" name="t" value="Entradas_Pagos">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Entradas_Pagos" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Entradas_Pagos" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fEntradas_Pagosedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fEntradas_Pagosedit", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <div id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Hora" for="x_Hora" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Hora->caption() ?><?= $Page->Hora->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Hora">
<input type="<?= $Page->Hora->getInputTextType() ?>" name="x_Hora" id="x_Hora" data-table="Entradas_Pagos" data-field="x_Hora" value="<?= $Page->Hora->EditValue ?>" placeholder="<?= HtmlEncode($Page->Hora->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Hora->formatPattern()) ?>"<?= $Page->Hora->editAttributes() ?> aria-describedby="x_Hora_help">
<?= $Page->Hora->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Hora->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
    <div id="r_Entrada"<?= $Page->Entrada->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Entrada" for="x_Entrada" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Entrada->caption() ?><?= $Page->Entrada->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Entrada->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Entrada">
<input type="<?= $Page->Entrada->getInputTextType() ?>" name="x_Entrada" id="x_Entrada" data-table="Entradas_Pagos" data-field="x_Entrada" value="<?= $Page->Entrada->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Entrada->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Entrada->formatPattern()) ?>"<?= $Page->Entrada->editAttributes() ?> aria-describedby="x_Entrada_help">
<?= $Page->Entrada->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Entrada->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <div id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Metodo_Pago" for="x_Metodo_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Metodo_Pago->caption() ?><?= $Page->Metodo_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Metodo_Pago">
<input type="<?= $Page->Metodo_Pago->getInputTextType() ?>" name="x_Metodo_Pago" id="x_Metodo_Pago" data-table="Entradas_Pagos" data-field="x_Metodo_Pago" value="<?= $Page->Metodo_Pago->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Metodo_Pago->formatPattern()) ?>"<?= $Page->Metodo_Pago->editAttributes() ?> aria-describedby="x_Metodo_Pago_help">
<?= $Page->Metodo_Pago->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Metodo_Pago->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <div id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Referencia" for="x_Referencia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Referencia->caption() ?><?= $Page->Referencia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Referencia">
<input type="<?= $Page->Referencia->getInputTextType() ?>" name="x_Referencia" id="x_Referencia" data-table="Entradas_Pagos" data-field="x_Referencia" value="<?= $Page->Referencia->EditValue ?>" size="30" maxlength="30" placeholder="<?= HtmlEncode($Page->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Referencia->formatPattern()) ?>"<?= $Page->Referencia->editAttributes() ?> aria-describedby="x_Referencia_help">
<?= $Page->Referencia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Referencia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <div id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Monto_Moneda" for="x_Monto_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Moneda->caption() ?><?= $Page->Monto_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_Moneda">
<input type="<?= $Page->Monto_Moneda->getInputTextType() ?>" name="x_Monto_Moneda" id="x_Monto_Moneda" data-table="Entradas_Pagos" data-field="x_Monto_Moneda" value="<?= $Page->Monto_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Moneda->formatPattern()) ?>"<?= $Page->Monto_Moneda->editAttributes() ?> aria-describedby="x_Monto_Moneda_help">
<?= $Page->Monto_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Moneda">
<input type="<?= $Page->Moneda->getInputTextType() ?>" name="x_Moneda" id="x_Moneda" data-table="Entradas_Pagos" data-field="x_Moneda" value="<?= $Page->Moneda->EditValue ?>" size="30" maxlength="5" placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Moneda->formatPattern()) ?>"<?= $Page->Moneda->editAttributes() ?> aria-describedby="x_Moneda_help">
<?= $Page->Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <div id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Tasa_Moneda" for="x_Tasa_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Moneda->caption() ?><?= $Page->Tasa_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Tasa_Moneda">
<input type="<?= $Page->Tasa_Moneda->getInputTextType() ?>" name="x_Tasa_Moneda" id="x_Tasa_Moneda" data-table="Entradas_Pagos" data-field="x_Tasa_Moneda" value="<?= $Page->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_Moneda->formatPattern()) ?>"<?= $Page->Tasa_Moneda->editAttributes() ?> aria-describedby="x_Tasa_Moneda_help">
<?= $Page->Tasa_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <div id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Monto_Bs" for="x_Monto_Bs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Bs->caption() ?><?= $Page->Monto_Bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_Bs">
<input type="<?= $Page->Monto_Bs->getInputTextType() ?>" name="x_Monto_Bs" id="x_Monto_Bs" data-table="Entradas_Pagos" data-field="x_Monto_Bs" value="<?= $Page->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Bs->formatPattern()) ?>"<?= $Page->Monto_Bs->editAttributes() ?> aria-describedby="x_Monto_Bs_help">
<?= $Page->Monto_Bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Bs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Tasa_USD">
<input type="<?= $Page->Tasa_USD->getInputTextType() ?>" name="x_Tasa_USD" id="x_Tasa_USD" data-table="Entradas_Pagos" data-field="x_Tasa_USD" value="<?= $Page->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_USD->formatPattern()) ?>"<?= $Page->Tasa_USD->editAttributes() ?> aria-describedby="x_Tasa_USD_help">
<?= $Page->Tasa_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <div id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Monto_USD" for="x_Monto_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_USD->caption() ?><?= $Page->Monto_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Monto_USD">
<input type="<?= $Page->Monto_USD->getInputTextType() ?>" name="x_Monto_USD" id="x_Monto_USD" data-table="Entradas_Pagos" data-field="x_Monto_USD" value="<?= $Page->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_USD->formatPattern()) ?>"<?= $Page->Monto_USD->editAttributes() ?> aria-describedby="x_Monto_USD_help">
<?= $Page->Monto_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <div id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <label id="elh_Entradas_Pagos_Banco" for="x_Banco" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Banco->caption() ?><?= $Page->Banco->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Entradas_Pagos_Banco">
<input type="<?= $Page->Banco->getInputTextType() ?>" name="x_Banco" id="x_Banco" data-table="Entradas_Pagos" data-field="x_Banco" value="<?= $Page->Banco->EditValue ?>" size="30" maxlength="5" placeholder="<?= HtmlEncode($Page->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Banco->formatPattern()) ?>"<?= $Page->Banco->editAttributes() ?> aria-describedby="x_Banco_help">
<?= $Page->Banco->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Banco->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fEntradas_Pagosedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fEntradas_Pagosedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Entradas_Pagos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
