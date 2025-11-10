<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoPagosEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fContrato_Pagosedit" id="fContrato_Pagosedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Pagos: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fContrato_Pagosedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Pagosedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Id", [fields.Id.visible && fields.Id.required ? ew.Validators.required(fields.Id.caption) : null], fields.Id.isInvalid],
            ["Contrato", [fields.Contrato.visible && fields.Contrato.required ? ew.Validators.required(fields.Contrato.caption) : null, ew.Validators.integer], fields.Contrato.isInvalid],
            ["Metodo_Pago", [fields.Metodo_Pago.visible && fields.Metodo_Pago.required ? ew.Validators.required(fields.Metodo_Pago.caption) : null, ew.Validators.integer], fields.Metodo_Pago.isInvalid],
            ["Referencia", [fields.Referencia.visible && fields.Referencia.required ? ew.Validators.required(fields.Referencia.caption) : null], fields.Referencia.isInvalid],
            ["Monto_Moneda", [fields.Monto_Moneda.visible && fields.Monto_Moneda.required ? ew.Validators.required(fields.Monto_Moneda.caption) : null, ew.Validators.float], fields.Monto_Moneda.isInvalid],
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Tasa_Moneda", [fields.Tasa_Moneda.visible && fields.Tasa_Moneda.required ? ew.Validators.required(fields.Tasa_Moneda.caption) : null, ew.Validators.float], fields.Tasa_Moneda.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Tasa_USD", [fields.Tasa_USD.visible && fields.Tasa_USD.required ? ew.Validators.required(fields.Tasa_USD.caption) : null, ew.Validators.float], fields.Tasa_USD.isInvalid],
            ["Monto_USD", [fields.Monto_USD.visible && fields.Monto_USD.required ? ew.Validators.required(fields.Monto_USD.caption) : null, ew.Validators.float], fields.Monto_USD.isInvalid],
            ["Banco", [fields.Banco.visible && fields.Banco.required ? ew.Validators.required(fields.Banco.caption) : null, ew.Validators.integer], fields.Banco.isInvalid]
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
<input type="hidden" name="t" value="Contrato_Pagos">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Id->Visible) { // Id ?>
    <div id="r_Id"<?= $Page->Id->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Id->caption() ?><?= $Page->Id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Id->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Id">
<span<?= $Page->Id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Id->getDisplayValue($Page->Id->EditValue))) ?>"></span>
<input type="hidden" data-table="Contrato_Pagos" data-field="x_Id" data-hidden="1" name="x_Id" id="x_Id" value="<?= HtmlEncode($Page->Id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
    <div id="r_Contrato"<?= $Page->Contrato->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Contrato" for="x_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Contrato->caption() ?><?= $Page->Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Contrato->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Contrato">
