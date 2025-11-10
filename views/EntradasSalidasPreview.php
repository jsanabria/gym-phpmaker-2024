<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasSalidasPreview = &$Page;
?>
<script>
ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: <?= JsonEncode($Page->toClientVar()) ?> } });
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
<?php if ($Page->Articulo->Visible) { // Articulo ?>
    <?php if (!$Page->Articulo->Sortable || !$Page->sortUrl($Page->Articulo)) { ?>
        <th class="<?= $Page->Articulo->headerCellClass() ?>"><?= $Page->Articulo->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Articulo->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Articulo->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Articulo->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Articulo->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Articulo->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
    <?php if (!$Page->Cantidad_Movimiento->Sortable || !$Page->sortUrl($Page->Cantidad_Movimiento)) { ?>
        <th class="<?= $Page->Cantidad_Movimiento->headerCellClass() ?>"><?= $Page->Cantidad_Movimiento->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Cantidad_Movimiento->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Cantidad_Movimiento->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Cantidad_Movimiento->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Cantidad_Movimiento->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Cantidad_Movimiento->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
    <?php if (!$Page->Costo_Unidad->Sortable || !$Page->sortUrl($Page->Costo_Unidad)) { ?>
        <th class="<?= $Page->Costo_Unidad->headerCellClass() ?>"><?= $Page->Costo_Unidad->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Costo_Unidad->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Costo_Unidad->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Costo_Unidad->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Costo_Unidad->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Costo_Unidad->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
    <?php if (!$Page->Costo->Sortable || !$Page->sortUrl($Page->Costo)) { ?>
        <th class="<?= $Page->Costo->headerCellClass() ?>"><?= $Page->Costo->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Costo->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Costo->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Costo->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Costo->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Costo->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
    <?php if (!$Page->Precio_Unidad->Sortable || !$Page->sortUrl($Page->Precio_Unidad)) { ?>
        <th class="<?= $Page->Precio_Unidad->headerCellClass() ?>"><?= $Page->Precio_Unidad->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Precio_Unidad->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Precio_Unidad->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Precio_Unidad->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Precio_Unidad->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Precio_Unidad->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
    <?php if (!$Page->Precio->Sortable || !$Page->sortUrl($Page->Precio)) { ?>
        <th class="<?= $Page->Precio->headerCellClass() ?>"><?= $Page->Precio->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Precio->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Precio->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Precio->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Precio->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Precio->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
    <?php if (!$Page->Alicuota->Sortable || !$Page->sortUrl($Page->Alicuota)) { ?>
        <th class="<?= $Page->Alicuota->headerCellClass() ?>"><?= $Page->Alicuota->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->Alicuota->headerCellClass() ?>"><div role="button" data-table="Entradas_Salidas" data-sort="<?= HtmlEncode($Page->Alicuota->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->Alicuota->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->Alicuota->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->Alicuota->getSortIcon() ?></span>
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
<?php if ($Page->Articulo->Visible) { // Articulo ?>
        <!-- Articulo -->
        <td<?= $Page->Articulo->cellAttributes() ?>>
<span<?= $Page->Articulo->viewAttributes() ?>>
<?= $Page->Articulo->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
        <!-- Cantidad_Movimiento -->
        <td<?= $Page->Cantidad_Movimiento->cellAttributes() ?>>
<span<?= $Page->Cantidad_Movimiento->viewAttributes() ?>>
<?= $Page->Cantidad_Movimiento->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
        <!-- Costo_Unidad -->
        <td<?= $Page->Costo_Unidad->cellAttributes() ?>>
<span<?= $Page->Costo_Unidad->viewAttributes() ?>>
<?= $Page->Costo_Unidad->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
        <!-- Costo -->
        <td<?= $Page->Costo->cellAttributes() ?>>
<span<?= $Page->Costo->viewAttributes() ?>>
<?= $Page->Costo->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
        <!-- Precio_Unidad -->
        <td<?= $Page->Precio_Unidad->cellAttributes() ?>>
<span<?= $Page->Precio_Unidad->viewAttributes() ?>>
<?= $Page->Precio_Unidad->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
        <!-- Precio -->
        <td<?= $Page->Precio->cellAttributes() ?>>
<span<?= $Page->Precio->viewAttributes() ?>>
<?= $Page->Precio->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
        <!-- Alicuota -->
        <td<?= $Page->Alicuota->cellAttributes() ?>>
<span<?= $Page->Alicuota->viewAttributes() ?>>
<?= $Page->Alicuota->getViewValue() ?></span>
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
