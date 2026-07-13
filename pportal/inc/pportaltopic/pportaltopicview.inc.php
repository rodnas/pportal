<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowview) <> ewAllowview) jumpToPage($whichBack);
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
		shareFromTable();
		db_free_result($rs);
		is_reading();
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form method='post' name='viewform'>";
$htmlPage .= "<table width='98%' border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td width='40' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_name . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "</table>";
$htmlPage .= "</td>";
$htmlPage .= "</tr>";
$htmlPage .= "</table>";
$htmlPage .= itemStatus();
footer("view");
?>
