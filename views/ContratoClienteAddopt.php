<?php

namespace PHPMaker2024\Gym;

// Page object
$ContratoClienteAddopt = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Contrato_Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "addopt";
var currentForm;
var fContrato_Clienteaddopt;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fContrato_Clienteaddopt")
        .setPageId("addopt")

        // Add fields
        .setFields([
            ["Cliente", [fields.Cliente.visible && fields.Cliente.required ? ew.Validators.required(fields.Cliente.caption) : null], fields.Cliente.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Plan_Pago", [fields.Plan_Pago.visible && fields.Plan_Pago.required ? ew.Validators.required(fields.Plan_Pago.caption) : null], fields.Plan_Pago.isInvalid],
            ["Dias_Pagados", [fields.Dias_Pagados.visible && fields.Dias_Pagados.required ? ew.Validators.required(fields.Dias_Pagados.caption) : null, ew.Validators.integer], fields.Dias_Pagados.isInvalid],
            ["Monto_Bs", [fields.Monto_Bs.visible && fields.Monto_Bs.required ? ew.Validators.required(fields.Monto_Bs.caption) : null, ew.Validators.float], fields.Monto_Bs.isInvalid],
            ["Monto_Divisa", [fields.Monto_Divisa.visible && fields.Monto_Divisa.required ? ew.Validators.required(fields.Monto_Divisa.caption) : null, ew.Validators.float], fields.Monto_Divisa.isInvalid],
            ["Pagado", [fields.Pagado.visible && fields.Pagado.required ? ew.Validators.required(fields.Pagado.caption) : null], fields.Pagado.isInvalid]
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
            "Pagado": <?= $Page->Pagado->toClientList($Page) ?>,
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
<form name="fContrato_Clienteaddopt" id="fContrato_Clienteaddopt" class="ew-form" action="<?= HtmlEncode(GetUrl(Config("API_URL"))) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="<?= Config("API_ACTION_NAME") ?>" id="<?= Config("API_ACTION_NAME") ?>" value="<?= Config("API_ADD_ACTION") ?>">
<input type="hidden" name="<?= Config("API_OBJECT_NAME") ?>" id="<?= Config("API_OBJECT_NAME") ?>" value="Contrato_Cliente">
<input type="hidden" name="addopt" id="addopt" value="1">
<?php if ($Page->Cliente->Visible) { // Cliente ?>
    <div id="r_Cliente"<?= $Page->Cliente->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Cliente"><?= $Page->Cliente->caption() ?><?= $Page->Cliente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Cliente->cellAttributes() ?>>
<div class="input-group flex-nowrap">
    <select
        id="x_Cliente"
        name="x_Cliente"
        class="form-control ew-select<?= $Page->Cliente->isInvalidClass() ?>"
        data-select2-id="fContrato_Clienteaddopt_x_Cliente"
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
loadjs.ready("fContrato_Clienteaddopt", function() {
    var options = { name: "x_Cliente", selectId: "fContrato_Clienteaddopt_x_Cliente" };
    if (fContrato_Clienteaddopt.lists.Cliente?.lookupOptions.length) {
        options.data = { id: "x_Cliente", form: "fContrato_Clienteaddopt" };
    } else {
        options.ajax = { id: "x_Cliente", form: "fContrato_Clienteaddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Contrato_Cliente.fields.Cliente.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Fecha"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Fecha->cellAttributes() ?>>
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Contrato_Cliente" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fContrato_Clienteaddopt", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fContrato_Clienteaddopt", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Plan_Pago->Visible) { // Plan_Pago ?>
    <div id="r_Plan_Pago"<?= $Page->Plan_Pago->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Plan_Pago"><?= $Page->Plan_Pago->caption() ?><?= $Page->Plan_Pago->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Plan_Pago->cellAttributes() ?>>
    <select
        id="x_Plan_Pago"
        name="x_Plan_Pago"
        class="form-select ew-select<?= $Page->Plan_Pago->isInvalidClass() ?>"
        <?php if (!$Page->Plan_Pago->IsNativeSelect) { ?>
        data-select2-id="fContrato_Clienteaddopt_x_Plan_Pago"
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
loadjs.ready("fContrato_Clienteaddopt", function() {
    var options = { name: "x_Plan_Pago", selectId: "fContrato_Clienteaddopt_x_Plan_Pago" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fContrato_Clienteaddopt.lists.Plan_Pago?.lookupOptions.length) {
        options.data = { id: "x_Plan_Pago", form: "fContrato_Clienteaddopt" };
    } else {
        options.ajax = { id: "x_Plan_Pago", form: "fContrato_Clienteaddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Contrato_Cliente.fields.Plan_Pago.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Dias_Pagados->Visible) { // Dias_Pagados ?>
    <div id="r_Dias_Pagados"<?= $Page->Dias_Pagados->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Dias_Pagados"><?= $Page->Dias_Pagados->caption() ?><?= $Page->Dias_Pagados->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Dias_Pagados->cellAttributes() ?>>
<input type="<?= $Page->Dias_Pagados->getInputTextType() ?>" name="x_Dias_Pagados" id="x_Dias_Pagados" data-table="Contrato_Cliente" data-field="x_Dias_Pagados" value="<?= $Page->Dias_Pagados->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Dias_Pagados->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Dias_Pagados->formatPattern()) ?>"<?= $Page->Dias_Pagados->editAttributes() ?> aria-describedby="x_Dias_Pagados_help">
<?= $Page->Dias_Pagados->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Dias_Pagados->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Bs->Visible) { // Monto_Bs ?>
    <div id="r_Monto_Bs"<?= $Page->Monto_Bs->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Monto_Bs"><?= $Page->Monto_Bs->caption() ?><?= $Page->Monto_Bs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Monto_Bs->cellAttributes() ?>>
<input type="<?= $Page->Monto_Bs->getInputTextType() ?>" name="x_Monto_Bs" id="x_Monto_Bs" data-table="Contrato_Cliente" data-field="x_Monto_Bs" value="<?= $Page->Monto_Bs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Bs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Bs->formatPattern()) ?>"<?= $Page->Monto_Bs->editAttributes() ?> aria-describedby="x_Monto_Bs_help">
<?= $Page->Monto_Bs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Bs->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Monto_Divisa->Visible) { // Monto_Divisa ?>
    <div id="r_Monto_Divisa"<?= $Page->Monto_Divisa->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Monto_Divisa"><?= $Page->Monto_Divisa->caption() ?><?= $Page->Monto_Divisa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Monto_Divisa->cellAttributes() ?>>
<input type="<?= $Page->Monto_Divisa->getInputTextType() ?>" name="x_Monto_Divisa" id="x_Monto_Divisa" data-table="Contrato_Cliente" data-field="x_Monto_Divisa" value="<?= $Page->Monto_Divisa->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Monto_Divisa->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Monto_Divisa->formatPattern()) ?>"<?= $Page->Monto_Divisa->editAttributes() ?> aria-describedby="x_Monto_Divisa_help">
<?= $Page->Monto_Divisa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Monto_Divisa->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Pagado->Visible) { // Pagado ?>
    <div id="r_Pagado"<?= $Page->Pagado->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label"><?= $Page->Pagado->caption() ?><?= $Page->Pagado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Pagado->cellAttributes() ?>>
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Pagado->isInvalidClass() ?>" data-table="Contrato_Cliente" data-field="x_Pagado" data-boolean name="x_Pagado" id="x_Pagado" value="1"<?= ConvertToBool($Page->Pagado->CurrentValue) ? " checked" : "" ?><?= $Page->Pagado->editAttributes() ?> aria-describedby="x_Pagado_help">
    <div class="invalid-feedback"><?= $Page->Pagado->getErrorMessage() ?></div>
</div>
<?= $Page->Pagado->getCustomMessage() ?>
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
    ew.addEventHandlers("Contrato_Cliente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $( document ).ready(function() {
        $("#x_Dias_Pagados").prop("readonly", true);
    });
    $("#x_Plan_Pago").change(function(){
        var Plan_Pago = $("#x_Plan_Pago").value();
        $.ajax({
            type: "POST",
            url: "include/buscarDiaPagados.php",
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
