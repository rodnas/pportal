<?php
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();
//$noView = true;
$noCopy = false;
$whichBack = "index.php?modulAction=list&modulSelect=".$modulSelect."_topic&cmd=reset";

// get the keys for master table
if (@$_GET["key_m"] <> "")
	{
	$key_m = $_GET["key_m"]; // load from query string
	$_SESSION[$whichSystem.$modulSelect."_masterkey"] = $key_m; // save master key to session

	//reset start record counter (new master key)
	$startRec = 1;
	$_SESSION[$whichSystem.$modulSelect."_REC"] = $startRec;
	}
else
	{
	$key_m = @$_SESSION[$whichSystem.$modulSelect."_masterkey"]; // restore master key from session
	}
if ($key_m <> "")
	{
	$masterDetailWhere = "`topic_id` = " . $key_m  . "";
	}

// get search criteria for advanced search
// field "id"

$x_id = @$_GET["x_id"];
$z_id = @$_GET["z_id"];
$z_id = (get_magic_quotes_gpc()) ? stripslashes($z_id) : $z_id;
$arrfieldopr = explode(",", $z_id);
if ($x_id <> "" && count($arrfieldopr) >= 3) {
	$x_id = (!get_magic_quotes_gpc()) ? addslashes($x_id) : $x_id;
	$advancedSearch = $advancedSearch . "`id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_id . $arrfieldopr[2] . " AND ";
}

// field "topic_id"
$x_topic_id = @$_GET["x_topic_id"];
$z_topic_id = @$_GET["z_topic_id"];
$z_topic_id = (get_magic_quotes_gpc()) ? stripslashes($z_topic_id) : $z_topic_id;
$arrfieldopr = explode(",", $z_topic_id);
if ($x_topic_id <> "" && count($arrfieldopr) >= 3) {
	$x_topic_id = (!get_magic_quotes_gpc()) ? addslashes($x_topic_id) : $x_topic_id;
	$advancedSearch = $advancedSearch . "`topic_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_topic_id . $arrfieldopr[2] . " AND ";
}

// field "active"
$x_active = @$_GET["x_active"];
$z_active = @$_GET["z_active"];
$z_active = (get_magic_quotes_gpc()) ? stripslashes($z_active) : $z_active;
$arrfieldopr = explode(",", $z_active);
if ($x_active <> "" && count($arrfieldopr) >= 3) {
	$x_active = (!get_magic_quotes_gpc()) ? addslashes($x_active) : $x_active;
	$advancedSearch = $advancedSearch . "`active` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_active . $arrfieldopr[2] . " AND ";
}

// field "description"
$x_description = @$_GET["x_description"];
$z_description = @$_GET["z_description"];
$z_description = (get_magic_quotes_gpc()) ? stripslashes($z_description) : $z_description;
$arrfieldopr = explode(",", $z_description);
if ($x_description <> "" && count($arrfieldopr) >= 3) {
	$x_description = (!get_magic_quotes_gpc()) ? addslashes($x_description) : $x_description;
	$advancedSearch = $advancedSearch . "`description` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_description . $arrfieldopr[2] . " AND ";
}

// field "moderated"
$x_moderated = @$_GET["x_moderated"];
$z_moderated = @$_GET["z_moderated"];
$z_moderated = (get_magic_quotes_gpc()) ? stripslashes($z_moderated) : $z_moderated;
$arrfieldopr = explode(",", $z_moderated);
if ($x_moderated <> "" && count($arrfieldopr) >= 3) {
	$x_moderated = (!get_magic_quotes_gpc()) ? addslashes($x_moderated) : $x_moderated;
	$advancedSearch = $advancedSearch . "`moderated` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_moderated . $arrfieldopr[2] . " AND ";
}

// field "automoderated"
$x_automoderated = @$_GET["x_automoderated"];
$z_automoderated = @$_GET["z_automoderated"];
$z_automoderated = (get_magic_quotes_gpc()) ? stripslashes($z_automoderated) : $z_automoderated;
$arrfieldopr = explode(",", $z_automoderated);
if ($x_automoderated <> "" && count($arrfieldopr) >= 3) {
	$x_automoderated = (!get_magic_quotes_gpc()) ? addslashes($x_automoderated) : $x_automoderated;
	$advancedSearch = $advancedSearch . "`automoderated` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_automoderated . $arrfieldopr[2] . " AND ";
}

