<?php

namespace PHPMaker2024\Gym;

// Page object
$ArticuloEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fArticuloedit" id="fArticuloedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Articulo: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fArticuloedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fArticuloedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Codigo_de_Barra", [fields.Codigo_de_Barra.visible && fields.Codigo_de_Barra.required ? ew.Validators.required(fields.Codigo_de_Barra.caption) : null], fields.Codigo_de_Barra.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Categoria", [fields.Categoria.visible && fields.Categoria.required ? ew.Validators.required(fields.Categoria.caption) : null], fields.Categoria.isInvalid],
            ["De_Inventario", [fields.De_Inventario.visible && fields.De_Inventario.required ? ew.Validators.required(fields.De_Inventario.caption) : null], fields.De_Inventario.isInvalid],
            ["Costo", [fields.Costo.visible && fields.Costo.required ? ew.Validators.required(fields.Costo.caption) : null, ew.Validators.float], fields.Costo.isInvalid],
            ["Precio", [fields.Precio.visible && fields.Precio.required ? ew.Validators.required(fields.Precio.caption) : null, ew.Validators.float], fields.Precio.isInvalid],
            ["Alicuota", [fields.Alicuota.visible && fields.Alicuota.required ? ew.Validators.required(fields.Alicuota.caption) : null, ew.Validators.float], fields.Alicuota.isInvalid],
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
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Articulo">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Articulo_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Articulo_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Articulo" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Codigo_de_Barra->Visible) { // Codigo_de_Barra ?>
    <div id="r_Codigo_de_Barra"<?= $Page->Codigo_de_Barra->rowAttributes() ?>>
        <label id="elh_Articulo_Codigo_de_Barra" for="x_Codigo_de_Barra" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Codigo_de_Barra->caption() ?><?= $Page->Codigo_de_Barra->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Codigo_de_Barra->cellAttributes() ?>>
<span id="el_Articulo_Codigo_de_Barra">
<input type="<?= $Page->Codigo_de_Barra->getInputTextType() ?>" name="x_Codigo_de_Barra" id="x_Codigo_de_Barra" data-table="Articulo" data-field="x_Codigo_de_Barra" value="<?= $Page->Codigo_de_Barra->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Codigo_de_Barra->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Codigo_de_Barra->formatPattern()) ?>"<?= $Page->Codigo_de_Barra->editAttributes() ?> aria-describedby="x_Codigo_de_Barra_help">
<?= $Page->Codigo_de_Barra->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Codigo_de_Barra->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Articulo_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Articulo_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Articulo" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Categoria->Visible) { // Categoria ?>
    <div id="r_Categoria"<?= $Page->Categoria->rowAttributes() ?>>
        <label id="elh_Articulo_Categoria" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Categoria->caption() ?><?= $Page->Categoria->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Categoria->cellAttributes() ?>>
<span id="el_Articulo_Categoria">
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
loadjs.ready("fArticuloedit", function() {
    fArticuloedit.createAutoSuggest(Object.assign({"id":"x_Categoria","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->Categoria->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.Articulo.fields.Categoria.autoSuggestOptions));
});
</script>
<?= $Page->Categoria->Lookup->getParamTag($Page, "p_x_Categoria") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->De_Inventario->Visible) { // De_Inventario ?>
    <div id="r_De_Inventario"<?= $Page->De_Inventario->rowAttributes() ?>>
        <label id="elh_Articulo_De_Inventario" class="<?= $Page->LeftColumnClass ?>"><?= $Page->De_Inventario->caption() ?><?= $Page->De_Inventario->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->De_Inventario->cellAttributes() ?>>
<span id="el_Articulo_De_Inventario">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->De_Inventario->isInvalidClass() ?>" data-table="Articulo" data-field="x_De_Inventario" data-boolean name="x_De_Inventario" id="x_De_Inventario" value="1"<?= ConvertToBool($Page->De_Inventario->CurrentValue) ? " checked" : "" ?><?= $Page->De_Inventario->editAttributes() ?> aria-describedby="x_De_Inventario_help">
    <div class="invalid-feedback"><?= $Page->De_Inventario->getErrorMessage() ?></div>
</div>
<?= $Page->De_Inventario->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Costo->Visible) { // Costo ?>
    <div id="r_Costo"<?= $Page->Costo->rowAttributes() ?>>
        <label id="elh_Articulo_Costo" for="x_Costo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Costo->caption() ?><?= $Page->Costo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Costo->cellAttributes() ?>>
<span id="el_Articulo_Costo">
<input type="<?= $Page->Costo->getInputTextType() ?>" name="x_Costo" id="x_Costo" data-table="Articulo" data-field="x_Costo" value="<?= $Page->Costo->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Costo->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo->formatPattern()) ?>"<?= $Page->Costo->editAttributes() ?> aria-describedby="x_Costo_help">
<?= $Page->Costo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Costo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Precio->Visible) { // Precio ?>
    <div id="r_Precio"<?= $Page->Precio->rowAttributes() ?>>
        <label id="elh_Articulo_Precio" for="x_Precio" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Precio->caption() ?><?= $Page->Precio->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Precio->cellAttributes() ?>>
<span id="el_Articulo_Precio">
<input type="<?= $Page->Precio->getInputTextType() ?>" name="x_Precio" id="x_Precio" data-table="Articulo" data-field="x_Precio" value="<?= $Page->Precio->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Precio->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio->formatPattern()) ?>"<?= $Page->Precio->editAttributes() ?> aria-describedby="x_Precio_help">
<?= $Page->Precio->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Precio->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Alicuota->Visible) { // Alicuota ?>
    <div id="r_Alicuota"<?= $Page->Alicuota->rowAttributes() ?>>
        <label id="elh_Articulo_Alicuota" for="x_Alicuota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Alicuota->caption() ?><?= $Page->Alicuota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Alicuota->cellAttributes() ?>>
<span id="el_Articulo_Alicuota">
<input type="<?= $Page->Alicuota->getInputTextType() ?>" name="x_Alicuota" id="x_Alicuota" data-table="Articulo" data-field="x_Alicuota" value="<?= $Page->Alicuota->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Alicuota->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Alicuota->formatPattern()) ?>"<?= $Page->Alicuota->editAttributes() ?> aria-describedby="x_Alicuota_help">
<?= $Page->Alicuota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Alicuota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <div id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <label id="elh_Articulo_Activo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Activo->caption() ?><?= $Page->Activo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Articulo_Activo">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Activo->isInvalidClass() ?>" data-table="Articulo" data-field="x_Activo" data-boolean name="x_Activo" id="x_Activo" value="1"<?= ConvertToBool($Page->Activo->CurrentValue) ? " checked" : "" ?><?= $Page->Activo->editAttributes() ?> aria-describedby="x_Activo_help">
    <div class="invalid-feedback"><?= $Page->Activo->getErrorMessage() ?></div>
</div>
<?= $Page->Activo->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fArticuloedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fArticuloedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
</main>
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
