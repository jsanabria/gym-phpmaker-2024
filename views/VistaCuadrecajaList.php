<?php

namespace PHPMaker2024\Gym;

// Page object
$VistaCuadrecajaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { vista_cuadrecaja: currentTable } });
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
<?php if ($Page->SearchOptions->visible()) { ?>
<?php $Page->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($Page->FilterOptions->visible()) { ?>
<?php $Page->FilterOptions->render("body") ?>
<?php } ?>
</div>
<?php } ?>
<?php if ($Page->ShowCurrentFilter) { ?>
<?php $Page->showFilterList() ?>
<?php } ?>
<?php if (!$Page->IsModal) { ?>
<form name="fvista_cuadrecajasrch" id="fvista_cuadrecajasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fvista_cuadrecajasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { vista_cuadrecaja: currentTable } });
var currentForm;
var fvista_cuadrecajasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fvista_cuadrecajasrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

        // Add fields
        .addFields([
            ["Fecha", [ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["y_Fecha", [ew.Validators.between], false]
        ])
        // Validate form
        .setValidate(
            async function () {
                if (!this.validateRequired)
                    return true; // Ignore validation
                let fobj = this.getForm();

                // Validate fields
                if (!this.validateFields())
                    return false;

                // Call Form_CustomValidate event
                if (!(await this.customValidate?.(fobj) ?? true)) {
                    this.focus();
                    return false;
                }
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

        // Filters
        .setFilterList(<?= $Page->getFilterList() ?>)

        // Init search panel as collapsed
        .setInitSearchPanel(true)
        .build();
    window[form.id] = form;
    currentSearchForm = form;
    loadjs.done(form.id);
});
</script>
<input type="hidden" name="cmd" value="search">
<?php if ($Security->canSearch()) { ?>
<?php if (!$Page->isExport() && !($Page->CurrentAction && $Page->CurrentAction != "search") && $Page->hasSearchFields()) { ?>
<div class="ew-extended-search container-fluid ps-2">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = RowType::SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
<?php
if (!$Page->Fecha->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Fecha" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Fecha->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Fecha" class="ew-search-caption ew-label"><?= $Page->Fecha->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("BETWEEN") ?>
<input type="hidden" name="z_Fecha" id="z_Fecha" value="BETWEEN">
</div>
        </div>
        <div id="el_vista_cuadrecaja_Fecha" class="ew-search-field">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="vista_cuadrecaja" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage(false) ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fvista_cuadrecajasrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(7) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fvista_cuadrecajasrch", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
            <div class="ew-search-and"><label><?= $Language->phrase("AND") ?></label></div>
        </div><!-- /.ew-search-field -->
        <div id="el2_vista_cuadrecaja_Fecha" class="ew-search-field2">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="y_Fecha" id="y_Fecha" data-table="vista_cuadrecaja" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue2 ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage(false) ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fvista_cuadrecajasrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(7) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fvista_cuadrecajasrch", "y_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div>
    </div><!-- /.col-sm-auto -->
<?php } ?>
</div><!-- /.row -->
<div class="row mb-0">
    <div class="col-sm-auto px-0 pe-sm-2">
        <div class="ew-basic-search input-group">
            <input type="search" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control ew-basic-search-keyword" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>" placeholder="<?= HtmlEncode($Language->phrase("Search")) ?>" aria-label="<?= HtmlEncode($Language->phrase("Search")) ?>">
            <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" class="ew-basic-search-type" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
            <button type="button" data-bs-toggle="dropdown" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false">
                <span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fvista_cuadrecajasrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fvista_cuadrecajasrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fvista_cuadrecajasrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fvista_cuadrecajasrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
            </div>
        </div>
    </div>
    <div class="col-sm-auto mb-3">
        <button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?= $Language->phrase("SearchBtn") ?></button>
    </div>
</div>
</div><!-- /.ew-extended-search -->
<?php } ?>
<?php } ?>
</div><!-- /.ew-search-panel -->
</form>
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
<input type="hidden" name="t" value="vista_cuadrecaja">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_vista_cuadrecaja" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_vista_cuadrecajalist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th data-name="Fecha" class="<?= $Page->Fecha->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Fecha" class="vista_cuadrecaja_Fecha"><?= $Page->renderFieldHeader($Page->Fecha) ?></div></th>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <th data-name="Tipo_Movimiento" class="<?= $Page->Tipo_Movimiento->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Tipo_Movimiento" class="vista_cuadrecaja_Tipo_Movimiento"><?= $Page->renderFieldHeader($Page->Tipo_Movimiento) ?></div></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th data-name="Nota" class="<?= $Page->Nota->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Nota" class="vista_cuadrecaja_Nota"><?= $Page->renderFieldHeader($Page->Nota) ?></div></th>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th data-name="Metodo_Pago" class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Metodo_Pago" class="vista_cuadrecaja_Metodo_Pago"><?= $Page->renderFieldHeader($Page->Metodo_Pago) ?></div></th>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <th data-name="Monto" class="<?= $Page->Monto->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Monto" class="vista_cuadrecaja_Monto"><?= $Page->renderFieldHeader($Page->Monto) ?></div></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th data-name="Moneda" class="<?= $Page->Moneda->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Moneda" class="vista_cuadrecaja_Moneda"><?= $Page->renderFieldHeader($Page->Moneda) ?></div></th>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <th data-name="Monto_Bs" class="<?= $Page->Monto_Bs->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Monto_Bs" class="vista_cuadrecaja_Monto_Bs"><?= $Page->renderFieldHeader($Page->Monto_Bs) ?></div></th>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <th data-name="Monto_USD" class="<?= $Page->Monto_USD->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Monto_USD" class="vista_cuadrecaja_Monto_USD"><?= $Page->renderFieldHeader($Page->Monto_USD) ?></div></th>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <th data-name="Tasa_USD" class="<?= $Page->Tasa_USD->headerCellClass() ?>"><div id="elh_vista_cuadrecaja_Tasa_USD" class="vista_cuadrecaja_Tasa_USD"><?= $Page->renderFieldHeader($Page->Tasa_USD) ?></div></th>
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
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Fecha" class="el_vista_cuadrecaja_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <td data-name="Tipo_Movimiento"<?= $Page->Tipo_Movimiento->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Tipo_Movimiento" class="el_vista_cuadrecaja_Tipo_Movimiento">
<span<?= $Page->Tipo_Movimiento->viewAttributes() ?>>
<?= $Page->Tipo_Movimiento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nota->Visible) { // Nota ?>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Nota" class="el_vista_cuadrecaja_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <td data-name="Metodo_Pago"<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Metodo_Pago" class="el_vista_cuadrecaja_Metodo_Pago">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto->Visible) { // Monto ?>
        <td data-name="Monto"<?= $Page->Monto->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Monto" class="el_vista_cuadrecaja_Monto">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Moneda->Visible) { // Moneda ?>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Moneda" class="el_vista_cuadrecaja_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <td data-name="Monto_Bs"<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Monto_Bs" class="el_vista_cuadrecaja_Monto_Bs">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <td data-name="Monto_USD"<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Monto_USD" class="el_vista_cuadrecaja_Monto_USD">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <td data-name="Tasa_USD"<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_vista_cuadrecaja_Tasa_USD" class="el_vista_cuadrecaja_Tasa_USD">
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    }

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
    ew.addEventHandlers("vista_cuadrecaja");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
