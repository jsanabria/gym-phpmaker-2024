<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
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
<form name="fRegistro_Diariosrch" id="fRegistro_Diariosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fRegistro_Diariosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
var currentForm;
var fRegistro_Diariosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fRegistro_Diariosrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

        // Add fields
        .addFields([
            ["Cliente", [ew.Validators.integer], fields.Cliente.isInvalid],
            ["Plan_Entrenamiento", [], fields.Plan_Entrenamiento.isInvalid],
            ["Fecha", [ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid]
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
            "Cliente": <?= $Page->Cliente->toClientList($Page) ?>,
            "Plan_Entrenamiento": <?= $Page->Plan_Entrenamiento->toClientList($Page) ?>,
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
<?php if ($Page->Cliente->Visible) { // Cliente ?>
<?php
if (!$Page->Cliente->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Cliente" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Cliente->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->Cliente->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Cliente" id="z_Cliente" value="=">
</div>
        </div>
        <div id="el_Registro_Diario_Cliente" class="ew-search-field">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-control ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        data-select2-id="fRegistro_Diariosrch_x_Cliente"
        data-table="Registro_Diario"
        data-field="x_Cliente"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Cliente->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Cliente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Cliente->getPlaceHolder()) ?>"
        <?= $Page->Cliente->editAttributes() ?>>
        <?= $Page->Cliente->selectOptionListHtml("x_Cliente") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->Cliente->getErrorMessage(false) ?></div>
<?= $Page->Cliente->Lookup->getParamTag($Page, "p_x_Cliente") ?>
<script>
loadjs.ready("fRegistro_Diariosrch", function() {
    var options = { name: "x_Cliente", selectId: "fRegistro_Diariosrch_x_Cliente" };
    if (fRegistro_Diariosrch.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fRegistro_Diariosrch" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fRegistro_Diariosrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Registro_Diario.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
<?php
if (!$Page->Plan_Entrenamiento->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Plan_Entrenamiento" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Plan_Entrenamiento->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Plan_Entrenamiento" class="ew-search-caption ew-label"><?= $Page->Plan_Entrenamiento->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Plan_Entrenamiento" id="z_Plan_Entrenamiento" value="=">
</div>
        </div>
        <div id="el_Registro_Diario_Plan_Entrenamiento" class="ew-search-field">
    <select
        id="x_Plan_Entrenamiento"
        name="x_Plan_Entrenamiento"
        class="form-select ew-select<?= $Page->Plan_Entrenamiento->isInvalidClass() ?>"
        <?php if (!$Page->Plan_Entrenamiento->IsNativeSelect) { ?>
        data-select2-id="fRegistro_Diariosrch_x_Plan_Entrenamiento"
        <?php } ?>
        data-table="Registro_Diario"
        data-field="x_Plan_Entrenamiento"
        data-value-separator="<?= $Page->Plan_Entrenamiento->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Plan_Entrenamiento->getPlaceHolder()) ?>"
        <?= $Page->Plan_Entrenamiento->editAttributes() ?>>
        <?= $Page->Plan_Entrenamiento->selectOptionListHtml("x_Plan_Entrenamiento") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->Plan_Entrenamiento->getErrorMessage(false) ?></div>
<?= $Page->Plan_Entrenamiento->Lookup->getParamTag($Page, "p_x_Plan_Entrenamiento") ?>
<?php if (!$Page->Plan_Entrenamiento->IsNativeSelect) { ?>
<script>
loadjs.ready("fRegistro_Diariosrch", function() {
    var options = { name: "x_Plan_Entrenamiento", selectId: "fRegistro_Diariosrch_x_Plan_Entrenamiento" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fRegistro_Diariosrch.lists.Plan_Entrenamiento?.lookupOptions.length) {
        options.data = { id: "x_Plan_Entrenamiento", form: "fRegistro_Diariosrch" };
    } else {
        options.ajax = { id: "x_Plan_Entrenamiento", form: "fRegistro_Diariosrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Registro_Diario.fields.Plan_Entrenamiento.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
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
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Fecha" id="z_Fecha" value="=">
</div>
        </div>
        <div id="el_Registro_Diario_Fecha" class="ew-search-field">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Registro_Diario" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage(false) ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fRegistro_Diariosrch", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fRegistro_Diariosrch", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fRegistro_Diariosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fRegistro_Diariosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fRegistro_Diariosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fRegistro_Diariosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<input type="hidden" name="t" value="Registro_Diario">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_Registro_Diario" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Registro_Diariolist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Cliente->Visible) { // Cliente ?>
        <th data-name="Cliente" class="<?= $Page->Cliente->headerCellClass() ?>"><div id="elh_Registro_Diario_Cliente" class="Registro_Diario_Cliente"><?= $Page->renderFieldHeader($Page->Cliente) ?></div></th>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
        <th data-name="Contrato" class="<?= $Page->Contrato->headerCellClass() ?>"><div id="elh_Registro_Diario_Contrato" class="Registro_Diario_Contrato"><?= $Page->renderFieldHeader($Page->Contrato) ?></div></th>
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
        <th data-name="Plan_Entrenamiento" class="<?= $Page->Plan_Entrenamiento->headerCellClass() ?>"><div id="elh_Registro_Diario_Plan_Entrenamiento" class="Registro_Diario_Plan_Entrenamiento"><?= $Page->renderFieldHeader($Page->Plan_Entrenamiento) ?></div></th>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <th data-name="Objetivo" class="<?= $Page->Objetivo->headerCellClass() ?>"><div id="elh_Registro_Diario_Objetivo" class="Registro_Diario_Objetivo"><?= $Page->renderFieldHeader($Page->Objetivo) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th data-name="Fecha" class="<?= $Page->Fecha->headerCellClass() ?>"><div id="elh_Registro_Diario_Fecha" class="Registro_Diario_Fecha"><?= $Page->renderFieldHeader($Page->Fecha) ?></div></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th data-name="Hora" class="<?= $Page->Hora->headerCellClass() ?>"><div id="elh_Registro_Diario_Hora" class="Registro_Diario_Hora"><?= $Page->renderFieldHeader($Page->Hora) ?></div></th>
<?php } ?>
<?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
        <th data-name="Pago_Vencido" class="<?= $Page->Pago_Vencido->headerCellClass() ?>"><div id="elh_Registro_Diario_Pago_Vencido" class="Registro_Diario_Pago_Vencido"><?= $Page->renderFieldHeader($Page->Pago_Vencido) ?></div></th>
<?php } ?>
<?php if ($Page->Hora_Salida->Visible) { // Hora_Salida ?>
        <th data-name="Hora_Salida" class="<?= $Page->Hora_Salida->headerCellClass() ?>"><div id="elh_Registro_Diario_Hora_Salida" class="Registro_Diario_Hora_Salida"><?= $Page->renderFieldHeader($Page->Hora_Salida) ?></div></th>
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
    <?php if ($Page->Cliente->Visible) { // Cliente ?>
        <td data-name="Cliente"<?= $Page->Cliente->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Cliente" class="el_Registro_Diario_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<?= $Page->Cliente->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Contrato->Visible) { // Contrato ?>
        <td data-name="Contrato"<?= $Page->Contrato->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Contrato" class="el_Registro_Diario_Contrato">
<span<?= $Page->Contrato->viewAttributes() ?>>
<?= $Page->Contrato->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
        <td data-name="Plan_Entrenamiento"<?= $Page->Plan_Entrenamiento->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Plan_Entrenamiento" class="el_Registro_Diario_Plan_Entrenamiento">
<span<?= $Page->Plan_Entrenamiento->viewAttributes() ?>>
<?= $Page->Plan_Entrenamiento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <td data-name="Objetivo"<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Objetivo" class="el_Registro_Diario_Objetivo">
<span<?= $Page->Objetivo->viewAttributes() ?>>
<?= $Page->Objetivo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Fecha" class="el_Registro_Diario_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Hora->Visible) { // Hora ?>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Hora" class="el_Registro_Diario_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
        <td data-name="Pago_Vencido"<?= $Page->Pago_Vencido->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Pago_Vencido" class="el_Registro_Diario_Pago_Vencido">
<span<?= $Page->Pago_Vencido->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pago_Vencido->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Hora_Salida->Visible) { // Hora_Salida ?>
        <td data-name="Hora_Salida"<?= $Page->Hora_Salida->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Registro_Diario_Hora_Salida" class="el_Registro_Diario_Hora_Salida">
<span<?= $Page->Hora_Salida->viewAttributes() ?>>
<?= $Page->Hora_Salida->getViewValue() ?></span>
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
    ew.addEventHandlers("Registro_Diario");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
