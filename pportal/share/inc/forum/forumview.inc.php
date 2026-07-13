<?php
// Module properties
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowview) <> ewAllowview) jumpToPage($whichBack);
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
$x_id = @$_POST["x_id"];;
$x_answer_user_id = @$_POST["x_answer_user_id"];
$x_answer_id = @$_POST["x_answer_id"];;
$x_base_id = @$_POST["x_base_id"];;
switch ($a)
	{
	case "I": // display
		$tkey = "" . $key . "";
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) == 0)
			{
			jumpToPage($whichBack);
			}
		$row = db_fetch_array($rs);
		$x_id = @$row["id"];
		$x_topic_id = @$row["topic_id"];
		$x_quote = @$row["quote"];
		$x_answer_user_id = @$row["answer_user_id"];
		$x_moderated = @$row["moderated"];
		$x_automoderated = @$row["automoderated"];
		$x_author_from = @$row["author_from"];
		$x_answer_id = @$row["answer_id"];
		$x_base_id = @$row["base_id"];
		shareFromTable();
		db_free_result($rs);
		is_reading();
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<form name='viewform'>";
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<table width='98%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$htmlPage .= "<tr align='left' valign='top'>";
$htmlPage .= "<td width='40' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"topic_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if (!is_null($x_topic_id))
	{
	$sqlwrk = "SELECT id, name FROM " . $modulSelect . "_topic";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_topic_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		$x_topic_id = $rowwrk["name"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_topic_id;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"insert_user_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
$x_shortname = "";
$x_email = null;
$x_website = null;
if (!is_null($x_insert_user_id)) 
	{
	$sqlwrk = "SELECT * FROM users ";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_insert_user_id;
	if ($sqlwrk_where <> "" ) 
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
		{
		$x_shortname = $rowwrk["shortname"];
		$x_email = $rowwrk["email"];
		$x_website = $rowwrk["website"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_shortname;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table></td></tr>";
if (!empty($x_quote))
	{
	if (!is_null($x_answer_user_id)) 
		{
		$sqlwrk = "SELECT * FROM users";
		$sqlwrk_where = "";
		$sqlwrk_where .= "id = " . $x_answer_user_id;
		if ($sqlwrk_where <> "" ) 
			{
			$sqlwrk .= " WHERE " . $sqlwrk_where;
			}
		$rswrk = db_query($sqlwrk,$conn);
		if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
			{
			$x_answer_user_id = $rowwrk["shortname"];
			}
		db_free_result($rswrk);
		}
	$htmlPage .= "<tr valign='top'>";
	$htmlPage .= "<table border=0 width='90%' cellspacing='1' cellpadding='2'>";
	$htmlPage .= "<tr height='20' bgcolor='" . $actcolor . "' valign='top' align='left'>";
	$htmlPage .= "<td><span class='phpmaker'>".viewModulParam("forum","quoteTitle")."</span>&nbsp;</td>";
	$htmlPage .= "</td>";
	$htmlPage .= "<tr height='30' bgcolor='" . $bgcolor . "' valign='top' align='left'>";
	$htmlPage .= "<td align='left' style='border-style:groove;groove;border-color:#000000;border-width:thin'>";
	$htmlPage .= "<span class='phpmaker'><i>".viewModulParam($modulSelect,"quoteTitle").":</i><b>&nbsp;".$x_answer_user_id."</b><br><br>" . htmlspecialchars(@$x_quote) . "</span></td>";
	$htmlPage .= "</tr></table></td>";
	$htmlPage .= "</tr>";
	}
//$htmlPage .= "</table>";
//$htmlPage .= "</td>";
$htmlPage .= itemStatus();
footer("view");
?>
