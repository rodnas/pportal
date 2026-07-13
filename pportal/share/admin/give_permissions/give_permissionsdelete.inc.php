<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
$whose_permissions = str_replace("_permissions","",$modulSelect);
$whose_id = str_replace("s_permissions","",$modulSelect)."_id";
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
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
		$x_whose_id = @$row[$whose_id]; 
		$x_permission_id = @$row["permission_id"]; 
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
		jumpToPage($whichBack);
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='center'>";
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr align='left' valign='top'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"whose_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td width='600' class='color6'><span class='phpmaker'>";
if (!is_null($x_whose_id))
	{
	$sqlwrk = "SELECT id, name FROM ".$whose_permissions;
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_whose_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		if ($modulSelect == "users_permissions")
			{
			$x_whose_name = $rowwrk["shortname"];
			}
		else if ($modulSelect == "groups_permissions")
			{
			$x_whose_name = $rowwrk["name"];
			}
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_whose_name;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"permission_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if (!is_null($x_permission_id))
	{
	$sqlwrk = "SELECT id, name FROM permissions";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_permission_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		if ($modulSelect == "users_permissions")
			{
			$x_permission_name = $rowwrk["shortname"];
			}
		else if ($modulSelect == "groups_permissions")
			{
			$x_permission_name = $rowwrk["name"];
			}
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_permission_name;
$htmlPage .= "</span>&nbsp;</td>";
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
$htmlPage .= "</table></td></tr>";
$htmlPage .= itemStatus();
footer("delete");
?>