// field "lang_id"
$x_lang_id = @$_GET["x_lang_id"];
$z_lang_id = @$_GET["z_lang_id"];
$z_lang_id = (get_magic_quotes_gpc()) ? stripslashes($z_lang_id) : $z_lang_id;
$arrfieldopr = explode(",", $z_lang_id);
if ($x_lang_id <> "" && count($arrfieldopr) >= 3) {
	$x_lang_id = (!get_magic_quotes_gpc()) ? addslashes($x_lang_id) : $x_lang_id;
	$advancedSearch = $advancedSearch . "`lang_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_lang_id . $arrfieldopr[2] . " AND ";
}

// field "insert_user_id"
$x_insert_user_id = @$_GET["x_insert_user_id"];
$z_insert_user_id = @$_GET["z_insert_user_id"];
$z_insert_user_id = (get_magic_quotes_gpc()) ? stripslashes($z_insert_user_id) : $z_insert_user_id;
$arrfieldopr = explode(",", $z_insert_user_id);
if ($x_insert_user_id <> "" && count($arrfieldopr) >= 3) {
	$x_insert_user_id = (!get_magic_quotes_gpc()) ? addslashes($x_insert_user_id) : $x_insert_user_id;
	$advancedSearch = $advancedSearch . "`insert_user_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_insert_user_id . $arrfieldopr[2] . " AND ";
}

// field "answer_user_id"
$x_answer_user_id = @$_GET["x_answer_user_id"];
$z_answer_user_id = @$_GET["z_answer_user_id"];
$z_answer_user_id = (get_magic_quotes_gpc()) ? stripslashes($z_answer_user_id) : $z_answer_user_id;
$arrfieldopr = explode(",", $z_answer_user_id);
if ($x_answer_user_id <> "" && count($arrfieldopr) >= 3) {
	$x_answer_user_id = (!get_magic_quotes_gpc()) ? addslashes($x_answer_user_id) : $x_answer_user_id;
	$advancedSearch = $advancedSearch . "`answer_user_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_answer_user_id . $arrfieldopr[2] . " AND ";
}

// field "insert_datetime"
$x_insert_datetime = @$_GET["x_insert_datetime"];
$z_insert_datetime = @$_GET["z_insert_datetime"];
$z_insert_datetime = (get_magic_quotes_gpc()) ? stripslashes($z_insert_datetime) : $z_insert_datetime;
$arrfieldopr = explode(",", $z_insert_datetime);
if ($x_insert_datetime <> "" && count($arrfieldopr) >= 3) {
	$x_insert_datetime = (!get_magic_quotes_gpc()) ? addslashes($x_insert_datetime) : $x_insert_datetime;
	$advancedSearch = $advancedSearch . "`insert_datetime` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_insert_datetime . $arrfieldopr[2] . " AND ";
}

// field "modify_user_id"
$x_modify_user_id = @$_GET["x_modify_user_id"];
$z_modify_user_id = @$_GET["z_modify_user_id"];
$z_modify_user_id = (get_magic_quotes_gpc()) ? stripslashes($z_modify_user_id) : $z_modify_user_id;
$arrfieldopr = explode(",", $z_modify_user_id);
if ($x_modify_user_id <> "" && count($arrfieldopr) >= 3) {
	$x_modify_user_id = (!get_magic_quotes_gpc()) ? addslashes($x_modify_user_id) : $x_modify_user_id;
	$advancedSearch = $advancedSearch . "`modify_user_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_modify_user_id . $arrfieldopr[2] . " AND ";
}

// field "modify_datetime"
$x_modify_datetime = @$_GET["x_modify_datetime"];
$z_modify_datetime = @$_GET["z_modify_datetime"];
$z_modify_datetime = (get_magic_quotes_gpc()) ? stripslashes($z_modify_datetime) : $z_modify_datetime;
$arrfieldopr = explode(",", $z_modify_datetime);
if ($x_modify_datetime <> "" && count($arrfieldopr) >= 3) {
	$x_modify_datetime = (!get_magic_quotes_gpc()) ? addslashes($x_modify_datetime) : $x_modify_datetime;
	$advancedSearch = $advancedSearch . "`modify_datetime` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_modify_datetime . $arrfieldopr[2] . " AND ";
}

