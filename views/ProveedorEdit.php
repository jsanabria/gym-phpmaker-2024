<?php

namespace PHPMaker2024\Gym;

// Page object
$ProveedorEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fProveedoredit" id="fProveedoredit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Proveedor: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fProveedoredit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fProveedoredit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Tipo", [fields.Tipo.visible && fields.Tipo.required ? ew.Validators.required(fields.Tipo.caption) : null], fields.Tipo.isInvalid],
            ["Rif", [fields.Rif.visible && fields.Rif.required ? ew.Validators.required(fields.Rif.caption) : null, ew.Validators.float], fields.Rif.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Direccion", [fields.Direccion.visible && fields.Direccion.required ? ew.Validators.required(fields.Direccion.caption) : null], fields.Direccion.isInvalid],
            ["Telefono", [fields.Telefono.visible && fields.Telefono.required ? ew.Validators.required(fields.Telefono.caption) : null], fields.Telefono.isInvalid],
            ["Telefono2", [fields.Telefono2.visible && fields.Telefono2.required ? ew.Validators.required(fields.Telefono2.caption) : null], fields.Telefono2.isInvalid],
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
            "Tipo": <?= $Page->Tipo->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Proveedor">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Tipo->Visible) { // Tipo ?>
    <div id="r_Tipo"<?= $Page->Tipo->rowAttributes() ?>>
        <label id="elh_Proveedor_Tipo" for="x_Tipo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tipo->caption() ?><?= $Page->Tipo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tipo->cellAttributes() ?>>
<span id="el_Proveedor_Tipo">
    <select
        id="x_Tipo"
        name="x_Tipo"
        class="form-select ew-select<?= $Page->Tipo->isInvalidClass() ?>"
        <?php if (!$Page->Tipo->IsNativeSelect) { ?>
        data-select2-id="fProveedoredit_x_Tipo"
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
loadjs.ready("fProveedoredit", function() {
    var options = { name: "x_Tipo", selectId: "fProveedoredit_x_Tipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fProveedoredit.lists.Tipo?.lookupOptions.length) {
        options.data = { id: "x_Tipo", form: "fProveedoredit" };
    } else {
        options.ajax = { id: "x_Tipo", form: "fProveedoredit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Proveedor.fields.Tipo.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Rif->Visible) { // Rif ?>
    <div id="r_Rif"<?= $Page->Rif->rowAttributes() ?>>
        <label id="elh_Proveedor_Rif" for="x_Rif" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Rif->caption() ?><?= $Page->Rif->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Rif->cellAttributes() ?>>
<span id="el_Proveedor_Rif">
<input type="<?= $Page->Rif->getInputTextType() ?>" name="x_Rif" id="x_Rif" data-table="Proveedor" data-field="x_Rif" value="<?= $Page->Rif->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Rif->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Rif->formatPattern()) ?>"<?= $Page->Rif->editAttributes() ?> aria-describedby="x_Rif_help">
<?= $Page->Rif->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Rif->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Proveedor_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Proveedor_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Proveedor" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Direccion->Visible) { // Direccion ?>
    <div id="r_Direccion"<?= $Page->Direccion->rowAttributes() ?>>
        <label id="elh_Proveedor_Direccion" for="x_Direccion" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Direccion->caption() ?><?= $Page->Direccion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Direccion->cellAttributes() ?>>
<span id="el_Proveedor_Direccion">
<input type="<?= $Page->Direccion->getInputTextType() ?>" name="x_Direccion" id="x_Direccion" data-table="Proveedor" data-field="x_Direccion" value="<?= $Page->Direccion->EditValue ?>" size="30" maxlength="200" placeholder="<?= HtmlEncode($Page->Direccion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Direccion->formatPattern()) ?>"<?= $Page->Direccion->editAttributes() ?> aria-describedby="x_Direccion_help">
<?= $Page->Direccion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Direccion->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <div id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <label id="elh_Proveedor_Telefono" for="x_Telefono" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Telefono->caption() ?><?= $Page->Telefono->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Telefono->cellAttributes() ?>>
<span id="el_Proveedor_Telefono">
<input type="<?= $Page->Telefono->getInputTextType() ?>" name="x_Telefono" id="x_Telefono" data-table="Proveedor" data-field="x_Telefono" value="<?= $Page->Telefono->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono->formatPattern()) ?>"<?= $Page->Telefono->editAttributes() ?> aria-describedby="x_Telefono_help">
<?= $Page->Telefono->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
    <div id="r_Telefono2"<?= $Page->Telefono2->rowAttributes() ?>>
        <label id="elh_Proveedor_Telefono2" for="x_Telefono2" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Telefono2->caption() ?><?= $Page->Telefono2->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Telefono2->cellAttributes() ?>>
<span id="el_Proveedor_Telefono2">
<input type="<?= $Page->Telefono2->getInputTextType() ?>" name="x_Telefono2" id="x_Telefono2" data-table="Proveedor" data-field="x_Telefono2" value="<?= $Page->Telefono2->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono2->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono2->formatPattern()) ?>"<?= $Page->Telefono2->editAttributes() ?> aria-describedby="x_Telefono2_help">
<?= $Page->Telefono2->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono2->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <div id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <label id="elh_Proveedor_Activo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Activo->caption() ?><?= $Page->Activo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Proveedor_Activo">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Activo->isInvalidClass() ?>" data-table="Proveedor" data-field="x_Activo" data-boolean name="x_Activo" id="x_Activo" value="1"<?= ConvertToBool($Page->Activo->CurrentValue) ? " checked" : "" ?><?= $Page->Activo->editAttributes() ?> aria-describedby="x_Activo_help">
    <div class="invalid-feedback"><?= $Page->Activo->getErrorMessage() ?></div>
</div>
<?= $Page->Activo->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Proveedor" data-field="x_Row_ID" data-hidden="1" name="x_Row_ID" id="x_Row_ID" value="<?= HtmlEncode($Page->Row_ID->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fProveedoredit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fProveedoredit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Proveedor");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
