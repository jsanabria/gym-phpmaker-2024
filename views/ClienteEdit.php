<?php

namespace PHPMaker2024\Gym;

// Page object
$ClienteEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fClienteedit" id="fClienteedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Cliente: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fClienteedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fClienteedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Cedula", [fields.Cedula.visible && fields.Cedula.required ? ew.Validators.required(fields.Cedula.caption) : null], fields.Cedula.isInvalid],
            ["Nacionalidad", [fields.Nacionalidad.visible && fields.Nacionalidad.required ? ew.Validators.required(fields.Nacionalidad.caption) : null], fields.Nacionalidad.isInvalid],
            ["Pais_Origen", [fields.Pais_Origen.visible && fields.Pais_Origen.required ? ew.Validators.required(fields.Pais_Origen.caption) : null], fields.Pais_Origen.isInvalid],
            ["Fecha_Nacimiento", [fields.Fecha_Nacimiento.visible && fields.Fecha_Nacimiento.required ? ew.Validators.required(fields.Fecha_Nacimiento.caption) : null, ew.Validators.datetime(fields.Fecha_Nacimiento.clientFormatPattern)], fields.Fecha_Nacimiento.isInvalid],
            ["Sexo", [fields.Sexo.visible && fields.Sexo.required ? ew.Validators.required(fields.Sexo.caption) : null], fields.Sexo.isInvalid],
            ["Nombre", [fields.Nombre.visible && fields.Nombre.required ? ew.Validators.required(fields.Nombre.caption) : null], fields.Nombre.isInvalid],
            ["Apellido", [fields.Apellido.visible && fields.Apellido.required ? ew.Validators.required(fields.Apellido.caption) : null], fields.Apellido.isInvalid],
            ["Direccion_Hab", [fields.Direccion_Hab.visible && fields.Direccion_Hab.required ? ew.Validators.required(fields.Direccion_Hab.caption) : null], fields.Direccion_Hab.isInvalid],
            ["Telefono", [fields.Telefono.visible && fields.Telefono.required ? ew.Validators.required(fields.Telefono.caption) : null], fields.Telefono.isInvalid],
            ["Telefono2", [fields.Telefono2.visible && fields.Telefono2.required ? ew.Validators.required(fields.Telefono2.caption) : null], fields.Telefono2.isInvalid],
            ["Peso_Inicial_Kilos", [fields.Peso_Inicial_Kilos.visible && fields.Peso_Inicial_Kilos.required ? ew.Validators.required(fields.Peso_Inicial_Kilos.caption) : null, ew.Validators.float], fields.Peso_Inicial_Kilos.isInvalid],
            ["Plan_Inicial", [fields.Plan_Inicial.visible && fields.Plan_Inicial.required ? ew.Validators.required(fields.Plan_Inicial.caption) : null], fields.Plan_Inicial.isInvalid],
            ["Fecha_Inscripcion", [fields.Fecha_Inscripcion.visible && fields.Fecha_Inscripcion.required ? ew.Validators.required(fields.Fecha_Inscripcion.caption) : null, ew.Validators.datetime(fields.Fecha_Inscripcion.clientFormatPattern)], fields.Fecha_Inscripcion.isInvalid],
            ["Objetivo", [fields.Objetivo.visible && fields.Objetivo.required ? ew.Validators.required(fields.Objetivo.caption) : null], fields.Objetivo.isInvalid],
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
            "Nacionalidad": <?= $Page->Nacionalidad->toClientList($Page) ?>,
            "Pais_Origen": <?= $Page->Pais_Origen->toClientList($Page) ?>,
            "Sexo": <?= $Page->Sexo->toClientList($Page) ?>,
            "Plan_Inicial": <?= $Page->Plan_Inicial->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Cliente">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Cedula->Visible) { // Cedula ?>
    <div id="r_Cedula"<?= $Page->Cedula->rowAttributes() ?>>
        <label id="elh_Cliente_Cedula" for="x_Cedula" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Cedula->caption() ?><?= $Page->Cedula->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Cedula->cellAttributes() ?>>
