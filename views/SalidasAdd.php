<?php

namespace PHPMaker2024\Gym;

// Page object
$SalidasAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fSalidasadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fSalidasadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Tipo_Documento", [fields.Tipo_Documento.visible && fields.Tipo_Documento.required ? ew.Validators.required(fields.Tipo_Documento.caption) : null], fields.Tipo_Documento.isInvalid],
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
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
            "Tipo_Documento": <?= $Page->Tipo_Documento->toClientList($Page) ?>,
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
<form name="fSalidasadd" id="fSalidasadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Salidas">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
    <div id="r_Tipo_Documento"<?= $Page->Tipo_Documento->rowAttributes() ?>>
        <label id="elh_Salidas_Tipo_Documento" for="x_Tipo_Documento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo_Documento->caption() ?><?= $Page->Tipo_Documento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo_Documento->cellAttributes() ?>>
<span id="el_Salidas_Tipo_Documento">
    <select
        id="x_Tipo_Documento"
        name="x_Tipo_Documento"
        class="form-select ew-select<?= $Page->Tipo_Documento->isInvalidClass() ?>"
        <?php if (!$Page->Tipo_Documento->IsNativeSelect) { ?>
        data-select2-id="fSalidasadd_x_Tipo_Documento"
        <?php } ?>
        data-table="Salidas"
        data-field="x_Tipo_Documento"
        data-value-separator="<?= $Page->Tipo_Documento->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Tipo_Documento->getPlaceHolder()) ?>"
        <?= $Page->Tipo_Documento->editAttributes() ?>>
        <?= $Page->Tipo_Documento->selectOptionListHtml("x_Tipo_Documento") ?>
    </select>
    <?= $Page->Tipo_Documento->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Tipo_Documento->getErrorMessage() ?></div>
<?php if (!$Page->Tipo_Documento->IsNativeSelect) { ?>
<script>
loadjs.ready("fSalidasadd", function() {
    var options = { name: "x_Tipo_Documento", selectId: "fSalidasadd_x_Tipo_Documento" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fSalidasadd.lists.Tipo_Documento?.lookupOptions.length) {
        options.data = { id: "x_Tipo_Documento", form: "fSalidasadd" };
    } else {
        options.ajax = { id: "x_Tipo_Documento", form: "fSalidasadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Salidas.fields.Tipo_Documento.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label id="elh_Salidas_Cliente" for="x_Cliente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Salidas_Cliente">
<div class="input-group flex-nowrap">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-control ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        data-select2-id="fSalidasadd_x_Cliente"
        data-table="Salidas"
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
loadjs.ready("fSalidasadd", function() {
    var options = { name: "x_Cliente", selectId: "fSalidasadd_x_Cliente" };
    if (fSalidasadd.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fSalidasadd" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fSalidasadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Salidas.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <div id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <label id="elh_Salidas_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Salidas_Nota">
<textarea data-table="Salidas" data-field="x_Nota" name="x_Nota" id="x_Nota" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help"><?= $Page->Nota->EditValue ?></textarea>
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php
    if (in_array("Entradas_Salidas", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Salidas->DetailAdd) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Salidas", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasSalidasGrid.php" ?>
<?php } ?>
<?php
    if (in_array("Salidas_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Salidas_Pagos->DetailAdd) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Salidas_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "SalidasPagosGrid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fSalidasadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fSalidasadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Salidas");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $('#x_Tipo_Documento').on('change', function() {
        if($('#x_Tipo_Documento').value() == "TDCASA")
            $("#r_Cliente").hide();
        else 
            $("#r_Cliente").show();
    });
});
</script>
