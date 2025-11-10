<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fEntradasedit" id="fEntradasedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fEntradasedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradasedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Tipo_Documento", [fields.Tipo_Documento.visible && fields.Tipo_Documento.required ? ew.Validators.required(fields.Tipo_Documento.caption) : null], fields.Tipo_Documento.isInvalid],
            ["Proveedor", [fields.Proveedor.visible && fields.Proveedor.required ? ew.Validators.required(fields.Proveedor.caption) : null], fields.Proveedor.isInvalid],
            ["Nro_Documento", [fields.Nro_Documento.visible && fields.Nro_Documento.required ? ew.Validators.required(fields.Nro_Documento.caption) : null], fields.Nro_Documento.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Divisa", [fields.Tasa_Divisa.visible && fields.Tasa_Divisa.required ? ew.Validators.required(fields.Tasa_Divisa.caption) : null], fields.Tasa_Divisa.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null], fields.Tasa_USD.isInvalid],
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
            "Proveedor": <?= $Page->Proveedor->toClientList($Page) ?>,
            "Moneda": <?= $Page->Moneda->toClientList($Page) ?>,
            "Tasa_Divisa": <?= $Page->Tasa_Divisa->toClientList($Page) ?>,
            "Tasa_USD": <?= $Page->Tasa_USD->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Entradas">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Entradas_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Entradas_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Entradas" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
    <div id="r_Tipo_Documento"<?= $Page->Tipo_Documento->rowAttributes() ?>>
        <label id="elh_Entradas_Tipo_Documento" for="x_Tipo_Documento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo_Documento->caption() ?><?= $Page->Tipo_Documento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo_Documento->cellAttributes() ?>>
<span id="el_Entradas_Tipo_Documento">
<span<?= $Page->Tipo_Documento->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Tipo_Documento->getDisplayValue($Page->Tipo_Documento->EditValue) ?></span></span>
<input type="hidden" data-table="Entradas" data-field="x_Tipo_Documento" data-hidden="1" name="x_Tipo_Documento" id="x_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
    <div id="r_Proveedor"<?= $Page->Proveedor->rowAttributes() ?>>
        <label id="elh_Entradas_Proveedor" for="x_Proveedor" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Proveedor->caption() ?><?= $Page->Proveedor->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Proveedor->cellAttributes() ?>>
<span id="el_Entradas_Proveedor">
<div class="input-group flex-nowrap">
    <select
        id="x_Proveedor"
        name="x_Proveedor"
        class="form-control ew-select<?= $Page->Proveedor->isInvalidClass() ?>"
        data-select2-id="fEntradasedit_x_Proveedor"
        data-table="Entradas"
        data-field="x_Proveedor"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Proveedor->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Proveedor->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Proveedor->getPlaceHolder()) ?>"
        <?= $Page->Proveedor->editAttributes() ?>>
        <?= $Page->Proveedor->selectOptionListHtml("x_Proveedor") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Proveedor") && !$Page->Proveedor->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x_Proveedor" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Proveedor->caption() ?>" data-title="<?= $Page->Proveedor->caption() ?>" data-ew-action="add-option" data-el="x_Proveedor" data-url="<?= GetUrl("ProveedorAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<?= $Page->Proveedor->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Proveedor->getErrorMessage() ?></div>
<?= $Page->Proveedor->Lookup->getParamTag($Page, "p_x_Proveedor") ?>
<script>
loadjs.ready("fEntradasedit", function() {
    var options = { name: "x_Proveedor", selectId: "fEntradasedit_x_Proveedor" };
    if (fEntradasedit.lists.Proveedor?.lookupOptions.length) {
        options.data = { id: "x_Proveedor", form: "fEntradasedit" };
    } else {
        options.ajax = { id: "x_Proveedor", form: "fEntradasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas.fields.Proveedor.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nro_Documento->Visible) { // Nro_Documento ?>
    <div id="r_Nro_Documento"<?= $Page->Nro_Documento->rowAttributes() ?>>
        <label id="elh_Entradas_Nro_Documento" for="x_Nro_Documento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nro_Documento->caption() ?><?= $Page->Nro_Documento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nro_Documento->cellAttributes() ?>>
<span id="el_Entradas_Nro_Documento">
<span<?= $Page->Nro_Documento->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Nro_Documento->getDisplayValue($Page->Nro_Documento->EditValue))) ?>"></span>
<input type="hidden" data-table="Entradas" data-field="x_Nro_Documento" data-hidden="1" name="x_Nro_Documento" id="x_Nro_Documento" value="<?= HtmlEncode($Page->Nro_Documento->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Entradas_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Entradas_Moneda">
    <select
        id="x_Moneda"
        name="x_Moneda"
        class="form-select ew-select<?= $Page->Moneda->isInvalidClass() ?>"
        <?php if (!$Page->Moneda->IsNativeSelect) { ?>
        data-select2-id="fEntradasedit_x_Moneda"
        <?php } ?>
        data-table="Entradas"
        data-field="x_Moneda"
        data-value-separator="<?= $Page->Moneda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>"
        data-ew-action="update-options"
        <?= $Page->Moneda->editAttributes() ?>>
        <?= $Page->Moneda->selectOptionListHtml("x_Moneda") ?>
    </select>
    <?= $Page->Moneda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
<?= $Page->Moneda->Lookup->getParamTag($Page, "p_x_Moneda") ?>
<?php if (!$Page->Moneda->IsNativeSelect) { ?>
<script>
loadjs.ready("fEntradasedit", function() {
    var options = { name: "x_Moneda", selectId: "fEntradasedit_x_Moneda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fEntradasedit.lists.Moneda?.lookupOptions.length) {
        options.data = { id: "x_Moneda", form: "fEntradasedit" };
    } else {
        options.ajax = { id: "x_Moneda", form: "fEntradasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Entradas.fields.Moneda.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
    <div id="r_Tasa_Divisa"<?= $Page->Tasa_Divisa->rowAttributes() ?>>
        <label id="elh_Entradas_Tasa_Divisa" for="x_Tasa_Divisa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Divisa->caption() ?><?= $Page->Tasa_Divisa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Divisa->cellAttributes() ?>>
<span id="el_Entradas_Tasa_Divisa">
    <select
        id="x_Tasa_Divisa"
        name="x_Tasa_Divisa"
        class="form-select ew-select<?= $Page->Tasa_Divisa->isInvalidClass() ?>"
        <?php if (!$Page->Tasa_Divisa->IsNativeSelect) { ?>
        data-select2-id="fEntradasedit_x_Tasa_Divisa"
        <?php } ?>
        data-table="Entradas"
        data-field="x_Tasa_Divisa"
        data-value-separator="<?= $Page->Tasa_Divisa->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Tasa_Divisa->getPlaceHolder()) ?>"
        <?= $Page->Tasa_Divisa->editAttributes() ?>>
        <?= $Page->Tasa_Divisa->selectOptionListHtml("x_Tasa_Divisa") ?>
    </select>
    <?= $Page->Tasa_Divisa->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Tasa_Divisa->getErrorMessage() ?></div>
<?= $Page->Tasa_Divisa->Lookup->getParamTag($Page, "p_x_Tasa_Divisa") ?>
<?php if (!$Page->Tasa_Divisa->IsNativeSelect) { ?>
<script>
loadjs.ready("fEntradasedit", function() {
    var options = { name: "x_Tasa_Divisa", selectId: "fEntradasedit_x_Tasa_Divisa" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fEntradasedit.lists.Tasa_Divisa?.lookupOptions.length) {
        options.data = { id: "x_Tasa_Divisa", form: "fEntradasedit" };
    } else {
        options.ajax = { id: "x_Tasa_Divisa", form: "fEntradasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Entradas.fields.Tasa_Divisa.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Entradas_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Entradas_Tasa_USD">
    <select
        id="x_Tasa_USD"
        name="x_Tasa_USD"
        class="form-select ew-select<?= $Page->Tasa_USD->isInvalidClass() ?>"
        <?php if (!$Page->Tasa_USD->IsNativeSelect) { ?>
        data-select2-id="fEntradasedit_x_Tasa_USD"
        <?php } ?>
        data-table="Entradas"
        data-field="x_Tasa_USD"
        data-value-separator="<?= $Page->Tasa_USD->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>"
        <?= $Page->Tasa_USD->editAttributes() ?>>
        <?= $Page->Tasa_USD->selectOptionListHtml("x_Tasa_USD") ?>
    </select>
    <?= $Page->Tasa_USD->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
<?= $Page->Tasa_USD->Lookup->getParamTag($Page, "p_x_Tasa_USD") ?>
<?php if (!$Page->Tasa_USD->IsNativeSelect) { ?>
<script>
loadjs.ready("fEntradasedit", function() {
    var options = { name: "x_Tasa_USD", selectId: "fEntradasedit_x_Tasa_USD" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fEntradasedit.lists.Tasa_USD?.lookupOptions.length) {
        options.data = { id: "x_Tasa_USD", form: "fEntradasedit" };
    } else {
        options.ajax = { id: "x_Tasa_USD", form: "fEntradasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Entradas.fields.Tasa_USD.selectOptions);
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
        <label id="elh_Entradas_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Entradas_Nota">
<textarea data-table="Entradas" data-field="x_Nota" name="x_Nota" id="x_Nota" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help"><?= $Page->Nota->EditValue ?></textarea>
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php
    if (in_array("Entradas_Salidas", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Salidas->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Salidas", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasSalidasGrid.php" ?>
<?php } ?>
<?php
    if (in_array("Entradas_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Pagos->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasPagosGrid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fEntradasedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fEntradasedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Entradas");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $(document).ready(function() {
        for(i=1; i<=200; i++) {
            $("#x" + i + "_Costo").prop('readonly', true);
            $("#x" + i + "_Precio").prop('readonly', true);
            $("#x" + i + "_Alicuota").prop('readonly', true);
        }
    });
});
</script>
