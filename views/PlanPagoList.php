<?php

namespace PHPMaker2024\Gym;

// Page object
$PlanPagoList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Plan_Pago: currentTable } });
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
<?php if (!$Page->IsModal) { ?>
<form name="fPlan_Pagosrch" id="fPlan_Pagosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fPlan_Pagosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Plan_Pago: currentTable } });
var currentForm;
var fPlan_Pagosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fPlan_Pagosrch")
        .setPageId("list")
<?php if ($Page->UseAjaxActions) { ?>
        .setSubmitWithFetch(true)
<?php } ?>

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
<div class="row mb-0">
    <div class="col-sm-auto px-0 pe-sm-2">
        <div class="ew-basic-search input-group">
            <input type="search" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control ew-basic-search-keyword" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>" placeholder="<?= HtmlEncode($Language->phrase("Search")) ?>" aria-label="<?= HtmlEncode($Language->phrase("Search")) ?>">
            <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" class="ew-basic-search-type" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
            <button type="button" data-bs-toggle="dropdown" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false">
                <span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fPlan_Pagosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fPlan_Pagosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fPlan_Pagosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fPlan_Pagosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<input type="hidden" name="t" value="Plan_Pago">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_Plan_Pago" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Plan_Pagolist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Nombre->Visible) { // Nombre ?>
        <th data-name="Nombre" class="<?= $Page->Nombre->headerCellClass() ?>"><div id="elh_Plan_Pago_Nombre" class="Plan_Pago_Nombre"><?= $Page->renderFieldHeader($Page->Nombre) ?></div></th>
<?php } ?>
<?php if ($Page->Periocidad->Visible) { // Periocidad ?>
        <th data-name="Periocidad" class="<?= $Page->Periocidad->headerCellClass() ?>"><div id="elh_Plan_Pago_Periocidad" class="Plan_Pago_Periocidad"><?= $Page->renderFieldHeader($Page->Periocidad) ?></div></th>
<?php } ?>
<?php if ($Page->Precio_Actual->Visible) { // Precio_Actual ?>
        <th data-name="Precio_Actual" class="<?= $Page->Precio_Actual->headerCellClass() ?>"><div id="elh_Plan_Pago_Precio_Actual" class="Plan_Pago_Precio_Actual"><?= $Page->renderFieldHeader($Page->Precio_Actual) ?></div></th>
<?php } ?>
<?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <th data-name="Precio_Divisa" class="<?= $Page->Precio_Divisa->headerCellClass() ?>"><div id="elh_Plan_Pago_Precio_Divisa" class="Plan_Pago_Precio_Divisa"><?= $Page->renderFieldHeader($Page->Precio_Divisa) ?></div></th>
<?php } ?>
<?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <th data-name="Tasa_Divisa" class="<?= $Page->Tasa_Divisa->headerCellClass() ?>"><div id="elh_Plan_Pago_Tasa_Divisa" class="Plan_Pago_Tasa_Divisa"><?= $Page->renderFieldHeader($Page->Tasa_Divisa) ?></div></th>
<?php } ?>
<?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
        <th data-name="Dia_Pago" class="<?= $Page->Dia_Pago->headerCellClass() ?>"><div id="elh_Plan_Pago_Dia_Pago" class="Plan_Pago_Dia_Pago"><?= $Page->renderFieldHeader($Page->Dia_Pago) ?></div></th>
<?php } ?>
<?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
        <th data-name="Suma_Periocidad" class="<?= $Page->Suma_Periocidad->headerCellClass() ?>"><div id="elh_Plan_Pago_Suma_Periocidad" class="Plan_Pago_Suma_Periocidad"><?= $Page->renderFieldHeader($Page->Suma_Periocidad) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <th data-name="Fecha_Creacion" class="<?= $Page->Fecha_Creacion->headerCellClass() ?>"><div id="elh_Plan_Pago_Fecha_Creacion" class="Plan_Pago_Fecha_Creacion"><?= $Page->renderFieldHeader($Page->Fecha_Creacion) ?></div></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th data-name="Anulado" class="<?= $Page->Anulado->headerCellClass() ?>"><div id="elh_Plan_Pago_Anulado" class="Plan_Pago_Anulado"><?= $Page->renderFieldHeader($Page->Anulado) ?></div></th>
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
    <?php if ($Page->Nombre->Visible) { // Nombre ?>
        <td data-name="Nombre"<?= $Page->Nombre->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Nombre" class="el_Plan_Pago_Nombre">
<span<?= $Page->Nombre->viewAttributes() ?>>
<?= $Page->Nombre->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Periocidad->Visible) { // Periocidad ?>
        <td data-name="Periocidad"<?= $Page->Periocidad->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Periocidad" class="el_Plan_Pago_Periocidad">
<span<?= $Page->Periocidad->viewAttributes() ?>>
<?= $Page->Periocidad->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Precio_Actual->Visible) { // Precio_Actual ?>
        <td data-name="Precio_Actual"<?= $Page->Precio_Actual->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Precio_Actual" class="el_Plan_Pago_Precio_Actual">
<span<?= $Page->Precio_Actual->viewAttributes() ?>>
<?= $Page->Precio_Actual->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Precio_Divisa->Visible) { // Precio_Divisa ?>
        <td data-name="Precio_Divisa"<?= $Page->Precio_Divisa->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Precio_Divisa" class="el_Plan_Pago_Precio_Divisa">
<span<?= $Page->Precio_Divisa->viewAttributes() ?>>
<?= $Page->Precio_Divisa->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <td data-name="Tasa_Divisa"<?= $Page->Tasa_Divisa->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Tasa_Divisa" class="el_Plan_Pago_Tasa_Divisa">
<span<?= $Page->Tasa_Divisa->viewAttributes() ?>>
<?= $Page->Tasa_Divisa->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Dia_Pago->Visible) { // Dia_Pago ?>
        <td data-name="Dia_Pago"<?= $Page->Dia_Pago->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Dia_Pago" class="el_Plan_Pago_Dia_Pago">
<span<?= $Page->Dia_Pago->viewAttributes() ?>>
<?= $Page->Dia_Pago->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Suma_Periocidad->Visible) { // Suma_Periocidad ?>
        <td data-name="Suma_Periocidad"<?= $Page->Suma_Periocidad->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Suma_Periocidad" class="el_Plan_Pago_Suma_Periocidad">
<span<?= $Page->Suma_Periocidad->viewAttributes() ?>>
<?= $Page->Suma_Periocidad->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <td data-name="Fecha_Creacion"<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Fecha_Creacion" class="el_Plan_Pago_Fecha_Creacion">
<span<?= $Page->Fecha_Creacion->viewAttributes() ?>>
<?= $Page->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Plan_Pago_Anulado" class="el_Plan_Pago_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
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
    ew.addEventHandlers("Plan_Pago");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
