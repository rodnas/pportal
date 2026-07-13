<?php
// Module properties
$whichBack="index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage($whichBack);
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
		if (db_num_rows($rs) == 0)
			{
			jumpToPage($whichBack);
			}
		// get the field contents
		$row = db_fetch_array($rs);
		$x_tree_id = @$row["tree_id"];
		$x_name = @$row["name"];
		$x_parent_id = @$row["parent_id"];
		shareFromTable();
		db_free_result($rs);
		break;
	case "D": // delete
		$strSQL = "DELETE FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs =	db_query($strSQL, $conn) or die(db_error());
		$strSQL = "DELETE FROM " . viewModul($modulSelect,"itemtable") . " WHERE topic_id=" . $key;
		$rs =	db_query($strSQL, $conn) or die(db_error());
		jumpToPage($whichBack);
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = statusHeader($modulSelect,$modulAction);
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table width='98%' border='0' cellspacing='1' cellpadding='2'>";
if (!empty($x_parent_id))
	{
	$x_parent_name = "";
	$x_parent_description = "";
	$parentSQL = "SELECT * FROM " . $modulSelect;
	$parentSQL .= " WHERE id=".$x_parent_id;
	$parentrs = db_query($parentSQL, $conn);
	if ($parentrs && $parentrow = db_fetch_array($parentrs))
		{
		$x_parent_tree_id .= $parentrow["tree_id"];
		$x_parent_name = $parentrow["name"];
		$x_parent_description = $parentrow["description"];
		if (!empty($x_parent_description))
			{
			$x_parent_name.=$descriptionSign;
			}
		}
	db_free_result($parentrs);
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"parent_idTitle")." *</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>" . htmlspecialchars(@$x_parent_name) . "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
$htmlPage .= "<tr>";
$htmlPage .= "<td width='40' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_name . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= itemStatus();
footer("delete");
?>
