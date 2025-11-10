<?php

namespace PHPMaker2024\Gym;

// Page object
$CuentasPorCobrarAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cuentas_Por_Cobrar: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fCuentas_Por_Cobraradd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fCuentas_Por_Cobraradd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Hora", [fields.Hora.visible && fields.Hora.required ? ew.Validators.required(fields.Hora.caption) : null, ew.Validators.time(fields.Hora.clientFormatPattern)], fields.Hora.isInvalid],
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Monto", [fields.Monto.visible && fields.Monto.required ? ew.Validators.required(fields.Monto.caption) : null, ew.Validators.float], fields.Monto.isInvalid],
            ["Abonado", [fields.Abonado.visible && fields.Abonado.required ? ew.Validators.required(fields.Abonado.caption) : null, ew.Validators.float], fields.Abonado.isInvalid],
            ["Cancelado", [fields.Cancelado.visible && fields.Cancelado.required ? ew.Validators.required(fields.Cancelado.caption) : null, ew.Validators.integer], fields.Cancelado.isInvalid],
            ["Fecha_Cancelado", [fields.Fecha_Cancelado.visible && fields.Fecha_Cancelado.required ? ew.Validators.required(fields.Fecha_Cancelado.caption) : null, ew.Validators.datetime(fields.Fecha_Cancelado.clientFormatPattern)], fields.Fecha_Cancelado.isInvalid],
            ["Nota", [fields.Nota.visible && fields.Nota.required ? ew.Validators.required(fields.Nota.caption) : null], fields.Nota.isInvalid],
            ["Anulado", [fields.Anulado.visible && fields.Anulado.required ? ew.Validators.required(fields.Anulado.caption) : null, ew.Validators.integer], fields.Anulado.isInvalid],
            ["Numero_Contrato", [fields.Numero_Contrato.visible && fields.Numero_Contrato.required ? ew.Validators.required(fields.Numero_Contrato.caption) : null, ew.Validators.integer], fields.Numero_Contrato.isInvalid],
            ["Monto_Divisa", [fields.Monto_Divisa.visible && fields.Monto_Divisa.required ? ew.Validators.required(fields.Monto_Divisa.caption) : null, ew.Validators.float], fields.Monto_Divisa.isInvalid],
            ["Abonado_Divisa", [fields.Abonado_Divisa.visible && fields.Abonado_Divisa.required ? ew.Validators.required(fields.Abonado_Divisa.caption) : null, ew.Validators.float], fields.Abonado_Divisa.isInvalid]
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
            "Cliente": <?= $Page->Cliente->toClientList($Page) ?>,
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fCuentas_Por_Cobraradd" id="fCuentas_Por_Cobraradd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Cuentas_Por_Cobrar">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Cuentas_Por_Cobrar" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fCuentas_Por_Cobraradd", "datetimepicker"], function () {
    let format = "<?= DateFormat(7) ?>",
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
    ew.createDateTimePicker("fCuentas_Por_Cobraradd", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <div id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Hora" for="x_Hora" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Hora->caption() ?><?= $Page->Hora->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Hora">
<input type="<?= $Page->Hora->getInputTextType() ?>" name="x_Hora" id="x_Hora" data-table="Cuentas_Por_Cobrar" data-field="x_Hora" value="<?= $Page->Hora->EditValue ?>" placeholder="<?= HtmlEncode($Page->Hora->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Hora->formatPattern()) ?>"<?= $Page->Hora->editAttributes() ?> aria-describedby="x_Hora_help">
<?= $Page->Hora->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Hora->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Cliente" for="x_Cliente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Cliente">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-select ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        <?php if (!$Page->Cliente->IsNativeSelect) { ?>
        data-select2-id="fCuentas_Por_Cobraradd_x_Cliente"
        <?php } ?>
        data-table="Cuentas_Por_Cobrar"
        data-field="x_Cliente"
        data-value-separator="<?= $Page->Cliente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Cliente->getPlaceHolder()) ?>"
        <?= $Page->Cliente->editAttributes() ?>>
        <?= $Page->Cliente->selectOptionListHtml("x_Cliente") ?>
    </select>
    <?= $Page->Cliente->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Cliente->getErrorMessage() ?></div>
