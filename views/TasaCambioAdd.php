<?php

namespace PHPMaker2024\Gym;

// Page object
$TasaCambioAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Tasa_Cambio: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fTasa_Cambioadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fTasa_Cambioadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Moneda", [fields.Moneda.visible && fields.Moneda.required ? ew.Validators.required(fields.Moneda.caption) : null], fields.Moneda.isInvalid],
            ["Fecha", [fields.Fecha.visible && fields.Fecha.required ? ew.Validators.required(fields.Fecha.caption) : null, ew.Validators.datetime(fields.Fecha.clientFormatPattern)], fields.Fecha.isInvalid],
            ["Hora", [fields.Hora.visible && fields.Hora.required ? ew.Validators.required(fields.Hora.caption) : null, ew.Validators.time(fields.Hora.clientFormatPattern)], fields.Hora.isInvalid],
            ["Tasa", [fields.Tasa.visible && fields.Tasa.required ? ew.Validators.required(fields.Tasa.caption) : null, ew.Validators.float], fields.Tasa.isInvalid],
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
            "Moneda": <?= $Page->Moneda->toClientList($Page) ?>,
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fTasa_Cambioadd" id="fTasa_Cambioadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Tasa_Cambio">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Moneda->Visible) { // Moneda ?>
    <div id="r_Moneda"<?= $Page->Moneda->rowAttributes() ?>>
        <label id="elh_Tasa_Cambio_Moneda" for="x_Moneda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Moneda->caption() ?><?= $Page->Moneda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Moneda->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Moneda">
    <select
        id="x_Moneda"
        name="x_Moneda"
        class="form-select ew-select<?= $Page->Moneda->isInvalidClass() ?>"
        <?php if (!$Page->Moneda->IsNativeSelect) { ?>
        data-select2-id="fTasa_Cambioadd_x_Moneda"
        <?php } ?>
        data-table="Tasa_Cambio"
        data-field="x_Moneda"
        data-value-separator="<?= $Page->Moneda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Moneda->getPlaceHolder()) ?>"
        <?= $Page->Moneda->editAttributes() ?>>
        <?= $Page->Moneda->selectOptionListHtml("x_Moneda") ?>
    </select>
    <?= $Page->Moneda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Moneda->getErrorMessage() ?></div>
