<?php

namespace PHPMaker2024\Gym;

// Page object
$ArticuloAddopt = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Articulo: currentTable } });
var currentPageID = ew.PAGE_ID = "addopt";
var currentForm;
var fArticuloaddopt;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fArticuloaddopt")
        .setPageId("addopt")

        // Add fields
        .setFields([
            ["Codigo_de_Barra", [fields.Codigo_de_Barra.visible && fields.Codigo_de_Barra.required ? ew.Validators.required(fields.Codigo_de_Barra.caption) : null], fields.Codigo_de_Barra.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Categoria", [fields.Categoria.visible && fields.Categoria.required ? ew.Validators.required(fields.Categoria.caption) : null], fields.Categoria.isInvalid],
            ["De_Inventario", [fields.De_Inventario.visible && fields.De_Inventario.required ? ew.Validators.required(fields.De_Inventario.caption) : null], fields.De_Inventario.isInvalid],
            ["Activo", [fields.Activo.visible && fields.Activo.required ? ew.Validators.required(fields.Activo.caption) : null], fields.Activo.isInvalid]
        ])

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
            "Categoria": <?= $Page->Categoria->toClientList($Page) ?>,
            "De_Inventario": <?= $Page->De_Inventario->toClientList($Page) ?>,
            "Activo": <?= $Page->Activo->toClientList($Page) ?>,
        })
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
<?php $Page->showPageHeader(); ?>
<form name="fArticuloaddopt" id="fArticuloaddopt" class="ew-form" action="<?= HtmlEncode(GetUrl(Config("API_URL"))) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="<?= Config("API_ACTION_NAME") ?>" id="<?= Config("API_ACTION_NAME") ?>" value="<?= Config("API_ADD_ACTION") ?>">
<input type="hidden" name="<?= Config("API_OBJECT_NAME") ?>" id="<?= Config("API_OBJECT_NAME") ?>" value="Articulo">
<input type="hidden" name="addopt" id="addopt" value="1">
<?php if ($Page->Codigo_de_Barra->Visible) { // Codigo_de_Barra ?>
    <div id="r_Codigo_de_Barra"<?= $Page->Codigo_de_Barra->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Codigo_de_Barra"><?= $Page->Codigo_de_Barra->caption() ?><?= $Page->Codigo_de_Barra->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Codigo_de_Barra->cellAttributes() ?>>
<input type="<?= $Page->Codigo_de_Barra->getInputTextType() ?>" name="x_Codigo_de_Barra" id="x_Codigo_de_Barra" data-table="Articulo" data-field="x_Codigo_de_Barra" value="<?= $Page->Codigo_de_Barra->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Codigo_de_Barra->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Codigo_de_Barra->formatPattern()) ?>"<?= $Page->Codigo_de_Barra->editAttributes() ?> aria-describedby="x_Codigo_de_Barra_help">
<?= $Page->Codigo_de_Barra->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Codigo_de_Barra->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Nombre"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Nombre->cellAttributes() ?>>
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Articulo" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Categoria->Visible) { // Categoria ?>
    <div id="r_Categoria"<?= $Page->Categoria->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label"><?= $Page->Categoria->caption() ?><?= $Page->Categoria->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Categoria->cellAttributes() ?>>
<?php
if (IsRTL()) {
    $Page->Categoria->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_Categoria" class="ew-auto-suggest">
    <input type="<?= $Page->Categoria->getInputTextType() ?>" class="form-control" name="sv_x_Categoria" id="sv_x_Categoria" value="<?= RemoveHtml($Page->Categoria->EditValue) ?>" autocomplete="off" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Categoria->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Page->Categoria->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Categoria->formatPattern()) ?>"<?= $Page->Categoria->editAttributes() ?> aria-describedby="x_Categoria_help">
</span>
<selection-list hidden class="form-control" data-table="Articulo" data-field="x_Categoria" data-input="sv_x_Categoria" data-value-separator="<?= $Page->Categoria->displayValueSeparatorAttribute() ?>" name="x_Categoria" id="x_Categoria" value="<?= HtmlEncode($Page->Categoria->CurrentValue) ?>"></selection-list>
<?= $Page->Categoria->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Categoria->getErrorMessage() ?></div>
<script>
loadjs.ready("fArticuloaddopt", function() {
    fArticuloaddopt.createAutoSuggest(Object.assign({"id":"x_Categoria","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->Categoria->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Articulo.fields.Categoria.autoSuggestOptions));
});
</script>
<?= $Page->Categoria->Lookup->getParamTag($Page, "p_x_Categoria") ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->De_Inventario->Visible) { // De_Inventario ?>
    <div id="r_De_Inventario"<?= $Page->De_Inventario->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label"><?= $Page->De_Inventario->caption() ?><?= $Page->De_Inventario->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->De_Inventario->cellAttributes() ?>>
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->De_Inventario->isInvalidClass() ?>" data-table="Articulo" data-field="x_De_Inventario" data-boolean name="x_De_Inventario" id="x_De_Inventario" value="1"<?= ConvertToBool($Page->De_Inventario->CurrentValue) ? " checked" : "" ?><?= $Page->De_Inventario->editAttributes() ?> aria-describedby="x_De_Inventario_help">
    <div class="invalid-feedback"><?= $Page->De_Inventario->getErrorMessage() ?></div>
</div>
<?= $Page->De_Inventario->getCustomMessage() ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <div id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label"><?= $Page->Activo->caption() ?><?= $Page->Activo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Activo->cellAttributes() ?>>
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Activo->isInvalidClass() ?>" data-table="Articulo" data-field="x_Activo" data-boolean name="x_Activo" id="x_Activo" value="1"<?= ConvertToBool($Page->Activo->CurrentValue) ? " checked" : "" ?><?= $Page->Activo->editAttributes() ?> aria-describedby="x_Activo_help">
    <div class="invalid-feedback"><?= $Page->Activo->getErrorMessage() ?></div>
</div>
<?= $Page->Activo->getCustomMessage() ?>
</div></div>
    </div>
<?php } ?>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("Articulo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
