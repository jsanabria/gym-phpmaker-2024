<?php

namespace PHPMaker2024\Gym;

// Page object
$DocumentosEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fDocumentosedit" id="fDocumentosedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Documentos: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fDocumentosedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fDocumentosedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Texto", [fields.Texto.visible && fields.Texto.required ? ew.Validators.required(fields.Texto.caption) : null], fields.Texto.isInvalid],
            ["Archivo", [fields.Archivo.visible && fields.Archivo.required ? ew.Validators.fileRequired(fields.Archivo.caption) : null], fields.Archivo.isInvalid]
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
<input type="hidden" name="t" value="Documentos">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<?php if ($Page->getCurrentMasterTable() == "Cliente") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Cliente">
<input type="hidden" name="fk_Row_ID" value="<?= HtmlEncode($Page->Cliente->getSessionValue()) ?>">
<?php } ?>
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Texto->Visible) { // Texto ?>
    <div id="r_Texto"<?= $Page->Texto->rowAttributes() ?>>
        <label id="elh_Documentos_Texto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Texto->caption() ?><?= $Page->Texto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Texto->cellAttributes() ?>>
<span id="el_Documentos_Texto">
<?php $Page->Texto->EditAttrs->appendClass("editor"); ?>
<textarea data-table="Documentos" data-field="x_Texto" name="x_Texto" id="x_Texto" cols="35" rows="6" placeholder="<?= HtmlEncode($Page->Texto->getPlaceHolder()) ?>"<?= $Page->Texto->editAttributes() ?> aria-describedby="x_Texto_help"><?= $Page->Texto->EditValue ?></textarea>
<?= $Page->Texto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Texto->getErrorMessage() ?></div>
<script>
loadjs.ready(["fDocumentosedit", "editor"], function() {
    ew.createEditor("fDocumentosedit", "x_Texto", 35, 6, <?= $Page->Texto->ReadOnly || false ? "true" : "false" ?>);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Archivo->Visible) { // Archivo ?>
    <div id="r_Archivo"<?= $Page->Archivo->rowAttributes() ?>>
        <label id="elh_Documentos_Archivo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Archivo->caption() ?><?= $Page->Archivo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Archivo->cellAttributes() ?>>
<span id="el_Documentos_Archivo">
<div id="fd_x_Archivo" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_Archivo"
        name="x_Archivo"
        class="form-control ew-file-input"
        title="<?= $Page->Archivo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="Documentos"
        data-field="x_Archivo"
        data-size="2147483647"
        data-accept-file-types="<?= $Page->Archivo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->Archivo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->Archivo->ImageCropper ? 0 : 1 ?>"
        aria-describedby="x_Archivo_help"
        <?= ($Page->Archivo->ReadOnly || $Page->Archivo->Disabled) ? " disabled" : "" ?>
        <?= $Page->Archivo->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->Archivo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Archivo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_Archivo" id= "fn_x_Archivo" value="<?= $Page->Archivo->Upload->FileName ?>">
<input type="hidden" name="fa_x_Archivo" id= "fa_x_Archivo" value="<?= (Post("fa_x_Archivo") == "0") ? "0" : "1" ?>">
<table id="ft_x_Archivo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Documentos" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fDocumentosedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fDocumentosedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Documentos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
