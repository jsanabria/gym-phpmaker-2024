<?php

namespace PHPMaker2024\Gym;

// Page object
$FuncionesGrupoView = &$Page;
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
<form name="fFunciones_Grupoview" id="fFunciones_Grupoview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Funciones_Grupo: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fFunciones_Grupoview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fFunciones_Grupoview")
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
<input type="hidden" name="t" value="Funciones_Grupo">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->Grupo->Visible) { // Grupo ?>
    <tr id="r_Grupo"<?= $Page->Grupo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Funciones_Grupo_Grupo"><?= $Page->Grupo->caption() ?></span></td>
        <td data-name="Grupo"<?= $Page->Grupo->cellAttributes() ?>>
<span id="el_Funciones_Grupo_Grupo">
<span<?= $Page->Grupo->viewAttributes() ?>>
<?= $Page->Grupo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Funcion->Visible) { // Funcion ?>
    <tr id="r_Funcion"<?= $Page->Funcion->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_Funciones_Grupo_Funcion"><?= $Page->Funcion->caption() ?></span></td>
        <td data-name="Funcion"<?= $Page->Funcion->cellAttributes() ?>>
<span id="el_Funciones_Grupo_Funcion">
<span<?= $Page->Funcion->viewAttributes() ?>>
<?= $Page->Funcion->getViewValue() ?></span>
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
