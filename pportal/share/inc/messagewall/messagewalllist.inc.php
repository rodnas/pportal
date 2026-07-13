<?php
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();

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

// field "answer_id"
$x_answer_id = @$_GET["x_answer_id"];
$z_answer_id = @$_GET["z_answer_id"];
$z_answer_id = (get_magic_quotes_gpc()) ? stripslashes($z_answer_id) : $z_answer_id;
$arrfieldopr = explode(",", $z_answer_id);
if ($x_answer_id <> "" && count($arrfieldopr) >= 3) {
	$x_answer_id = (!get_magic_quotes_gpc()) ? addslashes($x_answer_id) : $x_answer_id;
	$advancedSearch = $advancedSearch . "`answer_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_answer_id . $arrfieldopr[2] . " AND ";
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
		$_SESSION[$whichSystem.$modulSelect . "_searchWhere"] = $searchWhere;
		$key_m = "";
		$_SESSION[$whichSystem.$modulSelect . "_masterkey"] = $key_m; // clear master key
		$masterDetailWhere = "";
		}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect . "_REC"] = $startRec;
	}

buildWhere();

// default order
$defaultOrder = "insert_datetime";
$defaultOrderType = "DESC";

// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2)
	{
	$defaultFilter = " insert_user_id=".$_SESSION[$whichSystem . "status_UserID"];
	$defaultFilter .= " OR target_user_id=".$_SESSION[$whichSystem . "status_UserID"]."";
	}
else
	{
	$defaultFilter = "active=1 ";
	$defaultFilter .= " AND (insert_user_id=".$_SESSION[$whichSystem . "status_UserID"];
	$defaultFilter .= " OR target_user_id=".$_SESSION[$whichSystem . "status_UserID"].")";

	}
checkOrder();
// build SQL
$strSQL = "SELECT * FROM ".$modulSelect;
buildSQL();
$rs = db_query($strSQL, $conn);
$totalRecs = intval(db_num_rows($rs));
checkStart();
include ($sharePath . "header1.php");
$htmlPage = header2();
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= searchTop();
$htmlPage .= "<input type='hidden' name='a' value=''>";
$htmlPage .= searchBottom();
$htmlPage .= "<td align='center'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form action='index.php?modulAction=" . $modulAction. " method='post' name='listform'>";
notLoggedTextView();
$htmlPage .= "<tr align='center'><td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr class='color6' align='center'>";
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"insert_user_idOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"target_user_idOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"subjectOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='center'>";
$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='center'>";
$htmlPage .= orderChange($modulSelect,"is_read_datetimeOrderHead");
$htmlPage .= "</td>";
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$htmlPage .= "<td>&nbsp;</td>";
	}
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
		$x_target_user_id = @$row["target_user_id"];
		$x_answer_id = @$row["answer_id"];
		$x_subject = @$row["subject"];
		$x_is_read = @$row["is_read"];
		$x_is_read_datetime = @$row["is_read_datetime"];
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
			$x_insert_user_name = "";
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_insert_user_name = $rowwrk["shortname"];
				$x_email = $rowwrk["email"];
				$x_website = $rowwrk["website"];
				}
			db_free_result($rswrk);
			}
		$htmlPage .= "<b>".$x_insert_user_name."</b>";
		$htmlPage .= "</span></td>";
		$htmlPage .= "<td align='left' valign='center'>";
		$htmlPage .= "<span class='phpmaker'>&nbsp;";
		if (!is_null($x_target_user_id)) 
			{
			$sqlwrk = "SELECT * FROM users ";
			$sqlwrk_where = "";
			$sqlwrk_where .= "id = " . $x_target_user_id;
			if ($sqlwrk_where <> "" ) 
				{
				$sqlwrk .= " WHERE " . $sqlwrk_where;
				}
			$rswrk = db_query($sqlwrk, $conn);
			$target_user_name = "";
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_target_user_name = $rowwrk["shortname"];
				}
			db_free_result($rswrk);
			}
		$htmlPage .= "<b>".$x_target_user_name."</b>";
		$htmlPage .= "</span></td>";
		$htmlPage .= "<td align='left' valign='center'>";
		$htmlPage .= "<span class='phpmaker'>&nbsp;";
		if (!empty($x_answer_id))
			{
			$htmlPage .= "=>&nbsp";                 
			}
		if ($x_insert_user_id != $_SESSION[$GLOBALS["whichSystem"] . "status_UserID"])
			{
			$noCopy = false;
			$noEdit = true;
			}
		else
			{
			$noCopy = true;
			$noEdit = false;
			}
		$htmlPage .= $x_subject;
		$htmlPage .= "</span></td>";
		$htmlPage .= "<td align='center' valign='center'>";
		$htmlPage .= "<span class='phpmaker'>&nbsp;";
		$htmlPage .= "&nbsp;<i>" . FormatDateTime($x_insert_datetime,8) . "</i>";
		$htmlPage .= "</span></td>";
		$htmlPage .= "<td align='center' valign='center'>";
		$htmlPage .= "<table border=0 cellspacing='0' cellpadding='0'>";
		$htmlPage .= "<tr>";
		if ($x_target_user_id != $_SESSION[$GLOBALS["whichSystem"] . "status_UserID"])
			{
			$htmlPage .= activeTd($x_is_read,viewModulParam($modulSelect,"readed"),viewModulParam($modulSelect,"unReaded"));
			}
		else
			{
			$htmlPage .= changeYesNo("is_read",$x_is_read,viewModulParam($modulSelect,"readed"),viewModulParam($modulSelect,"unReaded"));
			}
		$htmlPage .= "<td>";
		$htmlPage .= "<span class='phpmaker'>&nbsp;";
		$htmlPage .= "&nbsp;<i>" . FormatDateTime($x_is_read_datetime,8) . "</i>";
		$htmlPage .= "</span></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table>";
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		$htmlPage .= "<td align='right'><table cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td>";
		$htmlPage .= "</tr>";
		if (!empty($x_description))
			{
			$htmlPage .= "<tr><td colspan='8'>";
			$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
			if (!empty($x_bgcolor))
				{
				$bgcolor=$x_bgcolor;
				$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' valign='top' align='left'>";
				}
			else
				{
				$htmlPage .= "<tr height='25' class='" . $bgcolor. "' valign='top' align='left'>";
				}
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(substr(@$x_description,0,200)) . "...</span></td>";
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "</tr></table></td>";
			$htmlPage .= "</tr>";
			}

		}
	}
$htmlPage .= "</form>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table>";
$htmlPage .= "</td>";
$htmlPage .= advert("right",viewModul($modulSelect,"rightadvert"));
$htmlPage .= "</tr></table>";
$htmlPage .= navigation($modulSelect);
$htmlPage .= "</form>";
footer("");
db_free_result($rs);
?>
