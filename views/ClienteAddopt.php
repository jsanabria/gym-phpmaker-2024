<?php

namespace PHPMaker2024\Gym;

// Page object
$ClienteAddopt = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "addopt";
var currentForm;
var fClienteaddopt;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fClienteaddopt")
        .setPageId("addopt")

        // Add fields
        .setFields([
            ["Cedula", [fields.Cedula.visible && fields.Cedula.required ? ew.Validators.required(fields.Cedula.caption) : null], fields.Cedula.isInvalid],
            ["Nacionalidad", [fields.Nacionalidad.visible && fields.Nacionalidad.required ? ew.Validators.required(fields.Nacionalidad.caption) : null], fields.Nacionalidad.isInvalid],
            ["Pais_Origen", [fields.Pais_Origen.visible && fields.Pais_Origen.required ? ew.Validators.required(fields.Pais_Origen.caption) : null], fields.Pais_Origen.isInvalid],
            ["Fecha_Nacimiento", [fields.Fecha_Nacimiento.visible && fields.Fecha_Nacimiento.required ? ew.Validators.required(fields.Fecha_Nacimiento.caption) : null, ew.Validators.datetime(fields.Fecha_Nacimiento.clientFormatPattern)], fields.Fecha_Nacimiento.isInvalid],
            ["Sexo", [fields.Sexo.visible && fields.Sexo.required ? ew.Validators.required(fields.Sexo.caption) : null], fields.Sexo.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Apellido", [fields.Apellido.visible && fields.Apellido.required ? ew.Validators.required(fields.Apellido.caption) : null], fields.Apellido.isInvalid],
            ["Telefono", [fields.Telefono.visible && fields.Telefono.required ? ew.Validators.required(fields.Telefono.caption) : null], fields.Telefono.isInvalid],
            ["Peso_Inicial_Kilos", [fields.Peso_Inicial_Kilos.visible && fields.Peso_Inicial_Kilos.required ? ew.Validators.required(fields.Peso_Inicial_Kilos.caption) : null, ew.Validators.float], fields.Peso_Inicial_Kilos.isInvalid],
            ["Plan_Inicial", [fields.Plan_Inicial.visible && fields.Plan_Inicial.required ? ew.Validators.required(fields.Plan_Inicial.caption) : null], fields.Plan_Inicial.isInvalid],
            ["Fecha_Inscripcion", [fields.Fecha_Inscripcion.visible && fields.Fecha_Inscripcion.required ? ew.Validators.required(fields.Fecha_Inscripcion.caption) : null, ew.Validators.datetime(fields.Fecha_Inscripcion.clientFormatPattern)], fields.Fecha_Inscripcion.isInvalid],
            ["Objetivo", [fields.Objetivo.visible && fields.Objetivo.required ? ew.Validators.required(fields.Objetivo.caption) : null], fields.Objetivo.isInvalid]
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
            "Nacionalidad": <?= $Page->Nacionalidad->toClientList($Page) ?>,
            "Pais_Origen": <?= $Page->Pais_Origen->toClientList($Page) ?>,
            "Sexo": <?= $Page->Sexo->toClientList($Page) ?>,
            "Plan_Inicial": <?= $Page->Plan_Inicial->toClientList($Page) ?>,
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
<form name="fClienteaddopt" id="fClienteaddopt" class="ew-form" action="<?= HtmlEncode(GetUrl(Config("API_URL"))) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="<?= Config("API_ACTION_NAME") ?>" id="<?= Config("API_ACTION_NAME") ?>" value="<?= Config("API_ADD_ACTION") ?>">
<input type="hidden" name="<?= Config("API_OBJECT_NAME") ?>" id="<?= Config("API_OBJECT_NAME") ?>" value="Cliente">
<input type="hidden" name="addopt" id="addopt" value="1">
<?php if ($Page->Cedula->Visible) { // Cedula ?>
    <div id="r_Cedula"<?= $Page->Cedula->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Cedula"><?= $Page->Cedula->caption() ?><?= $Page->Cedula->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Cedula->cellAttributes() ?>>
<input type="<?= $Page->Cedula->getInputTextType() ?>" name="x_Cedula" id="x_Cedula" data-table="Cliente" data-field="x_Cedula" value="<?= $Page->Cedula->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Cedula->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cedula->formatPattern()) ?>"<?= $Page->Cedula->editAttributes() ?> aria-describedby="x_Cedula_help">
<?= $Page->Cedula->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cedula->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
    <div id="r_Nacionalidad"<?= $Page->Nacionalidad->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Nacionalidad"><?= $Page->Nacionalidad->caption() ?><?= $Page->Nacionalidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Nacionalidad->cellAttributes() ?>>
    <select
        id="x_Nacionalidad"
        name="x_Nacionalidad"
        class="form-select ew-select<?= $Page->Nacionalidad->isInvalidClass() ?>"
        <?php if (!$Page->Nacionalidad->IsNativeSelect) { ?>
        data-select2-id="fClienteaddopt_x_Nacionalidad"
        <?php } ?>
        data-table="Cliente"
        data-field="x_Nacionalidad"
        data-value-separator="<?= $Page->Nacionalidad->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Nacionalidad->getPlaceHolder()) ?>"
        <?= $Page->Nacionalidad->editAttributes() ?>>
        <?= $Page->Nacionalidad->selectOptionListHtml("x_Nacionalidad") ?>
    </select>
    <?= $Page->Nacionalidad->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Nacionalidad->getErrorMessage() ?></div>
<?php if (!$Page->Nacionalidad->IsNativeSelect) { ?>
<script>
loadjs.ready("fClienteaddopt", function() {
    var options = { name: "x_Nacionalidad", selectId: "fClienteaddopt_x_Nacionalidad" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fClienteaddopt.lists.Nacionalidad?.lookupOptions.length) {
        options.data = { id: "x_Nacionalidad", form: "fClienteaddopt" };
    } else {
        options.ajax = { id: "x_Nacionalidad", form: "fClienteaddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Cliente.fields.Nacionalidad.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
    <div id="r_Pais_Origen"<?= $Page->Pais_Origen->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Pais_Origen"><?= $Page->Pais_Origen->caption() ?><?= $Page->Pais_Origen->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Pais_Origen->cellAttributes() ?>>
    <select
        id="x_Pais_Origen"
        name="x_Pais_Origen"
        class="form-control ew-select<?= $Page->Pais_Origen->isInvalidClass() ?>"
        data-select2-id="fClienteaddopt_x_Pais_Origen"
        data-table="Cliente"
        data-field="x_Pais_Origen"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Pais_Origen->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Pais_Origen->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Pais_Origen->getPlaceHolder()) ?>"
        <?= $Page->Pais_Origen->editAttributes() ?>>
        <?= $Page->Pais_Origen->selectOptionListHtml("x_Pais_Origen") ?>
    </select>
    <?= $Page->Pais_Origen->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Pais_Origen->getErrorMessage() ?></div>
<?= $Page->Pais_Origen->Lookup->getParamTag($Page, "p_x_Pais_Origen") ?>
<script>
loadjs.ready("fClienteaddopt", function() {
    var options = { name: "x_Pais_Origen", selectId: "fClienteaddopt_x_Pais_Origen" };
    if (fClienteaddopt.lists.Pais_Origen?.lookupOptions.length) {
        options.data = { id: "x_Pais_Origen", form: "fClienteaddopt" };
    } else {
        options.ajax = { id: "x_Pais_Origen", form: "fClienteaddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Cliente.fields.Pais_Origen.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Nacimiento->Visible) { // Fecha_Nacimiento ?>
    <div id="r_Fecha_Nacimiento"<?= $Page->Fecha_Nacimiento->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Fecha_Nacimiento"><?= $Page->Fecha_Nacimiento->caption() ?><?= $Page->Fecha_Nacimiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Fecha_Nacimiento->cellAttributes() ?>>
<input type="<?= $Page->Fecha_Nacimiento->getInputTextType() ?>" name="x_Fecha_Nacimiento" id="x_Fecha_Nacimiento" data-table="Cliente" data-field="x_Fecha_Nacimiento" value="<?= $Page->Fecha_Nacimiento->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Nacimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Nacimiento->formatPattern()) ?>"<?= $Page->Fecha_Nacimiento->editAttributes() ?> aria-describedby="x_Fecha_Nacimiento_help">
<?= $Page->Fecha_Nacimiento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Nacimiento->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Nacimiento->ReadOnly && !$Page->Fecha_Nacimiento->Disabled && !isset($Page->Fecha_Nacimiento->EditAttrs["readonly"]) && !isset($Page->Fecha_Nacimiento->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fClienteaddopt", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fClienteaddopt", "x_Fecha_Nacimiento", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
    <div id="r_Sexo"<?= $Page->Sexo->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label"><?= $Page->Sexo->caption() ?><?= $Page->Sexo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Sexo->cellAttributes() ?>>
<template id="tp_x_Sexo">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="Cliente" data-field="x_Sexo" name="x_Sexo" id="x_Sexo"<?= $Page->Sexo->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_Sexo" class="ew-item-list"></div>
<selection-list hidden
    id="x_Sexo"
    name="x_Sexo"
    value="<?= HtmlEncode($Page->Sexo->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_Sexo"
    data-target="dsl_x_Sexo"
    data-repeatcolumn="5"
    class="form-control<?= $Page->Sexo->isInvalidClass() ?>"
    data-table="Cliente"
    data-field="x_Sexo"
    data-value-separator="<?= $Page->Sexo->displayValueSeparatorAttribute() ?>"
    <?= $Page->Sexo->editAttributes() ?>></selection-list>
<?= $Page->Sexo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Sexo->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Nombre"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Nombre->cellAttributes() ?>>
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Cliente" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
    <div id="r_Apellido"<?= $Page->Apellido->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Apellido"><?= $Page->Apellido->caption() ?><?= $Page->Apellido->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Apellido->cellAttributes() ?>>
<input type="<?= $Page->Apellido->getInputTextType() ?>" name="x_Apellido" id="x_Apellido" data-table="Cliente" data-field="x_Apellido" value="<?= $Page->Apellido->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Apellido->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Apellido->formatPattern()) ?>"<?= $Page->Apellido->editAttributes() ?> aria-describedby="x_Apellido_help">
<?= $Page->Apellido->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Apellido->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <div id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Telefono"><?= $Page->Telefono->caption() ?><?= $Page->Telefono->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Telefono->cellAttributes() ?>>
<input type="<?= $Page->Telefono->getInputTextType() ?>" name="x_Telefono" id="x_Telefono" data-table="Cliente" data-field="x_Telefono" value="<?= $Page->Telefono->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono->formatPattern()) ?>"<?= $Page->Telefono->editAttributes() ?> aria-describedby="x_Telefono_help">
<?= $Page->Telefono->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Peso_Inicial_Kilos->Visible) { // Peso_Inicial_Kilos ?>
    <div id="r_Peso_Inicial_Kilos"<?= $Page->Peso_Inicial_Kilos->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Peso_Inicial_Kilos"><?= $Page->Peso_Inicial_Kilos->caption() ?><?= $Page->Peso_Inicial_Kilos->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Peso_Inicial_Kilos->cellAttributes() ?>>
<input type="<?= $Page->Peso_Inicial_Kilos->getInputTextType() ?>" name="x_Peso_Inicial_Kilos" id="x_Peso_Inicial_Kilos" data-table="Cliente" data-field="x_Peso_Inicial_Kilos" value="<?= $Page->Peso_Inicial_Kilos->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Peso_Inicial_Kilos->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Peso_Inicial_Kilos->formatPattern()) ?>"<?= $Page->Peso_Inicial_Kilos->editAttributes() ?> aria-describedby="x_Peso_Inicial_Kilos_help">
<?= $Page->Peso_Inicial_Kilos->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Peso_Inicial_Kilos->getErrorMessage() ?></div>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
    <div id="r_Plan_Inicial"<?= $Page->Plan_Inicial->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Plan_Inicial"><?= $Page->Plan_Inicial->caption() ?><?= $Page->Plan_Inicial->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Plan_Inicial->cellAttributes() ?>>
    <select
        id="x_Plan_Inicial"
        name="x_Plan_Inicial"
        class="form-control ew-select<?= $Page->Plan_Inicial->isInvalidClass() ?>"
        data-select2-id="fClienteaddopt_x_Plan_Inicial"
        data-table="Cliente"
        data-field="x_Plan_Inicial"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Plan_Inicial->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Plan_Inicial->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Plan_Inicial->getPlaceHolder()) ?>"
        <?= $Page->Plan_Inicial->editAttributes() ?>>
        <?= $Page->Plan_Inicial->selectOptionListHtml("x_Plan_Inicial") ?>
    </select>
    <?= $Page->Plan_Inicial->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Plan_Inicial->getErrorMessage() ?></div>
<?= $Page->Plan_Inicial->Lookup->getParamTag($Page, "p_x_Plan_Inicial") ?>
<script>
loadjs.ready("fClienteaddopt", function() {
    var options = { name: "x_Plan_Inicial", selectId: "fClienteaddopt_x_Plan_Inicial" };
    if (fClienteaddopt.lists.Plan_Inicial?.lookupOptions.length) {
        options.data = { id: "x_Plan_Inicial", form: "fClienteaddopt" };
    } else {
        options.ajax = { id: "x_Plan_Inicial", form: "fClienteaddopt", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Cliente.fields.Plan_Inicial.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Inscripcion->Visible) { // Fecha_Inscripcion ?>
    <div id="r_Fecha_Inscripcion"<?= $Page->Fecha_Inscripcion->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Fecha_Inscripcion"><?= $Page->Fecha_Inscripcion->caption() ?><?= $Page->Fecha_Inscripcion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Fecha_Inscripcion->cellAttributes() ?>>
<input type="<?= $Page->Fecha_Inscripcion->getInputTextType() ?>" name="x_Fecha_Inscripcion" id="x_Fecha_Inscripcion" data-table="Cliente" data-field="x_Fecha_Inscripcion" value="<?= $Page->Fecha_Inscripcion->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Inscripcion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Inscripcion->formatPattern()) ?>"<?= $Page->Fecha_Inscripcion->editAttributes() ?> aria-describedby="x_Fecha_Inscripcion_help">
<?= $Page->Fecha_Inscripcion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Inscripcion->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Inscripcion->ReadOnly && !$Page->Fecha_Inscripcion->Disabled && !isset($Page->Fecha_Inscripcion->EditAttrs["readonly"]) && !isset($Page->Fecha_Inscripcion->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fClienteaddopt", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fClienteaddopt", "x_Fecha_Inscripcion", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
    <div id="r_Objetivo"<?= $Page->Objetivo->rowAttributes() ?>>
        <label class="col-sm-2 col-form-label ew-label" for="x_Objetivo"><?= $Page->Objetivo->caption() ?><?= $Page->Objetivo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="col-sm-10"><div<?= $Page->Objetivo->cellAttributes() ?>>
<textarea data-table="Cliente" data-field="x_Objetivo" name="x_Objetivo" id="x_Objetivo" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Objetivo->getPlaceHolder()) ?>"<?= $Page->Objetivo->editAttributes() ?> aria-describedby="x_Objetivo_help"><?= $Page->Objetivo->EditValue ?></textarea>
<?= $Page->Objetivo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Objetivo->getErrorMessage() ?></div>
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
    ew.addEventHandlers("Cliente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
