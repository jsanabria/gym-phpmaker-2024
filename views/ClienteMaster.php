<?php

namespace PHPMaker2024\Gym;

// Table
$Cliente = Container("Cliente");
$Cliente->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($Cliente->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_Clientemaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($Cliente->Cedula->Visible) { // Cedula ?>
        <tr id="r_Cedula"<?= $Cliente->Cedula->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Cedula->caption() ?></td>
            <td<?= $Cliente->Cedula->cellAttributes() ?>>
<span id="el_Cliente_Cedula">
<span<?= $Cliente->Cedula->viewAttributes() ?>>
<?= $Cliente->Cedula->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Nacionalidad->Visible) { // Nacionalidad ?>
        <tr id="r_Nacionalidad"<?= $Cliente->Nacionalidad->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Nacionalidad->caption() ?></td>
            <td<?= $Cliente->Nacionalidad->cellAttributes() ?>>
<span id="el_Cliente_Nacionalidad">
<span<?= $Cliente->Nacionalidad->viewAttributes() ?>>
<?= $Cliente->Nacionalidad->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Pais_Origen->Visible) { // Pais_Origen ?>
        <tr id="r_Pais_Origen"<?= $Cliente->Pais_Origen->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Pais_Origen->caption() ?></td>
            <td<?= $Cliente->Pais_Origen->cellAttributes() ?>>
<span id="el_Cliente_Pais_Origen">
<span<?= $Cliente->Pais_Origen->viewAttributes() ?>>
<?= $Cliente->Pais_Origen->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Sexo->Visible) { // Sexo ?>
        <tr id="r_Sexo"<?= $Cliente->Sexo->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Sexo->caption() ?></td>
            <td<?= $Cliente->Sexo->cellAttributes() ?>>
<span id="el_Cliente_Sexo">
<span<?= $Cliente->Sexo->viewAttributes() ?>>
<?= $Cliente->Sexo->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Nombre->Visible) { // Nombre ?>
        <tr id="r_Nombre"<?= $Cliente->Nombre->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Nombre->caption() ?></td>
            <td<?= $Cliente->Nombre->cellAttributes() ?>>
<span id="el_Cliente_Nombre">
<span<?= $Cliente->Nombre->viewAttributes() ?>>
<?= $Cliente->Nombre->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Apellido->Visible) { // Apellido ?>
        <tr id="r_Apellido"<?= $Cliente->Apellido->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Apellido->caption() ?></td>
            <td<?= $Cliente->Apellido->cellAttributes() ?>>
<span id="el_Cliente_Apellido">
<span<?= $Cliente->Apellido->viewAttributes() ?>>
<?= $Cliente->Apellido->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Telefono->Visible) { // Telefono ?>
        <tr id="r_Telefono"<?= $Cliente->Telefono->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Telefono->caption() ?></td>
            <td<?= $Cliente->Telefono->cellAttributes() ?>>
<span id="el_Cliente_Telefono">
<span<?= $Cliente->Telefono->viewAttributes() ?>>
<?= $Cliente->Telefono->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Plan_Inicial->Visible) { // Plan_Inicial ?>
        <tr id="r_Plan_Inicial"<?= $Cliente->Plan_Inicial->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Plan_Inicial->caption() ?></td>
            <td<?= $Cliente->Plan_Inicial->cellAttributes() ?>>
<span id="el_Cliente_Plan_Inicial">
<span<?= $Cliente->Plan_Inicial->viewAttributes() ?>>
<?= $Cliente->Plan_Inicial->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Objetivo->Visible) { // Objetivo ?>
        <tr id="r_Objetivo"<?= $Cliente->Objetivo->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Objetivo->caption() ?></td>
            <td<?= $Cliente->Objetivo->cellAttributes() ?>>
<span id="el_Cliente_Objetivo">
<span<?= $Cliente->Objetivo->viewAttributes() ?>>
<?= $Cliente->Objetivo->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Cliente->Activo->Visible) { // Activo ?>
        <tr id="r_Activo"<?= $Cliente->Activo->rowAttributes() ?>>
            <td class="<?= $Cliente->TableLeftColumnClass ?>"><?= $Cliente->Activo->caption() ?></td>
            <td<?= $Cliente->Activo->cellAttributes() ?>>
<span id="el_Cliente_Activo">
<span<?= $Cliente->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Cliente->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
