<?php

namespace PHPMaker2024\Gym;

// Page object
$RegistroDiarioAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Registro_Diario: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fRegistro_Diarioadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fRegistro_Diarioadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["Plan_Entrenamiento", [fields.Plan_Entrenamiento.visible && fields.Plan_Entrenamiento.required ? ew.Validators.required(fields.Plan_Entrenamiento.caption) : null], fields.Plan_Entrenamiento.isInvalid],
            ["Objetivo", [fields.Objetivo.visible && fields.Objetivo.required ? ew.Validators.required(fields.Objetivo.caption) : null], fields.Objetivo.isInvalid],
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
            "Plan_Entrenamiento": <?= $Page->Plan_Entrenamiento->toClientList($Page) ?>,
        })
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Client script
    // Write your table-specific client script here, no need to add script tags.
    window.buscarContratoActivo = function (Cliente) {
        $.ajax({
            type: "POST",
            url: "include/buscarContratoActivo.php",
            data: {"Cliente" : Cliente},
            dataType: "html", // Expecting JSON data back
            success: function(response) { 
                $("#DatosCliente").html(response);
                // alert($("#activo").value()); 
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            },
            complete: function() {
                console.log("Request complete.");
            }
        });                                                  
    };
    window.buscarDatosCliente = function (Cliente) {
        $.ajax({
            type: "POST",
            url: "include/buscarDatosCliente.php",
            data: {"Cliente" : Cliente},
            dataType: "json", // Esperando datos JSON de vuelta
            success: function(response) {
                // 1. Mostrar Alerta (Actualizada con todos los campos del JSON)
                // NOTA: Se ha corregido el campo 'objetivo' a 'Objetivo' (mayúscula) 
                // y se han añadido los códigos para depuración.
                /*
                alert(
                    "Datos del Cliente:\n" +
                    "Nombre: " + response.Cliente + "\n" +
                    "Plan (Cód / Nombre): " + response.CodPlanEntrenamiento + " / " + response.PlanEntrenamiento + "\n" +
                    "Objetivo (Cód / Nombre): " + response.CodObjetivo + " / " + response.Objetivo
                );
                */

                // --- Asignación a los Select2 usando los CÓDIGOS (Values) ---

                // 2. Asignar PlanEntrenamiento
                // Usamos CodPlanEntrenamiento (ej. "1") como el valor para el SELECT.
                $('#x_Plan_Entrenamiento')
                    .val(response.CodPlanEntrenamiento)
                    .trigger('change');

                // Opcional: Si el Select2 no se inicializa con el texto visible correcto 
                // automáticamente (solo usar si la línea de arriba no basta).
                $('#select2-x_Plan_Entrenamiento-container')
                    .attr('title', response.PlanEntrenamiento)
                    .text(response.PlanEntrenamiento);
                $("#x_Objetivo").val(response.Objetivo);
                console.log("Datos asignados correctamente a los campos Select2 usando los códigos.");
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", jqXHR.responseText, textStatus, errorThrown);
                alert("Ocurrió un error al buscar los datos: " + textStatus);
            },
            complete: function() {
                console.log("Request complete.");
            }
        });
    };
});
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fRegistro_Diarioadd" id="fRegistro_Diarioadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="Registro_Diario">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->Plan_Entrenamiento->Visible) { // Plan_Entrenamiento ?>
    <div id="r_Plan_Entrenamiento"<?= $Page->Plan_Entrenamiento->rowAttributes() ?>>
        <label id="elh_Registro_Diario_Plan_Entrenamiento" for="x_Plan_Entrenamiento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Plan_Entrenamiento->caption() ?><?= $Page->Plan_Entrenamiento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Plan_Entrenamiento->cellAttributes() ?>>
<span id="el_Registro_Diario_Plan_Entrenamiento">
    <select
        id="x_Plan_Entrenamiento"
        name="x_Plan_Entrenamiento"
        class="form-select ew-select<?= $Page->Plan_Entrenamiento->isInvalidClass() ?>"
        <?php if (!$Page->Plan_Entrenamiento->IsNativeSelect) { ?>
        data-select2-id="fRegistro_Diarioadd_x_Plan_Entrenamiento"
        <?php } ?>
        data-table="Registro_Diario"
        data-field="x_Plan_Entrenamiento"
        data-value-separator="<?= $Page->Plan_Entrenamiento->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Plan_Entrenamiento->getPlaceHolder()) ?>"
        <?= $Page->Plan_Entrenamiento->editAttributes() ?>>
        <?= $Page->Plan_Entrenamiento->selectOptionListHtml("x_Plan_Entrenamiento") ?>
    </select>
    <?= $Page->Plan_Entrenamiento->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Plan_Entrenamiento->getErrorMessage() ?></div>
<?= $Page->Plan_Entrenamiento->Lookup->getParamTag($Page, "p_x_Plan_Entrenamiento") ?>
<?php if (!$Page->Plan_Entrenamiento->IsNativeSelect) { ?>
<script>
loadjs.ready("fRegistro_Diarioadd", function() {
    var options = { name: "x_Plan_Entrenamiento", selectId: "fRegistro_Diarioadd_x_Plan_Entrenamiento" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fRegistro_Diarioadd.lists.Plan_Entrenamiento?.lookupOptions.length) {
        options.data = { id: "x_Plan_Entrenamiento", form: "fRegistro_Diarioadd" };
    } else {
        options.ajax = { id: "x_Plan_Entrenamiento", form: "fRegistro_Diarioadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.Registro_Diario.fields.Plan_Entrenamiento.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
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
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fRegistro_Diarioadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fRegistro_Diarioadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Registro_Diario");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $("#x_Cliente").change(function(){
        var Cliente = $("#x_Cliente").value();
        buscarContratoActivo(Cliente);
    });
    $( document ).ready(function() {
        var Cliente = <?= isset($_REQUEST["xCliente"]) ? (int)$_REQUEST["xCliente"] : 0 ?>;
        $("#btn-action").attr('disabled','disabled'); 
        if(Cliente > 0) {
            buscarContratoActivo(Cliente);
            $("#x_Cliente").val(Cliente);
            // $("#x_Cliente").trigger('change'); 
        }
        $('#r_Anulado').html('<input type="hidden" id="x_Cliente" name="x_Cliente" value="' + Cliente + '">');
    });
    $( document ).ready(function() {
        var Cliente = <?= isset($_REQUEST["xCliente"]) ? (int)$_REQUEST["xCliente"] : 0 ?>;
        if(Cliente > 0) {
            buscarDatosCliente(Cliente);
        }
    });
});
</script>