<?= $Page->Moneda->Lookup->getParamTag($Page, "p_x_Moneda") ?>
<?php if (!$Page->Moneda->IsNativeSelect) { ?>
<script>
loadjs.ready("fTasa_Cambioadd", function() {
    var options = { name: "x_Moneda", selectId: "fTasa_Cambioadd_x_Moneda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fTasa_Cambioadd.lists.Moneda?.lookupOptions.length) {
        options.data = { id: "x_Moneda", form: "fTasa_Cambioadd" };
    } else {
        options.ajax = { id: "x_Moneda", form: "fTasa_Cambioadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Tasa_Cambio.fields.Moneda.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Fecha->Visible) { // Fecha ?>
    <div id="r_Fecha"<?= $Page->Fecha->rowAttributes() ?>>
        <label id="elh_Tasa_Cambio_Fecha" for="x_Fecha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Fecha->caption() ?><?= $Page->Fecha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Fecha->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Fecha">
<input type="<?= $Page->Fecha->getInputTextType() ?>" name="x_Fecha" id="x_Fecha" data-table="Tasa_Cambio" data-field="x_Fecha" value="<?= $Page->Fecha->EditValue ?>" placeholder="<?= HtmlEncode($Page->Fecha->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Fecha->formatPattern()) ?>"<?= $Page->Fecha->editAttributes() ?> aria-describedby="x_Fecha_help">
<?= $Page->Fecha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Fecha->getErrorMessage() ?></div>
<?php if (!$Page->Fecha->ReadOnly && !$Page->Fecha->Disabled && !isset($Page->Fecha->EditAttrs["readonly"]) && !isset($Page->Fecha->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fTasa_Cambioadd", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fTasa_Cambioadd", "x_Fecha", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Hora->Visible) { // Hora ?>
    <div id="r_Hora"<?= $Page->Hora->rowAttributes() ?>>
        <label id="elh_Tasa_Cambio_Hora" for="x_Hora" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Hora->caption() ?><?= $Page->Hora->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Hora->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Hora">
<input type="<?= $Page->Hora->getInputTextType() ?>" name="x_Hora" id="x_Hora" data-table="Tasa_Cambio" data-field="x_Hora" value="<?= $Page->Hora->EditValue ?>" placeholder="<?= HtmlEncode($Page->Hora->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Hora->formatPattern()) ?>"<?= $Page->Hora->editAttributes() ?> aria-describedby="x_Hora_help">
<?= $Page->Hora->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Hora->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Tasa->Visible) { // Tasa ?>
    <div id="r_Tasa"<?= $Page->Tasa->rowAttributes() ?>>
        <label id="elh_Tasa_Cambio_Tasa" for="x_Tasa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Tasa->caption() ?><?= $Page->Tasa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Tasa->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Tasa">
<input type="<?= $Page->Tasa->getInputTextType() ?>" name="x_Tasa" id="x_Tasa" data-table="Tasa_Cambio" data-field="x_Tasa" value="<?= $Page->Tasa->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->Tasa->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Tasa->formatPattern()) ?>"<?= $Page->Tasa->editAttributes() ?> aria-describedby="x_Tasa_help">
<?= $Page->Tasa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Tasa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Anulado->Visible) { // Anulado ?>
    <div id="r_Anulado"<?= $Page->Anulado->rowAttributes() ?>>
        <label id="elh_Tasa_Cambio_Anulado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Anulado->caption() ?><?= $Page->Anulado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Anulado->cellAttributes() ?>>
<span id="el_Tasa_Cambio_Anulado">
<div class="form-check d-inline-block">
    <input type="checkbox" class="form-check-input<?= $Page->Anulado->isInvalidClass() ?>" data-table="Tasa_Cambio" data-field="x_Anulado" data-boolean name="x_Anulado" id="x_Anulado" value="1"<?= ConvertToBool($Page->Anulado->CurrentValue) ? " checked" : "" ?><?= $Page->Anulado->editAttributes() ?> aria-describedby="x_Anulado_help">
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
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fTasa_Cambioadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fTasa_Cambioadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Tasa_Cambio");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $(document).ready(function(){
        // Crea un objeto de fecha para obtener la fecha actual.
        var today = new Date();

        // Extrae el día, mes y año de la fecha actual.
        // getDay() retorna el día de la semana (0-6), por lo que se usa getDate().
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Los meses en JavaScript van de 0 a 11.
        var year = today.getFullYear();

        // Formatea la fecha al formato dd/MM/y
        var formattedDate = day + '/' + month + '/' + year;
        $("#x_Fecha").val(formattedDate);

        // Crea un nuevo objeto de fecha y hora.
        var now = new Date();

        // Extrae la hora y los minutos de la hora actual.
        var hours = String(now.getHours()).padStart(2, '0');
        var minutes = String(now.getMinutes()).padStart(2, '0');

        // Formatea la hora en el formato HH:mm.
        var formattedTime = hours + ':' + minutes;

        // Asigna la hora formateada al control con el id #horaa.
        $("#x_Hora").val(formattedTime);

        // Asume que el ID de tu campo de entrada es "mi_campo_numero"
        // Reemplaza "mi_campo_numero" con el ID real de tu input.
        $("#x_Tasa").on("keypress", function(event) {
            // Obtenemos el carácter presionado
            var key = event.which;
            var inputValue = $(this).val();

            // Permitimos números (0-9)
            // Permitimos el punto decimal (.) una sola vez
            // Permitimos la tecla de retroceso (backspace) para borrar (key 8)
            // También permitimos las teclas de navegación como las flechas,
            // pero la validación se centra en lo que se puede escribir.

            // Código de la tecla del punto es 46
            // Si el carácter es un punto y ya hay uno, no lo permitimos
            if (key === 46 && inputValue.indexOf('.') !== -1) {
                event.preventDefault();
            }

            // Si el carácter no es un número (48-57) y no es un punto (46),
            // y no es la tecla de retroceso o navegación, lo bloqueamos
            if ((key < 48 || key > 57) && key !== 46 && key !== 8) {
                event.preventDefault();
            }
        });
    });
});
</script>
