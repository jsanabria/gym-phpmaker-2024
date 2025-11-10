<?php

namespace PHPMaker2024\Gym;

// Set up and run Grid object
$Grid = Container("DocumentosGrid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fDocumentosgrid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { Documentos: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fDocumentosgrid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["Texto", [fields.Texto.visible && fields.Texto.required ? ew.Validators.required(fields.Texto.caption) : null], fields.Texto.isInvalid],
            ["Archivo", [fields.Archivo.visible && fields.Archivo.required ? ew.Validators.fileRequired(fields.Archivo.caption) : null], fields.Archivo.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["Texto",false],["Archivo",false]];
                if (fields.some(field => ew.valueChanged(fobj, rowIndex, ...field)))
                    return false;
                return true;
            }
        )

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
    loadjs.done(form.id);
});
</script>
<?php } ?>
<main class="list">
<div id="ew-header-options">
<?php $Grid->HeaderOptions?->render("body") ?>
</div>
<div id="ew-list">
<?php if ($Grid->TotalRecords > 0 || $Grid->CurrentAction) { ?>
<div class="card ew-card ew-grid<?= $Grid->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Grid->TableGridClass ?>">
<?php if ($Grid->ShowOtherOptions) { ?>
<div class="card-header ew-grid-upper-panel">
<?php $Grid->OtherOptions->render("body") ?>
</div>
<?php } ?>
<div id="fDocumentosgrid" class="ew-form ew-list-form">
<div id="gmp_Documentos" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_Documentosgrid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Grid->RowType = RowType::HEADER;

// Render list options
$Grid->renderListOptions();

// Render list options (header, left)
$Grid->ListOptions->render("header", "left");
?>
<?php if ($Grid->Texto->Visible) { // Texto ?>
        <th data-name="Texto" class="<?= $Grid->Texto->headerCellClass() ?>"><div id="elh_Documentos_Texto" class="Documentos_Texto"><?= $Grid->renderFieldHeader($Grid->Texto) ?></div></th>
<?php } ?>
<?php if ($Grid->Archivo->Visible) { // Archivo ?>
        <th data-name="Archivo" class="<?= $Grid->Archivo->headerCellClass() ?>"><div id="elh_Documentos_Archivo" class="Documentos_Archivo"><?= $Grid->renderFieldHeader($Grid->Archivo) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Grid->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody data-page="<?= $Grid->getPageNumber() ?>">
<?php
$Grid->setupGrid();
$isInlineAddOrCopy = ($Grid->isCopy() || $Grid->isAdd());
while ($Grid->RecordCount < $Grid->StopRecord || $Grid->RowIndex === '$rowindex$' || $isInlineAddOrCopy && $Grid->RowIndex == 0) {
    if (
        $Grid->CurrentRow !== false &&
        $Grid->RowIndex !== '$rowindex$' &&
        (!$Grid->isGridAdd() || $Grid->CurrentMode == "copy") &&
        !($isInlineAddOrCopy && $Grid->RowIndex == 0)
    ) {
        $Grid->fetch();
    }
    $Grid->RecordCount++;
    if ($Grid->RecordCount >= $Grid->StartRecord) {
        $Grid->setupRow();

        // Skip 1) delete row / empty row for confirm page, 2) hidden row
        if (
            $Grid->RowAction != "delete" &&
            $Grid->RowAction != "insertdelete" &&
            !($Grid->RowAction == "insert" && $Grid->isConfirm() && $Grid->emptyRow()) &&
            $Grid->RowAction != "hide"
        ) {
?>
    <tr <?= $Grid->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Grid->ListOptions->render("body", "left", $Grid->RowCount);
?>
    <?php if ($Grid->Texto->Visible) { // Texto ?>
        <td data-name="Texto"<?= $Grid->Texto->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Texto" class="el_Documentos_Texto">
<?php $Grid->Texto->EditAttrs->appendClass("editor"); ?>
<textarea data-table="Documentos" data-field="x_Texto" name="x<?= $Grid->RowIndex ?>_Texto" id="x<?= $Grid->RowIndex ?>_Texto" cols="35" rows="6" placeholder="<?= HtmlEncode($Grid->Texto->getPlaceHolder()) ?>"<?= $Grid->Texto->editAttributes() ?>><?= $Grid->Texto->EditValue ?></textarea>
<div class="invalid-feedback"><?= $Grid->Texto->getErrorMessage() ?></div>
<script>
loadjs.ready(["fDocumentosgrid", "editor"], function() {
    ew.createEditor("fDocumentosgrid", "x<?= $Grid->RowIndex ?>_Texto", 35, 6, <?= $Grid->Texto->ReadOnly || false ? "true" : "false" ?>);
});
</script>
</span>
<input type="hidden" data-table="Documentos" data-field="x_Texto" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Texto" id="o<?= $Grid->RowIndex ?>_Texto" value="<?= HtmlEncode($Grid->Texto->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Texto" class="el_Documentos_Texto">
<?php $Grid->Texto->EditAttrs->appendClass("editor"); ?>
<textarea data-table="Documentos" data-field="x_Texto" name="x<?= $Grid->RowIndex ?>_Texto" id="x<?= $Grid->RowIndex ?>_Texto" cols="35" rows="6" placeholder="<?= HtmlEncode($Grid->Texto->getPlaceHolder()) ?>"<?= $Grid->Texto->editAttributes() ?>><?= $Grid->Texto->EditValue ?></textarea>
<div class="invalid-feedback"><?= $Grid->Texto->getErrorMessage() ?></div>
<script>
loadjs.ready(["fDocumentosgrid", "editor"], function() {
    ew.createEditor("fDocumentosgrid", "x<?= $Grid->RowIndex ?>_Texto", 35, 6, <?= $Grid->Texto->ReadOnly || false ? "true" : "false" ?>);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Texto" class="el_Documentos_Texto">
<span<?= $Grid->Texto->viewAttributes() ?>>
<?= $Grid->Texto->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Documentos" data-field="x_Texto" data-hidden="1" name="fDocumentosgrid$x<?= $Grid->RowIndex ?>_Texto" id="fDocumentosgrid$x<?= $Grid->RowIndex ?>_Texto" value="<?= HtmlEncode($Grid->Texto->FormValue) ?>">
<input type="hidden" data-table="Documentos" data-field="x_Texto" data-hidden="1" data-old name="fDocumentosgrid$o<?= $Grid->RowIndex ?>_Texto" id="fDocumentosgrid$o<?= $Grid->RowIndex ?>_Texto" value="<?= HtmlEncode($Grid->Texto->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Archivo->Visible) { // Archivo ?>
        <td data-name="Archivo"<?= $Grid->Archivo->cellAttributes() ?>>
<?php if ($Grid->RowAction == "insert") { // Add record ?>
<?php if (!$Grid->isConfirm()) { ?>
<span id="el<?= $Grid->RowIndex ?>_Documentos_Archivo" class="el_Documentos_Archivo">
<div id="fd_x<?= $Grid->RowIndex ?>_Archivo" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_Archivo"
        name="x<?= $Grid->RowIndex ?>_Archivo"
        class="form-control ew-file-input"
        title="<?= $Grid->Archivo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="Documentos"
        data-field="x_Archivo"
        data-size="2147483647"
        data-accept-file-types="<?= $Grid->Archivo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->Archivo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->Archivo->ImageCropper ? 0 : 1 ?>"
        <?= ($Grid->Archivo->ReadOnly || $Grid->Archivo->Disabled) ? " disabled" : "" ?>
        <?= $Grid->Archivo->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <div class="invalid-feedback"><?= $Grid->Archivo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_Archivo" id= "fn_x<?= $Grid->RowIndex ?>_Archivo" value="<?= $Grid->Archivo->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_Archivo" id= "fa_x<?= $Grid->RowIndex ?>_Archivo" value="0">
<table id="ft_x<?= $Grid->RowIndex ?>_Archivo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex ?>_Documentos_Archivo" class="el_Documentos_Archivo">
<div id="fd_x<?= $Grid->RowIndex ?>_Archivo">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_Archivo"
        name="x<?= $Grid->RowIndex ?>_Archivo"
        class="form-control ew-file-input d-none"
        title="<?= $Grid->Archivo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="Documentos"
        data-field="x_Archivo"
        data-size="2147483647"
        data-accept-file-types="<?= $Grid->Archivo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->Archivo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->Archivo->ImageCropper ? 0 : 1 ?>"
        <?= $Grid->Archivo->editAttributes() ?>
    >
    <div class="invalid-feedback"><?= $Grid->Archivo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_Archivo" id= "fn_x<?= $Grid->RowIndex ?>_Archivo" value="<?= $Grid->Archivo->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_Archivo" id= "fa_x<?= $Grid->RowIndex ?>_Archivo" value="0">
<table id="ft_x<?= $Grid->RowIndex ?>_Archivo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } ?>
<input type="hidden" data-table="Documentos" data-field="x_Archivo" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Archivo" id="o<?= $Grid->RowIndex ?>_Archivo" value="<?= HtmlEncode($Grid->Archivo->OldValue) ?>">
<?php } elseif ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Archivo" class="el_Documentos_Archivo">
<span>
<?= GetFileViewTag($Grid->Archivo, $Grid->Archivo->getViewValue(), false) ?>
</span>
</span>
<?php } else  { // Edit record ?>
<?php if (!$Grid->isConfirm()) { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Archivo" class="el_Documentos_Archivo">
<div id="fd_x<?= $Grid->RowIndex ?>_Archivo" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_Archivo"
        name="x<?= $Grid->RowIndex ?>_Archivo"
        class="form-control ew-file-input"
        title="<?= $Grid->Archivo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="Documentos"
        data-field="x_Archivo"
        data-size="2147483647"
        data-accept-file-types="<?= $Grid->Archivo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->Archivo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->Archivo->ImageCropper ? 0 : 1 ?>"
        <?= ($Grid->Archivo->ReadOnly || $Grid->Archivo->Disabled) ? " disabled" : "" ?>
        <?= $Grid->Archivo->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <div class="invalid-feedback"><?= $Grid->Archivo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_Archivo" id= "fn_x<?= $Grid->RowIndex ?>_Archivo" value="<?= $Grid->Archivo->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_Archivo" id= "fa_x<?= $Grid->RowIndex ?>_Archivo" value="<?= (Post("fa_x<?= $Grid->RowIndex ?>_Archivo") == "0") ? "0" : "1" ?>">
<table id="ft_x<?= $Grid->RowIndex ?>_Archivo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Documentos_Archivo" class="el_Documentos_Archivo">
<div id="fd_x<?= $Grid->RowIndex ?>_Archivo">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_Archivo"
        name="x<?= $Grid->RowIndex ?>_Archivo"
        class="form-control ew-file-input d-none"
        title="<?= $Grid->Archivo->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="Documentos"
        data-field="x_Archivo"
        data-size="2147483647"
        data-accept-file-types="<?= $Grid->Archivo->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->Archivo->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->Archivo->ImageCropper ? 0 : 1 ?>"
        <?= $Grid->Archivo->editAttributes() ?>
    >
    <div class="invalid-feedback"><?= $Grid->Archivo->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_Archivo" id= "fn_x<?= $Grid->RowIndex ?>_Archivo" value="<?= $Grid->Archivo->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_Archivo" id= "fa_x<?= $Grid->RowIndex ?>_Archivo" value="<?= (Post("fa_x<?= $Grid->RowIndex ?>_Archivo") == "0") ? "0" : "1" ?>">
<table id="ft_x<?= $Grid->RowIndex ?>_Archivo" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Grid->ListOptions->render("body", "right", $Grid->RowCount);
?>
    </tr>
<?php if ($Grid->RowType == RowType::ADD || $Grid->RowType == RowType::EDIT) { ?>
<script data-rowindex="<?= $Grid->RowIndex ?>">
loadjs.ready(["fDocumentosgrid","load"], () => fDocumentosgrid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking

    // Reset for template row
    if ($Grid->RowIndex === '$rowindex$') {
        $Grid->RowIndex = 0;
    }
    // Reset inline add/copy row
    if (($Grid->isCopy() || $Grid->isAdd()) && $Grid->RowIndex == 0) {
        $Grid->RowIndex = 1;
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php if ($Grid->CurrentMode == "add" || $Grid->CurrentMode == "copy") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
<?php if ($Grid->CurrentMode == "edit") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if ($Grid->CurrentMode == "") { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fDocumentosgrid">
</div><!-- /.ew-list-form -->
<?php
// Close result set
$Grid->Recordset?->free();
?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Grid->OtherOptions->render("body") ?>
</div>
<?php } ?>
</div>
<div id="ew-footer-options">
<?php $Grid->FooterOptions?->render("body") ?>
</div>
</main>
<?php if (!$Grid->isExport()) { ?>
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
<?php } ?>
