<?php

namespace PHPMaker2024\Gym;

// Page object
$AbonosEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fAbonosedit" id="fAbonosedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Abonos: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fAbonosedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fAbonosedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Reverso", [fields.Reverso.visible && fields.Reverso.required ? ew.Validators.required(fields.Reverso.caption) : null], fields.Reverso.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_bs", [fields.Monto_bs.visible && fields.Monto_bs.required ? ew.Validators.required(fields.Monto_bs.caption) : null, ew.Validators.float], fields.Monto_bs.isInvalid],
            ["Tasa_usd", [fields.Tasa_usd.visible && fields.Tasa_usd.required ? ew.Validators.required(fields.Tasa_usd.caption) : null, ew.Validators.float], fields.Tasa_usd.isInvalid],
            ["Monto_usd", [fields.Monto_usd.visible && fields.Monto_usd.required ? ew.Validators.required(fields.Monto_usd.caption) : null, ew.Validators.float], fields.Monto_usd.isInvalid],
            ["Saldo", [fields.Saldo.visible && fields.Saldo.required ? ew.Validators.required(fields.Saldo.caption) : null, ew.Validators.float], fields.Saldo.isInvalid]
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
            "Metodo_Pago": <?= $Page->Metodo_Pago->toClientList($Page) ?>,
            "Reverso": <?= $Page->Reverso->toClientList($Page) ?>,
            "Moneda": <?= $Page->Moneda->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Abonos">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Abonos_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Abonos_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Abonos" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label id="elh_Abonos_Cliente" for="x_Cliente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Abonos_Cliente">
