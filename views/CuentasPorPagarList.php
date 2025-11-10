<?php

namespace PHPMaker2024\Gym;

// Page object
$CuentasPorPagarList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cuentas_Por_Pagar: currentTable } });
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
<form name="fCuentas_Por_Pagarsrch" id="fCuentas_Por_Pagarsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fCuentas_Por_Pagarsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cuentas_Por_Pagar: currentTable } });
var currentForm;
var fCuentas_Por_Pagarsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fCuentas_Por_Pagarsrch")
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fCuentas_Por_Pagarsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fCuentas_Por_Pagarsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fCuentas_Por_Pagarsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fCuentas_Por_Pagarsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<input type="hidden" name="t" value="Cuentas_Por_Pagar">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_Cuentas_Por_Pagar" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Cuentas_Por_Pagarlist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Numero_CxP->Visible) { // Numero_CxP ?>
        <th data-name="Numero_CxP" class="<?= $Page->Numero_CxP->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Numero_CxP" class="Cuentas_Por_Pagar_Numero_CxP"><?= $Page->renderFieldHeader($Page->Numero_CxP) ?></div></th>
<?php } ?>
<?php if ($Page->Numero_Documento->Visible) { // Numero_Documento ?>
        <th data-name="Numero_Documento" class="<?= $Page->Numero_Documento->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Numero_Documento" class="Cuentas_Por_Pagar_Numero_Documento"><?= $Page->renderFieldHeader($Page->Numero_Documento) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th data-name="Fecha" class="<?= $Page->Fecha->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Fecha" class="Cuentas_Por_Pagar_Fecha"><?= $Page->renderFieldHeader($Page->Fecha) ?></div></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th data-name="Hora" class="<?= $Page->Hora->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Hora" class="Cuentas_Por_Pagar_Hora"><?= $Page->renderFieldHeader($Page->Hora) ?></div></th>
<?php } ?>
<?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <th data-name="Proveedor" class="<?= $Page->Proveedor->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Proveedor" class="Cuentas_Por_Pagar_Proveedor"><?= $Page->renderFieldHeader($Page->Proveedor) ?></div></th>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <th data-name="Monto" class="<?= $Page->Monto->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Monto" class="Cuentas_Por_Pagar_Monto"><?= $Page->renderFieldHeader($Page->Monto) ?></div></th>
<?php } ?>
<?php if ($Page->Abonado->Visible) { // Abonado ?>
        <th data-name="Abonado" class="<?= $Page->Abonado->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Abonado" class="Cuentas_Por_Pagar_Abonado"><?= $Page->renderFieldHeader($Page->Abonado) ?></div></th>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <th data-name="Monto_Divisa" class="<?= $Page->Monto_Divisa->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Monto_Divisa" class="Cuentas_Por_Pagar_Monto_Divisa"><?= $Page->renderFieldHeader($Page->Monto_Divisa) ?></div></th>
<?php } ?>
<?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
        <th data-name="Abonado_Divisa" class="<?= $Page->Abonado_Divisa->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Abonado_Divisa" class="Cuentas_Por_Pagar_Abonado_Divisa"><?= $Page->renderFieldHeader($Page->Abonado_Divisa) ?></div></th>
