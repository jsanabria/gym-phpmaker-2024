<?php

namespace PHPMaker2024\Gym;

// Page object
$MovimientoCajaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Movimiento_Caja: currentTable } });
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
<form name="fMovimiento_Cajasrch" id="fMovimiento_Cajasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>" novalidate autocomplete="off">
<div id="fMovimiento_Cajasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Movimiento_Caja: currentTable } });
var currentForm;
var fMovimiento_Cajasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery,
        fields = currentTable.fields;

    // Form object for search
    let form = new ew.FormBuilder()
        .setId("fMovimiento_Cajasrch")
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fMovimiento_Cajasrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fMovimiento_Cajasrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fMovimiento_Cajasrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fMovimiento_Cajasrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<input type="hidden" name="t" value="Movimiento_Caja">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_Movimiento_Caja" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_Movimiento_Cajalist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
        <th data-name="Numero_Movimiento" class="<?= $Page->Numero_Movimiento->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Numero_Movimiento" class="Movimiento_Caja_Numero_Movimiento"><?= $Page->renderFieldHeader($Page->Numero_Movimiento) ?></div></th>
<?php } ?>
<?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
        <th data-name="Numero_Cobro_Pago" class="<?= $Page->Numero_Cobro_Pago->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Numero_Cobro_Pago" class="Movimiento_Caja_Numero_Cobro_Pago"><?= $Page->renderFieldHeader($Page->Numero_Cobro_Pago) ?></div></th>
<?php } ?>
<?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
        <th data-name="Tipo_Cuenta" class="<?= $Page->Tipo_Cuenta->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Tipo_Cuenta" class="Movimiento_Caja_Tipo_Cuenta"><?= $Page->renderFieldHeader($Page->Tipo_Cuenta) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <th data-name="Fecha" class="<?= $Page->Fecha->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Fecha" class="Movimiento_Caja_Fecha"><?= $Page->renderFieldHeader($Page->Fecha) ?></div></th>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <th data-name="Hora" class="<?= $Page->Hora->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Hora" class="Movimiento_Caja_Hora"><?= $Page->renderFieldHeader($Page->Hora) ?></div></th>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <th data-name="Moneda" class="<?= $Page->Moneda->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Moneda" class="Movimiento_Caja_Moneda"><?= $Page->renderFieldHeader($Page->Moneda) ?></div></th>
<?php } ?>
<?php if ($Page->Signo->Visible) { // Signo ?>
        <th data-name="Signo" class="<?= $Page->Signo->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Signo" class="Movimiento_Caja_Signo"><?= $Page->renderFieldHeader($Page->Signo) ?></div></th>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <th data-name="Metodo_Pago" class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Metodo_Pago" class="Movimiento_Caja_Metodo_Pago"><?= $Page->renderFieldHeader($Page->Metodo_Pago) ?></div></th>
<?php } ?>
<?php if ($Page->Monto->Visible) { // Monto ?>
        <th data-name="Monto" class="<?= $Page->Monto->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Monto" class="Movimiento_Caja_Monto"><?= $Page->renderFieldHeader($Page->Monto) ?></div></th>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <th data-name="Monto_Bs" class="<?= $Page->Monto_Bs->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Monto_Bs" class="Movimiento_Caja_Monto_Bs"><?= $Page->renderFieldHeader($Page->Monto_Bs) ?></div></th>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <th data-name="Referencia" class="<?= $Page->Referencia->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Referencia" class="Movimiento_Caja_Referencia"><?= $Page->renderFieldHeader($Page->Referencia) ?></div></th>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <th data-name="Banco" class="<?= $Page->Banco->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Banco" class="Movimiento_Caja_Banco"><?= $Page->renderFieldHeader($Page->Banco) ?></div></th>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
        <th data-name="Nota" class="<?= $Page->Nota->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Nota" class="Movimiento_Caja_Nota"><?= $Page->renderFieldHeader($Page->Nota) ?></div></th>
<?php } ?>
<?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <th data-name="Fecha_Registro" class="<?= $Page->Fecha_Registro->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Fecha_Registro" class="Movimiento_Caja_Fecha_Registro"><?= $Page->renderFieldHeader($Page->Fecha_Registro) ?></div></th>
<?php } ?>
<?php if ($Page->Usuario->Visible) { // Usuario ?>
        <th data-name="Usuario" class="<?= $Page->Usuario->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Usuario" class="Movimiento_Caja_Usuario"><?= $Page->renderFieldHeader($Page->Usuario) ?></div></th>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
        <th data-name="Anulado" class="<?= $Page->Anulado->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Anulado" class="Movimiento_Caja_Anulado"><?= $Page->renderFieldHeader($Page->Anulado) ?></div></th>
<?php } ?>
<?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
        <th data-name="ID_Pago_Contrato" class="<?= $Page->ID_Pago_Contrato->headerCellClass() ?>"><div id="elh_Movimiento_Caja_ID_Pago_Contrato" class="Movimiento_Caja_ID_Pago_Contrato"><?= $Page->renderFieldHeader($Page->ID_Pago_Contrato) ?></div></th>
