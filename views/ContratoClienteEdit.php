<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoClienteEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fContrato_Clienteedit" id="fContrato_Clienteedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fContrato_Clienteedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Clienteedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Contrato", [fields.Contrato.visible && fields.Contrato.required ? ew.Validators.required(fields.Contrato.caption) : null], fields.Contrato.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Plan_Pago", [fields.Plan_Pago.visible && fields.Plan_Pago.required ? ew.Validators.required(fields.Plan_Pago.caption) : null], fields.Plan_Pago.isInvalid],
            ["Dias_Pagados", [fields.Dias_Pagados.visible && fields.Dias_Pagados.required ? ew.Validators.required(fields.Dias_Pagados.caption) : null, ew.Validators.integer], fields.Dias_Pagados.isInvalid],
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
            "Cliente": <?= $Page->Cliente->toClientList($Page) ?>,
            "Plan_Pago": <?= $Page->Plan_Pago->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Contrato_Cliente">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Cliente" for="x_Cliente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cliente->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Cliente">
<div class="input-group flex-nowrap">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-control ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        data-select2-id="fContrato_Clienteedit_x_Cliente"
        data-table="Contrato_Cliente"
        data-field="x_Cliente"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Cliente->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Cliente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Cliente->getPlaceHolder()) ?>"
        <?= $Page->Cliente->editAttributes() ?>>
        <?= $Page->Cliente->selectOptionListHtml("x_Cliente") ?>
    </select>
    <?php if (AllowAdd(CurrentProjectID() . "Cliente") && !$Page->Cliente->ReadOnly) { ?>
    <button type="button" class="btn btn-default ew-add-opt-btn" id="aol_x_Cliente" title="<?= HtmlTitle($Language->phrase("AddLink")) . "&nbsp;" . $Page->Cliente->caption() ?>" data-title="<?= $Page->Cliente->caption() ?>" data-ew-action="add-option" data-el="x_Cliente" data-url="<?= GetUrl("ClienteAddopt") ?>"><i class="fa-solid fa-plus ew-icon"></i></button>
    <?php } ?>
