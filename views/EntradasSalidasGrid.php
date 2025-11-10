<?php

namespace PHPMaker2024\Gym;

// Set up and run Grid object
$Grid = Container("EntradasSalidasGrid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fEntradas_Salidasgrid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Salidasgrid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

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
            "Articulo": <?= $Grid->Articulo->toClientList($Grid) ?>,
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
<div id="fEntradas_Salidasgrid" class="ew-form ew-list-form">
<div id="gmp_Entradas_Salidas" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_Entradas_Salidasgrid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Grid->Articulo->Visible) { // Articulo ?>
        <th data-name="Articulo" class="<?= $Grid->Articulo->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Articulo" class="Entradas_Salidas_Articulo"><?= $Grid->renderFieldHeader($Grid->Articulo) ?></div></th>
<?php } ?>
<?php if ($Grid->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <th data-name="Cantidad_Movimiento" class="<?= $Grid->Cantidad_Movimiento->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Cantidad_Movimiento" class="Entradas_Salidas_Cantidad_Movimiento"><?= $Grid->renderFieldHeader($Grid->Cantidad_Movimiento) ?></div></th>
<?php } ?>
<?php if ($Grid->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <th data-name="Costo_Unidad" class="<?= $Grid->Costo_Unidad->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Costo_Unidad" class="Entradas_Salidas_Costo_Unidad"><?= $Grid->renderFieldHeader($Grid->Costo_Unidad) ?></div></th>
<?php } ?>
<?php if ($Grid->Costo->Visible) { // Costo ?>
        <th data-name="Costo" class="<?= $Grid->Costo->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Costo" class="Entradas_Salidas_Costo"><?= $Grid->renderFieldHeader($Grid->Costo) ?></div></th>
<?php } ?>
<?php if ($Grid->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <th data-name="Precio_Unidad" class="<?= $Grid->Precio_Unidad->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Precio_Unidad" class="Entradas_Salidas_Precio_Unidad"><?= $Grid->renderFieldHeader($Grid->Precio_Unidad) ?></div></th>
<?php } ?>
<?php if ($Grid->Precio->Visible) { // Precio ?>
        <th data-name="Precio" class="<?= $Grid->Precio->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Precio" class="Entradas_Salidas_Precio"><?= $Grid->renderFieldHeader($Grid->Precio) ?></div></th>
<?php } ?>
<?php if ($Grid->Alicuota->Visible) { // Alicuota ?>
        <th data-name="Alicuota" class="<?= $Grid->Alicuota->headerCellClass() ?>"><div id="elh_Entradas_Salidas_Alicuota" class="Entradas_Salidas_Alicuota"><?= $Grid->renderFieldHeader($Grid->Alicuota) ?></div></th>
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
    <?php if ($Grid->Articulo->Visible) { // Articulo ?>
        <td data-name="Articulo"<?= $Grid->Articulo->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<div class="input-group flex-nowrap">
    <select
        id="x<?= $Grid->RowIndex ?>_Articulo"
        name="x<?= $Grid->RowIndex ?>_Articulo"
        class="form-control ew-select<?= $Grid->Articulo->isInvalidClass() ?>"
        data-select2-id="fEntradas_Salidasgrid_x<?= $Grid->RowIndex ?>_Articulo"
        data-table="Entradas_Salidas"
        data-field="x_Articulo"
        data-caption="<?= HtmlEncode(RemoveHtml($Grid->Articulo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Grid->Articulo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->Articulo->getPlaceHolder()) ?>"
        <?= $Grid->Articulo->editAttributes() ?>>
        <?= $Grid->Articulo->selectOptionListHtml("x{$Grid->RowIndex}_Articulo") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Articulo") && !$Grid->Articulo->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x<?= $Grid->RowIndex ?>_Articulo" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Grid->Articulo->caption() ?>" data-title="<?= $Grid->Articulo->caption() ?>" data-ew-action="add-option" data-el="x<?= $Grid->RowIndex ?>_Articulo" data-url="<?= GetUrl("ArticuloAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<div class="invalid-feedback"><?= $Grid->Articulo->getErrorMessage() ?></div>
<?= $Grid->Articulo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Articulo") ?>
<script>
loadjs.ready("fEntradas_Salidasgrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_Articulo", selectId: "fEntradas_Salidasgrid_x<?= $Grid->RowIndex ?>_Articulo" };
    if (fEntradas_Salidasgrid.lists.Articulo?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_Articulo", form: "fEntradas_Salidasgrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_Articulo", form: "fEntradas_Salidasgrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas_Salidas.fields.Articulo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Articulo" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Articulo" id="o<?= $Grid->RowIndex ?>_Articulo" value="<?= HtmlEncode($Grid->Articulo->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<div class="input-group flex-nowrap">
    <select
        id="x<?= $Grid->RowIndex ?>_Articulo"
        name="x<?= $Grid->RowIndex ?>_Articulo"
        class="form-control ew-select<?= $Grid->Articulo->isInvalidClass() ?>"
        data-select2-id="fEntradas_Salidasgrid_x<?= $Grid->RowIndex ?>_Articulo"
        data-table="Entradas_Salidas"
        data-field="x_Articulo"
        data-caption="<?= HtmlEncode(RemoveHtml($Grid->Articulo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Grid->Articulo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->Articulo->getPlaceHolder()) ?>"
        <?= $Grid->Articulo->editAttributes() ?>>
        <?= $Grid->Articulo->selectOptionListHtml("x{$Grid->RowIndex}_Articulo") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Articulo") && !$Grid->Articulo->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x<?= $Grid->RowIndex ?>_Articulo" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Grid->Articulo->caption() ?>" data-title="<?= $Grid->Articulo->caption() ?>" data-ew-action="add-option" data-el="x<?= $Grid->RowIndex ?>_Articulo" data-url="<?= GetUrl("ArticuloAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<div class="invalid-feedback"><?= $Grid->Articulo->getErrorMessage() ?></div>
<?= $Grid->Articulo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Articulo") ?>
<script>
loadjs.ready("fEntradas_Salidasgrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_Articulo", selectId: "fEntradas_Salidasgrid_x<?= $Grid->RowIndex ?>_Articulo" };
    if (fEntradas_Salidasgrid.lists.Articulo?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_Articulo", form: "fEntradas_Salidasgrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_Articulo", form: "fEntradas_Salidasgrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas_Salidas.fields.Articulo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Articulo" class="el_Entradas_Salidas_Articulo">
<span<?= $Grid->Articulo->viewAttributes() ?>>
<?= $Grid->Articulo->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Articulo" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Articulo" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Articulo" value="<?= HtmlEncode($Grid->Articulo->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Articulo" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Articulo" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Articulo" value="<?= HtmlEncode($Grid->Articulo->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <td data-name="Cantidad_Movimiento"<?= $Grid->Cantidad_Movimiento->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<input type="<?= $Grid->Cantidad_Movimiento->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" id="x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" value="<?= $Grid->Cantidad_Movimiento->EditValue ?>" size="4" placeholder="<?= HtmlEncode($Grid->Cantidad_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Cantidad_Movimiento->formatPattern()) ?>"<?= $Grid->Cantidad_Movimiento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Cantidad_Movimiento->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Cantidad_Movimiento" id="o<?= $Grid->RowIndex ?>_Cantidad_Movimiento" value="<?= HtmlEncode($Grid->Cantidad_Movimiento->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<input type="<?= $Grid->Cantidad_Movimiento->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" id="x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" value="<?= $Grid->Cantidad_Movimiento->EditValue ?>" size="4" placeholder="<?= HtmlEncode($Grid->Cantidad_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Cantidad_Movimiento->formatPattern()) ?>"<?= $Grid->Cantidad_Movimiento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Cantidad_Movimiento->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Cantidad_Movimiento" class="el_Entradas_Salidas_Cantidad_Movimiento">
<span<?= $Grid->Cantidad_Movimiento->viewAttributes() ?>>
<?= $Grid->Cantidad_Movimiento->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Cantidad_Movimiento" value="<?= HtmlEncode($Grid->Cantidad_Movimiento->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Cantidad_Movimiento" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Cantidad_Movimiento" value="<?= HtmlEncode($Grid->Cantidad_Movimiento->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <td data-name="Costo_Unidad"<?= $Grid->Costo_Unidad->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<input type="<?= $Grid->Costo_Unidad->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Costo_Unidad" id="x<?= $Grid->RowIndex ?>_Costo_Unidad" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" value="<?= $Grid->Costo_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Costo_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Costo_Unidad->formatPattern()) ?>"<?= $Grid->Costo_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Costo_Unidad->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Costo_Unidad" id="o<?= $Grid->RowIndex ?>_Costo_Unidad" value="<?= HtmlEncode($Grid->Costo_Unidad->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<input type="<?= $Grid->Costo_Unidad->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Costo_Unidad" id="x<?= $Grid->RowIndex ?>_Costo_Unidad" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" value="<?= $Grid->Costo_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Costo_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Costo_Unidad->formatPattern()) ?>"<?= $Grid->Costo_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Costo_Unidad->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo_Unidad" class="el_Entradas_Salidas_Costo_Unidad">
<span<?= $Grid->Costo_Unidad->viewAttributes() ?>>
<?= $Grid->Costo_Unidad->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Costo_Unidad" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Costo_Unidad" value="<?= HtmlEncode($Grid->Costo_Unidad->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Costo_Unidad" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Costo_Unidad" value="<?= HtmlEncode($Grid->Costo_Unidad->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Costo->Visible) { // Costo ?>
        <td data-name="Costo"<?= $Grid->Costo->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<input type="<?= $Grid->Costo->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Costo" id="x<?= $Grid->RowIndex ?>_Costo" data-table="Entradas_Salidas" data-field="x_Costo" value="<?= $Grid->Costo->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Costo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Costo->formatPattern()) ?>"<?= $Grid->Costo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Costo->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Costo" id="o<?= $Grid->RowIndex ?>_Costo" value="<?= HtmlEncode($Grid->Costo->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<input type="<?= $Grid->Costo->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Costo" id="x<?= $Grid->RowIndex ?>_Costo" data-table="Entradas_Salidas" data-field="x_Costo" value="<?= $Grid->Costo->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Costo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Costo->formatPattern()) ?>"<?= $Grid->Costo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Costo->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Costo" class="el_Entradas_Salidas_Costo">
<span<?= $Grid->Costo->viewAttributes() ?>>
<?= $Grid->Costo->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Costo" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Costo" value="<?= HtmlEncode($Grid->Costo->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Costo" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Costo" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Costo" value="<?= HtmlEncode($Grid->Costo->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <td data-name="Precio_Unidad"<?= $Grid->Precio_Unidad->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<input type="<?= $Grid->Precio_Unidad->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Precio_Unidad" id="x<?= $Grid->RowIndex ?>_Precio_Unidad" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" value="<?= $Grid->Precio_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Precio_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Precio_Unidad->formatPattern()) ?>"<?= $Grid->Precio_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Precio_Unidad->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Precio_Unidad" id="o<?= $Grid->RowIndex ?>_Precio_Unidad" value="<?= HtmlEncode($Grid->Precio_Unidad->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<input type="<?= $Grid->Precio_Unidad->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Precio_Unidad" id="x<?= $Grid->RowIndex ?>_Precio_Unidad" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" value="<?= $Grid->Precio_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Precio_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Precio_Unidad->formatPattern()) ?>"<?= $Grid->Precio_Unidad->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Precio_Unidad->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio_Unidad" class="el_Entradas_Salidas_Precio_Unidad">
<span<?= $Grid->Precio_Unidad->viewAttributes() ?>>
<?= $Grid->Precio_Unidad->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Precio_Unidad" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Precio_Unidad" value="<?= HtmlEncode($Grid->Precio_Unidad->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Precio_Unidad" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Precio_Unidad" value="<?= HtmlEncode($Grid->Precio_Unidad->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Precio->Visible) { // Precio ?>
        <td data-name="Precio"<?= $Grid->Precio->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<input type="<?= $Grid->Precio->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Precio" id="x<?= $Grid->RowIndex ?>_Precio" data-table="Entradas_Salidas" data-field="x_Precio" value="<?= $Grid->Precio->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Precio->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Precio->formatPattern()) ?>"<?= $Grid->Precio->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Precio->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Precio" id="o<?= $Grid->RowIndex ?>_Precio" value="<?= HtmlEncode($Grid->Precio->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<input type="<?= $Grid->Precio->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Precio" id="x<?= $Grid->RowIndex ?>_Precio" data-table="Entradas_Salidas" data-field="x_Precio" value="<?= $Grid->Precio->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Grid->Precio->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Precio->formatPattern()) ?>"<?= $Grid->Precio->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Precio->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Precio" class="el_Entradas_Salidas_Precio">
<span<?= $Grid->Precio->viewAttributes() ?>>
<?= $Grid->Precio->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Precio" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Precio" value="<?= HtmlEncode($Grid->Precio->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Precio" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Precio" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Precio" value="<?= HtmlEncode($Grid->Precio->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Alicuota->Visible) { // Alicuota ?>
        <td data-name="Alicuota"<?= $Grid->Alicuota->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<input type="<?= $Grid->Alicuota->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Alicuota" id="x<?= $Grid->RowIndex ?>_Alicuota" data-table="Entradas_Salidas" data-field="x_Alicuota" value="<?= $Grid->Alicuota->EditValue ?>" size="6" placeholder="<?= HtmlEncode($Grid->Alicuota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Alicuota->formatPattern()) ?>"<?= $Grid->Alicuota->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Alicuota->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Alicuota" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Alicuota" id="o<?= $Grid->RowIndex ?>_Alicuota" value="<?= HtmlEncode($Grid->Alicuota->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<input type="<?= $Grid->Alicuota->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Alicuota" id="x<?= $Grid->RowIndex ?>_Alicuota" data-table="Entradas_Salidas" data-field="x_Alicuota" value="<?= $Grid->Alicuota->EditValue ?>" size="6" placeholder="<?= HtmlEncode($Grid->Alicuota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Alicuota->formatPattern()) ?>"<?= $Grid->Alicuota->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Alicuota->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Entradas_Salidas_Alicuota" class="el_Entradas_Salidas_Alicuota">
<span<?= $Grid->Alicuota->viewAttributes() ?>>
<?= $Grid->Alicuota->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Alicuota" data-hidden="1" name="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Alicuota" id="fEntradas_Salidasgrid$x<?= $Grid->RowIndex ?>_Alicuota" value="<?= HtmlEncode($Grid->Alicuota->FormValue) ?>">
<input type="hidden" data-table="Entradas_Salidas" data-field="x_Alicuota" data-hidden="1" data-old name="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Alicuota" id="fEntradas_Salidasgrid$o<?= $Grid->RowIndex ?>_Alicuota" value="<?= HtmlEncode($Grid->Alicuota->OldValue) ?>">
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
loadjs.ready(["fEntradas_Salidasgrid","load"], () => fEntradas_Salidasgrid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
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
<input type="hidden" name="detailpage" value="fEntradas_Salidasgrid">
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
    ew.addEventHandlers("Entradas_Salidas");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
