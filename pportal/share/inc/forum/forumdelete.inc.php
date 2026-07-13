<?php
// Module properties
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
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
$x_id = @$_POST["x_id"];;
$x_answer_user_id = @$_POST["x_answer_user_id"];
$x_answer_id = @$_POST["x_answer_id"];;
$x_base_id = @$_POST["x_base_id"];;
switch ($a)
	{
	case "I": // display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) == 0)
			{
			jumpToPage($whichBack);
			}
		break;
	case "D": // delete
		if ($x_id == $x_answer_id)
			{
			$strSQL = "DELETE FROM " . $modulSelect . "";
			$strSQL .= " WHERE base_id=" . $x_id;
			$rs = db_query($strSQL, $conn) or die(db_error());
			}
		else
			{
			forums_deltree($modulSelect,$x_id);
			$strSQL = "DELETE FROM " . $modulSelect . " WHERE " . $sqlKey;
			$rs = db_query($strSQL, $conn) or die(db_error());
			}
		jumpToPage($whichBack);
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<table width='98%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$recCount = 0;
while ($row = db_fetch_array($rs))
	{
	$recCount++;	
	$bgcolor = $color4; // row color
	if ($recCount % 2 <> 0 )
		{
		$bgcolor=$color5; // alternate row color
		}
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
			$rswrk = db_query($sqlwrk, $conn);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_answer_user_id = $rowwrk["shortname"];
				}
			db_free_result($rswrk);
			}
		$htmlPage .= "<tr valign='top'>";
		$htmlPage .= "<table border=0 width='90%' cellspacing='1' cellpadding='2'>";
		$htmlPage .= "<tr height='20' class='color2' valign='top' align='left'>";
		$htmlPage .= "<td><span class='phpmaker'>".viewModulParam("forum","quoteTitle")."</span>&nbsp;</td>";
		$htmlPage .= "</td>";
		$htmlPage .= "<tr height='30' class='color2' valign='top' align='left'>";
		$htmlPage .= "<td align='left' style='border-style:groove;groove;border-color:#000000;border-width:thin'>";
		$htmlPage .= "<span class='phpmaker'><i>".viewModulParam($modulSelect,"quoteTitle").":</i><b>&nbsp;".$x_answer_user_id."</b><br><br>" . htmlspecialchars(@$x_quote) . "</span></td>";
		$htmlPage .= "</tr></table></td>";
		$htmlPage .= "</tr>";
		}
	$htmlPage .= itemStatus();
	}
$htmlPage .= "<input type='hidden' name='x_id' value='" . $x_id . "'>";
$htmlPage .= "<input type='hidden' name='x_base_id' value='" . $x_base_id . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_user_id' value='" . $x_answer_user_id . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_id' value='" . $x_answer_id . "'>";
footer("delete");
db_free_result($rs);

function forums_deltree($which_table,$x_id)
	{
	$strSQL = "SELECT * FROM " . $which_table . "";
	$strSQL .= " WHERE answer_id=". $x_id;
	$rss = db_query($strSQL, $GLOBALS["conn"]) or die(db_error());
	$item_count = intval(db_num_rows($rss));
	if ($item_count == 0)
		{
		ob_end_clean();
		}
	else
		{
		$count = 0;
		while (($row = db_fetch_array($rss)) && ($item_count>=$count))
			{
			$x_id = @$row["id"];
			if (!empty($x_id))
				{
				forums_deltree($which_table,$x_id);
				$strSQL = "DELETE FROM " . $which_table . " WHERE id=" . $x_id;
				$rsd =	db_query($strSQL, $GLOBALS["conn"]) or die(db_error());
				}
			$count++;
			}
		}
	return;
	}
?>
