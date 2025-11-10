<?php

namespace PHPMaker2024\Gym;

// Table
$Salidas = Container("Salidas");
$Salidas->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($Salidas->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_Salidasmaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($Salidas->Id->Visible) { // Id ?>
        <tr id="r_Id"<?= $Salidas->Id->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Id->caption() ?></td>
            <td<?= $Salidas->Id->cellAttributes() ?>>
<span id="el_Salidas_Id">
<span<?= $Salidas->Id->viewAttributes() ?>>
<?= $Salidas->Id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Tipo_Documento->Visible) { // Tipo_Documento ?>
        <tr id="r_Tipo_Documento"<?= $Salidas->Tipo_Documento->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Tipo_Documento->caption() ?></td>
            <td<?= $Salidas->Tipo_Documento->cellAttributes() ?>>
<span id="el_Salidas_Tipo_Documento">
<span<?= $Salidas->Tipo_Documento->viewAttributes() ?>>
<?= $Salidas->Tipo_Documento->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->_Username->Visible) { // Username ?>
        <tr id="r__Username"<?= $Salidas->_Username->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->_Username->caption() ?></td>
            <td<?= $Salidas->_Username->cellAttributes() ?>>
<span id="el_Salidas__Username">
<span<?= $Salidas->_Username->viewAttributes() ?>>
<?= $Salidas->_Username->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Fecha->Visible) { // Fecha ?>
        <tr id="r_Fecha"<?= $Salidas->Fecha->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Fecha->caption() ?></td>
            <td<?= $Salidas->Fecha->cellAttributes() ?>>
<span id="el_Salidas_Fecha">
<span<?= $Salidas->Fecha->viewAttributes() ?>>
<?= $Salidas->Fecha->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Cliente->Visible) { // Cliente ?>
        <tr id="r_Cliente"<?= $Salidas->Cliente->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Cliente->caption() ?></td>
            <td<?= $Salidas->Cliente->cellAttributes() ?>>
<span id="el_Salidas_Cliente">
<span<?= $Salidas->Cliente->viewAttributes() ?>>
<?= $Salidas->Cliente->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Nro_Documento->Visible) { // Nro_Documento ?>
        <tr id="r_Nro_Documento"<?= $Salidas->Nro_Documento->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Nro_Documento->caption() ?></td>
            <td<?= $Salidas->Nro_Documento->cellAttributes() ?>>
<span id="el_Salidas_Nro_Documento">
<span<?= $Salidas->Nro_Documento->viewAttributes() ?>>
<?= $Salidas->Nro_Documento->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Total->Visible) { // Total ?>
        <tr id="r_Total"<?= $Salidas->Total->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Total->caption() ?></td>
            <td<?= $Salidas->Total->cellAttributes() ?>>
<span id="el_Salidas_Total">
<span<?= $Salidas->Total->viewAttributes() ?>>
<?= $Salidas->Total->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Moneda->Visible) { // Moneda ?>
        <tr id="r_Moneda"<?= $Salidas->Moneda->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Moneda->caption() ?></td>
            <td<?= $Salidas->Moneda->cellAttributes() ?>>
<span id="el_Salidas_Moneda">
<span<?= $Salidas->Moneda->viewAttributes() ?>>
<?= $Salidas->Moneda->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Tasa_Divisa->Visible) { // Tasa_Divisa ?>
        <tr id="r_Tasa_Divisa"<?= $Salidas->Tasa_Divisa->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Tasa_Divisa->caption() ?></td>
            <td<?= $Salidas->Tasa_Divisa->cellAttributes() ?>>
<span id="el_Salidas_Tasa_Divisa">
<span<?= $Salidas->Tasa_Divisa->viewAttributes() ?>>
<?= $Salidas->Tasa_Divisa->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Tasa_USD->Visible) { // Tasa_USD ?>
        <tr id="r_Tasa_USD"<?= $Salidas->Tasa_USD->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Tasa_USD->caption() ?></td>
            <td<?= $Salidas->Tasa_USD->cellAttributes() ?>>
<span id="el_Salidas_Tasa_USD">
<span<?= $Salidas->Tasa_USD->viewAttributes() ?>>
<?= $Salidas->Tasa_USD->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Salidas->Pagado->Visible) { // Pagado ?>
        <tr id="r_Pagado"<?= $Salidas->Pagado->rowAttributes() ?>>
            <td class="<?= $Salidas->TableLeftColumnClass ?>"><?= $Salidas->Pagado->caption() ?></td>
            <td<?= $Salidas->Pagado->cellAttributes() ?>>
<span id="el_Salidas_Pagado">
<span<?= $Salidas->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Salidas->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