<?= $Page->Cliente->Lookup->getParamTag($Page, "p_x_Cliente") ?>
<?php if (!$Page->Cliente->IsNativeSelect) { ?>
<script>
loadjs.ready("fCuentas_Por_Cobraradd", function() {
    var options = { name: "x_Cliente", selectId: "fCuentas_Por_Cobraradd_x_Cliente" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fCuentas_Por_Cobraradd.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fCuentas_Por_Cobraradd" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fCuentas_Por_Cobraradd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Cuentas_Por_Cobrar.fields.Cliente.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
    <div id="r_Monto"<?= $Page->Monto->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Monto" for="x_Monto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto->caption() ?><?= $Page->Monto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Monto">
<input type="<?= $Page->Monto->getInputTextType() ?>" name="x_Monto" id="x_Monto" data-table="Cuentas_Por_Cobrar" data-field="x_Monto" value="<?= $Page->Monto->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto->formatPattern()) ?>"<?= $Page->Monto->editAttributes() ?> aria-describedby="x_Monto_help">
<?= $Page->Monto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Abonado->Visible) { // Abonado ?>
    <div id="r_Abonado"<?= $Page->Abonado->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Abonado" for="x_Abonado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Abonado->caption() ?><?= $Page->Abonado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Abonado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Abonado">
<input type="<?= $Page->Abonado->getInputTextType() ?>" name="x_Abonado" id="x_Abonado" data-table="Cuentas_Por_Cobrar" data-field="x_Abonado" value="<?= $Page->Abonado->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Abonado->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Abonado->formatPattern()) ?>"<?= $Page->Abonado->editAttributes() ?> aria-describedby="x_Abonado_help">
<?= $Page->Abonado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Abonado->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Cancelado->Visible) { // Cancelado ?>
    <div id="r_Cancelado"<?= $Page->Cancelado->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Cancelado" for="x_Cancelado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cancelado->caption() ?><?= $Page->Cancelado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cancelado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Cancelado">
<input type="<?= $Page->Cancelado->getInputTextType() ?>" name="x_Cancelado" id="x_Cancelado" data-table="Cuentas_Por_Cobrar" data-field="x_Cancelado" value="<?= $Page->Cancelado->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Cancelado->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cancelado->formatPattern()) ?>"<?= $Page->Cancelado->editAttributes() ?> aria-describedby="x_Cancelado_help">
<?= $Page->Cancelado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cancelado->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
    <div id="r_Fecha_Cancelado"<?= $Page->Fecha_Cancelado->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Fecha_Cancelado" for="x_Fecha_Cancelado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha_Cancelado->caption() ?><?= $Page->Fecha_Cancelado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha_Cancelado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Fecha_Cancelado">
<input type="<?= $Page->Fecha_Cancelado->getInputTextType() ?>" name="x_Fecha_Cancelado" id="x_Fecha_Cancelado" data-table="Cuentas_Por_Cobrar" data-field="x_Fecha_Cancelado" value="<?= $Page->Fecha_Cancelado->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Cancelado->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Cancelado->formatPattern()) ?>"<?= $Page->Fecha_Cancelado->editAttributes() ?> aria-describedby="x_Fecha_Cancelado_help">
<?= $Page->Fecha_Cancelado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Cancelado->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Cancelado->ReadOnly && !$Page->Fecha_Cancelado->Disabled && !isset($Page->Fecha_Cancelado->EditAttrs["readonly"]) && !isset($Page->Fecha_Cancelado->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fCuentas_Por_Cobraradd", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fCuentas_Por_Cobraradd", "x_Fecha_Cancelado", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <div id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Nota">
<input type="<?= $Page->Nota->getInputTextType() ?>" name="x_Nota" id="x_Nota" data-table="Cuentas_Por_Cobrar" data-field="x_Nota" value="<?= $Page->Nota->EditValue ?>" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nota->formatPattern()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help">
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Anulado" for="x_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Anulado">
<input type="<?= $Page->Anulado->getInputTextType() ?>" name="x_Anulado" id="x_Anulado" data-table="Cuentas_Por_Cobrar" data-field="x_Anulado" value="<?= $Page->Anulado->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Anulado->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Anulado->formatPattern()) ?>"<?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
<?= $Page->Anulado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Numero_Contrato->Visible) { // Numero_Contrato ?>
    <div id="r_Numero_Contrato"<?= $Page->Numero_Contrato->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Numero_Contrato" for="x_Numero_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Numero_Contrato->caption() ?><?= $Page->Numero_Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Numero_Contrato->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Numero_Contrato">
<input type="<?= $Page->Numero_Contrato->getInputTextType() ?>" name="x_Numero_Contrato" id="x_Numero_Contrato" data-table="Cuentas_Por_Cobrar" data-field="x_Numero_Contrato" value="<?= $Page->Numero_Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Numero_Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Numero_Contrato->formatPattern()) ?>"<?= $Page->Numero_Contrato->editAttributes() ?> aria-describedby="x_Numero_Contrato_help">
<?= $Page->Numero_Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Numero_Contrato->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
    <div id="r_Monto_Divisa"<?= $Page->Monto_Divisa->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Monto_Divisa" for="x_Monto_Divisa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Divisa->caption() ?><?= $Page->Monto_Divisa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Divisa->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Monto_Divisa">
<input type="<?= $Page->Monto_Divisa->getInputTextType() ?>" name="x_Monto_Divisa" id="x_Monto_Divisa" data-table="Cuentas_Por_Cobrar" data-field="x_Monto_Divisa" value="<?= $Page->Monto_Divisa->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Divisa->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Divisa->formatPattern()) ?>"<?= $Page->Monto_Divisa->editAttributes() ?> aria-describedby="x_Monto_Divisa_help">
<?= $Page->Monto_Divisa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Divisa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
    <div id="r_Abonado_Divisa"<?= $Page->Abonado_Divisa->rowAttributes() ?>>
        <label id="elh_Cuentas_Por_Cobrar_Abonado_Divisa" for="x_Abonado_Divisa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Abonado_Divisa->caption() ?><?= $Page->Abonado_Divisa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Abonado_Divisa->cellAttributes() ?>>
<span id="el_Cuentas_Por_Cobrar_Abonado_Divisa">
<input type="<?= $Page->Abonado_Divisa->getInputTextType() ?>" name="x_Abonado_Divisa" id="x_Abonado_Divisa" data-table="Cuentas_Por_Cobrar" data-field="x_Abonado_Divisa" value="<?= $Page->Abonado_Divisa->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Abonado_Divisa->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Abonado_Divisa->formatPattern()) ?>"<?= $Page->Abonado_Divisa->editAttributes() ?> aria-describedby="x_Abonado_Divisa_help">
<?= $Page->Abonado_Divisa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Abonado_Divisa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fCuentas_Por_Cobraradd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fCuentas_Por_Cobraradd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("Cuentas_Por_Cobrar");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