</div>
<?= $Page->Cliente->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cliente->getErrorMessage() ?></div>
<?= $Page->Cliente->Lookup->getParamTag($Page, "p_x_Cliente") ?>
<script>
loadjs.ready("fContrato_Clienteedit", function() {
    var options = { name: "x_Cliente", selectId: "fContrato_Clienteedit_x_Cliente" };
    if (fContrato_Clienteedit.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fContrato_Clienteedit" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fContrato_Clienteedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Contrato_Cliente.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Contrato->Visible) { // Contrato ?>
    <div id="r_Contrato"<?= $Page->Contrato->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Contrato" for="x_Contrato" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Contrato->caption() ?><?= $Page->Contrato->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Contrato->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Contrato">
<span<?= $Page->Contrato->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->Contrato->getDisplayValue($Page->Contrato->EditValue))) ?>"></span>
<input type="hidden" data-table="Contrato_Cliente" data-field="x_Contrato" data-hidden="1" name="x_Contrato" id="x_Contrato" value="<?= HtmlEncode($Page->Contrato->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Contrato_Cliente" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fContrato_Clienteedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fContrato_Clienteedit", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Plan_Pago->Visible) { // Plan_Pago ?>
    <div id="r_Plan_Pago"<?= $Page->Plan_Pago->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Plan_Pago" for="x_Plan_Pago" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Plan_Pago->caption() ?><?= $Page->Plan_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Plan_Pago->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Plan_Pago">
    <select
        id="x_Plan_Pago"
        name="x_Plan_Pago"
        class="form-select ew-select<?= $Page->Plan_Pago->isInvalidClass() ?>"
        <?php if (!$Page->Plan_Pago->IsNativeSelect) { ?>
        data-select2-id="fContrato_Clienteedit_x_Plan_Pago"
        <?php } ?>
        data-table="Contrato_Cliente"
        data-field="x_Plan_Pago"
        data-value-separator="<?= $Page->Plan_Pago->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Plan_Pago->getPlaceHolder()) ?>"
        <?= $Page->Plan_Pago->editAttributes() ?>>
        <?= $Page->Plan_Pago->selectOptionListHtml("x_Plan_Pago") ?>
    </select>
    <?= $Page->Plan_Pago->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Plan_Pago->getErrorMessage() ?></div>
<?= $Page->Plan_Pago->Lookup->getParamTag($Page, "p_x_Plan_Pago") ?>
<?php if (!$Page->Plan_Pago->IsNativeSelect) { ?>
<script>
loadjs.ready("fContrato_Clienteedit", function() {
    var options = { name: "x_Plan_Pago", selectId: "fContrato_Clienteedit_x_Plan_Pago" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fContrato_Clienteedit.lists.Plan_Pago?.lookupOptions.length) {
        options.data = { id: "x_Plan_Pago", form: "fContrato_Clienteedit" };
    } else {
        options.ajax = { id: "x_Plan_Pago", form: "fContrato_Clienteedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Contrato_Cliente.fields.Plan_Pago.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Dias_Pagados->Visible) { // Dias_Pagados ?>
    <div id="r_Dias_Pagados"<?= $Page->Dias_Pagados->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Dias_Pagados" for="x_Dias_Pagados" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Dias_Pagados->caption() ?><?= $Page->Dias_Pagados->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Dias_Pagados->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Dias_Pagados">
<input type="<?= $Page->Dias_Pagados->getInputTextType() ?>" name="x_Dias_Pagados" id="x_Dias_Pagados" data-table="Contrato_Cliente" data-field="x_Dias_Pagados" value="<?= $Page->Dias_Pagados->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Dias_Pagados->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Dias_Pagados->formatPattern()) ?>"<?= $Page->Dias_Pagados->editAttributes() ?> aria-describedby="x_Dias_Pagados_help">
<?= $Page->Dias_Pagados->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Dias_Pagados->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <div id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <label id="elh_Contrato_Cliente_Activo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Activo->caption() ?><?= $Page->Activo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Activo">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Activo->isInvalidClass() ?>" data-table="Contrato_Cliente" data-field="x_Activo" data-boolean name="x_Activo" id="x_Activo" value="1"<?= ConvertToBool($Page->Activo->CurrentValue) ? " checked" : "" ?><?= $Page->Activo->editAttributes() ?> aria-describedby="x_Activo_help">
    <div class="invalid-feedback"><?= $Page->Activo->getErrorMessage() ?></div>
</div>
<?= $Page->Activo->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php
    if (in_array("Contrato_Pagos", explode(",", $Page->getCurrentDetailTable())) && $Contrato_Pagos->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Contrato_Pagos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "ContratoPagosGrid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fContrato_Clienteedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fContrato_Clienteedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Contrato_Cliente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $(document).ready(function(){ 
        if($("#x_Plan_Pago").value() == 1) {
            $("#x_Dias_Pagados").prop("readonly", false);
        }
        else {
            $("#x_Dias_Pagados").prop("readonly", true);
        }
    });
    $("#x_Plan_Pago").change(function(){
        var Plan_Pago = $("#x_Plan_Pago").value();
        $.ajax({
            type: "POST",
            url: "../include/buscarDiaPagados.php",
            data: {"codigo" : Plan_Pago},
            dataType: "json", // Expecting JSON data back
            success: function(response) { 
                $("#x_Dias_Pagados").value(response.Periocidad);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            },
            complete: function() {
                console.log("Request complete.");
            }
        });                                                  
        if($("#x_Plan_Pago").value() == 1) {
            $("#x_Dias_Pagados").prop("readonly", false);
        }
        else {
            $("#x_Dias_Pagados").prop("readonly", true);
        }
    });
});
</script>
