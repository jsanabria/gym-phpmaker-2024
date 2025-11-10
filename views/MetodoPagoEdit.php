<?php

namespace PHPMaker2024\Gym;

// Page object
$MetodoPagoEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fMetodo_Pagoedit" id="fMetodo_Pagoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Metodo_Pago: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fMetodo_Pagoedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fMetodo_Pagoedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Codigo", [fields.Codigo.visible && fields.Codigo.required ? ew.Validators.required(fields.Codigo.caption) : null], fields.Codigo.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Fecha_Creacion", [fields.Fecha_Creacion.visible && fields.Fecha_Creacion.required ? ew.Validators.required(fields.Fecha_Creacion.caption) : null, ew.Validators.datetime(fields.Fecha_Creacion.clientFormatPattern)], fields.Fecha_Creacion.isInvalid],
            ["abono", [fields.abono.visible && fields.abono.required ? ew.Validators.required(fields.abono.caption) : null], fields.abono.isInvalid],
            ["Anulado", [fields.Anulado.visible && fields.Anulado.required ? ew.Validators.required(fields.Anulado.caption) : null], fields.Anulado.isInvalid]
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
            "abono": <?= $Page->abono->toClientList($Page) ?>,
            "Anulado": <?= $Page->Anulado->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Metodo_Pago">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Codigo->Visible) { // Codigo ?>
    <div id="r_Codigo"<?= $Page->Codigo->rowAttributes() ?>>
        <label id="elh_Metodo_Pago_Codigo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Codigo->caption() ?><?= $Page->Codigo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Codigo->cellAttributes() ?>>
<span id="el_Metodo_Pago_Codigo">
<span<?= $Page->Codigo->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Codigo->getDisplayValue($Page->Codigo->EditValue))) ?>"></span>
<input type="hidden" data-table="Metodo_Pago" data-field="x_Codigo" data-hidden="1" name="x_Codigo" id="x_Codigo" value="<?= HtmlEncode($Page->Codigo->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Metodo_Pago_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Metodo_Pago_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Metodo_Pago" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
    <div id="r_Fecha_Creacion"<?= $Page->Fecha_Creacion->rowAttributes() ?>>
        <label id="elh_Metodo_Pago_Fecha_Creacion" for="x_Fecha_Creacion" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha_Creacion->caption() ?><?= $Page->Fecha_Creacion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Metodo_Pago_Fecha_Creacion">
<input type="<?= $Page->Fecha_Creacion->getInputTextType() ?>" name="x_Fecha_Creacion" id="x_Fecha_Creacion" data-table="Metodo_Pago" data-field="x_Fecha_Creacion" value="<?= $Page->Fecha_Creacion->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Creacion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Creacion->formatPattern()) ?>"<?= $Page->Fecha_Creacion->editAttributes() ?> aria-describedby="x_Fecha_Creacion_help">
<?= $Page->Fecha_Creacion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Creacion->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Creacion->ReadOnly && !$Page->Fecha_Creacion->Disabled && !isset($Page->Fecha_Creacion->EditAttrs["readonly"]) && !isset($Page->Fecha_Creacion->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fMetodo_Pagoedit", "datetimepicker"], function () {
    let format = "<?= DateFormat(7) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fMetodo_Pagoedit", "x_Fecha_Creacion", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->abono->Visible) { // abono ?>
    <div id="r_abono"<?= $Page->abono->rowAttributes() ?>>
        <label id="elh_Metodo_Pago_abono" class="<?= $Page->LeftColumnClass ?>"><?= $Page->abono->caption() ?><?= $Page->abono->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->abono->cellAttributes() ?>>
<span id="el_Metodo_Pago_abono">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->abono->isInvalidClass() ?>" data-table="Metodo_Pago" data-field="x_abono" data-boolean name="x_abono" id="x_abono" value="1"<?= ConvertToBool($Page->abono->CurrentValue) ? " checked" : "" ?><?= $Page->abono->editAttributes() ?> aria-describedby="x_abono_help">
    <div class="invalid-feedback"><?= $Page->abono->getErrorMessage() ?></div>
</div>
<?= $Page->abono->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Metodo_Pago_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Metodo_Pago_Anulado">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Anulado->isInvalidClass() ?>" data-table="Metodo_Pago" data-field="x_Anulado" data-boolean name="x_Anulado" id="x_Anulado" value="1"<?= ConvertToBool($Page->Anulado->CurrentValue) ? " checked" : "" ?><?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
    <div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</div>
<?= $Page->Anulado->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fMetodo_Pagoedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fMetodo_Pagoedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Metodo_Pago");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