<span id="el_Cliente_Cedula">
<input type="<?= $Page->Cedula->getInputTextType() ?>" name="x_Cedula" id="x_Cedula" data-table="Cliente" data-field="x_Cedula" value="<?= $Page->Cedula->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Cedula->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Cedula->formatPattern()) ?>"<?= $Page->Cedula->editAttributes() ?> aria-describedby="x_Cedula_help">
<?= $Page->Cedula->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Cedula->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nacionalidad->Visible) { // Nacionalidad ?>
    <div id="r_Nacionalidad"<?= $Page->Nacionalidad->rowAttributes() ?>>
        <label id="elh_Cliente_Nacionalidad" for="x_Nacionalidad" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nacionalidad->caption() ?><?= $Page->Nacionalidad->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nacionalidad->cellAttributes() ?>>
<span id="el_Cliente_Nacionalidad">
    <select
        id="x_Nacionalidad"
        name="x_Nacionalidad"
        class="form-select ew-select<?= $Page->Nacionalidad->isInvalidClass() ?>"
        <?php if (!$Page->Nacionalidad->IsNativeSelect) { ?>
        data-select2-id="fClienteedit_x_Nacionalidad"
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
loadjs.ready("fClienteedit", function() {
    var options = { name: "x_Nacionalidad", selectId: "fClienteedit_x_Nacionalidad" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fClienteedit.lists.Nacionalidad?.lookupOptions.length) {
        options.data = { id: "x_Nacionalidad", form: "fClienteedit" };
    } else {
        options.ajax = { id: "x_Nacionalidad", form: "fClienteedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Cliente.fields.Nacionalidad.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Pais_Origen->Visible) { // Pais_Origen ?>
    <div id="r_Pais_Origen"<?= $Page->Pais_Origen->rowAttributes() ?>>
        <label id="elh_Cliente_Pais_Origen" for="x_Pais_Origen" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Pais_Origen->caption() ?><?= $Page->Pais_Origen->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Pais_Origen->cellAttributes() ?>>
<span id="el_Cliente_Pais_Origen">
    <select
        id="x_Pais_Origen"
        name="x_Pais_Origen"
        class="form-control ew-select<?= $Page->Pais_Origen->isInvalidClass() ?>"
        data-select2-id="fClienteedit_x_Pais_Origen"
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
loadjs.ready("fClienteedit", function() {
    var options = { name: "x_Pais_Origen", selectId: "fClienteedit_x_Pais_Origen" };
    if (fClienteedit.lists.Pais_Origen?.lookupOptions.length) {
        options.data = { id: "x_Pais_Origen", form: "fClienteedit" };
    } else {
        options.ajax = { id: "x_Pais_Origen", form: "fClienteedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Cliente.fields.Pais_Origen.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Nacimiento->Visible) { // Fecha_Nacimiento ?>
    <div id="r_Fecha_Nacimiento"<?= $Page->Fecha_Nacimiento->rowAttributes() ?>>
        <label id="elh_Cliente_Fecha_Nacimiento" for="x_Fecha_Nacimiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha_Nacimiento->caption() ?><?= $Page->Fecha_Nacimiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha_Nacimiento->cellAttributes() ?>>
<span id="el_Cliente_Fecha_Nacimiento">
<input type="<?= $Page->Fecha_Nacimiento->getInputTextType() ?>" name="x_Fecha_Nacimiento" id="x_Fecha_Nacimiento" data-table="Cliente" data-field="x_Fecha_Nacimiento" value="<?= $Page->Fecha_Nacimiento->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Nacimiento->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Nacimiento->formatPattern()) ?>"<?= $Page->Fecha_Nacimiento->editAttributes() ?> aria-describedby="x_Fecha_Nacimiento_help">
<?= $Page->Fecha_Nacimiento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Nacimiento->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Nacimiento->ReadOnly && !$Page->Fecha_Nacimiento->Disabled && !isset($Page->Fecha_Nacimiento->EditAttrs["readonly"]) && !isset($Page->Fecha_Nacimiento->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fClienteedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fClienteedit", "x_Fecha_Nacimiento", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Sexo->Visible) { // Sexo ?>
    <div id="r_Sexo"<?= $Page->Sexo->rowAttributes() ?>>
        <label id="elh_Cliente_Sexo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Sexo->caption() ?><?= $Page->Sexo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Sexo->cellAttributes() ?>>
<span id="el_Cliente_Sexo">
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
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Nombre->Visible) { // Nombre ?>
    <div id="r_Nombre"<?= $Page->Nombre->rowAttributes() ?>>
        <label id="elh_Cliente_Nombre" for="x_Nombre" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Nombre->caption() ?><?= $Page->Nombre->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Nombre->cellAttributes() ?>>
<span id="el_Cliente_Nombre">
<input type="<?= $Page->Nombre->getInputTextType() ?>" name="x_Nombre" id="x_Nombre" data-table="Cliente" data-field="x_Nombre" value="<?= $Page->Nombre->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Nombre->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Nombre->formatPattern()) ?>"<?= $Page->Nombre->editAttributes() ?> aria-describedby="x_Nombre_help">
<?= $Page->Nombre->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Nombre->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Apellido->Visible) { // Apellido ?>
    <div id="r_Apellido"<?= $Page->Apellido->rowAttributes() ?>>
        <label id="elh_Cliente_Apellido" for="x_Apellido" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Apellido->caption() ?><?= $Page->Apellido->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Apellido->cellAttributes() ?>>
<span id="el_Cliente_Apellido">
<input type="<?= $Page->Apellido->getInputTextType() ?>" name="x_Apellido" id="x_Apellido" data-table="Cliente" data-field="x_Apellido" value="<?= $Page->Apellido->EditValue ?>" size="30" maxlength="50" placeholder="<?= HtmlEncode($Page->Apellido->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Apellido->formatPattern()) ?>"<?= $Page->Apellido->editAttributes() ?> aria-describedby="x_Apellido_help">
<?= $Page->Apellido->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Apellido->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Direccion_Hab->Visible) { // Direccion_Hab ?>
    <div id="r_Direccion_Hab"<?= $Page->Direccion_Hab->rowAttributes() ?>>
        <label id="elh_Cliente_Direccion_Hab" for="x_Direccion_Hab" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Direccion_Hab->caption() ?><?= $Page->Direccion_Hab->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Direccion_Hab->cellAttributes() ?>>
<span id="el_Cliente_Direccion_Hab">
<textarea data-table="Cliente" data-field="x_Direccion_Hab" name="x_Direccion_Hab" id="x_Direccion_Hab" cols="35" rows="2" placeholder="<?= HtmlEncode($Page->Direccion_Hab->getPlaceHolder()) ?>"<?= $Page->Direccion_Hab->editAttributes() ?> aria-describedby="x_Direccion_Hab_help"><?= $Page->Direccion_Hab->EditValue ?></textarea>
<?= $Page->Direccion_Hab->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Direccion_Hab->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono->Visible) { // Telefono ?>
    <div id="r_Telefono"<?= $Page->Telefono->rowAttributes() ?>>
        <label id="elh_Cliente_Telefono" for="x_Telefono" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Telefono->caption() ?><?= $Page->Telefono->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Telefono->cellAttributes() ?>>
<span id="el_Cliente_Telefono">
<input type="<?= $Page->Telefono->getInputTextType() ?>" name="x_Telefono" id="x_Telefono" data-table="Cliente" data-field="x_Telefono" value="<?= $Page->Telefono->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono->formatPattern()) ?>"<?= $Page->Telefono->editAttributes() ?> aria-describedby="x_Telefono_help">
<?= $Page->Telefono->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Telefono2->Visible) { // Telefono2 ?>
    <div id="r_Telefono2"<?= $Page->Telefono2->rowAttributes() ?>>
        <label id="elh_Cliente_Telefono2" for="x_Telefono2" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Telefono2->caption() ?><?= $Page->Telefono2->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Telefono2->cellAttributes() ?>>
<span id="el_Cliente_Telefono2">
<input type="<?= $Page->Telefono2->getInputTextType() ?>" name="x_Telefono2" id="x_Telefono2" data-table="Cliente" data-field="x_Telefono2" value="<?= $Page->Telefono2->EditValue ?>" size="30" maxlength="20" placeholder="<?= HtmlEncode($Page->Telefono2->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Telefono2->formatPattern()) ?>"<?= $Page->Telefono2->editAttributes() ?> aria-describedby="x_Telefono2_help">
<?= $Page->Telefono2->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Telefono2->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Peso_Inicial_Kilos->Visible) { // Peso_Inicial_Kilos ?>
    <div id="r_Peso_Inicial_Kilos"<?= $Page->Peso_Inicial_Kilos->rowAttributes() ?>>
        <label id="elh_Cliente_Peso_Inicial_Kilos" for="x_Peso_Inicial_Kilos" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Peso_Inicial_Kilos->caption() ?><?= $Page->Peso_Inicial_Kilos->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Peso_Inicial_Kilos->cellAttributes() ?>>
<span id="el_Cliente_Peso_Inicial_Kilos">
<input type="<?= $Page->Peso_Inicial_Kilos->getInputTextType() ?>" name="x_Peso_Inicial_Kilos" id="x_Peso_Inicial_Kilos" data-table="Cliente" data-field="x_Peso_Inicial_Kilos" value="<?= $Page->Peso_Inicial_Kilos->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Peso_Inicial_Kilos->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Peso_Inicial_Kilos->formatPattern()) ?>"<?= $Page->Peso_Inicial_Kilos->editAttributes() ?> aria-describedby="x_Peso_Inicial_Kilos_help">
<?= $Page->Peso_Inicial_Kilos->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Peso_Inicial_Kilos->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Plan_Inicial->Visible) { // Plan_Inicial ?>
    <div id="r_Plan_Inicial"<?= $Page->Plan_Inicial->rowAttributes() ?>>
        <label id="elh_Cliente_Plan_Inicial" for="x_Plan_Inicial" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Plan_Inicial->caption() ?><?= $Page->Plan_Inicial->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Plan_Inicial->cellAttributes() ?>>
<span id="el_Cliente_Plan_Inicial">
    <select
        id="x_Plan_Inicial"
        name="x_Plan_Inicial"
        class="form-control ew-select<?= $Page->Plan_Inicial->isInvalidClass() ?>"
        data-select2-id="fClienteedit_x_Plan_Inicial"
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
loadjs.ready("fClienteedit", function() {
    var options = { name: "x_Plan_Inicial", selectId: "fClienteedit_x_Plan_Inicial" };
    if (fClienteedit.lists.Plan_Inicial?.lookupOptions.length) {
        options.data = { id: "x_Plan_Inicial", form: "fClienteedit" };
    } else {
        options.ajax = { id: "x_Plan_Inicial", form: "fClienteedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Cliente.fields.Plan_Inicial.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha_Inscripcion->Visible) { // Fecha_Inscripcion ?>
    <div id="r_Fecha_Inscripcion"<?= $Page->Fecha_Inscripcion->rowAttributes() ?>>
        <label id="elh_Cliente_Fecha_Inscripcion" for="x_Fecha_Inscripcion" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha_Inscripcion->caption() ?><?= $Page->Fecha_Inscripcion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha_Inscripcion->cellAttributes() ?>>
<span id="el_Cliente_Fecha_Inscripcion">
<input type="<?= $Page->Fecha_Inscripcion->getInputTextType() ?>" name="x_Fecha_Inscripcion" id="x_Fecha_Inscripcion" data-table="Cliente" data-field="x_Fecha_Inscripcion" value="<?= $Page->Fecha_Inscripcion->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha_Inscripcion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha_Inscripcion->formatPattern()) ?>"<?= $Page->Fecha_Inscripcion->editAttributes() ?> aria-describedby="x_Fecha_Inscripcion_help">
<?= $Page->Fecha_Inscripcion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha_Inscripcion->getErrorMessage() ?></div>
<?php if (!$Page->Fecha_Inscripcion->ReadOnly && !$Page->Fecha_Inscripcion->Disabled && !isset($Page->Fecha_Inscripcion->EditAttrs["readonly"]) && !isset($Page->Fecha_Inscripcion->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fClienteedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fClienteedit", "x_Fecha_Inscripcion", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Objetivo->Visible) { // Objetivo ?>
    <div id="r_Objetivo"<?= $Page->Objetivo->rowAttributes() ?>>
        <label id="elh_Cliente_Objetivo" for="x_Objetivo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Objetivo->caption() ?><?= $Page->Objetivo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Objetivo->cellAttributes() ?>>
<span id="el_Cliente_Objetivo">
<textarea data-table="Cliente" data-field="x_Objetivo" name="x_Objetivo" id="x_Objetivo" cols="35" rows="3" placeholder="<?= HtmlEncode($Page->Objetivo->getPlaceHolder()) ?>"<?= $Page->Objetivo->editAttributes() ?> aria-describedby="x_Objetivo_help"><?= $Page->Objetivo->EditValue ?></textarea>
<?= $Page->Objetivo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Objetivo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Activo->Visible) { // Activo ?>
    <div id="r_Activo"<?= $Page->Activo->rowAttributes() ?>>
        <label id="elh_Cliente_Activo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Activo->caption() ?><?= $Page->Activo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Activo->cellAttributes() ?>>
<span id="el_Cliente_Activo">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Activo->isInvalidClass() ?>" data-table="Cliente" data-field="x_Activo" data-boolean name="x_Activo" id="x_Activo" value="1"<?= ConvertToBool($Page->Activo->CurrentValue) ? " checked" : "" ?><?= $Page->Activo->editAttributes() ?> aria-describedby="x_Activo_help">
    <div class="invalid-feedback"><?= $Page->Activo->getErrorMessage() ?></div>
</div>
<?= $Page->Activo->getCustomMessage() ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Cliente" data-field="x_Row_ID" data-hidden="1" name="x_Row_ID" id="x_Row_ID" value="<?= HtmlEncode($Page->Row_ID->CurrentValue) ?>">
<?php
    if (in_array("Documentos", explode(",", $Page->getCurrentDetailTable())) && $Documentos->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("Documentos", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "DocumentosGrid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fClienteedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fClienteedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Cliente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
