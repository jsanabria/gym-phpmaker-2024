<?php

namespace PHPMaker2024\Gym;

// Page object
$EntradasSalidasAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Entradas_Salidas: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fEntradas_Salidasadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fEntradas_Salidasadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Articulo", [fields.Articulo.visible && fields.Articulo.required ? ew.Validators.required(fields.Articulo.caption) : null], fields.Articulo.isInvalid],
            ["Cantidad_Movimiento", [fields.Cantidad_Movimiento.visible && fields.Cantidad_Movimiento.required ? ew.Validators.required(fields.Cantidad_Movimiento.caption) : null, ew.Validators.float], fields.Cantidad_Movimiento.isInvalid],
            ["Costo_Unidad", [fields.Costo_Unidad.visible && fields.Costo_Unidad.required ? ew.Validators.required(fields.Costo_Unidad.caption) : null, ew.Validators.float], fields.Costo_Unidad.isInvalid],
            ["Precio_Unidad", [fields.Precio_Unidad.visible && fields.Precio_Unidad.required ? ew.Validators.required(fields.Precio_Unidad.caption) : null, ew.Validators.float], fields.Precio_Unidad.isInvalid]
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
            "Articulo": <?= $Page->Articulo->toClientList($Page) ?>,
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
<?php
$Page->showMessage();
?>
<form name="fEntradas_Salidasadd" id="fEntradas_Salidasadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Entradas_Salidas">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<?php if ($Page->getCurrentMasterTable() == "Entradas") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Entradas">
<input type="hidden" name="fk_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->getSessionValue()) ?>">
<input type="hidden" name="fk_Id" value="<?= HtmlEncode($Page->Id_Documento->getSessionValue()) ?>">
<?php } ?>
<?php if ($Page->getCurrentMasterTable() == "Salidas") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="Salidas">
<input type="hidden" name="fk_Tipo_Documento" value="<?= HtmlEncode($Page->Tipo_Documento->getSessionValue()) ?>">
<input type="hidden" name="fk_Id" value="<?= HtmlEncode($Page->Id_Documento->getSessionValue()) ?>">
<?php } ?>
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Articulo->Visible) { // Articulo ?>
    <div id="r_Articulo"<?= $Page->Articulo->rowAttributes() ?>>
        <label id="elh_Entradas_Salidas_Articulo" for="x_Articulo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Articulo->caption() ?><?= $Page->Articulo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Articulo->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Articulo">
<div class="input-group flex-nowrap">
    <select
        id="x_Articulo"
        name="x_Articulo"
        class="form-control ew-select<?= $Page->Articulo->isInvalidClass() ?>"
        data-select2-id="fEntradas_Salidasadd_x_Articulo"
        data-table="Entradas_Salidas"
        data-field="x_Articulo"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Articulo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Articulo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Articulo->getPlaceHolder()) ?>"
        <?= $Page->Articulo->editAttributes() ?>>
        <?= $Page->Articulo->selectOptionListHtml("x_Articulo") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Articulo") && !$Page->Articulo->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x_Articulo" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Articulo->caption() ?>" data-title="<?= $Page->Articulo->caption() ?>" data-ew-action="add-option" data-el="x_Articulo" data-url="<?= GetUrl("ArticuloAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<?= $Page->Articulo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Articulo->getErrorMessage() ?></div>
<?= $Page->Articulo->Lookup->getParamTag($Page, "p_x_Articulo") ?>
<script>
loadjs.ready("fEntradas_Salidasadd", function() {
    var options = { name: "x_Articulo", selectId: "fEntradas_Salidasadd_x_Articulo" };
    if (fEntradas_Salidasadd.lists.Articulo?.lookupOptions.length) {
        options.data = { id: "x_Articulo", form: "fEntradas_Salidasadd" };
    } else {
        options.ajax = { id: "x_Articulo", form: "fEntradas_Salidasadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Entradas_Salidas.fields.Articulo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Cantidad_Movimiento->Visible) { // Cantidad_Movimiento ?>
    <div id="r_Cantidad_Movimiento"<?= $Page->Cantidad_Movimiento->rowAttributes() ?>>
        <label id="elh_Entradas_Salidas_Cantidad_Movimiento" for="x_Cantidad_Movimiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cantidad_Movimiento->caption() ?><?= $Page->Cantidad_Movimiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cantidad_Movimiento->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Cantidad_Movimiento">
<input type="<?= $Page->Cantidad_Movimiento->getInputTextType() ?>" name="x_Cantidad_Movimiento" id="x_Cantidad_Movimiento" data-table="Entradas_Salidas" data-field="x_Cantidad_Movimiento" value="<?= $Page->Cantidad_Movimiento->EditValue ?>" size="4" placeholder="<?= HtmlEncode($Page->Cantidad_Movimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cantidad_Movimiento->formatPattern()) ?>"<?= $Page->Cantidad_Movimiento->editAttributes() ?> aria-describedby="x_Cantidad_Movimiento_help">
<?= $Page->Cantidad_Movimiento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cantidad_Movimiento->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Costo_Unidad->Visible) { // Costo_Unidad ?>
    <div id="r_Costo_Unidad"<?= $Page->Costo_Unidad->rowAttributes() ?>>
        <label id="elh_Entradas_Salidas_Costo_Unidad" for="x_Costo_Unidad" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Costo_Unidad->caption() ?><?= $Page->Costo_Unidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Costo_Unidad->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Costo_Unidad">
<input type="<?= $Page->Costo_Unidad->getInputTextType() ?>" name="x_Costo_Unidad" id="x_Costo_Unidad" data-table="Entradas_Salidas" data-field="x_Costo_Unidad" value="<?= $Page->Costo_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Costo_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Costo_Unidad->formatPattern()) ?>"<?= $Page->Costo_Unidad->editAttributes() ?> aria-describedby="x_Costo_Unidad_help">
<?= $Page->Costo_Unidad->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Costo_Unidad->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Precio_Unidad->Visible) { // Precio_Unidad ?>
    <div id="r_Precio_Unidad"<?= $Page->Precio_Unidad->rowAttributes() ?>>
        <label id="elh_Entradas_Salidas_Precio_Unidad" for="x_Precio_Unidad" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Precio_Unidad->caption() ?><?= $Page->Precio_Unidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Precio_Unidad->cellAttributes() ?>>
<span id="el_Entradas_Salidas_Precio_Unidad">
<input type="<?= $Page->Precio_Unidad->getInputTextType() ?>" name="x_Precio_Unidad" id="x_Precio_Unidad" data-table="Entradas_Salidas" data-field="x_Precio_Unidad" value="<?= $Page->Precio_Unidad->EditValue ?>" size="10" placeholder="<?= HtmlEncode($Page->Precio_Unidad->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Precio_Unidad->formatPattern()) ?>"<?= $Page->Precio_Unidad->editAttributes() ?> aria-describedby="x_Precio_Unidad_help">
<?= $Page->Precio_Unidad->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Precio_Unidad->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <?php if (strval($Page->Tipo_Documento->getSessionValue()) != "") { ?>
    <input type="hidden" name="x_Tipo_Documento" id="x_Tipo_Documento" value="<?= HtmlEncode(strval($Page->Tipo_Documento->getSessionValue())) ?>">
    <?php } ?>
    <?php if (strval($Page->Id_Documento->getSessionValue()) != "") { ?>
    <input type="hidden" name="x_Id_Documento" id="x_Id_Documento" value="<?= HtmlEncode(strval($Page->Id_Documento->getSessionValue())) ?>">
    <?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fEntradas_Salidasadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fEntradas_Salidasadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("Entradas_Salidas");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
