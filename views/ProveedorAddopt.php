<?php

namespace PHPMaker2024\Gym;

// Page object
$ProveedorAddopt = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Proveedor: currentTable } });
var currentPageID = ew.PAGE_ID = "addopt";
var currentForm;
var fProveedoraddopt;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fProveedoraddopt")
        .setPageId("addopt")

        // Add fields
        .setFields([
            ["Tipo", [fields.Tipo.visible && fields.Tipo.required ? ew.Validators.required(fields.Tipo.caption) : null], fields.Tipo.isInvalid],
            ["Rif", [fields.Rif.visible && fields.Rif.required ? ew.Validators.required(fields.Rif.caption) : null, ew.Validators.float], fields.Rif.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Direccion", [fields.Direccion.visible && fields.Direccion.required ? ew.Validators.required(fields.Direccion.caption) : null], fields.Direccion.isInvalid],
            ["Telefono", [fields.Telefono.visible && fields.Telefono.required ? ew.Validators.required(fields.Telefono.caption) : null], fields.Telefono.isInvalid]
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
            "Tipo": <?= $Page->Tipo->toClientList($Page) ?>,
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
<form name="fProveedoraddopt" id="fProveedoraddopt" class="ew-form" action="<?= HtmlEncode(GetUrl(Config("API_URL"))) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="<?= Config("API_ACTION_NAME") ?>" id="<?= Config("API_ACTION_NAME") ?>" value="<?= Config("API_ADD_ACTION") ?>">
<input type="hidden" name="<?= Config("API_OBJECT_NAME") ?>" id="<?= Config("API_OBJECT_NAME") ?>" value="Proveedor">
<input type="hidden" name="addopt" id="addopt" value="1">
<?php if ($Page->Tipo->Visible) { // Tipo ?>
    <div id="r_Tipo"<?= $Page->Tipo->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Tipo"><?= $Page->Tipo->caption() ?><?= $Page->Tipo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Tipo->cellAttributes() ?>>
    <select
        id="x_Tipo"
        name="x_Tipo"
        class="form-select ew-select<?= $Page->Tipo->isInvalidClass() ?>"
        <?php if (!$Page->Tipo->IsNativeSelect) { ?>
        data-select2-id="fProveedoraddopt_x_Tipo"
        <?php } ?>
        data-table="Proveedor"
        data-field="x_Tipo"
        data-value-separator="<?= $Page->Tipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Tipo->getPlaceHolder()) ?>"
        <?= $Page->Tipo->editAttributes() ?>>
        <?= $Page->Tipo->selectOptionListHtml("x_Tipo") ?>
    </select>
    <?= $Page->Tipo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Tipo->getErrorMessage() ?></div>
<?php if (!$Page->Tipo->IsNativeSelect) { ?>
<script>
loadjs.ready("fProveedoraddopt", function() {
    var options = { name: "x_Tipo", selectId: "fProveedoraddopt_x_Tipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fProveedoraddopt.lists.Tipo?.lookupOptions.length) {
        options.data = { id: "x_Tipo", form: "fProveedoraddopt" };
    } else {
        options.ajax = { id: "x_Tipo", form: "fProveedoraddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Proveedor.fields.Tipo.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Rif->Visible) { // Rif ?>
    <div id="r_Rif"<?= $Page->Rif->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Rif"><?= $Page->Rif->caption() ?><?= $Page->Rif->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Rif->cellAttributes() ?>>
<input type="<?= $Page->Rif->getInputTextType() ?>" name="x_Rif" id="x_Rif" data-table="Proveedor" data-field="x_Rif" value="<?= $Page->Rif->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Rif->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Rif->formatPattern()) ?>"<?= $Page->Rif->editAttributes() ?> aria-describedby="x_Rif_help">
<?= $Page->Rif->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Rif->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Nombre"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Nombre->cellAttributes() ?>>
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Proveedor" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Direccion->Visible) { // Direccion ?>
    <div id="r_Direccion"<?= $Page->Direccion->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Direccion"><?= $Page->Direccion->caption() ?><?= $Page->Direccion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Direccion->cellAttributes() ?>>
<input type="<?= $Page->Direccion->getInputTextType() ?>" name="x_Direccion" id="x_Direccion" data-table="Proveedor" data-field="x_Direccion" value="<?= $Page->Direccion->EditValue ?>" size="30" maxlength="200" placeholder="<?= HtmlEncode($Page->Direccion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Direccion->formatPattern()) ?>"<?= $Page->Direccion->editAttributes() ?> aria-describedby="x_Direccion_help">
<?= $Page->Direccion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Direccion->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <div id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Telefono"><?= $Page->Telefono->caption() ?><?= $Page->Telefono->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Telefono->cellAttributes() ?>>
<input type="<?= $Page->Telefono->getInputTextType() ?>" name="x_Telefono" id="x_Telefono" data-table="Proveedor" data-field="x_Telefono" value="<?= $Page->Telefono->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono->formatPattern()) ?>"<?= $Page->Telefono->editAttributes() ?> aria-describedby="x_Telefono_help">
<?= $Page->Telefono->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono->getErrorMessage() ?></div>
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
    ew.addEventHandlers("Proveedor");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
