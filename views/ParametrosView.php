<?php

namespace PHPMaker2024\Gym;

// Page object
$ParametrosView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="fParametrosview" id="fParametrosview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Parametros: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fParametrosview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fParametrosview")
        .setPageId("view")
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Parametros">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Alerta_Vencimiento_Contrato->Visible) { // Alerta_Vencimiento_Contrato ?>
    <tr id="r_Alerta_Vencimiento_Contrato"<?= $Page->Alerta_Vencimiento_Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Parametros_Alerta_Vencimiento_Contrato"><?= $Page->Alerta_Vencimiento_Contrato->caption() ?></span></td>
        <td data-name="Alerta_Vencimiento_Contrato"<?= $Page->Alerta_Vencimiento_Contrato->cellAttributes() ?>>
<span id="el_Parametros_Alerta_Vencimiento_Contrato">
<span<?= $Page->Alerta_Vencimiento_Contrato->viewAttributes() ?>>
<?= $Page->Alerta_Vencimiento_Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Alerta_Vencido_Contrato->Visible) { // Alerta_Vencido_Contrato ?>
    <tr id="r_Alerta_Vencido_Contrato"<?= $Page->Alerta_Vencido_Contrato->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Parametros_Alerta_Vencido_Contrato"><?= $Page->Alerta_Vencido_Contrato->caption() ?></span></td>
        <td data-name="Alerta_Vencido_Contrato"<?= $Page->Alerta_Vencido_Contrato->cellAttributes() ?>>
<span id="el_Parametros_Alerta_Vencido_Contrato">
<span<?= $Page->Alerta_Vencido_Contrato->viewAttributes() ?>>
<?= $Page->Alerta_Vencido_Contrato->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