// field "visitcounter"
$x_visitcounter = @$_GET["x_visitcounter"];
$z_visitcounter = @$_GET["z_visitcounter"];
$z_visitcounter = (get_magic_quotes_gpc()) ? stripslashes($z_visitcounter) : $z_visitcounter;
$arrfieldopr = explode(",", $z_visitcounter);
if ($x_visitcounter <> "" && count($arrfieldopr) >= 3) {
	$x_visitcounter = (!get_magic_quotes_gpc()) ? addslashes($x_visitcounter) : $x_visitcounter;
	$advancedSearch = $advancedSearch . "`visitcounter` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_visitcounter . $arrfieldopr[2] . " AND ";
}

// field "lastvisit"
$x_lastvisit = @$_GET["x_lastvisit"];
$z_lastvisit = @$_GET["z_lastvisit"];
$z_lastvisit = (get_magic_quotes_gpc()) ? stripslashes($z_lastvisit) : $z_lastvisit;
$arrfieldopr = explode(",", $z_lastvisit);
if ($x_lastvisit <> "" && count($arrfieldopr) >= 3) {
	$x_lastvisit = (!get_magic_quotes_gpc()) ? addslashes($x_lastvisit) : $x_lastvisit;
	$advancedSearch = $advancedSearch . "`lastvisit` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_lastvisit . $arrfieldopr[2] . " AND ";
}
if (strlen($advancedSearch) > 4) {
	$advancedSearch = substr($advancedSearch, 0, strlen($advancedSearch)-4);
}

// get search criteria for basic search
$pSearch = @$_POST["psearch"];
$pSearchOriginal = $pSearch;
$pSearchType = @$_POST["psearchtype"];
if ($pSearch <> "")
	{
	psearchtypeset(); // 2005.10.15. New version
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = $pSearchOriginal;
	if ($pSearchType <> "")
		{
		while (strpos($pSearch, "  ") > 0)
			{
			$pSearch = str_Replace("  ", " ",$pSearch);
			}
		$arpSearch = explode(" ", trim($pSearch));
		foreach ($arpSearch as $kw)
			{
			$basicSearch .= "(";
			$basicSearch .= "`description` LIKE '%" . trim($kw) . "%' OR ";
			if (substr($basicSearch, -4) == " OR ")
				{
				$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
				}
			$basicSearch .= ") " . $pSearchType . " ";
			}
		}
	else
		{
		$basicSearch .= "`description` LIKE '%" . $pSearch . "%' OR ";
		}
	}
if (substr($basicSearch, -4) == " OR ")
	{
	$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
	}
if (substr($basicSearch, -5) == " AND ")
	{
	$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-5);
	}

buildSearch();
saveSearch();

// get clear search cmd
if (@$_GET["cmd"] <> "")
	{
	$cmd = $_GET["cmd"];
	if (strtoupper($cmd) == "RESET")
		{
		$searchWhere = ""; //reset search criteria
		$_SESSION[$whichSystem.$modulSelect . "_searchWhere"] = $searchWhere;
		}
	elseif (strtoupper($cmd) == "RESETALL")
		{		
		$searchWhere = ""; //reset search criteria
		$_SESSION[$whichSystem.$modulSelect . "forum_searchWhere"] = $searchWhere;
		$key_m = "";
		$_SESSION[$whichSystem.$modulSelect . "forum_masterkey"] = $key_m; // clear master key
		$masterDetailWhere = "";
	}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect . "forum_REC"] = $startRec;
}

buildWhere();
// default order
$defaultOrder = "insert_datetime";
$defaultOrderType = "DESC";

// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = "";
	}
else
	{
	$defaultFilter = "active=1";
	}
