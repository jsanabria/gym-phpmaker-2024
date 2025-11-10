<?php

namespace PHPMaker2024\Gym;

// Table
$Entradas = Container("Entradas");
$Entradas->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($Entradas->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_Entradasmaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($Entradas->Id->Visible) { // Id ?>
        <tr id="r_Id"<?= $Entradas->Id->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Id->caption() ?></td>
            <td<?= $Entradas->Id->cellAttributes() ?>>
<span id="el_Entradas_Id">
<span<?= $Entradas->Id->viewAttributes() ?>>
<?= $Entradas->Id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Tipo_Documento->Visible) { // Tipo_Documento ?>
        <tr id="r_Tipo_Documento"<?= $Entradas->Tipo_Documento->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Tipo_Documento->caption() ?></td>
            <td<?= $Entradas->Tipo_Documento->cellAttributes() ?>>
<span id="el_Entradas_Tipo_Documento">
<span<?= $Entradas->Tipo_Documento->viewAttributes() ?>>
<?= $Entradas->Tipo_Documento->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->_Username->Visible) { // Username ?>
        <tr id="r__Username"<?= $Entradas->_Username->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->_Username->caption() ?></td>
            <td<?= $Entradas->_Username->cellAttributes() ?>>
<span id="el_Entradas__Username">
<span<?= $Entradas->_Username->viewAttributes() ?>>
<?= $Entradas->_Username->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Fecha->Visible) { // Fecha ?>
        <tr id="r_Fecha"<?= $Entradas->Fecha->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Fecha->caption() ?></td>
            <td<?= $Entradas->Fecha->cellAttributes() ?>>
<span id="el_Entradas_Fecha">
<span<?= $Entradas->Fecha->viewAttributes() ?>>
<?= $Entradas->Fecha->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Proveedor->Visible) { // Proveedor ?>
        <tr id="r_Proveedor"<?= $Entradas->Proveedor->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Proveedor->caption() ?></td>
            <td<?= $Entradas->Proveedor->cellAttributes() ?>>
<span id="el_Entradas_Proveedor">
<span<?= $Entradas->Proveedor->viewAttributes() ?>>
<?= $Entradas->Proveedor->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Nro_Documento->Visible) { // Nro_Documento ?>
        <tr id="r_Nro_Documento"<?= $Entradas->Nro_Documento->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Nro_Documento->caption() ?></td>
            <td<?= $Entradas->Nro_Documento->cellAttributes() ?>>
<span id="el_Entradas_Nro_Documento">
<span<?= $Entradas->Nro_Documento->viewAttributes() ?>>
<?= $Entradas->Nro_Documento->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Total->Visible) { // Total ?>
        <tr id="r_Total"<?= $Entradas->Total->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Total->caption() ?></td>
            <td<?= $Entradas->Total->cellAttributes() ?>>
<span id="el_Entradas_Total">
<span<?= $Entradas->Total->viewAttributes() ?>>
<?= $Entradas->Total->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Moneda->Visible) { // Moneda ?>
        <tr id="r_Moneda"<?= $Entradas->Moneda->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Moneda->caption() ?></td>
            <td<?= $Entradas->Moneda->cellAttributes() ?>>
<span id="el_Entradas_Moneda">
<span<?= $Entradas->Moneda->viewAttributes() ?>>
<?= $Entradas->Moneda->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <tr id="r_Tasa_Divisa"<?= $Entradas->Tasa_Divisa->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Tasa_Divisa->caption() ?></td>
            <td<?= $Entradas->Tasa_Divisa->cellAttributes() ?>>
<span id="el_Entradas_Tasa_Divisa">
<span<?= $Entradas->Tasa_Divisa->viewAttributes() ?>>
<?= $Entradas->Tasa_Divisa->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Tasa_USD->Visible) { // Tasa_USD ?>
        <tr id="r_Tasa_USD"<?= $Entradas->Tasa_USD->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Tasa_USD->caption() ?></td>
            <td<?= $Entradas->Tasa_USD->cellAttributes() ?>>
<span id="el_Entradas_Tasa_USD">
<span<?= $Entradas->Tasa_USD->viewAttributes() ?>>
<?= $Entradas->Tasa_USD->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Entradas->Pagado->Visible) { // Pagado ?>
        <tr id="r_Pagado"<?= $Entradas->Pagado->rowAttributes() ?>>
            <td class="<?= $Entradas->TableLeftColumnClass ?>"><?= $Entradas->Pagado->caption() ?></td>
            <td<?= $Entradas->Pagado->cellAttributes() ?>>
<span id="el_Entradas_Pagado">
<span<?= $Entradas->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Entradas->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
