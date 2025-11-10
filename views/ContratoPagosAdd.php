<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoPagosAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Pagos: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fContrato_Pagosadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Pagosadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Contrato", [fields.Contrato.visible && fields.Contrato.required ? ew.Validators.required(fields.Contrato.caption) : null, ew.Validators.integer], fields.Contrato.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null, ew.Validators.integer], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null, ew.Validators.float], fields.Tasa_USD.isInvalid],
            ["Monto_USD", [fields.Monto_USD.visible && fields.Monto_USD.required ? ew.Validators.required(fields.Monto_USD.caption) : null, ew.Validators.float], fields.Monto_USD.isInvalid],
            ["Banco", [fields.Banco.visible && fields.Banco.required ? ew.Validators.required(fields.Banco.caption) : null, ew.Validators.integer], fields.Banco.isInvalid]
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
            "Metodo_Pago": <?= $Page->Metodo_Pago->toClientList($Page) ?>,
            "Moneda": <?= $Page->Moneda->toClientList($Page) ?>,
            "Banco": <?= $Page->Banco->toClientList($Page) ?>,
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
<form name="fContrato_Pagosadd" id="fContrato_Pagosadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Contrato_Pagos">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<?php if ($Page->getCurrentMasterTable() == "Contrato_Cliente") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Contrato_Cliente">
<input type="hidden" name="fk_Contrato" value="<?= HtmlEncode($Page->Contrato->getSessionValue()) ?>">
<?php } ?>
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Contrato->Visible) { // Contrato ?>
    <div id="r_Contrato"<?= $Page->Contrato->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Contrato" for="x_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Contrato->caption() ?><?= $Page->Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Contrato->cellAttributes() ?>>
<?php if ($Page->Contrato->getSessionValue() != "") { ?>
<span id="el_Contrato_Pagos_Contrato">
<span<?= $Page->Contrato->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Contrato->getDisplayValue($Page->Contrato->ViewValue))) ?>"></span>
<input type="hidden" id="x_Contrato" name="x_Contrato" value="<?= HtmlEncode($Page->Contrato->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el_Contrato_Pagos_Contrato">
<input type="<?= $Page->Contrato->getInputTextType() ?>" name="x_Contrato" id="x_Contrato" data-table="Contrato_Pagos" data-field="x_Contrato" value="<?= $Page->Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Contrato->formatPattern()) ?>"<?= $Page->Contrato->editAttributes() ?> aria-describedby="x_Contrato_help">
<?= $Page->Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Contrato->getErrorMessage() ?></div>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <div id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Metodo_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Metodo_Pago->caption() ?><?= $Page->Metodo_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Metodo_Pago">
<?php
if (IsRTL()) {
    $Page->Metodo_Pago->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_Metodo_Pago" class="ew-auto-suggest">
    <input type="<?= $Page->Metodo_Pago->getInputTextType() ?>" class="form-control" name="sv_x_Metodo_Pago" id="sv_x_Metodo_Pago" value="<?= RemoveHtml($Page->Metodo_Pago->EditValue) ?>" autocomplete="off" size="30" placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Metodo_Pago->formatPattern()) ?>"<?= $Page->Metodo_Pago->editAttributes() ?> aria-describedby="x_Metodo_Pago_help">
