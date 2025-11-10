<?php

namespace PHPMaker2024\Gym;

// Set up and run Grid object
$Grid = Container("SalidasPagosGrid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fSalidas_Pagosgrid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { Salidas_Pagos: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fSalidas_Pagosgrid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["Salida", [fields.Salida.visible && fields.Salida.required ? ew.Validators.required(fields.Salida.caption) : null, ew.Validators.integer], fields.Salida.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null, ew.Validators.integer], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null, ew.Validators.float], fields.Tasa_USD.isInvalid],
            ["Monto_USD", [fields.Monto_USD.visible && fields.Monto_USD.required ? ew.Validators.required(fields.Monto_USD.caption) : null, ew.Validators.float], fields.Monto_USD.isInvalid],
            ["Banco", [fields.Banco.visible && fields.Banco.required ? ew.Validators.required(fields.Banco.caption) : null], fields.Banco.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["Salida",false],["Metodo_Pago",false],["Referencia",false],["Monto_Moneda",false],["Moneda",false],["Tasa_Moneda",false],["Monto_Bs",false],["Tasa_USD",false],["Monto_USD",false],["Banco",false]];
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
            "Metodo_Pago": <?= $Grid->Metodo_Pago->toClientList($Grid) ?>,
            "Banco": <?= $Grid->Banco->toClientList($Grid) ?>,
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
<div id="fSalidas_Pagosgrid" class="ew-form ew-list-form">
<div id="gmp_Salidas_Pagos" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_Salidas_Pagosgrid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Grid->Salida->Visible) { // Salida ?>
        <th data-name="Salida" class="<?= $Grid->Salida->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Salida" class="Salidas_Pagos_Salida"><?= $Grid->renderFieldHeader($Grid->Salida) ?></div></th>
<?php } ?>
<?php if ($Grid->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th data-name="Metodo_Pago" class="<?= $Grid->Metodo_Pago->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Metodo_Pago" class="Salidas_Pagos_Metodo_Pago"><?= $Grid->renderFieldHeader($Grid->Metodo_Pago) ?></div></th>
<?php } ?>
<?php if ($Grid->Referencia->Visible) { // Referencia ?>
        <th data-name="Referencia" class="<?= $Grid->Referencia->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Referencia" class="Salidas_Pagos_Referencia"><?= $Grid->renderFieldHeader($Grid->Referencia) ?></div></th>
<?php } ?>
<?php if ($Grid->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <th data-name="Monto_Moneda" class="<?= $Grid->Monto_Moneda->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Monto_Moneda" class="Salidas_Pagos_Monto_Moneda"><?= $Grid->renderFieldHeader($Grid->Monto_Moneda) ?></div></th>
<?php } ?>
<?php if ($Grid->Moneda->Visible) { // Moneda ?>
        <th data-name="Moneda" class="<?= $Grid->Moneda->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Moneda" class="Salidas_Pagos_Moneda"><?= $Grid->renderFieldHeader($Grid->Moneda) ?></div></th>
<?php } ?>
<?php if ($Grid->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <th data-name="Tasa_Moneda" class="<?= $Grid->Tasa_Moneda->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Tasa_Moneda" class="Salidas_Pagos_Tasa_Moneda"><?= $Grid->renderFieldHeader($Grid->Tasa_Moneda) ?></div></th>
<?php } ?>
<?php if ($Grid->Monto_Bs->Visible) { // Monto_Bs ?>
        <th data-name="Monto_Bs" class="<?= $Grid->Monto_Bs->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Monto_Bs" class="Salidas_Pagos_Monto_Bs"><?= $Grid->renderFieldHeader($Grid->Monto_Bs) ?></div></th>
<?php } ?>
<?php if ($Grid->Tasa_USD->Visible) { // Tasa_USD ?>
        <th data-name="Tasa_USD" class="<?= $Grid->Tasa_USD->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Tasa_USD" class="Salidas_Pagos_Tasa_USD"><?= $Grid->renderFieldHeader($Grid->Tasa_USD) ?></div></th>
<?php } ?>
<?php if ($Grid->Monto_USD->Visible) { // Monto_USD ?>
        <th data-name="Monto_USD" class="<?= $Grid->Monto_USD->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Monto_USD" class="Salidas_Pagos_Monto_USD"><?= $Grid->renderFieldHeader($Grid->Monto_USD) ?></div></th>
<?php } ?>
<?php if ($Grid->Banco->Visible) { // Banco ?>
        <th data-name="Banco" class="<?= $Grid->Banco->headerCellClass() ?>"><div id="elh_Salidas_Pagos_Banco" class="Salidas_Pagos_Banco"><?= $Grid->renderFieldHeader($Grid->Banco) ?></div></th>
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
    <?php if ($Grid->Salida->Visible) { // Salida ?>
        <td data-name="Salida"<?= $Grid->Salida->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<?php if ($Grid->Salida->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Salida" class="el_Salidas_Pagos_Salida">
<span<?= $Grid->Salida->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Grid->Salida->getDisplayValue($Grid->Salida->ViewValue))) ?>"></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_Salida" name="x<?= $Grid->RowIndex ?>_Salida" value="<?= HtmlEncode($Grid->Salida->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Salida" class="el_Salidas_Pagos_Salida">
<input type="<?= $Grid->Salida->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Salida" id="x<?= $Grid->RowIndex ?>_Salida" data-table="Salidas_Pagos" data-field="x_Salida" value="<?= $Grid->Salida->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Salida->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Salida->formatPattern()) ?>"<?= $Grid->Salida->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Salida->getErrorMessage() ?></div>
</span>
<?php } ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Salida" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Salida" id="o<?= $Grid->RowIndex ?>_Salida" value="<?= HtmlEncode($Grid->Salida->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php if ($Grid->Salida->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Salida" class="el_Salidas_Pagos_Salida">
<span<?= $Grid->Salida->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Grid->Salida->getDisplayValue($Grid->Salida->ViewValue))) ?>"></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_Salida" name="x<?= $Grid->RowIndex ?>_Salida" value="<?= HtmlEncode($Grid->Salida->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Salida" class="el_Salidas_Pagos_Salida">
<input type="<?= $Grid->Salida->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Salida" id="x<?= $Grid->RowIndex ?>_Salida" data-table="Salidas_Pagos" data-field="x_Salida" value="<?= $Grid->Salida->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Salida->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Salida->formatPattern()) ?>"<?= $Grid->Salida->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Salida->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Salida" class="el_Salidas_Pagos_Salida">
<span<?= $Grid->Salida->viewAttributes() ?>>
<?= $Grid->Salida->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Salida" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Salida" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Salida" value="<?= HtmlEncode($Grid->Salida->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Salida" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Salida" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Salida" value="<?= HtmlEncode($Grid->Salida->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <td data-name="Metodo_Pago"<?= $Grid->Metodo_Pago->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Metodo_Pago" class="el_Salidas_Pagos_Metodo_Pago">
<?php
if (IsRTL()) {
    $Grid->Metodo_Pago->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_Metodo_Pago" class="ew-auto-suggest">
    <input type="<?= $Grid->Metodo_Pago->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" id="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= RemoveHtml($Grid->Metodo_Pago->EditValue) ?>" autocomplete="off" size="30" placeholder="<?= HtmlEncode($Grid->Metodo_Pago->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Metodo_Pago->formatPattern()) ?>"<?= $Grid->Metodo_Pago->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="Salidas_Pagos" data-field="x_Metodo_Pago" data-input="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" data-value-separator="<?= $Grid->Metodo_Pago->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_Metodo_Pago" id="x<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= HtmlEncode($Grid->Metodo_Pago->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->Metodo_Pago->getErrorMessage() ?></div>
<script>
loadjs.ready("fSalidas_Pagosgrid", function() {
    fSalidas_Pagosgrid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_Metodo_Pago","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->Metodo_Pago->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Salidas_Pagos.fields.Metodo_Pago.autoSuggestOptions));
});
</script>
<?= $Grid->Metodo_Pago->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Metodo_Pago") ?>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Metodo_Pago" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Metodo_Pago" id="o<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= HtmlEncode($Grid->Metodo_Pago->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Metodo_Pago" class="el_Salidas_Pagos_Metodo_Pago">
<?php
if (IsRTL()) {
    $Grid->Metodo_Pago->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_Metodo_Pago" class="ew-auto-suggest">
    <input type="<?= $Grid->Metodo_Pago->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" id="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= RemoveHtml($Grid->Metodo_Pago->EditValue) ?>" autocomplete="off" size="30" placeholder="<?= HtmlEncode($Grid->Metodo_Pago->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Metodo_Pago->formatPattern()) ?>"<?= $Grid->Metodo_Pago->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="Salidas_Pagos" data-field="x_Metodo_Pago" data-input="sv_x<?= $Grid->RowIndex ?>_Metodo_Pago" data-value-separator="<?= $Grid->Metodo_Pago->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_Metodo_Pago" id="x<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= HtmlEncode($Grid->Metodo_Pago->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->Metodo_Pago->getErrorMessage() ?></div>
<script>
loadjs.ready("fSalidas_Pagosgrid", function() {
    fSalidas_Pagosgrid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_Metodo_Pago","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->Metodo_Pago->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Salidas_Pagos.fields.Metodo_Pago.autoSuggestOptions));
});
</script>
<?= $Grid->Metodo_Pago->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Metodo_Pago") ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Metodo_Pago" class="el_Salidas_Pagos_Metodo_Pago">
<span<?= $Grid->Metodo_Pago->viewAttributes() ?>>
<?= $Grid->Metodo_Pago->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Metodo_Pago" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Metodo_Pago" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= HtmlEncode($Grid->Metodo_Pago->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Metodo_Pago" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Metodo_Pago" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Metodo_Pago" value="<?= HtmlEncode($Grid->Metodo_Pago->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Referencia->Visible) { // Referencia ?>
        <td data-name="Referencia"<?= $Grid->Referencia->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Referencia" class="el_Salidas_Pagos_Referencia">
<input type="<?= $Grid->Referencia->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Referencia" id="x<?= $Grid->RowIndex ?>_Referencia" data-table="Salidas_Pagos" data-field="x_Referencia" value="<?= $Grid->Referencia->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Grid->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Referencia->formatPattern()) ?>"<?= $Grid->Referencia->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Referencia->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Referencia" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Referencia" id="o<?= $Grid->RowIndex ?>_Referencia" value="<?= HtmlEncode($Grid->Referencia->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Referencia" class="el_Salidas_Pagos_Referencia">
<input type="<?= $Grid->Referencia->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Referencia" id="x<?= $Grid->RowIndex ?>_Referencia" data-table="Salidas_Pagos" data-field="x_Referencia" value="<?= $Grid->Referencia->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Grid->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Referencia->formatPattern()) ?>"<?= $Grid->Referencia->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Referencia->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Referencia" class="el_Salidas_Pagos_Referencia">
<span<?= $Grid->Referencia->viewAttributes() ?>>
<?= $Grid->Referencia->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Referencia" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Referencia" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Referencia" value="<?= HtmlEncode($Grid->Referencia->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Referencia" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Referencia" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Referencia" value="<?= HtmlEncode($Grid->Referencia->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <td data-name="Monto_Moneda"<?= $Grid->Monto_Moneda->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Moneda" class="el_Salidas_Pagos_Monto_Moneda">
<input type="<?= $Grid->Monto_Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_Moneda" id="x<?= $Grid->RowIndex ?>_Monto_Moneda" data-table="Salidas_Pagos" data-field="x_Monto_Moneda" value="<?= $Grid->Monto_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_Moneda->formatPattern()) ?>"<?= $Grid->Monto_Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_Moneda->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Moneda" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Monto_Moneda" id="o<?= $Grid->RowIndex ?>_Monto_Moneda" value="<?= HtmlEncode($Grid->Monto_Moneda->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Moneda" class="el_Salidas_Pagos_Monto_Moneda">
<input type="<?= $Grid->Monto_Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_Moneda" id="x<?= $Grid->RowIndex ?>_Monto_Moneda" data-table="Salidas_Pagos" data-field="x_Monto_Moneda" value="<?= $Grid->Monto_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_Moneda->formatPattern()) ?>"<?= $Grid->Monto_Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_Moneda->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Moneda" class="el_Salidas_Pagos_Monto_Moneda">
<span<?= $Grid->Monto_Moneda->viewAttributes() ?>>
<?= $Grid->Monto_Moneda->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Moneda" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_Moneda" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_Moneda" value="<?= HtmlEncode($Grid->Monto_Moneda->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Moneda" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_Moneda" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_Moneda" value="<?= HtmlEncode($Grid->Monto_Moneda->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Moneda->Visible) { // Moneda ?>
        <td data-name="Moneda"<?= $Grid->Moneda->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Moneda" class="el_Salidas_Pagos_Moneda">
<input type="<?= $Grid->Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Moneda" id="x<?= $Grid->RowIndex ?>_Moneda" data-table="Salidas_Pagos" data-field="x_Moneda" value="<?= $Grid->Moneda->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Grid->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Moneda->formatPattern()) ?>"<?= $Grid->Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Moneda->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Moneda" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Moneda" id="o<?= $Grid->RowIndex ?>_Moneda" value="<?= HtmlEncode($Grid->Moneda->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Moneda" class="el_Salidas_Pagos_Moneda">
<input type="<?= $Grid->Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Moneda" id="x<?= $Grid->RowIndex ?>_Moneda" data-table="Salidas_Pagos" data-field="x_Moneda" value="<?= $Grid->Moneda->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Grid->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Moneda->formatPattern()) ?>"<?= $Grid->Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Moneda->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Moneda" class="el_Salidas_Pagos_Moneda">
<span<?= $Grid->Moneda->viewAttributes() ?>>
<?= $Grid->Moneda->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Moneda" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Moneda" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Moneda" value="<?= HtmlEncode($Grid->Moneda->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Moneda" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Moneda" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Moneda" value="<?= HtmlEncode($Grid->Moneda->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <td data-name="Tasa_Moneda"<?= $Grid->Tasa_Moneda->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_Moneda" class="el_Salidas_Pagos_Tasa_Moneda">
<input type="<?= $Grid->Tasa_Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Tasa_Moneda" id="x<?= $Grid->RowIndex ?>_Tasa_Moneda" data-table="Salidas_Pagos" data-field="x_Tasa_Moneda" value="<?= $Grid->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Tasa_Moneda->formatPattern()) ?>"<?= $Grid->Tasa_Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Tasa_Moneda->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_Moneda" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Tasa_Moneda" id="o<?= $Grid->RowIndex ?>_Tasa_Moneda" value="<?= HtmlEncode($Grid->Tasa_Moneda->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_Moneda" class="el_Salidas_Pagos_Tasa_Moneda">
<input type="<?= $Grid->Tasa_Moneda->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Tasa_Moneda" id="x<?= $Grid->RowIndex ?>_Tasa_Moneda" data-table="Salidas_Pagos" data-field="x_Tasa_Moneda" value="<?= $Grid->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Tasa_Moneda->formatPattern()) ?>"<?= $Grid->Tasa_Moneda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Tasa_Moneda->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_Moneda" class="el_Salidas_Pagos_Tasa_Moneda">
<span<?= $Grid->Tasa_Moneda->viewAttributes() ?>>
<?= $Grid->Tasa_Moneda->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_Moneda" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Tasa_Moneda" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Tasa_Moneda" value="<?= HtmlEncode($Grid->Tasa_Moneda->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_Moneda" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Tasa_Moneda" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Tasa_Moneda" value="<?= HtmlEncode($Grid->Tasa_Moneda->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Monto_Bs->Visible) { // Monto_Bs ?>
        <td data-name="Monto_Bs"<?= $Grid->Monto_Bs->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Bs" class="el_Salidas_Pagos_Monto_Bs">
<input type="<?= $Grid->Monto_Bs->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_Bs" id="x<?= $Grid->RowIndex ?>_Monto_Bs" data-table="Salidas_Pagos" data-field="x_Monto_Bs" value="<?= $Grid->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_Bs->formatPattern()) ?>"<?= $Grid->Monto_Bs->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_Bs->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Bs" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Monto_Bs" id="o<?= $Grid->RowIndex ?>_Monto_Bs" value="<?= HtmlEncode($Grid->Monto_Bs->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Bs" class="el_Salidas_Pagos_Monto_Bs">
<input type="<?= $Grid->Monto_Bs->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_Bs" id="x<?= $Grid->RowIndex ?>_Monto_Bs" data-table="Salidas_Pagos" data-field="x_Monto_Bs" value="<?= $Grid->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_Bs->formatPattern()) ?>"<?= $Grid->Monto_Bs->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_Bs->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_Bs" class="el_Salidas_Pagos_Monto_Bs">
<span<?= $Grid->Monto_Bs->viewAttributes() ?>>
<?= $Grid->Monto_Bs->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Bs" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_Bs" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_Bs" value="<?= HtmlEncode($Grid->Monto_Bs->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_Bs" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_Bs" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_Bs" value="<?= HtmlEncode($Grid->Monto_Bs->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Tasa_USD->Visible) { // Tasa_USD ?>
        <td data-name="Tasa_USD"<?= $Grid->Tasa_USD->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_USD" class="el_Salidas_Pagos_Tasa_USD">
<input type="<?= $Grid->Tasa_USD->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Tasa_USD" id="x<?= $Grid->RowIndex ?>_Tasa_USD" data-table="Salidas_Pagos" data-field="x_Tasa_USD" value="<?= $Grid->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Tasa_USD->formatPattern()) ?>"<?= $Grid->Tasa_USD->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Tasa_USD->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_USD" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Tasa_USD" id="o<?= $Grid->RowIndex ?>_Tasa_USD" value="<?= HtmlEncode($Grid->Tasa_USD->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_USD" class="el_Salidas_Pagos_Tasa_USD">
<input type="<?= $Grid->Tasa_USD->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Tasa_USD" id="x<?= $Grid->RowIndex ?>_Tasa_USD" data-table="Salidas_Pagos" data-field="x_Tasa_USD" value="<?= $Grid->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Tasa_USD->formatPattern()) ?>"<?= $Grid->Tasa_USD->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Tasa_USD->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Tasa_USD" class="el_Salidas_Pagos_Tasa_USD">
<span<?= $Grid->Tasa_USD->viewAttributes() ?>>
<?= $Grid->Tasa_USD->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_USD" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Tasa_USD" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Tasa_USD" value="<?= HtmlEncode($Grid->Tasa_USD->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Tasa_USD" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Tasa_USD" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Tasa_USD" value="<?= HtmlEncode($Grid->Tasa_USD->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Monto_USD->Visible) { // Monto_USD ?>
        <td data-name="Monto_USD"<?= $Grid->Monto_USD->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_USD" class="el_Salidas_Pagos_Monto_USD">
<input type="<?= $Grid->Monto_USD->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_USD" id="x<?= $Grid->RowIndex ?>_Monto_USD" data-table="Salidas_Pagos" data-field="x_Monto_USD" value="<?= $Grid->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_USD->formatPattern()) ?>"<?= $Grid->Monto_USD->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_USD->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_USD" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Monto_USD" id="o<?= $Grid->RowIndex ?>_Monto_USD" value="<?= HtmlEncode($Grid->Monto_USD->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_USD" class="el_Salidas_Pagos_Monto_USD">
<input type="<?= $Grid->Monto_USD->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_Monto_USD" id="x<?= $Grid->RowIndex ?>_Monto_USD" data-table="Salidas_Pagos" data-field="x_Monto_USD" value="<?= $Grid->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Monto_USD->formatPattern()) ?>"<?= $Grid->Monto_USD->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->Monto_USD->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Monto_USD" class="el_Salidas_Pagos_Monto_USD">
<span<?= $Grid->Monto_USD->viewAttributes() ?>>
<?= $Grid->Monto_USD->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_USD" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_USD" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Monto_USD" value="<?= HtmlEncode($Grid->Monto_USD->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Monto_USD" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_USD" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Monto_USD" value="<?= HtmlEncode($Grid->Monto_USD->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->Banco->Visible) { // Banco ?>
        <td data-name="Banco"<?= $Grid->Banco->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Banco" class="el_Salidas_Pagos_Banco">
<?php
if (IsRTL()) {
    $Grid->Banco->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_Banco" class="ew-auto-suggest">
    <input type="<?= $Grid->Banco->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_Banco" id="sv_x<?= $Grid->RowIndex ?>_Banco" value="<?= RemoveHtml($Grid->Banco->EditValue) ?>" autocomplete="off" size="30" maxlength="6" placeholder="<?= HtmlEncode($Grid->Banco->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Banco->formatPattern()) ?>"<?= $Grid->Banco->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="Salidas_Pagos" data-field="x_Banco" data-input="sv_x<?= $Grid->RowIndex ?>_Banco" data-value-separator="<?= $Grid->Banco->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_Banco" id="x<?= $Grid->RowIndex ?>_Banco" value="<?= HtmlEncode($Grid->Banco->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->Banco->getErrorMessage() ?></div>
<script>
loadjs.ready("fSalidas_Pagosgrid", function() {
    fSalidas_Pagosgrid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_Banco","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->Banco->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Salidas_Pagos.fields.Banco.autoSuggestOptions));
});
</script>
<?= $Grid->Banco->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Banco") ?>
</span>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Banco" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_Banco" id="o<?= $Grid->RowIndex ?>_Banco" value="<?= HtmlEncode($Grid->Banco->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Banco" class="el_Salidas_Pagos_Banco">
<?php
if (IsRTL()) {
    $Grid->Banco->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_Banco" class="ew-auto-suggest">
    <input type="<?= $Grid->Banco->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_Banco" id="sv_x<?= $Grid->RowIndex ?>_Banco" value="<?= RemoveHtml($Grid->Banco->EditValue) ?>" autocomplete="off" size="30" maxlength="6" placeholder="<?= HtmlEncode($Grid->Banco->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->Banco->formatPattern()) ?>"<?= $Grid->Banco->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="Salidas_Pagos" data-field="x_Banco" data-input="sv_x<?= $Grid->RowIndex ?>_Banco" data-value-separator="<?= $Grid->Banco->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_Banco" id="x<?= $Grid->RowIndex ?>_Banco" value="<?= HtmlEncode($Grid->Banco->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->Banco->getErrorMessage() ?></div>
<script>
loadjs.ready("fSalidas_Pagosgrid", function() {
    fSalidas_Pagosgrid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_Banco","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->Banco->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Salidas_Pagos.fields.Banco.autoSuggestOptions));
});
</script>
<?= $Grid->Banco->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_Banco") ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_Salidas_Pagos_Banco" class="el_Salidas_Pagos_Banco">
<span<?= $Grid->Banco->viewAttributes() ?>>
<?= $Grid->Banco->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Banco" data-hidden="1" name="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Banco" id="fSalidas_Pagosgrid$x<?= $Grid->RowIndex ?>_Banco" value="<?= HtmlEncode($Grid->Banco->FormValue) ?>">
<input type="hidden" data-table="Salidas_Pagos" data-field="x_Banco" data-hidden="1" data-old name="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Banco" id="fSalidas_Pagosgrid$o<?= $Grid->RowIndex ?>_Banco" value="<?= HtmlEncode($Grid->Banco->OldValue) ?>">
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
loadjs.ready(["fSalidas_Pagosgrid","load"], () => fSalidas_Pagosgrid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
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
<input type="hidden" name="detailpage" value="fSalidas_Pagosgrid">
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
    ew.addEventHandlers("Salidas_Pagos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