<input type="<?= $Page->Contrato->getInputTextType() ?>" name="x_Contrato" id="x_Contrato" data-table="Contrato_Pagos" data-field="x_Contrato" value="<?= $Page->Contrato->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Contrato->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Contrato->formatPattern()) ?>"<?= $Page->Contrato->editAttributes() ?> aria-describedby="x_Contrato_help">
<?= $Page->Contrato->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Contrato->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Metodo_Pago->Visible) { // Metodo_Pago ?>
    <div id="r_Metodo_Pago"<?= $Page->Metodo_Pago->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Metodo_Pago" for="x_Metodo_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Metodo_Pago->caption() ?><?= $Page->Metodo_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Metodo_Pago->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Metodo_Pago">
<input type="<?= $Page->Metodo_Pago->getInputTextType() ?>" name="x_Metodo_Pago" id="x_Metodo_Pago" data-table="Contrato_Pagos" data-field="x_Metodo_Pago" value="<?= $Page->Metodo_Pago->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Metodo_Pago->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Metodo_Pago->formatPattern()) ?>"<?= $Page->Metodo_Pago->editAttributes() ?> aria-describedby="x_Metodo_Pago_help">
<?= $Page->Metodo_Pago->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Metodo_Pago->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Referencia->Visible) { // Referencia ?>
    <div id="r_Referencia"<?= $Page->Referencia->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Referencia" for="x_Referencia" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Referencia->caption() ?><?= $Page->Referencia->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Referencia->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Referencia">
<input type="<?= $Page->Referencia->getInputTextType() ?>" name="x_Referencia" id="x_Referencia" data-table="Contrato_Pagos" data-field="x_Referencia" value="<?= $Page->Referencia->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Referencia->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Referencia->formatPattern()) ?>"<?= $Page->Referencia->editAttributes() ?> aria-describedby="x_Referencia_help">
<?= $Page->Referencia->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Referencia->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Moneda->Visible) { // Monto_Moneda ?>
    <div id="r_Monto_Moneda"<?= $Page->Monto_Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_Moneda" for="x_Monto_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Moneda->caption() ?><?= $Page->Monto_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_Moneda">
<input type="<?= $Page->Monto_Moneda->getInputTextType() ?>" name="x_Monto_Moneda" id="x_Monto_Moneda" data-table="Contrato_Pagos" data-field="x_Monto_Moneda" value="<?= $Page->Monto_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Moneda->formatPattern()) ?>"<?= $Page->Monto_Moneda->editAttributes() ?> aria-describedby="x_Monto_Moneda_help">
<?= $Page->Monto_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Moneda">
<input type="<?= $Page->Moneda->getInputTextType() ?>" name="x_Moneda" id="x_Moneda" data-table="Contrato_Pagos" data-field="x_Moneda" value="<?= $Page->Moneda->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Moneda->formatPattern()) ?>"<?= $Page->Moneda->editAttributes() ?> aria-describedby="x_Moneda_help">
<?= $Page->Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_Moneda->Visible) { // Tasa_Moneda ?>
    <div id="r_Tasa_Moneda"<?= $Page->Tasa_Moneda->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Tasa_Moneda" for="x_Tasa_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_Moneda->caption() ?><?= $Page->Tasa_Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_Moneda->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Tasa_Moneda">
<input type="<?= $Page->Tasa_Moneda->getInputTextType() ?>" name="x_Tasa_Moneda" id="x_Tasa_Moneda" data-table="Contrato_Pagos" data-field="x_Tasa_Moneda" value="<?= $Page->Tasa_Moneda->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_Moneda->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_Moneda->formatPattern()) ?>"<?= $Page->Tasa_Moneda->editAttributes() ?> aria-describedby="x_Tasa_Moneda_help">
<?= $Page->Tasa_Moneda->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_Moneda->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <div id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_Bs" for="x_Monto_Bs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_Bs->caption() ?><?= $Page->Monto_Bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_Bs->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_Bs">
<input type="<?= $Page->Monto_Bs->getInputTextType() ?>" name="x_Monto_Bs" id="x_Monto_Bs" data-table="Contrato_Pagos" data-field="x_Monto_Bs" value="<?= $Page->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Bs->formatPattern()) ?>"<?= $Page->Monto_Bs->editAttributes() ?> aria-describedby="x_Monto_Bs_help">
<?= $Page->Monto_Bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Bs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa_USD->Visible) { // Tasa_USD ?>
    <div id="r_Tasa_USD"<?= $Page->Tasa_USD->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Tasa_USD" for="x_Tasa_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa_USD->caption() ?><?= $Page->Tasa_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa_USD->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Tasa_USD">
<input type="<?= $Page->Tasa_USD->getInputTextType() ?>" name="x_Tasa_USD" id="x_Tasa_USD" data-table="Contrato_Pagos" data-field="x_Tasa_USD" value="<?= $Page->Tasa_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa_USD->formatPattern()) ?>"<?= $Page->Tasa_USD->editAttributes() ?> aria-describedby="x_Tasa_USD_help">
<?= $Page->Tasa_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_USD->Visible) { // Monto_USD ?>
    <div id="r_Monto_USD"<?= $Page->Monto_USD->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Monto_USD" for="x_Monto_USD" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Monto_USD->caption() ?><?= $Page->Monto_USD->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Monto_USD->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Monto_USD">
<input type="<?= $Page->Monto_USD->getInputTextType() ?>" name="x_Monto_USD" id="x_Monto_USD" data-table="Contrato_Pagos" data-field="x_Monto_USD" value="<?= $Page->Monto_USD->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_USD->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_USD->formatPattern()) ?>"<?= $Page->Monto_USD->editAttributes() ?> aria-describedby="x_Monto_USD_help">
<?= $Page->Monto_USD->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_USD->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Banco->Visible) { // Banco ?>
    <div id="r_Banco"<?= $Page->Banco->rowAttributes() ?>>
        <label id="elh_Contrato_Pagos_Banco" for="x_Banco" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Banco->caption() ?><?= $Page->Banco->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Banco->cellAttributes() ?>>
<span id="el_Contrato_Pagos_Banco">
<input type="<?= $Page->Banco->getInputTextType() ?>" name="x_Banco" id="x_Banco" data-table="Contrato_Pagos" data-field="x_Banco" value="<?= $Page->Banco->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Banco->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Banco->formatPattern()) ?>"<?= $Page->Banco->editAttributes() ?> aria-describedby="x_Banco_help">
<?= $Page->Banco->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Banco->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fContrato_Pagosedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fContrato_Pagosedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Contrato_Pagos");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