<div class="input-group flex-nowrap">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-control ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        data-select2-id="fAbonosedit_x_Cliente"
        data-table="Abonos"
        data-field="x_Cliente"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Cliente->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Cliente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Cliente->getPlaceHolder()) ?>"
        <?= $Page->Cliente->editAttributes() ?>>
        <?= $Page->Cliente->selectOptionListHtml("x_Cliente") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Cliente") && !$Page->Cliente->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x_Cliente" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Cliente->caption() ?>" data-title="<?= $Page->Cliente->caption() ?>" data-ew-action="add-option" data-el="x_Cliente" data-url="<?= GetUrl("ClienteAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<?= $Page->Cliente->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cliente->getErrorMessage() ?></div>
<?= $Page->Cliente->Lookup->getParamTag($Page, "p_x_Cliente") ?>
<script>
loadjs.ready("fAbonosedit", function() {
    var options = { name: "x_Cliente", selectId: "fAbonosedit_x_Cliente" };
    if (fAbonosedit.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fAbonosedit" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fAbonosedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Abonos.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Abonos_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Abonos_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Abonos" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fAbonosedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fAbonosedit", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <div id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <label id="elh_Abonos_Metodo_Pago" for="x_Metodo_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Metodo_Pago->caption() ?><?= $Page->Metodo_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Abonos_Metodo_Pago">
    <select
        id="x_Metodo_Pago"
        name="x_Metodo_Pago"
        class="form-select ew-select<?= $Page->Metodo_Pago->isInvalidClass() ?>"
        <?php if (!$Page->Metodo_Pago->IsNativeSelect) { ?>
        data-select2-id="fAbonosedit_x_Metodo_Pago"
        <?php } ?>
        data-table="Abonos"
        data-field="x_Metodo_Pago"
        data-value-separator="<?= $Page->Metodo_Pago->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>"
        <?= $Page->Metodo_Pago->editAttributes() ?>>
        <?= $Page->Metodo_Pago->selectOptionListHtml("x_Metodo_Pago") ?>
    </select>
    <?= $Page->Metodo_Pago->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Metodo_Pago->getErrorMessage() ?></div>
<?= $Page->Metodo_Pago->Lookup->getParamTag($Page, "p_x_Metodo_Pago") ?>
<?php if (!$Page->Metodo_Pago->IsNativeSelect) { ?>
<script>
loadjs.ready("fAbonosedit", function() {
    var options = { name: "x_Metodo_Pago", selectId: "fAbonosedit_x_Metodo_Pago" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosedit.lists.Metodo_Pago?.lookupOptions.length) {
        options.data = { id: "x_Metodo_Pago", form: "fAbonosedit" };
    } else {
        options.ajax = { id: "x_Metodo_Pago", form: "fAbonosedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Abonos.fields.Metodo_Pago.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <div id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <label id="elh_Abonos_Referencia" for="x_Referencia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Referencia->caption() ?><?= $Page->Referencia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Abonos_Referencia">
<input type="<?= $Page->Referencia->getInputTextType() ?>" name="x_Referencia" id="x_Referencia" data-table="Abonos" data-field="x_Referencia" value="<?= $Page->Referencia->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Referencia->formatPattern()) ?>"<?= $Page->Referencia->editAttributes() ?> aria-describedby="x_Referencia_help">
<?= $Page->Referencia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Referencia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Reverso->Visible) { // Reverso ?>
    <div id="r_Reverso"<?= $Page->Reverso->rowAttributes() ?>>
        <label id="elh_Abonos_Reverso" for="x_Reverso" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Reverso->caption() ?><?= $Page->Reverso->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Reverso->cellAttributes() ?>>
<span id="el_Abonos_Reverso">
    <select
        id="x_Reverso"
        name="x_Reverso"
        class="form-select ew-select<?= $Page->Reverso->isInvalidClass() ?>"
        <?php if (!$Page->Reverso->IsNativeSelect) { ?>
        data-select2-id="fAbonosedit_x_Reverso"
        <?php } ?>
        data-table="Abonos"
        data-field="x_Reverso"
        data-value-separator="<?= $Page->Reverso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Reverso->getPlaceHolder()) ?>"
        <?= $Page->Reverso->editAttributes() ?>>
        <?= $Page->Reverso->selectOptionListHtml("x_Reverso") ?>
    </select>
    <?= $Page->Reverso->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Reverso->getErrorMessage() ?></div>
<?php if (!$Page->Reverso->IsNativeSelect) { ?>
<script>
loadjs.ready("fAbonosedit", function() {
    var options = { name: "x_Reverso", selectId: "fAbonosedit_x_Reverso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosedit.lists.Reverso?.lookupOptions.length) {
        options.data = { id: "x_Reverso", form: "fAbonosedit" };
    } else {
        options.ajax = { id: "x_Reverso", form: "fAbonosedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Abonos.fields.Reverso.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <div id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <label id="elh_Abonos_Monto_Moneda" for="x_Monto_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Moneda->caption() ?><?= $Page->Monto_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Abonos_Monto_Moneda">
<input type="<?= $Page->Monto_Moneda->getInputTextType() ?>" name="x_Monto_Moneda" id="x_Monto_Moneda" data-table="Abonos" data-field="x_Monto_Moneda" value="<?= $Page->Monto_Moneda->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Moneda->formatPattern()) ?>"<?= $Page->Monto_Moneda->editAttributes() ?> aria-describedby="x_Monto_Moneda_help">
<?= $Page->Monto_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Abonos_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Abonos_Moneda">
    <select
        id="x_Moneda"
        name="x_Moneda"
        class="form-select ew-select<?= $Page->Moneda->isInvalidClass() ?>"
        <?php if (!$Page->Moneda->IsNativeSelect) { ?>
        data-select2-id="fAbonosedit_x_Moneda"
        <?php } ?>
        data-table="Abonos"
        data-field="x_Moneda"
        data-value-separator="<?= $Page->Moneda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>"
        <?= $Page->Moneda->editAttributes() ?>>
        <?= $Page->Moneda->selectOptionListHtml("x_Moneda") ?>
    </select>
    <?= $Page->Moneda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
<?= $Page->Moneda->Lookup->getParamTag($Page, "p_x_Moneda") ?>
<?php if (!$Page->Moneda->IsNativeSelect) { ?>
<script>
loadjs.ready("fAbonosedit", function() {
    var options = { name: "x_Moneda", selectId: "fAbonosedit_x_Moneda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosedit.lists.Moneda?.lookupOptions.length) {
        options.data = { id: "x_Moneda", form: "fAbonosedit" };
    } else {
        options.ajax = { id: "x_Moneda", form: "fAbonosedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Abonos.fields.Moneda.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <div id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <label id="elh_Abonos_Tasa_Moneda" for="x_Tasa_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Moneda->caption() ?><?= $Page->Tasa_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Abonos_Tasa_Moneda">
<input type="<?= $Page->Tasa_Moneda->getInputTextType() ?>" name="x_Tasa_Moneda" id="x_Tasa_Moneda" data-table="Abonos" data-field="x_Tasa_Moneda" value="<?= $Page->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_Moneda->formatPattern()) ?>"<?= $Page->Tasa_Moneda->editAttributes() ?> aria-describedby="x_Tasa_Moneda_help">
<?= $Page->Tasa_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_bs->Visible) { // Monto_bs ?>
    <div id="r_Monto_bs"<?= $Page->Monto_bs->rowAttributes() ?>>
        <label id="elh_Abonos_Monto_bs" for="x_Monto_bs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_bs->caption() ?><?= $Page->Monto_bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_bs->cellAttributes() ?>>
<span id="el_Abonos_Monto_bs">
<input type="<?= $Page->Monto_bs->getInputTextType() ?>" name="x_Monto_bs" id="x_Monto_bs" data-table="Abonos" data-field="x_Monto_bs" value="<?= $Page->Monto_bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_bs->formatPattern()) ?>"<?= $Page->Monto_bs->editAttributes() ?> aria-describedby="x_Monto_bs_help">
<?= $Page->Monto_bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_bs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_usd->Visible) { // Tasa_usd ?>
    <div id="r_Tasa_usd"<?= $Page->Tasa_usd->rowAttributes() ?>>
        <label id="elh_Abonos_Tasa_usd" for="x_Tasa_usd" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_usd->caption() ?><?= $Page->Tasa_usd->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_usd->cellAttributes() ?>>
<span id="el_Abonos_Tasa_usd">
<input type="<?= $Page->Tasa_usd->getInputTextType() ?>" name="x_Tasa_usd" id="x_Tasa_usd" data-table="Abonos" data-field="x_Tasa_usd" value="<?= $Page->Tasa_usd->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_usd->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_usd->formatPattern()) ?>"<?= $Page->Tasa_usd->editAttributes() ?> aria-describedby="x_Tasa_usd_help">
<?= $Page->Tasa_usd->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_usd->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_usd->Visible) { // Monto_usd ?>
    <div id="r_Monto_usd"<?= $Page->Monto_usd->rowAttributes() ?>>
        <label id="elh_Abonos_Monto_usd" for="x_Monto_usd" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_usd->caption() ?><?= $Page->Monto_usd->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_usd->cellAttributes() ?>>
<span id="el_Abonos_Monto_usd">
<input type="<?= $Page->Monto_usd->getInputTextType() ?>" name="x_Monto_usd" id="x_Monto_usd" data-table="Abonos" data-field="x_Monto_usd" value="<?= $Page->Monto_usd->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_usd->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_usd->formatPattern()) ?>"<?= $Page->Monto_usd->editAttributes() ?> aria-describedby="x_Monto_usd_help">
<?= $Page->Monto_usd->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_usd->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Saldo->Visible) { // Saldo ?>
    <div id="r_Saldo"<?= $Page->Saldo->rowAttributes() ?>>
        <label id="elh_Abonos_Saldo" for="x_Saldo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Saldo->caption() ?><?= $Page->Saldo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Saldo->cellAttributes() ?>>
<span id="el_Abonos_Saldo">
<input type="<?= $Page->Saldo->getInputTextType() ?>" name="x_Saldo" id="x_Saldo" data-table="Abonos" data-field="x_Saldo" value="<?= $Page->Saldo->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Saldo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Saldo->formatPattern()) ?>"<?= $Page->Saldo->editAttributes() ?> aria-describedby="x_Saldo_help">
<?= $Page->Saldo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Saldo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fAbonosedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fAbonosedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Abonos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