<?php } ?>
<?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <th data-name="Tipo_Movimiento" class="<?= $Page->Tipo_Movimiento->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Tipo_Movimiento" class="Movimiento_Caja_Tipo_Movimiento"><?= $Page->renderFieldHeader($Page->Tipo_Movimiento) ?></div></th>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <th data-name="Tasa_Moneda" class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Tasa_Moneda" class="Movimiento_Caja_Tasa_Moneda"><?= $Page->renderFieldHeader($Page->Tasa_Moneda) ?></div></th>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <th data-name="Monto_USD" class="<?= $Page->Monto_USD->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Monto_USD" class="Movimiento_Caja_Monto_USD"><?= $Page->renderFieldHeader($Page->Monto_USD) ?></div></th>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <th data-name="Tasa_USD" class="<?= $Page->Tasa_USD->headerCellClass() ?>"><div id="elh_Movimiento_Caja_Tasa_USD" class="Movimiento_Caja_Tasa_USD"><?= $Page->renderFieldHeader($Page->Tasa_USD) ?></div></th>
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
    <?php if ($Page->Numero_Movimiento->Visible) { // Numero_Movimiento ?>
        <td data-name="Numero_Movimiento"<?= $Page->Numero_Movimiento->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Numero_Movimiento" class="el_Movimiento_Caja_Numero_Movimiento">
<span<?= $Page->Numero_Movimiento->viewAttributes() ?>>
<?= $Page->Numero_Movimiento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Numero_Cobro_Pago->Visible) { // Numero_Cobro_Pago ?>
        <td data-name="Numero_Cobro_Pago"<?= $Page->Numero_Cobro_Pago->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Numero_Cobro_Pago" class="el_Movimiento_Caja_Numero_Cobro_Pago">
<span<?= $Page->Numero_Cobro_Pago->viewAttributes() ?>>
<?= $Page->Numero_Cobro_Pago->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tipo_Cuenta->Visible) { // Tipo_Cuenta ?>
        <td data-name="Tipo_Cuenta"<?= $Page->Tipo_Cuenta->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Tipo_Cuenta" class="el_Movimiento_Caja_Tipo_Cuenta">
<span<?= $Page->Tipo_Cuenta->viewAttributes() ?>>
<?= $Page->Tipo_Cuenta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha->Visible) { // Fecha ?>
        <td data-name="Fecha"<?= $Page->Fecha->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Fecha" class="el_Movimiento_Caja_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Hora->Visible) { // Hora ?>
        <td data-name="Hora"<?= $Page->Hora->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Hora" class="el_Movimiento_Caja_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Moneda->Visible) { // Moneda ?>
        <td data-name="Moneda"<?= $Page->Moneda->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Moneda" class="el_Movimiento_Caja_Moneda">
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Signo->Visible) { // Signo ?>
        <td data-name="Signo"<?= $Page->Signo->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Signo" class="el_Movimiento_Caja_Signo">
<span<?= $Page->Signo->viewAttributes() ?>>
<?= $Page->Signo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <td data-name="Metodo_Pago"<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Metodo_Pago" class="el_Movimiento_Caja_Metodo_Pago">
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto->Visible) { // Monto ?>
        <td data-name="Monto"<?= $Page->Monto->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Monto" class="el_Movimiento_Caja_Monto">
<span<?= $Page->Monto->viewAttributes() ?>>
<?= $Page->Monto->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <td data-name="Monto_Bs"<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Monto_Bs" class="el_Movimiento_Caja_Monto_Bs">
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Referencia->Visible) { // Referencia ?>
        <td data-name="Referencia"<?= $Page->Referencia->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Referencia" class="el_Movimiento_Caja_Referencia">
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Banco->Visible) { // Banco ?>
        <td data-name="Banco"<?= $Page->Banco->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Banco" class="el_Movimiento_Caja_Banco">
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nota->Visible) { // Nota ?>
        <td data-name="Nota"<?= $Page->Nota->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Nota" class="el_Movimiento_Caja_Nota">
<span<?= $Page->Nota->viewAttributes() ?>>
<?= $Page->Nota->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Fecha_Registro->Visible) { // Fecha_Registro ?>
        <td data-name="Fecha_Registro"<?= $Page->Fecha_Registro->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Fecha_Registro" class="el_Movimiento_Caja_Fecha_Registro">
<span<?= $Page->Fecha_Registro->viewAttributes() ?>>
<?= $Page->Fecha_Registro->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Usuario->Visible) { // Usuario ?>
        <td data-name="Usuario"<?= $Page->Usuario->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Usuario" class="el_Movimiento_Caja_Usuario">
<span<?= $Page->Usuario->viewAttributes() ?>>
<?= $Page->Usuario->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Anulado->Visible) { // Anulado ?>
        <td data-name="Anulado"<?= $Page->Anulado->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Anulado" class="el_Movimiento_Caja_Anulado">
<span<?= $Page->Anulado->viewAttributes() ?>>
<?= $Page->Anulado->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ID_Pago_Contrato->Visible) { // ID_Pago_Contrato ?>
        <td data-name="ID_Pago_Contrato"<?= $Page->ID_Pago_Contrato->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_ID_Pago_Contrato" class="el_Movimiento_Caja_ID_Pago_Contrato">
<span<?= $Page->ID_Pago_Contrato->viewAttributes() ?>>
<?= $Page->ID_Pago_Contrato->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tipo_Movimiento->Visible) { // Tipo_Movimiento ?>
        <td data-name="Tipo_Movimiento"<?= $Page->Tipo_Movimiento->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Tipo_Movimiento" class="el_Movimiento_Caja_Tipo_Movimiento">
<span<?= $Page->Tipo_Movimiento->viewAttributes() ?>>
<?= $Page->Tipo_Movimiento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <td data-name="Tasa_Moneda"<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Tasa_Moneda" class="el_Movimiento_Caja_Tasa_Moneda">
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <td data-name="Monto_USD"<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Monto_USD" class="el_Movimiento_Caja_Monto_USD">
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <td data-name="Tasa_USD"<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_Movimiento_Caja_Tasa_USD" class="el_Movimiento_Caja_Tasa_USD">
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
    ew.addEventHandlers("Movimiento_Caja");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
