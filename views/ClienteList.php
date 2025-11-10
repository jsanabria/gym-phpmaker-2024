<?php

namespace PHPMaker2024\Gym;

// Page object
$ClienteList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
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
<form name="fClientesrch" id="fClientesrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fClientesrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
var currentForm;
var fClientesrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fClientesrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

        // Add fields
        .addFields([
            ["Cedula", [], fields.Cedula.isInvalid],
            ["Nombre", [], fields.Nombre.isInvalid],
            ["Apellido", [], fields.Apellido.isInvalid]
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
<?php if ($Page->Cedula->Visible) { // Cedula ?>
<?php
if (!$Page->Cedula->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Cedula" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Cedula->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Cedula" class="ew-search-caption ew-label"><?= $Page->Cedula->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_Cedula" id="z_Cedula" value="=">
</div>
        </div>
        <div id="el_Cliente_Cedula" class="ew-search-field">
<input type="<?= $Page->Cedula->getInputTextType() ?>" name="x_Cedula" id="x_Cedula" data-table="Cliente" data-field="x_Cedula" value="<?= $Page->Cedula->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Cedula->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cedula->formatPattern()) ?>"<?= $Page->Cedula->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Cedula->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
<?php
if (!$Page->Nombre->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Nombre" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Nombre->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Nombre" class="ew-search-caption ew-label"><?= $Page->Nombre->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_Nombre" id="z_Nombre" value="LIKE">
</div>
        </div>
        <div id="el_Cliente_Nombre" class="ew-search-field">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Cliente" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
<?php
if (!$Page->Apellido->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_Apellido" class="col-sm-auto d-sm-flex align-items-start mb-3 px-0 pe-sm-2<?= $Page->Apellido->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_Apellido" class="ew-search-caption ew-label"><?= $Page->Apellido->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_Apellido" id="z_Apellido" value="LIKE">
</div>
        </div>
        <div id="el_Cliente_Apellido" class="ew-search-field">
<input type="<?= $Page->Apellido->getInputTextType() ?>" name="x_Apellido" id="x_Apellido" data-table="Cliente" data-field="x_Apellido" value="<?= $Page->Apellido->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Apellido->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Apellido->formatPattern()) ?>"<?= $Page->Apellido->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->Apellido->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fClientesrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fClientesrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fClientesrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fClientesrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<input type="hidden" name="t" value="Cliente">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_Cliente" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Clientelist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Cedula->Visible) { // Cedula ?>
        <th data-name="Cedula" class="<?= $Page->Cedula->headerCellClass() ?>"><div id="elh_Cliente_Cedula" class="Cliente_Cedula"><?= $Page->renderFieldHeader($Page->Cedula) ?></div></th>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
        <th data-name="Nacionalidad" class="<?= $Page->Nacionalidad->headerCellClass() ?>"><div id="elh_Cliente_Nacionalidad" class="Cliente_Nacionalidad"><?= $Page->renderFieldHeader($Page->Nacionalidad) ?></div></th>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
        <th data-name="Pais_Origen" class="<?= $Page->Pais_Origen->headerCellClass() ?>"><div id="elh_Cliente_Pais_Origen" class="Cliente_Pais_Origen"><?= $Page->renderFieldHeader($Page->Pais_Origen) ?></div></th>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
        <th data-name="Sexo" class="<?= $Page->Sexo->headerCellClass() ?>"><div id="elh_Cliente_Sexo" class="Cliente_Sexo"><?= $Page->renderFieldHeader($Page->Sexo) ?></div></th>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th data-name="Nombre" class="<?= $Page->Nombre->headerCellClass() ?>"><div id="elh_Cliente_Nombre" class="Cliente_Nombre"><?= $Page->renderFieldHeader($Page->Nombre) ?></div></th>
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
        <th data-name="Apellido" class="<?= $Page->Apellido->headerCellClass() ?>"><div id="elh_Cliente_Apellido" class="Cliente_Apellido"><?= $Page->renderFieldHeader($Page->Apellido) ?></div></th>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
        <th data-name="Telefono" class="<?= $Page->Telefono->headerCellClass() ?>"><div id="elh_Cliente_Telefono" class="Cliente_Telefono"><?= $Page->renderFieldHeader($Page->Telefono) ?></div></th>
<?php } ?>
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
        <th data-name="Plan_Inicial" class="<?= $Page->Plan_Inicial->headerCellClass() ?>"><div id="elh_Cliente_Plan_Inicial" class="Cliente_Plan_Inicial"><?= $Page->renderFieldHeader($Page->Plan_Inicial) ?></div></th>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <th data-name="Objetivo" class="<?= $Page->Objetivo->headerCellClass() ?>"><div id="elh_Cliente_Objetivo" class="Cliente_Objetivo"><?= $Page->renderFieldHeader($Page->Objetivo) ?></div></th>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
        <th data-name="Activo" class="<?= $Page->Activo->headerCellClass() ?>"><div id="elh_Cliente_Activo" class="Cliente_Activo"><?= $Page->renderFieldHeader($Page->Activo) ?></div></th>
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
    <?php if ($Page->Cedula->Visible) { // Cedula ?>
        <td data-name="Cedula"<?= $Page->Cedula->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Cedula" class="el_Cliente_Cedula">
<span<?= $Page->Cedula->viewAttributes() ?>>
<?= $Page->Cedula->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
        <td data-name="Nacionalidad"<?= $Page->Nacionalidad->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Nacionalidad" class="el_Cliente_Nacionalidad">
<span<?= $Page->Nacionalidad->viewAttributes() ?>>
<?= $Page->Nacionalidad->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
        <td data-name="Pais_Origen"<?= $Page->Pais_Origen->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Pais_Origen" class="el_Cliente_Pais_Origen">
<span<?= $Page->Pais_Origen->viewAttributes() ?>>
<?= $Page->Pais_Origen->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Sexo->Visible) { // Sexo ?>
        <td data-name="Sexo"<?= $Page->Sexo->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Sexo" class="el_Cliente_Sexo">
<span<?= $Page->Sexo->viewAttributes() ?>>
<?= $Page->Sexo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nombre->Visible) { // Nombre ?>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Nombre" class="el_Cliente_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Apellido->Visible) { // Apellido ?>
        <td data-name="Apellido"<?= $Page->Apellido->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Apellido" class="el_Cliente_Apellido">
<span<?= $Page->Apellido->viewAttributes() ?>>
<?= $Page->Apellido->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Telefono->Visible) { // Telefono ?>
        <td data-name="Telefono"<?= $Page->Telefono->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Telefono" class="el_Cliente_Telefono">
<span<?= $Page->Telefono->viewAttributes() ?>>
<?= $Page->Telefono->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
        <td data-name="Plan_Inicial"<?= $Page->Plan_Inicial->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Plan_Inicial" class="el_Cliente_Plan_Inicial">
<span<?= $Page->Plan_Inicial->viewAttributes() ?>>
<?= $Page->Plan_Inicial->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Objetivo->Visible) { // Objetivo ?>
        <td data-name="Objetivo"<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Objetivo" class="el_Cliente_Objetivo">
<span<?= $Page->Objetivo->viewAttributes() ?>>
<?= $Page->Objetivo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Activo->Visible) { // Activo ?>
        <td data-name="Activo"<?= $Page->Activo->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cliente_Activo" class="el_Cliente_Activo">
<span<?= $Page->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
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
    ew.addEventHandlers("Cliente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