checkOrder();
// build SQL
$strSQL = "SELECT * FROM ".$modulSelect;
buildSQL();
$rs = db_query($strSQL, $conn);
$totalRecs = intval(db_num_rows($rs));
checkStart();
/*
include ($sharePath . "header1.php");
$htmlPage = header2();
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= searchTop();
$htmlPage .= "<input type='hidden' name='a' value=''>";
$htmlPage .= searchBottom();
*/
$htmlPage .= "<td align='center'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form action='index.php?modulAction=" . $modulAction . "' method='post' name='listform'>";
notLoggedTextView();
if ($key_m <> "")
	{
	$strmassql = "SELECT * FROM forum_topic WHERE ";	
	$strmassql .= "(id = " . $key_m  . ")";	
	$rsMas = db_query($strmassql, $conn);
	}
if ($key_m <> "")
	{
	if (db_num_rows($rsMas) > 0)
		{
		$row = db_fetch_array($rsMas);
		$key = @$row["id"];
		$x_id = @$row["id"];
		$x_tree_id = @$row["tree_id"];
		$x_name = @$row["name"];
		$x_description = @$row["description"];
		$x_active = @$row["active"];
		$x_lang_id = @$row["lang_id"];
		$x_insert_user_id = @$row["insert_user_id"];
		$x_insert_datetime = @$row["insert_datetime"];
		$x_modify_user_id = @$row["modify_user_id"];
		$x_modify_datetime = @$row["modify_datetime"];
		shareFromTable();
		$htmlPage .= "<tr align='center' bgcolor='#CCCCCC'><td>";
		$htmlPage .= "<table width='100%' border=0 cellspacing='0' cellpadding='0'>";
		$htmlPage .= "<tr height='25'>";
		$htmlPage .= "<td align='left'><span class='header'>&nbsp;<b>" . $x_name . "</b>&nbsp;</span></td>";
		$htmlPage .= "<td align='right'><span class='header'><i>" . FormatDateTime($x_insert_datetime,8) . "</i>&nbsp;</span></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table></td>";
		$htmlPage .= "</tr>";  
		if (!empty($x_description))
			{
			$htmlPage .= "<tr bgcolor='#CCCCCC'><td colspan='8'>";
			$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
			$htmlPage .= "<tr height='30' valign='top' align='left'>";
			$htmlPage .= "<td width='10'></td>";
			$x_description = str_replace(chr(10), "", @$x_description . "");
			$x_description = str_replace("<P>", "", @$x_description . "");
			$x_description = str_replace("</P>", "<br>", @$x_description . "");
			$htmlPage .= "<td><span class='phpmaker'>" . str_replace(chr(10), "<br>", @$x_description . "") . "</span></td>";
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "</tr></table></td>";
			$htmlPage .= "</tr>";
			}
		}
	}
