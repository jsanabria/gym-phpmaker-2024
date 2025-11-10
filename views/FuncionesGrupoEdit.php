<?php

namespace PHPMaker2024\Gym;

// Page object
$FuncionesGrupoEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fFunciones_Grupoedit" id="fFunciones_Grupoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { Funciones_Grupo: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fFunciones_Grupoedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fFunciones_Grupoedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["Grupo", [fields.Grupo.visible && fields.Grupo.required ? ew.Validators.required(fields.Grupo.caption) : null], fields.Grupo.isInvalid],
            ["Funcion", [fields.Funcion.visible && fields.Funcion.required ? ew.Validators.required(fields.Funcion.caption) : null, ew.Validators.integer], fields.Funcion.isInvalid]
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
            "Grupo": <?= $Page->Grupo->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="Funciones_Grupo">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<?php if ($Page->getCurrentMasterTable() == "UserLevels") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="UserLevels">
<input type="hidden" name="fk_UserLevelID" value="<?= HtmlEncode($Page->Grupo->getSessionValue()) ?>">
<?php } ?>
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->Grupo->Visible) { // Grupo ?>
    <div id="r_Grupo"<?= $Page->Grupo->rowAttributes() ?>>
        <label id="elh_Funciones_Grupo_Grupo" for="x_Grupo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Grupo->caption() ?><?= $Page->Grupo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Grupo->cellAttributes() ?>>
<?php if ($Page->Grupo->getSessionValue() != "") { ?>
<span id="el_Funciones_Grupo_Grupo">
<span<?= $Page->Grupo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->Grupo->getDisplayValue($Page->Grupo->ViewValue) ?></span></span>
<input type="hidden" id="x_Grupo" name="x_Grupo" value="<?= HtmlEncode($Page->Grupo->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el_Funciones_Grupo_Grupo">
    <select
        id="x_Grupo"
        name="x_Grupo"
        class="form-control ew-select<?= $Page->Grupo->isInvalidClass() ?>"
        data-select2-id="fFunciones_Grupoedit_x_Grupo"
        data-table="Funciones_Grupo"
        data-field="x_Grupo"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->Grupo->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->Grupo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Grupo->getPlaceHolder()) ?>"
        <?= $Page->Grupo->editAttributes() ?>>
        <?= $Page->Grupo->selectOptionListHtml("x_Grupo") ?>
    </select>
    <?= $Page->Grupo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Grupo->getErrorMessage() ?></div>
<?= $Page->Grupo->Lookup->getParamTag($Page, "p_x_Grupo") ?>
<script>
loadjs.ready("fFunciones_Grupoedit", function() {
    var options = { name: "x_Grupo", selectId: "fFunciones_Grupoedit_x_Grupo" };
    if (fFunciones_Grupoedit.lists.Grupo?.lookupOptions.length) {
        options.data = { id: "x_Grupo", form: "fFunciones_Grupoedit" };
    } else {
        options.ajax = { id: "x_Grupo", form: "fFunciones_Grupoedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.Funciones_Grupo.fields.Grupo.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Funcion->Visible) { // Funcion ?>
    <div id="r_Funcion"<?= $Page->Funcion->rowAttributes() ?>>
        <label id="elh_Funciones_Grupo_Funcion" for="x_Funcion" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Funcion->caption() ?><?= $Page->Funcion->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Funcion->cellAttributes() ?>>
<span id="el_Funciones_Grupo_Funcion">
<input type="<?= $Page->Funcion->getInputTextType() ?>" name="x_Funcion" id="x_Funcion" data-table="Funciones_Grupo" data-field="x_Funcion" value="<?= $Page->Funcion->EditValue ?>" size="30" maxlength="3" placeholder="<?= HtmlEncode($Page->Funcion->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->Funcion->formatPattern()) ?>"<?= $Page->Funcion->editAttributes() ?> aria-describedby="x_Funcion_help">
<?= $Page->Funcion->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->Funcion->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="Funciones_Grupo" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fFunciones_Grupoedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fFunciones_Grupoedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("Funciones_Grupo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
