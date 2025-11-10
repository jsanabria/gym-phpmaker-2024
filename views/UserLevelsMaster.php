<?php

namespace PHPMaker2024\Gym;

// Table
$UserLevels = Container("UserLevels");
$UserLevels->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($UserLevels->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_UserLevelsmaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($UserLevels->UserLevelID->Visible) { // UserLevelID ?>
        <tr id="r_UserLevelID"<?= $UserLevels->UserLevelID->rowAttributes() ?>>
            <td class="<?= $UserLevels->TableLeftColumnClass ?>"><?= $UserLevels->UserLevelID->caption() ?></td>
            <td<?= $UserLevels->UserLevelID->cellAttributes() ?>>
<span id="el_UserLevels_UserLevelID">
<span<?= $UserLevels->UserLevelID->viewAttributes() ?>>
<?= $UserLevels->UserLevelID->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($UserLevels->UserLevelName->Visible) { // UserLevelName ?>
        <tr id="r_UserLevelName"<?= $UserLevels->UserLevelName->rowAttributes() ?>>
            <td class="<?= $UserLevels->TableLeftColumnClass ?>"><?= $UserLevels->UserLevelName->caption() ?></td>
            <td<?= $UserLevels->UserLevelName->cellAttributes() ?>>
<span id="el_UserLevels_UserLevelName">
<span<?= $UserLevels->UserLevelName->viewAttributes() ?>>
<?= $UserLevels->UserLevelName->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
