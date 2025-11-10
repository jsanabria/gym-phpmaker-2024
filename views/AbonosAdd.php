<?php

namespace PHPMaker2024\Gym;

// Page object
$AbonosAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Abonos: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fAbonosadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fAbonosadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Reverso", [fields.Reverso.visible && fields.Reverso.required ? ew.Validators.required(fields.Reverso.caption) : null], fields.Reverso.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Nota", [fields.Nota.visible && fields.Nota.required ? ew.Validators.required(fields.Nota.caption) : null], fields.Nota.isInvalid]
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fAbonosadd" id="fAbonosadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Abonos">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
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
        data-select2-id="fAbonosadd_x_Cliente"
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
loadjs.ready("fAbonosadd", function() {
    var options = { name: "x_Cliente", selectId: "fAbonosadd_x_Cliente" };
    if (fAbonosadd.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fAbonosadd" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fAbonosadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Abonos.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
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
        data-select2-id="fAbonosadd_x_Metodo_Pago"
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
loadjs.ready("fAbonosadd", function() {
    var options = { name: "x_Metodo_Pago", selectId: "fAbonosadd_x_Metodo_Pago" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosadd.lists.Metodo_Pago?.lookupOptions.length) {
        options.data = { id: "x_Metodo_Pago", form: "fAbonosadd" };
    } else {
        options.ajax = { id: "x_Metodo_Pago", form: "fAbonosadd", limit: ew.LOOKUP_PAGE_SIZE };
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
        data-select2-id="fAbonosadd_x_Reverso"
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
loadjs.ready("fAbonosadd", function() {
    var options = { name: "x_Reverso", selectId: "fAbonosadd_x_Reverso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosadd.lists.Reverso?.lookupOptions.length) {
        options.data = { id: "x_Reverso", form: "fAbonosadd" };
    } else {
        options.ajax = { id: "x_Reverso", form: "fAbonosadd", limit: ew.LOOKUP_PAGE_SIZE };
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
        data-select2-id="fAbonosadd_x_Moneda"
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
loadjs.ready("fAbonosadd", function() {
    var options = { name: "x_Moneda", selectId: "fAbonosadd_x_Moneda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fAbonosadd.lists.Moneda?.lookupOptions.length) {
        options.data = { id: "x_Moneda", form: "fAbonosadd" };
    } else {
        options.ajax = { id: "x_Moneda", form: "fAbonosadd", limit: ew.LOOKUP_PAGE_SIZE };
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
<?php if ($Page->Nota->Visible) { // Nota ?>
    <div id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <label id="elh_Abonos_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Abonos_Nota">
<input type="<?= $Page->Nota->getInputTextType() ?>" name="x_Nota" id="x_Nota" data-table="Abonos" data-field="x_Nota" value="<?= $Page->Nota->EditValue ?>" size="30" maxlength="250" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nota->formatPattern()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help">
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fAbonosadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fAbonosadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Abonos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