$htmlPage .= "<tr align='center'><td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr class='color6' align='center'>";
$htmlPage .= "<td align='left' width='100%'>";
$htmlPage .= orderChange($modulSelect,"insert_user_idOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td></td>";
$htmlPage .= "<td align='center' width='110'>";
$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height=2><td></td></tr>";

// avoid starting record > total records
if ($startRec > $totalRecs)
	{
	$startRec = $totalRecs;
	}
// set the last record to display
$stopRec = $startRec + $displayRecs - 1;
$recCount = $startRec - 1;

shareFieldInit();
// move to the first record
db_data_seek($rs, $recCount);
$cnt_topic_id = 0; // Initialise count to zero for aggregation
$recActual = 0;
while (($row = db_fetch_array($rs)) && ($recCount < $stopRec))
	{
	$recCount++;	
	if ($recCount >= $startRec)
		{
		$recActual++;	
		$bgcolor = 'color4'; // row color
		if (($recCount % 2) <> 0)
			{ // display alternate color for rows
			$bgcolor = 'color5';
			}

		// load key for record
		$key = @$row["id"];
		$x_topic_id = @$row["topic_id"];
		$x_quote = @$row["quote"];
		$cnt_topic_id = $cnt_topic_id + 1; // Increment no. of records
		$x_moderated = @$row["moderated"];
		$x_automoderated = @$row["automoderated"];
		$x_answer_user_id = @$row["answer_user_id"];
		shareFromTable();
		if (!empty($x_bgcolor))
			{
			$bgcolor=$x_bgcolor;
			$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='center'>";
			}
		else
			{
			$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='center'>";
			}
		$htmlPage .= "<td align='left' valign='center'>";
		$htmlPage .= "<span class='phpmaker'>&nbsp;";
		$x_email = null;
		$x_website = null;
		if (!is_null($x_insert_user_id)) 
			{
			$sqlwrk = "SELECT * FROM users";
			$sqlwrk_where = "";
			$sqlwrk_where .= "id = " . $x_insert_user_id;
			if ($sqlwrk_where <> "" ) 
				{
				$sqlwrk .= " WHERE " . $sqlwrk_where;
				}
			$rswrk = db_query($sqlwrk, $conn);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_insert_user_id = $rowwrk["shortname"];
				$x_email = $rowwrk["email"];
				$x_website = $rowwrk["website"];
				}
			db_free_result($rswrk);
			}
		$htmlPage .= "<b>".$x_insert_user_id."</b>";
		if (!is_null($x_answer_user_id)) 
			{
			$sqlwrk = "SELECT * FROM users ";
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
		if (!empty($x_answer_user_id))
			{
			$htmlPage .= viewModulParam($modulSelect,"user_fromTitle")."<b>".$x_answer_user_id."</b> részére";
			}
		$htmlPage .= "</b></span></td>";
		$htmlPage .= "</td>";
		$htmlPage .= "<td align='right' valign='center'>";
		$htmlPage .= "<table border=0 cellspacing='0' cellpadding='0'><tr>";
		$htmlPage .= "<td align='right' valign='center'>";
		$htmlPage .= "<b><span class='phpmaker'>";
		if (!is_null($x_email))
			{
			$htmlPage .= "<a href='mailto:" . $x_email . "'><img src='" . $imageButton . "email.gif' border='0' class='buttonBox'></a>";
			}
		$htmlPage .= "</td>";
		$htmlPage .= "<td></td>";
		$htmlPage .= "<td align='right' valign='center'>";
		if (!is_null($x_website))
			{
			$htmlPage .= "<a href='" . $x_website . "' target='blank'><img src='" . $imageButton . "home.gif' border='0' class='buttonBox'></a>";
			}
		$htmlPage .= "</td>";
		$htmlPage .= "<td width='5'></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table>";
		$htmlPage .= "</td>";
		$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;<i>" . FormatDateTime($x_insert_datetime,8) . "</i></span></td>";
			$htmlPage .= "<td align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
			if ($_SESSION[$whichSystem . "status_UserLevel"] > 1)
				{
				$htmlPage .= "<td align='right'>";
				}
			else
				{
				$htmlPage .= "<td align='right' colspan=2>";
				}
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		$htmlPage .= "<td align='right'><table cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td></tr>";
		$htmlPage .= "</table></td></tr>"; 
		if (!empty($x_quote))
			{
			$x_quote = wordwrap($x_quote, 80, "<br />\\\\n");
			$htmlPage .= "<tr class='" . $bgcolor . "'><td colspan='8'>";
			$htmlPage .= "<table border=0 width='100%' cellspacing='1' cellpadding='2'>";
			if (!empty($x_bgcolor))
				{
				$bgcolor=$x_bgcolor;
				$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='left'>";
				}
			else
				{
				$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='left'>";
				}
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "<td align='left' style='border-style:groove;groove;border-color:#000000;border-width:thin'>";
			$htmlPage .= "<span class='phpmaker'><i>Idézet:</i><b>&nbsp;".htmlspecialchars($x_answer_user_id)."</b><br><br>" . textWrapper(htmlspecialchars(@$x_quote)) . "</span></td>";
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "</tr></table></td>";
			$htmlPage .= "</tr>";
			}
		if (!empty($x_description))
			{
			$htmlPage .= "<tr><td colspan='8'>";
			$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
			if (!empty($x_bgcolor))
				{
				$bgcolor=$x_bgcolor;
				$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='left'>";
				}
			else
				{
				$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='left'>";
				}
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(@$x_description) . "</span></td>";
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "</tr></table></td>";
			$htmlPage .= "</tr>";
			}
		}
	}
$htmlPage .= "</form>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</form>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table>";
$htmlPage .= "</td>";
$htmlPage .= "</tr></table>";
$htmlPage .= "</td></tr></table>";
$htmlPage .= navigation($modulSelect);
$htmlPage .= "</form>";
db_free_result($rs);
?>
