<?php
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage("index.php?modulAction=" . $whichBack);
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
	$a = "I";	//display with input box
	}
switch ($a)
	{
	case "I": // get a record to display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) == 0 )
			{
			jumpToPage($whichBack);
			}	

		// get the field contents
		$row = db_fetch_array($rs);
		$x_topic_id = @$row["topic_id"];
		$x_name = @$row["name"];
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
$htmlPage = statusHeader($modulSelect,$modulAction);
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table border='0' width='98%' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$strmassql = "SELECT ".viewModulParam($modulSelect,"topicTable").".* FROM " . viewModulParam($modulSelect,"topicTable");
$strmassql .= " WHERE ";	
$strmassql .= "(".viewModulParam($modulSelect,"topicTable").".id = " . $x_topic_id  . ")";	
$rsMas = db_query($strmassql, $conn);
if (db_num_rows($rsMas) > 0)
	{
	$rowmas = db_fetch_array($rsMas);
	$x_topicname = @$rowmas["name"];
	if (!empty($rowmas["description"]))
		{
		$x_topicname.=$descriptionSign;
		}
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='70' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"topic_idTitle")."</span></td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_topicname . "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
if (isset($x_name))
	{
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='70' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_name . "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= itemStatus();
footer("delete");
?>
