<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasPagosPreview = &$Page;
?>
<script>
ew.deepAssign(ew.vars, { tables: { Entradas_Pagos: <?= JsonEncode($Page->toClientVar()) ?> } });
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php $Page->showPageHeader(); ?>
<?php if ($Page->TotalRecords > 0) { ?>
<div class="card ew-grid <?= $Page->TableGridClass ?>"><!-- .card -->
<div class="card-header ew-grid-upper-panel ew-preview-upper-panel"><!-- .card-header -->
<?= $Page->Pager->render() ?>
<?php if ($Page->OtherOptions->visible()) { ?>
<div class="ew-preview-other-options">
<?php
    foreach ($Page->OtherOptions as $option) {
        $option->render("body");
    }
?>
</div>
<?php } ?>
</div><!-- /.card-header -->
<div class="card-body ew-preview-middle-panel ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>"><!-- .card-body -->
<table class="<?= $Page->TableClass ?>"><!-- .table -->
    <thead><!-- Table header -->
        <tr class="ew-table-header">
<?php
// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->Id->Visible) { // Id ?>
    <?php if (!$Page->Id->Sortable || !$Page->sortUrl($Page->Id)) { ?>
        <th class="<?= $Page->Id->headerCellClass() ?>"><?= $Page->Id->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Id->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Id->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Id->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Id->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Id->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <?php if (!$Page->Fecha->Sortable || !$Page->sortUrl($Page->Fecha)) { ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><?= $Page->Fecha->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Fecha->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Fecha->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Fecha->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Fecha->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Fecha->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <?php if (!$Page->Hora->Sortable || !$Page->sortUrl($Page->Hora)) { ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><?= $Page->Hora->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Hora->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Hora->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Hora->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Hora->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Hora->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
    <?php if (!$Page->Entrada->Sortable || !$Page->sortUrl($Page->Entrada)) { ?>
        <th class="<?= $Page->Entrada->headerCellClass() ?>"><?= $Page->Entrada->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Entrada->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Entrada->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Entrada->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Entrada->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Entrada->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <?php if (!$Page->Metodo_Pago->Sortable || !$Page->sortUrl($Page->Metodo_Pago)) { ?>
        <th class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><?= $Page->Metodo_Pago->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Metodo_Pago->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Metodo_Pago->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Metodo_Pago->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Metodo_Pago->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Metodo_Pago->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <?php if (!$Page->Referencia->Sortable || !$Page->sortUrl($Page->Referencia)) { ?>
        <th class="<?= $Page->Referencia->headerCellClass() ?>"><?= $Page->Referencia->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Referencia->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Referencia->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Referencia->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Referencia->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Referencia->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <?php if (!$Page->Monto_Moneda->Sortable || !$Page->sortUrl($Page->Monto_Moneda)) { ?>
        <th class="<?= $Page->Monto_Moneda->headerCellClass() ?>"><?= $Page->Monto_Moneda->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Monto_Moneda->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Monto_Moneda->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Monto_Moneda->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Monto_Moneda->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Monto_Moneda->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <?php if (!$Page->Moneda->Sortable || !$Page->sortUrl($Page->Moneda)) { ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><?= $Page->Moneda->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Moneda->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Moneda->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Moneda->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Moneda->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Moneda->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <?php if (!$Page->Tasa_Moneda->Sortable || !$Page->sortUrl($Page->Tasa_Moneda)) { ?>
        <th class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><?= $Page->Tasa_Moneda->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Tasa_Moneda->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Tasa_Moneda->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Tasa_Moneda->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Tasa_Moneda->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Tasa_Moneda->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <?php if (!$Page->Monto_Bs->Sortable || !$Page->sortUrl($Page->Monto_Bs)) { ?>
        <th class="<?= $Page->Monto_Bs->headerCellClass() ?>"><?= $Page->Monto_Bs->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Monto_Bs->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Monto_Bs->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Monto_Bs->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Monto_Bs->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Monto_Bs->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <?php if (!$Page->Tasa_USD->Sortable || !$Page->sortUrl($Page->Tasa_USD)) { ?>
        <th class="<?= $Page->Tasa_USD->headerCellClass() ?>"><?= $Page->Tasa_USD->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Tasa_USD->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Tasa_USD->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Tasa_USD->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Tasa_USD->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Tasa_USD->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <?php if (!$Page->Monto_USD->Sortable || !$Page->sortUrl($Page->Monto_USD)) { ?>
        <th class="<?= $Page->Monto_USD->headerCellClass() ?>"><?= $Page->Monto_USD->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Monto_USD->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Monto_USD->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Monto_USD->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Monto_USD->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Monto_USD->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <?php if (!$Page->Banco->Sortable || !$Page->sortUrl($Page->Banco)) { ?>
        <th class="<?= $Page->Banco->headerCellClass() ?>"><?= $Page->Banco->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Banco->headerCellClass() ?>"><div role="button" data-table="Entradas_Pagos" data-sort="<?= HtmlEncode($Page->Banco->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Banco->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Banco->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Banco->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
        </tr>
    </thead>
    <tbody><!-- Table body -->
<?php
$Page->RecordCount = 0;
$Page->RowCount = 0;
while ($Page->fetch()) {
    // Init row class and style
    $Page->RecordCount++;
    $Page->RowCount++;
    $Page->CssStyle = "";
    $Page->loadListRowValues($Page->CurrentRow);

    // Render row
    $Page->RowType = RowType::PREVIEW; // Preview record
    $Page->resetAttributes();
    $Page->renderListRow();

    // Set up row attributes
    $Page->RowAttrs->merge([
        "data-rowindex" => $Page->RowCount,
        "class" => ($Page->RowCount % 2 != 1) ? "ew-table-alt-row" : "",

        // Add row attributes for expandable row
        "data-widget" => "expandable-table",
        "aria-expanded" => "false",
    ]);

    // Render list options
    $Page->renderListOptions();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
<?php if ($Page->Id->Visible) { // Id ?>
        <!-- Id -->
        <td<?= $Page->Id->cellAttributes() ?>>
<span<?= $Page->Id->viewAttributes() ?>>
<?= $Page->Id->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
        <!-- Fecha -->
        <td<?= $Page->Fecha->cellAttributes() ?>>
<span<?= $Page->Fecha->viewAttributes() ?>>
<?= $Page->Fecha->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
        <!-- Hora -->
        <td<?= $Page->Hora->cellAttributes() ?>>
<span<?= $Page->Hora->viewAttributes() ?>>
<?= $Page->Hora->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Entrada->Visible) { // Entrada ?>
        <!-- Entrada -->
        <td<?= $Page->Entrada->cellAttributes() ?>>
<span<?= $Page->Entrada->viewAttributes() ?>>
<?= $Page->Entrada->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
        <!-- Metodo_Pago -->
        <td<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span<?= $Page->Metodo_Pago->viewAttributes() ?>>
<?= $Page->Metodo_Pago->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
        <!-- Referencia -->
        <td<?= $Page->Referencia->cellAttributes() ?>>
<span<?= $Page->Referencia->viewAttributes() ?>>
<?= $Page->Referencia->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
        <!-- Monto_Moneda -->
        <td<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span<?= $Page->Monto_Moneda->viewAttributes() ?>>
<?= $Page->Monto_Moneda->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
        <!-- Moneda -->
        <td<?= $Page->Moneda->cellAttributes() ?>>
<span<?= $Page->Moneda->viewAttributes() ?>>
<?= $Page->Moneda->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
        <!-- Tasa_Moneda -->
        <td<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span<?= $Page->Tasa_Moneda->viewAttributes() ?>>
<?= $Page->Tasa_Moneda->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
        <!-- Monto_Bs -->
        <td<?= $Page->Monto_Bs->cellAttributes() ?>>
<span<?= $Page->Monto_Bs->viewAttributes() ?>>
<?= $Page->Monto_Bs->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
        <!-- Tasa_USD -->
        <td<?= $Page->Tasa_USD->cellAttributes() ?>>
<span<?= $Page->Tasa_USD->viewAttributes() ?>>
<?= $Page->Tasa_USD->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
        <!-- Monto_USD -->
        <td<?= $Page->Monto_USD->cellAttributes() ?>>
<span<?= $Page->Monto_USD->viewAttributes() ?>>
<?= $Page->Monto_USD->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
        <!-- Banco -->
        <td<?= $Page->Banco->cellAttributes() ?>>
<span<?= $Page->Banco->viewAttributes() ?>>
<?= $Page->Banco->getViewValue() ?></span>
</td>
<?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
} // while
?>
    </tbody>
</table><!-- /.table -->
</div><!-- /.card-body -->
<div class="card-footer ew-grid-lower-panel ew-preview-lower-panel"><!-- .card-footer -->
<?= $Page->Pager->render() ?>
<?php if ($Page->OtherOptions->visible()) { ?>
<div class="ew-preview-other-options">
<?php
    foreach ($Page->OtherOptions as $option) {
        $option->render("body");
    }
?>
</div>
<?php } ?>
</div><!-- /.card-footer -->
</div><!-- /.card -->
<?php } else { // No record ?>
<div class="card border-0"><!-- .card -->
<div class="ew-detail-count"><?= $Language->phrase("NoRecord") ?></div>
<?php if ($Page->OtherOptions->visible()) { ?>
<div class="ew-preview-other-options">
<?php
    foreach ($Page->OtherOptions as $option) {
        $option->render("body");
    }
?>
</div>
<?php } ?>
</div><!-- /.card -->
<?php } ?>
<?php
foreach ($Page->DetailCounts as $detailTblVar => $detailCount) {
?>
<div class="ew-detail-count d-none" data-table="<?= $detailTblVar ?>" data-count="<?= $detailCount ?>"><?= FormatInteger($detailCount) ?></div>
<?php
}
?>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php
$Page->Recordset?->free();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
