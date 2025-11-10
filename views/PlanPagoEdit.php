<?php

namespace PHPMaker2024\Gym;

// Page object
$PlanPagoEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fPlan_Pagoedit" id="fPlan_Pagoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Plan_Pago: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fPlan_Pagoedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fPlan_Pagoedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Periocidad", [fields.Periocidad.visible && fields.Periocidad.required ? ew.Validators.required(fields.Periocidad.caption) : null, ew.Validators.integer], fields.Periocidad.isInvalid],
            ["Precio_Divisa", [fields.Precio_Divisa.visible && fields.Precio_Divisa.required ? ew.Validators.required(fields.Precio_Divisa.caption) : null, ew.Validators.float], fields.Precio_Divisa.isInvalid],
            ["Dia_Pago", [fields.Dia_Pago.visible && fields.Dia_Pago.required ? ew.Validators.required(fields.Dia_Pago.caption) : null], fields.Dia_Pago.isInvalid],
            ["Suma_Periocidad", [fields.Suma_Periocidad.visible && fields.Suma_Periocidad.required ? ew.Validators.required(fields.Suma_Periocidad.caption) : null], fields.Suma_Periocidad.isInvalid],
            ["Anulado", [fields.Anulado.visible && fields.Anulado.required ? ew.Validators.required(fields.Anulado.caption) : null], fields.Anulado.isInvalid]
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
            "Dia_Pago": <?= $Page->Dia_Pago->toClientList($Page) ?>,
            "Suma_Periocidad": <?= $Page->Suma_Periocidad->toClientList($Page) ?>,
            "Anulado": <?= $Page->Anulado->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Plan_Pago">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Plan_Pago_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Plan_Pago" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Periocidad->Visible) { // Periocidad ?>
    <div id="r_Periocidad"<?= $Page->Periocidad->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Periocidad" for="x_Periocidad" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Periocidad->caption() ?><?= $Page->Periocidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Periocidad->cellAttributes() ?>>
<span id="el_Plan_Pago_Periocidad">
<input type="<?= $Page->Periocidad->getInputTextType() ?>" name="x_Periocidad" id="x_Periocidad" data-table="Plan_Pago" data-field="x_Periocidad" value="<?= $Page->Periocidad->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Periocidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Periocidad->formatPattern()) ?>"<?= $Page->Periocidad->editAttributes() ?> aria-describedby="x_Periocidad_help">
<?= $Page->Periocidad->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Periocidad->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
    <div id="r_Precio_Divisa"<?= $Page->Precio_Divisa->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Precio_Divisa" for="x_Precio_Divisa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Precio_Divisa->caption() ?><?= $Page->Precio_Divisa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Precio_Divisa->cellAttributes() ?>>
<span id="el_Plan_Pago_Precio_Divisa">
<input type="<?= $Page->Precio_Divisa->getInputTextType() ?>" name="x_Precio_Divisa" id="x_Precio_Divisa" data-table="Plan_Pago" data-field="x_Precio_Divisa" value="<?= $Page->Precio_Divisa->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Precio_Divisa->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio_Divisa->formatPattern()) ?>"<?= $Page->Precio_Divisa->editAttributes() ?> aria-describedby="x_Precio_Divisa_help">
<?= $Page->Precio_Divisa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Precio_Divisa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
    <div id="r_Dia_Pago"<?= $Page->Dia_Pago->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Dia_Pago" for="x_Dia_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Dia_Pago->caption() ?><?= $Page->Dia_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Dia_Pago->cellAttributes() ?>>
<span id="el_Plan_Pago_Dia_Pago">
    <select
        id="x_Dia_Pago"
        name="x_Dia_Pago"
        class="form-select ew-select<?= $Page->Dia_Pago->isInvalidClass() ?>"
        <?php if (!$Page->Dia_Pago->IsNativeSelect) { ?>
        data-select2-id="fPlan_Pagoedit_x_Dia_Pago"
        <?php } ?>
        data-table="Plan_Pago"
        data-field="x_Dia_Pago"
        data-value-separator="<?= $Page->Dia_Pago->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Dia_Pago->getPlaceHolder()) ?>"
        <?= $Page->Dia_Pago->editAttributes() ?>>
        <?= $Page->Dia_Pago->selectOptionListHtml("x_Dia_Pago") ?>
    </select>
    <?= $Page->Dia_Pago->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Dia_Pago->getErrorMessage() ?></div>
<?php if (!$Page->Dia_Pago->IsNativeSelect) { ?>
<script>
loadjs.ready("fPlan_Pagoedit", function() {
    var options = { name: "x_Dia_Pago", selectId: "fPlan_Pagoedit_x_Dia_Pago" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fPlan_Pagoedit.lists.Dia_Pago?.lookupOptions.length) {
        options.data = { id: "x_Dia_Pago", form: "fPlan_Pagoedit" };
    } else {
        options.ajax = { id: "x_Dia_Pago", form: "fPlan_Pagoedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Plan_Pago.fields.Dia_Pago.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
    <div id="r_Suma_Periocidad"<?= $Page->Suma_Periocidad->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Suma_Periocidad" for="x_Suma_Periocidad" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Suma_Periocidad->caption() ?><?= $Page->Suma_Periocidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Suma_Periocidad->cellAttributes() ?>>
<span id="el_Plan_Pago_Suma_Periocidad">
    <select
        id="x_Suma_Periocidad"
        name="x_Suma_Periocidad"
        class="form-select ew-select<?= $Page->Suma_Periocidad->isInvalidClass() ?>"
        <?php if (!$Page->Suma_Periocidad->IsNativeSelect) { ?>
        data-select2-id="fPlan_Pagoedit_x_Suma_Periocidad"
        <?php } ?>
        data-table="Plan_Pago"
        data-field="x_Suma_Periocidad"
        data-value-separator="<?= $Page->Suma_Periocidad->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Suma_Periocidad->getPlaceHolder()) ?>"
        <?= $Page->Suma_Periocidad->editAttributes() ?>>
        <?= $Page->Suma_Periocidad->selectOptionListHtml("x_Suma_Periocidad") ?>
    </select>
    <?= $Page->Suma_Periocidad->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Suma_Periocidad->getErrorMessage() ?></div>
<?php if (!$Page->Suma_Periocidad->IsNativeSelect) { ?>
<script>
loadjs.ready("fPlan_Pagoedit", function() {
    var options = { name: "x_Suma_Periocidad", selectId: "fPlan_Pagoedit_x_Suma_Periocidad" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fPlan_Pagoedit.lists.Suma_Periocidad?.lookupOptions.length) {
        options.data = { id: "x_Suma_Periocidad", form: "fPlan_Pagoedit" };
    } else {
        options.ajax = { id: "x_Suma_Periocidad", form: "fPlan_Pagoedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Plan_Pago.fields.Suma_Periocidad.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Plan_Pago_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Plan_Pago_Anulado">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Anulado->isInvalidClass() ?>" data-table="Plan_Pago" data-field="x_Anulado" data-boolean name="x_Anulado" id="x_Anulado" value="1"<?= ConvertToBool($Page->Anulado->CurrentValue) ? " checked" : "" ?><?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
    <div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</div>
<?= $Page->Anulado->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Plan_Pago" data-field="x_Codigo" data-hidden="1" name="x_Codigo" id="x_Codigo" value="<?= HtmlEncode($Page->Codigo->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fPlan_Pagoedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fPlan_Pagoedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Plan_Pago");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
