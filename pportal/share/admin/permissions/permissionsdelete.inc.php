<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2) 
	jumpToPage($baseModul);

// single delete record
$key = @$_GET["key"];
if (empty($key))
	{
	$key = @$_POST["key"];
	}
if (empty($key))
	{
	jumpToPage($whichBack);
	}
$sqlKey = "id=" . "" . $key . "";
// get action
$a = @$_POST["a"];
if (empty($a))
	{
	$a = "I";	// display
	}
switch ($a)
	{
	case "I": // display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (!($row = db_fetch_array($rs)))
			{
			jumpToPage($whichBack);
			}

		// get the field contents
		$x_modul = @$row["modul"];
		$x_name = @$row["name"];
		$x_allowview = convertIntToBoolean(@$row["allowview"]);
		$x_allowadd = convertIntToBoolean(@$row["allowadd"]);
		$x_allowedit = convertIntToBoolean(@$row["allowedit"]);
		$x_allowdelete = convertIntToBoolean(@$row["allowdelete"]);
		shareFromTable();
		db_free_result($rs);		
		break;
	case "D": // delete
		$strSQL = "DELETE FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs =	db_query($strSQL, $conn) or die(db_error());
		$strSQL = "DELETE FROM groups_permissions WHERE permission_id=" . "".$key."";
		$rs =	db_query($strSQL, $connj) or die(db_error());
		$strSQL = "DELETE FROM users_permissions WHERE permission_id=" . "".$key."";
		$rs =	db_query($strSQL, $conn) or die(db_error());
		jumpToPage($whichBack);
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"modulTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td width='650' class='color6'><span class='phpmaker'>" . $x_modul . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td width='650' class='color6'><span class='phpmaker'>" . $x_name . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr align='center'><td colspan='2'><table border=0 width='100%' cellspacing='0' cellpadding='0'><tr class='color2'>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"viewTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"addTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"editTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"deleteTitle")."</span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr align='center' class='color6'>";
$htmlPage .= activeTd($x_allowview,$enable["yes"],$enable["no"]);
$htmlPage .= activeTd($x_allowadd,$enable["yes"],$enable["no"]);
$htmlPage .= activeTd($x_allowedit,$enable["yes"],$enable["no"]);
$htmlPage .= activeTd($x_allowdelete,$enable["yes"],$enable["no"]);
$htmlPage .= "</tr></table></td></tr>";
$htmlPage .= "</table>";
$htmlPage .= "</td>";
$htmlPage .= "</tr>";
$htmlPage .= "</table>";
$htmlPage .= itemStatus();
footer("delete");
?>
