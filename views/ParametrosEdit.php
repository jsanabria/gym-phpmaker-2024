<?php

namespace PHPMaker2024\Gym;

// Page object
$ParametrosEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fParametrosedit" id="fParametrosedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Parametros: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fParametrosedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fParametrosedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Alerta_Vencimiento_Contrato", [fields.Alerta_Vencimiento_Contrato.visible && fields.Alerta_Vencimiento_Contrato.required ? ew.Validators.required(fields.Alerta_Vencimiento_Contrato.caption) : null, ew.Validators.integer], fields.Alerta_Vencimiento_Contrato.isInvalid],
            ["Alerta_Vencido_Contrato", [fields.Alerta_Vencido_Contrato.visible && fields.Alerta_Vencido_Contrato.required ? ew.Validators.required(fields.Alerta_Vencido_Contrato.caption) : null, ew.Validators.integer], fields.Alerta_Vencido_Contrato.isInvalid]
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
<input type="hidden" name="t" value="Parametros">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Alerta_Vencimiento_Contrato->Visible) { // Alerta_Vencimiento_Contrato ?>
    <div id="r_Alerta_Vencimiento_Contrato"<?= $Page->Alerta_Vencimiento_Contrato->rowAttributes() ?>>
        <label id="elh_Parametros_Alerta_Vencimiento_Contrato" for="x_Alerta_Vencimiento_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Alerta_Vencimiento_Contrato->caption() ?><?= $Page->Alerta_Vencimiento_Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Alerta_Vencimiento_Contrato->cellAttributes() ?>>
<span id="el_Parametros_Alerta_Vencimiento_Contrato">
<input type="<?= $Page->Alerta_Vencimiento_Contrato->getInputTextType() ?>" name="x_Alerta_Vencimiento_Contrato" id="x_Alerta_Vencimiento_Contrato" data-table="Parametros" data-field="x_Alerta_Vencimiento_Contrato" value="<?= $Page->Alerta_Vencimiento_Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Alerta_Vencimiento_Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Alerta_Vencimiento_Contrato->formatPattern()) ?>"<?= $Page->Alerta_Vencimiento_Contrato->editAttributes() ?> aria-describedby="x_Alerta_Vencimiento_Contrato_help">
<?= $Page->Alerta_Vencimiento_Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Alerta_Vencimiento_Contrato->getErrorMessage() ?></div>
<input type="hidden" data-table="Parametros" data-field="x_Alerta_Vencimiento_Contrato" data-hidden="1" data-old name="o_Alerta_Vencimiento_Contrato" id="o_Alerta_Vencimiento_Contrato" value="<?= HtmlEncode($Page->Alerta_Vencimiento_Contrato->OldValue ?? $Page->Alerta_Vencimiento_Contrato->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Alerta_Vencido_Contrato->Visible) { // Alerta_Vencido_Contrato ?>
    <div id="r_Alerta_Vencido_Contrato"<?= $Page->Alerta_Vencido_Contrato->rowAttributes() ?>>
        <label id="elh_Parametros_Alerta_Vencido_Contrato" for="x_Alerta_Vencido_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Alerta_Vencido_Contrato->caption() ?><?= $Page->Alerta_Vencido_Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Alerta_Vencido_Contrato->cellAttributes() ?>>
<span id="el_Parametros_Alerta_Vencido_Contrato">
<input type="<?= $Page->Alerta_Vencido_Contrato->getInputTextType() ?>" name="x_Alerta_Vencido_Contrato" id="x_Alerta_Vencido_Contrato" data-table="Parametros" data-field="x_Alerta_Vencido_Contrato" value="<?= $Page->Alerta_Vencido_Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Alerta_Vencido_Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Alerta_Vencido_Contrato->formatPattern()) ?>"<?= $Page->Alerta_Vencido_Contrato->editAttributes() ?> aria-describedby="x_Alerta_Vencido_Contrato_help">
<?= $Page->Alerta_Vencido_Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Alerta_Vencido_Contrato->getErrorMessage() ?></div>
<input type="hidden" data-table="Parametros" data-field="x_Alerta_Vencido_Contrato" data-hidden="1" data-old name="o_Alerta_Vencido_Contrato" id="o_Alerta_Vencido_Contrato" value="<?= HtmlEncode($Page->Alerta_Vencido_Contrato->OldValue ?? $Page->Alerta_Vencido_Contrato->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fParametrosedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fParametrosedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Parametros");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
