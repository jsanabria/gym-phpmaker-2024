<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fRegistro_Diarioedit" id="fRegistro_Diarioedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fRegistro_Diarioedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fRegistro_Diarioedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Plan_Entrenamiento", [fields.Plan_Entrenamiento.visible && fields.Plan_Entrenamiento.required ? ew.Validators.required(fields.Plan_Entrenamiento.caption) : null], fields.Plan_Entrenamiento.isInvalid],
            ["Objetivo", [fields.Objetivo.visible && fields.Objetivo.required ? ew.Validators.required(fields.Objetivo.caption) : null], fields.Objetivo.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null], fields.Fecha.isInvalid],
            ["Hora", [fields.Hora.visible && fields.Hora.required ? ew.Validators.required(fields.Hora.caption) : null], fields.Hora.isInvalid],
            ["Pago_Vencido", [fields.Pago_Vencido.visible && fields.Pago_Vencido.required ? ew.Validators.required(fields.Pago_Vencido.caption) : null], fields.Pago_Vencido.isInvalid],
            ["Nota", [fields.Nota.visible && fields.Nota.required ? ew.Validators.required(fields.Nota.caption) : null], fields.Nota.isInvalid],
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
<input type="hidden" name="t" value="Registro_Diario">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Cliente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Registro_Diario_Cliente">
<span<?= $Page->Cliente->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Cliente->getDisplayValue($Page->Cliente->EditValue) ?></span></span>
<input type="hidden" data-table="Registro_Diario" data-field="x_Cliente" data-hidden="1" name="x_Cliente" id="x_Cliente" value="<?= HtmlEncode($Page->Cliente->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
    <div id="r_Plan_Entrenamiento"<?= $Page->Plan_Entrenamiento->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Plan_Entrenamiento" for="x_Plan_Entrenamiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Plan_Entrenamiento->caption() ?><?= $Page->Plan_Entrenamiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Plan_Entrenamiento->cellAttributes() ?>>
<span id="el_Registro_Diario_Plan_Entrenamiento">
<span<?= $Page->Plan_Entrenamiento->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Plan_Entrenamiento->getDisplayValue($Page->Plan_Entrenamiento->EditValue) ?></span></span>
<input type="hidden" data-table="Registro_Diario" data-field="x_Plan_Entrenamiento" data-hidden="1" name="x_Plan_Entrenamiento" id="x_Plan_Entrenamiento" value="<?= HtmlEncode($Page->Plan_Entrenamiento->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
    <div id="r_Objetivo"<?= $Page->Objetivo->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Objetivo" for="x_Objetivo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Objetivo->caption() ?><?= $Page->Objetivo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el_Registro_Diario_Objetivo">
<textarea data-table="Registro_Diario" data-field="x_Objetivo" name="x_Objetivo" id="x_Objetivo" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Objetivo->getPlaceHolder()) ?>"<?= $Page->Objetivo->editAttributes() ?> aria-describedby="x_Objetivo_help"><?= $Page->Objetivo->EditValue ?></textarea>
<?= $Page->Objetivo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Objetivo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Registro_Diario_Fecha">
<span<?= $Page->Fecha->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Fecha->getDisplayValue($Page->Fecha->EditValue))) ?>"></span>
<input type="hidden" data-table="Registro_Diario" data-field="x_Fecha" data-hidden="1" name="x_Fecha" id="x_Fecha" value="<?= HtmlEncode($Page->Fecha->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <div id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Hora" for="x_Hora" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Hora->caption() ?><?= $Page->Hora->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Registro_Diario_Hora">
<span<?= $Page->Hora->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Hora->getDisplayValue($Page->Hora->EditValue))) ?>"></span>
<input type="hidden" data-table="Registro_Diario" data-field="x_Hora" data-hidden="1" name="x_Hora" id="x_Hora" value="<?= HtmlEncode($Page->Hora->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Pago_Vencido->Visible) { // Pago_Vencido ?>
    <div id="r_Pago_Vencido"<?= $Page->Pago_Vencido->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Pago_Vencido" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Pago_Vencido->caption() ?><?= $Page->Pago_Vencido->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Pago_Vencido->cellAttributes() ?>>
<span id="el_Registro_Diario_Pago_Vencido">
<span<?= $Page->Pago_Vencido->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Page->Pago_Vencido->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
<input type="hidden" data-table="Registro_Diario" data-field="x_Pago_Vencido" data-hidden="1" name="x_Pago_Vencido" id="x_Pago_Vencido" value="<?= HtmlEncode($Page->Pago_Vencido->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nota->Visible) { // Nota ?>
    <div id="r_Nota"<?= $Page->Nota->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Nota" for="x_Nota" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nota->caption() ?><?= $Page->Nota->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nota->cellAttributes() ?>>
<span id="el_Registro_Diario_Nota">
<textarea data-table="Registro_Diario" data-field="x_Nota" name="x_Nota" id="x_Nota" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Nota->getPlaceHolder()) ?>"<?= $Page->Nota->editAttributes() ?> aria-describedby="x_Nota_help"><?= $Page->Nota->EditValue ?></textarea>
<?= $Page->Nota->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nota->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Registro_Diario_Anulado">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Anulado->isInvalidClass() ?>" data-table="Registro_Diario" data-field="x_Anulado" data-boolean name="x_Anulado" id="x_Anulado" value="1"<?= ConvertToBool($Page->Anulado->CurrentValue) ? " checked" : "" ?><?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
    <div class="invalid-feedback"><?= $Page->Anulado->getErrorMessage() ?></div>
</div>
<?= $Page->Anulado->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Registro_Diario" data-field="x_Numero_Registro" data-hidden="1" name="x_Numero_Registro" id="x_Numero_Registro" value="<?= HtmlEncode($Page->Numero_Registro->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fRegistro_Diarioedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fRegistro_Diarioedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Registro_Diario");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
