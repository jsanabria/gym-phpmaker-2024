<?php

namespace PHPMaker2024\Gym;

// Set up and run Grid object
$Grid = Container("FuncionesGrupoGrid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fFunciones_Grupogrid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { Funciones_Grupo: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fFunciones_Grupogrid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["Grupo", [fields.Grupo.visible && fields.Grupo.required ? ew.Validators.required(fields.Grupo.caption) : null], fields.Grupo.isInvalid],
            ["Funcion", [fields.Funcion.visible && fields.Funcion.required ? ew.Validators.required(fields.Funcion.caption) : null, ew.Validators.integer], fields.Funcion.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["Grupo",false],["Funcion",false]];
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
            "Grupo": <?= $Grid->Grupo->toClientList($Grid) ?>,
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
<div id="fFunciones_Grupogrid" class="ew-form ew-list-form">
<div id="gmp_Funciones_Grupo" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_Funciones_Grupogrid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Grid->Grupo->Visible) { // Grupo ?>
        <th data-name="Grupo" class="<?= $Grid->Grupo->headerCellClass() ?>"><div id="elh_Funciones_Grupo_Grupo" class="Funciones_Grupo_Grupo"><?= $Grid->renderFieldHeader($Grid->Grupo) ?></div></th>
<?php } ?>
<?php if ($Grid->Funcion->Visible) { // Funcion ?>
        <th data-name="Funcion" class="<?= $Grid->Funcion->headerCellClass() ?>"><div id="elh_Funciones_Grupo_Funcion" class="Funciones_Grupo_Funcion"><?= $Grid->renderFieldHeader($Grid->Funcion) ?></div></th>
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
    <?php if ($Grid->Grupo->Visible) { // Grupo ?>
        <td data-name="Grupo"<?= $Grid->Grupo->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<?php if ($Grid->Grupo->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Grupo" class="el_Funciones_Grupo_Grupo">
<span<?= $Grid->Grupo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->Grupo->getDisplayValue($Grid->Grupo->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_Grupo" name="x<?= $Grid->RowIndex ?>_Grupo" value="<?= HtmlEncode($Grid->Grupo->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Grupo" class="el_Funciones_Grupo_Grupo">
    <select
        id="x<?= $Grid->RowIndex ?>_Grupo"
        name="x<?= $Grid->RowIndex ?>_Grupo"
        class="form-control ew-select<?= $Grid->Grupo->isInvalidClass() ?>"
        data-select2-id="fFunciones_Grupogrid_x<?= $Grid->RowIndex ?>_Grupo"
        data-table="Funciones_Grupo"
        data-field="x_Grupo"
        data-caption="<?= HtmlEncode(RemoveHtml($Grid->Grupo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Grid->Grupo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->Grupo->getPlaceHolder()) ?>"
        <?= $Grid->Grupo->editAttributes() ?>>
        <?= $Grid->Grupo->selectOptionListHtml("x{$Grid->RowIndex}_Grupo") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->Grupo->getErrorMessage() ?></div>
<?= $Grid->Grupo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Grupo") ?>
<script>
loadjs.ready("fFunciones_Grupogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_Grupo", selectId: "fFunciones_Grupogrid_x<?= $Grid->RowIndex ?>_Grupo" };
    if (fFunciones_Grupogrid.lists.Grupo?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_Grupo", form: "fFunciones_Grupogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_Grupo", form: "fFunciones_Grupogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Funciones_Grupo.fields.Grupo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<?php } ?>
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Grupo" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Grupo" id="o<?= $Grid->RowIndex ?>_Grupo" value="<?= HtmlEncode($Grid->Grupo->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php if ($Grid->Grupo->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Grupo" class="el_Funciones_Grupo_Grupo">
<span<?= $Grid->Grupo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->Grupo->getDisplayValue($Grid->Grupo->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_Grupo" name="x<?= $Grid->RowIndex ?>_Grupo" value="<?= HtmlEncode($Grid->Grupo->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Grupo" class="el_Funciones_Grupo_Grupo">
    <select
        id="x<?= $Grid->RowIndex ?>_Grupo"
        name="x<?= $Grid->RowIndex ?>_Grupo"
        class="form-control ew-select<?= $Grid->Grupo->isInvalidClass() ?>"
        data-select2-id="fFunciones_Grupogrid_x<?= $Grid->RowIndex ?>_Grupo"
        data-table="Funciones_Grupo"
        data-field="x_Grupo"
        data-caption="<?= HtmlEncode(RemoveHtml($Grid->Grupo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Grid->Grupo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->Grupo->getPlaceHolder()) ?>"
        <?= $Grid->Grupo->editAttributes() ?>>
        <?= $Grid->Grupo->selectOptionListHtml("x{$Grid->RowIndex}_Grupo") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->Grupo->getErrorMessage() ?></div>
<?= $Grid->Grupo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Grupo") ?>
<script>
loadjs.ready("fFunciones_Grupogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_Grupo", selectId: "fFunciones_Grupogrid_x<?= $Grid->RowIndex ?>_Grupo" };
    if (fFunciones_Grupogrid.lists.Grupo?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_Grupo", form: "fFunciones_Grupogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_Grupo", form: "fFunciones_Grupogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Funciones_Grupo.fields.Grupo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<?php } ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Grupo" class="el_Funciones_Grupo_Grupo">
<span<?= $Grid->Grupo->viewAttributes() ?>>
<?= $Grid->Grupo->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Grupo" data-hidden="1" name="fFunciones_Grupogrid$x<?= $Grid->RowIndex ?>_Grupo" id="fFunciones_Grupogrid$x<?= $Grid->RowIndex ?>_Grupo" value="<?= HtmlEncode($Grid->Grupo->FormValue) ?>">
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Grupo" data-hidden="1" data-old name="fFunciones_Grupogrid$o<?= $Grid->RowIndex ?>_Grupo" id="fFunciones_Grupogrid$o<?= $Grid->RowIndex ?>_Grupo" value="<?= HtmlEncode($Grid->Grupo->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Funcion->Visible) { // Funcion ?>
        <td data-name="Funcion"<?= $Grid->Funcion->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Funcion" class="el_Funciones_Grupo_Funcion">
<input type="<?= $Grid->Funcion->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Funcion" id="x<?= $Grid->RowIndex ?>_Funcion" data-table="Funciones_Grupo" data-field="x_Funcion" value="<?= $Grid->Funcion->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Grid->Funcion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Funcion->formatPattern()) ?>"<?= $Grid->Funcion->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Funcion->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Funcion" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Funcion" id="o<?= $Grid->RowIndex ?>_Funcion" value="<?= HtmlEncode($Grid->Funcion->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Funcion" class="el_Funciones_Grupo_Funcion">
<input type="<?= $Grid->Funcion->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Funcion" id="x<?= $Grid->RowIndex ?>_Funcion" data-table="Funciones_Grupo" data-field="x_Funcion" value="<?= $Grid->Funcion->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Grid->Funcion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Funcion->formatPattern()) ?>"<?= $Grid->Funcion->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Funcion->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Funciones_Grupo_Funcion" class="el_Funciones_Grupo_Funcion">
<span<?= $Grid->Funcion->viewAttributes() ?>>
<?= $Grid->Funcion->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Funcion" data-hidden="1" name="fFunciones_Grupogrid$x<?= $Grid->RowIndex ?>_Funcion" id="fFunciones_Grupogrid$x<?= $Grid->RowIndex ?>_Funcion" value="<?= HtmlEncode($Grid->Funcion->FormValue) ?>">
<input type="hidden" data-table="Funciones_Grupo" data-field="x_Funcion" data-hidden="1" data-old name="fFunciones_Grupogrid$o<?= $Grid->RowIndex ?>_Funcion" id="fFunciones_Grupogrid$o<?= $Grid->RowIndex ?>_Funcion" value="<?= HtmlEncode($Grid->Funcion->OldValue) ?>">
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
loadjs.ready(["fFunciones_Grupogrid","load"], () => fFunciones_Grupogrid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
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
<input type="hidden" name="detailpage" value="fFunciones_Grupogrid">
</div><!-- /.ew-list-form -->
<?php
// Close result set
$Grid->Recordset?->free();
?>
<?php if ($Grid->ShowOtherOptions) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php $Grid->OtherOptions->render("body", "bottom") ?>
</div>
<?php } ?>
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
    ew.addEventHandlers("Funciones_Grupo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
