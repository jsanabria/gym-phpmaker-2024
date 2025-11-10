<?php

namespace PHPMaker2024\Gym;

// Page object
$SalidasEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fSalidasedit" id="fSalidasedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fSalidasedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fSalidasedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Tipo_Documento", [fields.Tipo_Documento.visible && fields.Tipo_Documento.required ? ew.Validators.required(fields.Tipo_Documento.caption) : null], fields.Tipo_Documento.isInvalid],
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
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
            "Cliente": <?= $Page->Cliente->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Salidas">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Salidas_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Salidas_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Salidas" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tipo_Documento->Visible) { // Tipo_Documento ?>
    <div id="r_Tipo_Documento"<?= $Page->Tipo_Documento->rowAttributes() ?>>
        <label id="elh_Salidas_Tipo_Documento" for="x_Tipo_Documento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo_Documento->caption() ?><?= $Page->Tipo_Documento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo_Documento->cellAttributes() ?>>
<span id="el_Salidas_Tipo_Documento">
<span<?= $Page->Tipo_Documento->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Tipo_Documento->getDisplayValue($Page->Tipo_Documento->EditValue) ?></span></span>
<input type="hidden" data-table="Salidas" data-field="x_Tipo_Documento" data-hidden="1" name="x_Tipo_Documento" id="x_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->CurrentValue) ?>">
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
        data-select2-id="fSalidasedit_x_Cliente"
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
loadjs.ready("fSalidasedit", function() {
    var options = { name: "x_Cliente", selectId: "fSalidasedit_x_Cliente" };
    if (fSalidasedit.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fSalidasedit" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fSalidasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Salidas.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Salidas_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Salidas_Tasa_USD">
    <select
        id="x_Tasa_USD"
        name="x_Tasa_USD"
        class="form-control ew-select<?= $Page->Tasa_USD->isInvalidClass() ?>"
        data-select2-id="fSalidasedit_x_Tasa_USD"
        data-table="Salidas"
        data-field="x_Tasa_USD"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Tasa_USD->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Tasa_USD->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>"
        <?= $Page->Tasa_USD->editAttributes() ?>>
        <?= $Page->Tasa_USD->selectOptionListHtml("x_Tasa_USD") ?>
    </select>
    <?= $Page->Tasa_USD->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
<?= $Page->Tasa_USD->Lookup->getParamTag($Page, "p_x_Tasa_USD") ?>
<script>
loadjs.ready("fSalidasedit", function() {
    var options = { name: "x_Tasa_USD", selectId: "fSalidasedit_x_Tasa_USD" };
    if (fSalidasedit.lists.Tasa_USD?.lookupOptions.length) {
        options.data = { id: "x_Tasa_USD", form: "fSalidasedit" };
    } else {
        options.ajax = { id: "x_Tasa_USD", form: "fSalidasedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Salidas.fields.Tasa_USD.modalLookupOptions);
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
    if (in_array("Entradas_Salidas", explode(",", $Page->getCurrentDetailTable())) && $Entradas_Salidas->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Entradas_Salidas", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "EntradasSalidasGrid.php" ?>
<?php } ?>
<?php
    if (in_array("Salidas_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Salidas_Pagos->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Salidas_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "SalidasPagosGrid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fSalidasedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fSalidasedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Salidas");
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
