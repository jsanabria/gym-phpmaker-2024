<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasSalidasList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "list";
var currentForm;
var <?= $Page->FormName ?>;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("<?= $Page->FormName ?>")
        .setPageId("list")
        .setSubmitWithFetch(<?= $Page->UseAjaxActions ? "true" : "false" ?>)
        .setFormKeyCountName("<?= $Page->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["Articulo", [fields.Articulo.visible && fields.Articulo.required ? ew.Validators.required(fields.Articulo.caption) : null], fields.Articulo.isInvalid],
            ["Cantidad_Movimiento", [fields.Cantidad_Movimiento.visible && fields.Cantidad_Movimiento.required ? ew.Validators.required(fields.Cantidad_Movimiento.caption) : null, ew.Validators.float], fields.Cantidad_Movimiento.isInvalid],
            ["Costo_Unidad", [fields.Costo_Unidad.visible && fields.Costo_Unidad.required ? ew.Validators.required(fields.Costo_Unidad.caption) : null, ew.Validators.float], fields.Costo_Unidad.isInvalid],
            ["Costo", [fields.Costo.visible && fields.Costo.required ? ew.Validators.required(fields.Costo.caption) : null, ew.Validators.float], fields.Costo.isInvalid],
            ["Precio_Unidad", [fields.Precio_Unidad.visible && fields.Precio_Unidad.required ? ew.Validators.required(fields.Precio_Unidad.caption) : null, ew.Validators.float], fields.Precio_Unidad.isInvalid],
            ["Precio", [fields.Precio.visible && fields.Precio.required ? ew.Validators.required(fields.Precio.caption) : null, ew.Validators.float], fields.Precio.isInvalid],
            ["Alicuota", [fields.Alicuota.visible && fields.Alicuota.required ? ew.Validators.required(fields.Alicuota.caption) : null, ew.Validators.float], fields.Alicuota.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["Articulo",false],["Cantidad_Movimiento",false],["Costo_Unidad",false],["Costo",false],["Precio_Unidad",false],["Precio",false],["Alicuota",false]];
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
            "Articulo": <?= $Page->Articulo->toClientList($Page) ?>,
        })
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
ew.PREVIEW_SELECTOR ??= ".ew-preview-btn";
ew.PREVIEW_TYPE ??= "row";
ew.PREVIEW_NAV_STYLE ??= "tabs"; // tabs/pills/underline
ew.PREVIEW_MODAL_CLASS ??= "modal modal-fullscreen-sm-down";
ew.PREVIEW_ROW ??= true;
ew.PREVIEW_SINGLE_ROW ??= false;
ew.PREVIEW || ew.ready("head", ew.PATH_BASE + "js/preview.min.js?v=24.16.0", "preview");
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($Page->TotalRecords > 0 && $Page->ExportOptions->visible()) { ?>
<?php $Page->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->ImportOptions->visible()) { ?>
<?php $Page->ImportOptions->render("body") ?>
<?php } ?>
</div>
<?php } ?>
<?php if (!$Page->isExport() || Config("EXPORT_MASTER_RECORD") && $Page->isExport("print")) { ?>
<?php
if ($Page->DbMasterFilter != "" && $Page->getCurrentMasterTable() == "Entradas") {
    if ($Page->MasterRecordExists) {
        include_once "views/EntradasMaster.php";
    }
}
?>
<?php
if ($Page->DbMasterFilter != "" && $Page->getCurrentMasterTable() == "Salidas") {
    if ($Page->MasterRecordExists) {
        include_once "views/SalidasMaster.php";
    }
}
?>
<?php } ?>
<?php if (!$Page->IsModal) { ?>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="list<?= ($Page->TotalRecords == 0 && !$Page->isAdd()) ? " ew-no-record" : "" ?>">
<div id="ew-header-options">
<?php $Page->HeaderOptions?->render("body") ?>
</div>
<div id="ew-list">
<?php if ($Page->TotalRecords > 0 || $Page->CurrentAction) { ?>
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
<?php if (!$Page->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
</div>
<?php } ?>
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Entradas_Salidas">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<?php if ($Page->getCurrentMasterTable() == "Entradas" && $Page->CurrentAction) { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Entradas">
<input type="hidden" name="fk_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->getSessionValue()) ?>">
<input type="hidden" name="fk_Id" value="<?= HtmlEncode($Page->Id_Documento->getSessionValue()) ?>">
<?php } ?>
<?php if ($Page->getCurrentMasterTable() == "Salidas" && $Page->CurrentAction) { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Salidas">
<input type="hidden" name="fk_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->getSessionValue()) ?>">
<input type="hidden" name="fk_Id" value="<?= HtmlEncode($Page->Id_Documento->getSessionValue()) ?>">
<?php } ?>
<div id="gmp_Entradas_Salidas" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Entradas_Salidaslist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Page->RowType = RowType::HEADER;

// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->Articulo->Visible) { // Articulo ?>
        <th data-name="Articulo" class="<?= $Page->Articulo->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Articulo" class="Entradas_Salidas_Articulo"><?= $Page->renderFieldHeader($Page->Articulo) ?></div></th>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <th data-name="Cantidad_Movimiento" class="<?= $Page->Cantidad_Movimiento->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Cantidad_Movimiento" class="Entradas_Salidas_Cantidad_Movimiento"><?= $Page->renderFieldHeader($Page->Cantidad_Movimiento) ?></div></th>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <th data-name="Costo_Unidad" class="<?= $Page->Costo_Unidad->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Costo_Unidad" class="Entradas_Salidas_Costo_Unidad"><?= $Page->renderFieldHeader($Page->Costo_Unidad) ?></div></th>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
        <th data-name="Costo" class="<?= $Page->Costo->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Costo" class="Entradas_Salidas_Costo"><?= $Page->renderFieldHeader($Page->Costo) ?></div></th>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <th data-name="Precio_Unidad" class="<?= $Page->Precio_Unidad->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Precio_Unidad" class="Entradas_Salidas_Precio_Unidad"><?= $Page->renderFieldHeader($Page->Precio_Unidad) ?></div></th>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
        <th data-name="Precio" class="<?= $Page->Precio->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Precio" class="Entradas_Salidas_Precio"><?= $Page->renderFieldHeader($Page->Precio) ?></div></th>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <th data-name="Alicuota" class="<?= $Page->Alicuota->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Alicuota" class="Entradas_Salidas_Alicuota"><?= $Page->renderFieldHeader($Page->Alicuota) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody data-page="<?= $Page->getPageNumber() ?>">
<?php
$Page->setupGrid();
$isInlineAddOrCopy = ($Page->isCopy() || $Page->isAdd());
while ($Page->RecordCount < $Page->StopRecord || $Page->RowIndex === '$rowindex$' || $isInlineAddOrCopy && $Page->RowIndex == 0) {
    if (
        $Page->CurrentRow !== false &&
        $Page->RowIndex !== '$rowindex$' &&
        (!$Page->isGridAdd() || $Page->CurrentMode == "copy") &&
        !($isInlineAddOrCopy && $Page->RowIndex == 0)
    ) {
        $Page->fetch();
    }
    $Page->RecordCount++;
    if ($Page->RecordCount >= $Page->StartRecord) {
        $Page->setupRow();

        // Skip 1) delete row / empty row for confirm page, 2) hidden row
        if (
            $Page->RowAction != "delete" &&
            $Page->RowAction != "insertdelete" &&
            !($Page->RowAction == "insert" && $Page->isConfirm() && $Page->emptyRow()) &&
            $Page->RowAction != "hide"
        ) {
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->Articulo->Visible) { // Articulo ?>
        <td data-name="Articulo"<?= $Page->Articulo->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<div class="input-group flex-nowrap">
    <select
        id="x<?= $Page->RowIndex ?>_Articulo"
        name="x<?= $Page->RowIndex ?>_Articulo"
        class="form-control ew-select<?= $Page->Articulo->isInvalidClass() ?>"
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Articulo"
        data-table="Entradas_Salidas"
        data-field="x_Articulo"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Articulo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Articulo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Articulo->getPlaceHolder()) ?>"
        <?= $Page->Articulo->editAttributes() ?>>
        <?= $Page->Articulo->selectOptionListHtml("x{$Page->RowIndex}_Articulo") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Articulo") && !$Page->Articulo->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x<?= $Page->RowIndex ?>_Articulo" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Articulo->caption() ?>" data-title="<?= $Page->Articulo->caption() ?>" data-ew-action="add-option" data-el="x<?= $Page->RowIndex ?>_Articulo" data-url="<?= GetUrl("ArticuloAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<div class="invalid-feedback"><?= $Page->Articulo->getErrorMessage() ?></div>
<?= $Page->Articulo->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_Articulo") ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_Articulo", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Articulo" };
    if (<?= $Page->FormName ?>.lists.Articulo?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_Articulo", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_Articulo", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas_Salidas.fields.Articulo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Articulo" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Articulo" id="o<?= $Page->RowIndex ?>_Articulo" value="<?= HtmlEncode($Page->Articulo->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<div class="input-group flex-nowrap">
    <select
        id="x<?= $Page->RowIndex ?>_Articulo"
        name="x<?= $Page->RowIndex ?>_Articulo"
        class="form-control ew-select<?= $Page->Articulo->isInvalidClass() ?>"
        data-select2-id="<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Articulo"
        data-table="Entradas_Salidas"
        data-field="x_Articulo"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Articulo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Articulo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Articulo->getPlaceHolder()) ?>"
        <?= $Page->Articulo->editAttributes() ?>>
        <?= $Page->Articulo->selectOptionListHtml("x{$Page->RowIndex}_Articulo") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Articulo") && !$Page->Articulo->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x<?= $Page->RowIndex ?>_Articulo" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Articulo->caption() ?>" data-title="<?= $Page->Articulo->caption() ?>" data-ew-action="add-option" data-el="x<?= $Page->RowIndex ?>_Articulo" data-url="<?= GetUrl("ArticuloAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<div class="invalid-feedback"><?= $Page->Articulo->getErrorMessage() ?></div>
<?= $Page->Articulo->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_Articulo") ?>
<script>
loadjs.ready("<?= $Page->FormName ?>", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_Articulo", selectId: "<?= $Page->FormName ?>_x<?= $Page->RowIndex ?>_Articulo" };
    if (<?= $Page->FormName ?>.lists.Articulo?.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_Articulo", form: "<?= $Page->FormName ?>" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_Articulo", form: "<?= $Page->FormName ?>", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas_Salidas.fields.Articulo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<span<?= $Page->Articulo->viewAttributes() ?>>
<?= $Page->Articulo->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <td data-name="Cantidad_Movimiento"<?= $Page->Cantidad_Movimiento->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<input type="<?= $Page->Cantidad_Movimiento->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Cantidad_Movimiento" id="x<?= $Page->RowIndex ?>_Cantidad_Movimiento" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" value="<?= $Page->Cantidad_Movimiento->EditValue ?>" size="4" placeholder="<?= HtmlEncode($Page->Cantidad_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cantidad_Movimiento->formatPattern()) ?>"<?= $Page->Cantidad_Movimiento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Cantidad_Movimiento->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Cantidad_Movimiento" id="o<?= $Page->RowIndex ?>_Cantidad_Movimiento" value="<?= HtmlEncode($Page->Cantidad_Movimiento->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<input type="<?= $Page->Cantidad_Movimiento->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Cantidad_Movimiento" id="x<?= $Page->RowIndex ?>_Cantidad_Movimiento" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" value="<?= $Page->Cantidad_Movimiento->EditValue ?>" size="4" placeholder="<?= HtmlEncode($Page->Cantidad_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cantidad_Movimiento->formatPattern()) ?>"<?= $Page->Cantidad_Movimiento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Cantidad_Movimiento->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<span<?= $Page->Cantidad_Movimiento->viewAttributes() ?>>
<?= $Page->Cantidad_Movimiento->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <td data-name="Costo_Unidad"<?= $Page->Costo_Unidad->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<input type="<?= $Page->Costo_Unidad->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Costo_Unidad" id="x<?= $Page->RowIndex ?>_Costo_Unidad" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" value="<?= $Page->Costo_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Costo_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo_Unidad->formatPattern()) ?>"<?= $Page->Costo_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Costo_Unidad->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Costo_Unidad" id="o<?= $Page->RowIndex ?>_Costo_Unidad" value="<?= HtmlEncode($Page->Costo_Unidad->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<input type="<?= $Page->Costo_Unidad->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Costo_Unidad" id="x<?= $Page->RowIndex ?>_Costo_Unidad" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" value="<?= $Page->Costo_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Costo_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo_Unidad->formatPattern()) ?>"<?= $Page->Costo_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Costo_Unidad->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<span<?= $Page->Costo_Unidad->viewAttributes() ?>>
<?= $Page->Costo_Unidad->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Costo->Visible) { // Costo ?>
        <td data-name="Costo"<?= $Page->Costo->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<input type="<?= $Page->Costo->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Costo" id="x<?= $Page->RowIndex ?>_Costo" data-table="Entradas_Salidas" data-field="x_Costo" value="<?= $Page->Costo->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Costo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo->formatPattern()) ?>"<?= $Page->Costo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Costo->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Costo" id="o<?= $Page->RowIndex ?>_Costo" value="<?= HtmlEncode($Page->Costo->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<input type="<?= $Page->Costo->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Costo" id="x<?= $Page->RowIndex ?>_Costo" data-table="Entradas_Salidas" data-field="x_Costo" value="<?= $Page->Costo->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Costo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo->formatPattern()) ?>"<?= $Page->Costo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Costo->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<span<?= $Page->Costo->viewAttributes() ?>>
<?= $Page->Costo->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <td data-name="Precio_Unidad"<?= $Page->Precio_Unidad->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<input type="<?= $Page->Precio_Unidad->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Precio_Unidad" id="x<?= $Page->RowIndex ?>_Precio_Unidad" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" value="<?= $Page->Precio_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Precio_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio_Unidad->formatPattern()) ?>"<?= $Page->Precio_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Precio_Unidad->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Precio_Unidad" id="o<?= $Page->RowIndex ?>_Precio_Unidad" value="<?= HtmlEncode($Page->Precio_Unidad->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<input type="<?= $Page->Precio_Unidad->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Precio_Unidad" id="x<?= $Page->RowIndex ?>_Precio_Unidad" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" value="<?= $Page->Precio_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Precio_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio_Unidad->formatPattern()) ?>"<?= $Page->Precio_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Precio_Unidad->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<span<?= $Page->Precio_Unidad->viewAttributes() ?>>
<?= $Page->Precio_Unidad->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Precio->Visible) { // Precio ?>
        <td data-name="Precio"<?= $Page->Precio->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<input type="<?= $Page->Precio->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Precio" id="x<?= $Page->RowIndex ?>_Precio" data-table="Entradas_Salidas" data-field="x_Precio" value="<?= $Page->Precio->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Precio->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio->formatPattern()) ?>"<?= $Page->Precio->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Precio->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Precio" id="o<?= $Page->RowIndex ?>_Precio" value="<?= HtmlEncode($Page->Precio->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<input type="<?= $Page->Precio->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Precio" id="x<?= $Page->RowIndex ?>_Precio" data-table="Entradas_Salidas" data-field="x_Precio" value="<?= $Page->Precio->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Precio->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio->formatPattern()) ?>"<?= $Page->Precio->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Precio->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<span<?= $Page->Precio->viewAttributes() ?>>
<?= $Page->Precio->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <td data-name="Alicuota"<?= $Page->Alicuota->cellAttributes() ?>>
<?php if ($Page->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<input type="<?= $Page->Alicuota->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Alicuota" id="x<?= $Page->RowIndex ?>_Alicuota" data-table="Entradas_Salidas" data-field="x_Alicuota" value="<?= $Page->Alicuota->EditValue ?>" size="6" placeholder="<?= HtmlEncode($Page->Alicuota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Alicuota->formatPattern()) ?>"<?= $Page->Alicuota->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Alicuota->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Alicuota" data-hidden="1" data-old name="o<?= $Page->RowIndex ?>_Alicuota" id="o<?= $Page->RowIndex ?>_Alicuota" value="<?= HtmlEncode($Page->Alicuota->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<input type="<?= $Page->Alicuota->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_Alicuota" id="x<?= $Page->RowIndex ?>_Alicuota" data-table="Entradas_Salidas" data-field="x_Alicuota" value="<?= $Page->Alicuota->EditValue ?>" size="6" placeholder="<?= HtmlEncode($Page->Alicuota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Alicuota->formatPattern()) ?>"<?= $Page->Alicuota->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Alicuota->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<span<?= $Page->Alicuota->viewAttributes() ?>>
<?= $Page->Alicuota->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php if ($Page->RowType == RowType::ADD || $Page->RowType == RowType::EDIT) { ?>
<script data-rowindex="<?= $Page->RowIndex ?>">
loadjs.ready(["<?= $Page->FormName ?>","load"], () => <?= $Page->FormName ?>.updateLists(<?= $Page->RowIndex ?><?= $Page->isAdd() || $Page->isEdit() || $Page->isCopy() || $Page->RowIndex === '$rowindex$' ? ", true" : "" ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking

    // Reset for template row
    if ($Page->RowIndex === '$rowindex$') {
        $Page->RowIndex = 0;
    }
    // Reset inline add/copy row
    if (($Page->isCopy() || $Page->isAdd()) && $Page->RowIndex == 0) {
        $Page->RowIndex = 1;
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
<?php if ($Page->isGridAdd()) { ?>
<input type="hidden" name="action" id="action" value="gridinsert">
<input type="hidden" name="<?= $Page->FormKeyCountName ?>" id="<?= $Page->FormKeyCountName ?>" value="<?= $Page->KeyCount ?>">
<?= $Page->MultiSelectKey ?>
<?php } ?>
<?php if ($Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<?php if ($Page->isGridEdit()) { ?>
<input type="hidden" name="action" id="action" value="gridupdate">
<?php } elseif ($Page->isMultiEdit()) { ?>
<input type="hidden" name="action" id="action" value="multiupdate">
<?php } ?>
<input type="hidden" name="<?= $Page->FormKeyCountName ?>" id="<?= $Page->FormKeyCountName ?>" value="<?= $Page->KeyCount ?>">
<?= $Page->MultiSelectKey ?>
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$Page->CurrentAction && !$Page->UseAjaxActions) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close result set
$Page->Recordset?->free();
?>
<?php if (!$Page->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
</div>
<div id="ew-footer-options">
<?php $Page->FooterOptions?->render("body") ?>
</div>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("Entradas_Salidas");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