</span>
<selection-list hidden class="form-control" data-table="Contrato_Pagos" data-field="x_Metodo_Pago" data-input="sv_x_Metodo_Pago" data-value-separator="<?= $Page->Metodo_Pago->displayValueSeparatorAttribute() ?>" name="x_Metodo_Pago" id="x_Metodo_Pago" value="<?= HtmlEncode($Page->Metodo_Pago->CurrentValue) ?>"></selection-list>
<?= $Page->Metodo_Pago->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Metodo_Pago->getErrorMessage() ?></div>
<script>
loadjs.ready("fContrato_Pagosadd", function() {
    fContrato_Pagosadd.createAutoSuggest(Object.assign({"id":"x_Metodo_Pago","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->Metodo_Pago->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Contrato_Pagos.fields.Metodo_Pago.autoSuggestOptions));
});
</script>
<?= $Page->Metodo_Pago->Lookup->getParamTag($Page, "p_x_Metodo_Pago") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <div id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Referencia" for="x_Referencia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Referencia->caption() ?><?= $Page->Referencia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Referencia">
<input type="<?= $Page->Referencia->getInputTextType() ?>" name="x_Referencia" id="x_Referencia" data-table="Contrato_Pagos" data-field="x_Referencia" value="<?= $Page->Referencia->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Referencia->formatPattern()) ?>"<?= $Page->Referencia->editAttributes() ?> aria-describedby="x_Referencia_help">
<?= $Page->Referencia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Referencia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <div id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_Moneda" for="x_Monto_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Moneda->caption() ?><?= $Page->Monto_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_Moneda">
<input type="<?= $Page->Monto_Moneda->getInputTextType() ?>" name="x_Monto_Moneda" id="x_Monto_Moneda" data-table="Contrato_Pagos" data-field="x_Monto_Moneda" value="<?= $Page->Monto_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Moneda->formatPattern()) ?>"<?= $Page->Monto_Moneda->editAttributes() ?> aria-describedby="x_Monto_Moneda_help">
<?= $Page->Monto_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Moneda">
<?php
if (IsRTL()) {
    $Page->Moneda->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_Moneda" class="ew-auto-suggest">
    <input type="<?= $Page->Moneda->getInputTextType() ?>" class="form-control" name="sv_x_Moneda" id="sv_x_Moneda" value="<?= RemoveHtml($Page->Moneda->EditValue) ?>" autocomplete="off" size="30" maxlength="3" placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Moneda->formatPattern()) ?>"<?= $Page->Moneda->editAttributes() ?> aria-describedby="x_Moneda_help">
</span>
<selection-list hidden class="form-control" data-table="Contrato_Pagos" data-field="x_Moneda" data-input="sv_x_Moneda" data-value-separator="<?= $Page->Moneda->displayValueSeparatorAttribute() ?>" name="x_Moneda" id="x_Moneda" value="<?= HtmlEncode($Page->Moneda->CurrentValue) ?>"></selection-list>
<?= $Page->Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
<script>
loadjs.ready("fContrato_Pagosadd", function() {
    fContrato_Pagosadd.createAutoSuggest(Object.assign({"id":"x_Moneda","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->Moneda->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Contrato_Pagos.fields.Moneda.autoSuggestOptions));
});
</script>
<?= $Page->Moneda->Lookup->getParamTag($Page, "p_x_Moneda") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <div id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Tasa_Moneda" for="x_Tasa_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Moneda->caption() ?><?= $Page->Tasa_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Tasa_Moneda">
<input type="<?= $Page->Tasa_Moneda->getInputTextType() ?>" name="x_Tasa_Moneda" id="x_Tasa_Moneda" data-table="Contrato_Pagos" data-field="x_Tasa_Moneda" value="<?= $Page->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_Moneda->formatPattern()) ?>"<?= $Page->Tasa_Moneda->editAttributes() ?> aria-describedby="x_Tasa_Moneda_help">
<?= $Page->Tasa_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <div id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_Bs" for="x_Monto_Bs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Bs->caption() ?><?= $Page->Monto_Bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_Bs">
<input type="<?= $Page->Monto_Bs->getInputTextType() ?>" name="x_Monto_Bs" id="x_Monto_Bs" data-table="Contrato_Pagos" data-field="x_Monto_Bs" value="<?= $Page->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Bs->formatPattern()) ?>"<?= $Page->Monto_Bs->editAttributes() ?> aria-describedby="x_Monto_Bs_help">
<?= $Page->Monto_Bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Bs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Tasa_USD">
<input type="<?= $Page->Tasa_USD->getInputTextType() ?>" name="x_Tasa_USD" id="x_Tasa_USD" data-table="Contrato_Pagos" data-field="x_Tasa_USD" value="<?= $Page->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_USD->formatPattern()) ?>"<?= $Page->Tasa_USD->editAttributes() ?> aria-describedby="x_Tasa_USD_help">
<?= $Page->Tasa_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <div id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_USD" for="x_Monto_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_USD->caption() ?><?= $Page->Monto_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_USD">
<input type="<?= $Page->Monto_USD->getInputTextType() ?>" name="x_Monto_USD" id="x_Monto_USD" data-table="Contrato_Pagos" data-field="x_Monto_USD" value="<?= $Page->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_USD->formatPattern()) ?>"<?= $Page->Monto_USD->editAttributes() ?> aria-describedby="x_Monto_USD_help">
<?= $Page->Monto_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <div id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Banco" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Banco->caption() ?><?= $Page->Banco->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Banco">
<?php
if (IsRTL()) {
    $Page->Banco->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_Banco" class="ew-auto-suggest">
    <input type="<?= $Page->Banco->getInputTextType() ?>" class="form-control" name="sv_x_Banco" id="sv_x_Banco" value="<?= RemoveHtml($Page->Banco->EditValue) ?>" autocomplete="off" size="30" maxlength="6" placeholder="<?= HtmlEncode($Page->Banco->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Page->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Banco->formatPattern()) ?>"<?= $Page->Banco->editAttributes() ?> aria-describedby="x_Banco_help">
</span>
<selection-list hidden class="form-control" data-table="Contrato_Pagos" data-field="x_Banco" data-input="sv_x_Banco" data-value-separator="<?= $Page->Banco->displayValueSeparatorAttribute() ?>" name="x_Banco" id="x_Banco" value="<?= HtmlEncode($Page->Banco->CurrentValue) ?>"></selection-list>
<?= $Page->Banco->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Banco->getErrorMessage() ?></div>
<script>
loadjs.ready("fContrato_Pagosadd", function() {
    fContrato_Pagosadd.createAutoSuggest(Object.assign({"id":"x_Banco","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->Banco->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Contrato_Pagos.fields.Banco.autoSuggestOptions));
});
</script>
<?= $Page->Banco->Lookup->getParamTag($Page, "p_x_Banco") ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fContrato_Pagosadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fContrato_Pagosadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Contrato_Pagos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
