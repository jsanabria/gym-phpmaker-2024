<?php

namespace PHPMaker2024\Gym;

// Page object
$MonedaEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fMonedaedit" id="fMonedaedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Moneda: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fMonedaedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMonedaedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Abrevia", [fields.Abrevia.visible && fields.Abrevia.required ? ew.Validators.required(fields.Abrevia.caption) : null], fields.Abrevia.isInvalid],
            ["Funcional", [fields.Funcional.visible && fields.Funcional.required ? ew.Validators.required(fields.Funcional.caption) : null], fields.Funcional.isInvalid],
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
            "Funcional": <?= $Page->Funcional->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Moneda">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Moneda_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Moneda_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Moneda" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Abrevia->Visible) { // Abrevia ?>
    <div id="r_Abrevia"<?= $Page->Abrevia->rowAttributes() ?>>
        <label id="elh_Moneda_Abrevia" for="x_Abrevia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Abrevia->caption() ?><?= $Page->Abrevia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Abrevia->cellAttributes() ?>>
<span id="el_Moneda_Abrevia">
<input type="<?= $Page->Abrevia->getInputTextType() ?>" name="x_Abrevia" id="x_Abrevia" data-table="Moneda" data-field="x_Abrevia" value="<?= $Page->Abrevia->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Page->Abrevia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Abrevia->formatPattern()) ?>"<?= $Page->Abrevia->editAttributes() ?> aria-describedby="x_Abrevia_help">
<?= $Page->Abrevia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Abrevia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Funcional->Visible) { // Funcional ?>
    <div id="r_Funcional"<?= $Page->Funcional->rowAttributes() ?>>
        <label id="elh_Moneda_Funcional" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Funcional->caption() ?><?= $Page->Funcional->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Funcional->cellAttributes() ?>>
<span id="el_Moneda_Funcional">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Funcional->isInvalidClass() ?>" data-table="Moneda" data-field="x_Funcional" data-boolean name="x_Funcional" id="x_Funcional" value="1"<?= ConvertToBool($Page->Funcional->CurrentValue) ? " checked" : "" ?><?= $Page->Funcional->editAttributes() ?> aria-describedby="x_Funcional_help">
    <div class="invalid-feedback"><?= $Page->Funcional->getErrorMessage() ?></div>
</div>
<?= $Page->Funcional->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Moneda_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Moneda_Anulado">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Anulado->isInvalidClass() ?>" data-table="Moneda" data-field="x_Anulado" data-boolean name="x_Anulado" id="x_Anulado" value="1"<?= ConvertToBool($Page->Anulado->CurrentValue) ? " checked" : "" ?><?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
    <div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</div>
<?= $Page->Anulado->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Moneda" data-field="x_Codigo" data-hidden="1" name="x_Codigo" id="x_Codigo" value="<?= HtmlEncode($Page->Codigo->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fMonedaedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fMonedaedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Moneda");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