<?php } ?>
<?php if ($Page->Cancelado->Visible) { // Cancelado ?>
        <th data-name="Cancelado" class="<?= $Page->Cancelado->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Cancelado" class="Cuentas_Por_Pagar_Cancelado"><?= $Page->renderFieldHeader($Page->Cancelado) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
        <th data-name="Fecha_Cancelado" class="<?= $Page->Fecha_Cancelado->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Fecha_Cancelado" class="Cuentas_Por_Pagar_Fecha_Cancelado"><?= $Page->renderFieldHeader($Page->Fecha_Cancelado) ?></div></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th data-name="Nota" class="<?= $Page->Nota->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Nota" class="Cuentas_Por_Pagar_Nota"><?= $Page->renderFieldHeader($Page->Nota) ?></div></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th data-name="Anulado" class="<?= $Page->Anulado->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_Anulado" class="Cuentas_Por_Pagar_Anulado"><?= $Page->renderFieldHeader($Page->Anulado) ?></div></th>
<?php } ?>
<?php if ($Page->ID_Entrada->Visible) { // ID_Entrada ?>
        <th data-name="ID_Entrada" class="<?= $Page->ID_Entrada->headerCellClass() ?>"><div id="elh_Cuentas_Por_Pagar_ID_Entrada" class="Cuentas_Por_Pagar_ID_Entrada"><?= $Page->renderFieldHeader($Page->ID_Entrada) ?></div></th>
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
    <?php if ($Page->Numero_CxP->Visible) { // Numero_CxP ?>
        <td data-name="Numero_CxP"<?= $Page->Numero_CxP->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Numero_CxP" class="el_Cuentas_Por_Pagar_Numero_CxP">
<span<?= $Page->Numero_CxP->viewAttributes() ?>>
<?= $Page->Numero_CxP->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Numero_Documento->Visible) { // Numero_Documento ?>
        <td data-name="Numero_Documento"<?= $Page->Numero_Documento->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Numero_Documento" class="el_Cuentas_Por_Pagar_Numero_Documento">
<span<?= $Page->Numero_Documento->viewAttributes() ?>>
<?= $Page->Numero_Documento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Fecha" class="el_Cuentas_Por_Pagar_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Hora->Visible) { // Hora ?>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Hora" class="el_Cuentas_Por_Pagar_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Proveedor->Visible) { // Proveedor ?>
        <td data-name="Proveedor"<?= $Page->Proveedor->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Proveedor" class="el_Cuentas_Por_Pagar_Proveedor">
<span<?= $Page->Proveedor->viewAttributes() ?>>
<?= $Page->Proveedor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto->Visible) { // Monto ?>
        <td data-name="Monto"<?= $Page->Monto->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Monto" class="el_Cuentas_Por_Pagar_Monto">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Abonado->Visible) { // Abonado ?>
        <td data-name="Abonado"<?= $Page->Abonado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Abonado" class="el_Cuentas_Por_Pagar_Abonado">
<span<?= $Page->Abonado->viewAttributes() ?>>
<?= $Page->Abonado->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <td data-name="Monto_Divisa"<?= $Page->Monto_Divisa->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Monto_Divisa" class="el_Cuentas_Por_Pagar_Monto_Divisa">
<span<?= $Page->Monto_Divisa->viewAttributes() ?>>
<?= $Page->Monto_Divisa->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Abonado_Divisa->Visible) { // Abonado_Divisa ?>
        <td data-name="Abonado_Divisa"<?= $Page->Abonado_Divisa->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Abonado_Divisa" class="el_Cuentas_Por_Pagar_Abonado_Divisa">
<span<?= $Page->Abonado_Divisa->viewAttributes() ?>>
<?= $Page->Abonado_Divisa->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Cancelado->Visible) { // Cancelado ?>
        <td data-name="Cancelado"<?= $Page->Cancelado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Cancelado" class="el_Cuentas_Por_Pagar_Cancelado">
<span<?= $Page->Cancelado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Cancelado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha_Cancelado->Visible) { // Fecha_Cancelado ?>
        <td data-name="Fecha_Cancelado"<?= $Page->Fecha_Cancelado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Fecha_Cancelado" class="el_Cuentas_Por_Pagar_Fecha_Cancelado">
<span<?= $Page->Fecha_Cancelado->viewAttributes() ?>>
<?= $Page->Fecha_Cancelado->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nota->Visible) { // Nota ?>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Nota" class="el_Cuentas_Por_Pagar_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_Anulado" class="el_Cuentas_Por_Pagar_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Anulado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ID_Entrada->Visible) { // ID_Entrada ?>
        <td data-name="ID_Entrada"<?= $Page->ID_Entrada->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Cuentas_Por_Pagar_ID_Entrada" class="el_Cuentas_Por_Pagar_ID_Entrada">
<span<?= $Page->ID_Entrada->viewAttributes() ?>>
<?= $Page->ID_Entrada->getViewValue() ?></span>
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
    ew.addEventHandlers("Cuentas_Por_Pagar");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
