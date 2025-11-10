<?php

namespace PHPMaker2024\Gym;

// Table
$Contrato_Cliente = Container("Contrato_Cliente");
$Contrato_Cliente->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($Contrato_Cliente->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_Contrato_Clientemaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($Contrato_Cliente->Cliente->Visible) { // Cliente ?>
        <tr id="r_Cliente"<?= $Contrato_Cliente->Cliente->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Cliente->caption() ?></td>
            <td<?= $Contrato_Cliente->Cliente->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Cliente">
<span<?= $Contrato_Cliente->Cliente->viewAttributes() ?>>
<?= $Contrato_Cliente->Cliente->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Contrato->Visible) { // Contrato ?>
        <tr id="r_Contrato"<?= $Contrato_Cliente->Contrato->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Contrato->caption() ?></td>
            <td<?= $Contrato_Cliente->Contrato->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Contrato">
<span<?= $Contrato_Cliente->Contrato->viewAttributes() ?>>
<?= $Contrato_Cliente->Contrato->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Fecha->Visible) { // Fecha ?>
        <tr id="r_Fecha"<?= $Contrato_Cliente->Fecha->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Fecha->caption() ?></td>
            <td<?= $Contrato_Cliente->Fecha->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha">
<span<?= $Contrato_Cliente->Fecha->viewAttributes() ?>>
<?= $Contrato_Cliente->Fecha->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Plan_Pago->Visible) { // Plan_Pago ?>
        <tr id="r_Plan_Pago"<?= $Contrato_Cliente->Plan_Pago->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Plan_Pago->caption() ?></td>
            <td<?= $Contrato_Cliente->Plan_Pago->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Plan_Pago">
<span<?= $Contrato_Cliente->Plan_Pago->viewAttributes() ?>>
<?= $Contrato_Cliente->Plan_Pago->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Dias_Pagados->Visible) { // Dias_Pagados ?>
        <tr id="r_Dias_Pagados"<?= $Contrato_Cliente->Dias_Pagados->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Dias_Pagados->caption() ?></td>
            <td<?= $Contrato_Cliente->Dias_Pagados->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Dias_Pagados">
<span<?= $Contrato_Cliente->Dias_Pagados->viewAttributes() ?>>
<?= $Contrato_Cliente->Dias_Pagados->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Fecha_Vencimiento->Visible) { // Fecha_Vencimiento ?>
        <tr id="r_Fecha_Vencimiento"<?= $Contrato_Cliente->Fecha_Vencimiento->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Fecha_Vencimiento->caption() ?></td>
            <td<?= $Contrato_Cliente->Fecha_Vencimiento->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha_Vencimiento">
<span<?= $Contrato_Cliente->Fecha_Vencimiento->viewAttributes() ?>>
<?= $Contrato_Cliente->Fecha_Vencimiento->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Fecha_Creacion->Visible) { // Fecha_Creacion ?>
        <tr id="r_Fecha_Creacion"<?= $Contrato_Cliente->Fecha_Creacion->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Fecha_Creacion->caption() ?></td>
            <td<?= $Contrato_Cliente->Fecha_Creacion->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Fecha_Creacion">
<span<?= $Contrato_Cliente->Fecha_Creacion->viewAttributes() ?>>
<?= $Contrato_Cliente->Fecha_Creacion->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Monto_Bs->Visible) { // Monto_Bs ?>
        <tr id="r_Monto_Bs"<?= $Contrato_Cliente->Monto_Bs->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Monto_Bs->caption() ?></td>
            <td<?= $Contrato_Cliente->Monto_Bs->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Monto_Bs">
<span<?= $Contrato_Cliente->Monto_Bs->viewAttributes() ?>>
<?= $Contrato_Cliente->Monto_Bs->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Monto_Divisa->Visible) { // Monto_Divisa ?>
        <tr id="r_Monto_Divisa"<?= $Contrato_Cliente->Monto_Divisa->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Monto_Divisa->caption() ?></td>
            <td<?= $Contrato_Cliente->Monto_Divisa->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Monto_Divisa">
<span<?= $Contrato_Cliente->Monto_Divisa->viewAttributes() ?>>
<?= $Contrato_Cliente->Monto_Divisa->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Activo->Visible) { // Activo ?>
        <tr id="r_Activo"<?= $Contrato_Cliente->Activo->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Activo->caption() ?></td>
            <td<?= $Contrato_Cliente->Activo->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Activo">
<span<?= $Contrato_Cliente->Activo->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Contrato_Cliente->Activo->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($Contrato_Cliente->Pagado->Visible) { // Pagado ?>
        <tr id="r_Pagado"<?= $Contrato_Cliente->Pagado->rowAttributes() ?>>
            <td class="<?= $Contrato_Cliente->TableLeftColumnClass ?>"><?= $Contrato_Cliente->Pagado->caption() ?></td>
            <td<?= $Contrato_Cliente->Pagado->cellAttributes() ?>>
<span id="el_Contrato_Cliente_Pagado">
<span<?= $Contrato_Cliente->Pagado->viewAttributes() ?>>
<i class="fa-regular fa-square<?php if (ConvertToBool($Contrato_Cliente->Pagado->CurrentValue)) { ?>-check<?php } ?> ew-icon ew-boolean"></i>
</span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
