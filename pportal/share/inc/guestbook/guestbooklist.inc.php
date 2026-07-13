<?php
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();
//$noView = true;
$noCopy = true;

// get search criteria for advanced search
// field "id"

$x_id = @$_GET["x_id"];
$z_id = @$_GET["z_id"];
$z_id = (get_magic_quotes_gpc()) ? stripslashes($z_id) : $z_id;
$arrfieldopr = explode(",", $z_id);
if ($x_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_id = (!get_magic_quotes_gpc()) ? addslashes($x_id) : $x_id;
	$advancedSearch = $advancedSearch . "`id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_id . $arrfieldopr[2] . " AND ";
	}

// field "name"
$x_name = @$_GET["x_name"];
$z_name = @$_GET["z_name"];
$z_name = (get_magic_quotes_gpc()) ? stripslashes($z_name) : $z_name;
$arrfieldopr = explode(",", $z_name);
if ($x_name <> "" && count($arrfieldopr) >= 3)
	{
	$x_name = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
	$advancedSearch = $advancedSearch . "`name` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_name . $arrfieldopr[2] . " AND ";
	}

// field "email"
$x_email = @$_GET["x_email"];
$z_email = @$_GET["z_email"];
$z_email = (get_magic_quotes_gpc()) ? stripslashes($z_email) : $z_email;
$arrfieldopr = explode(",", $z_email);
if ($x_email <> "" && count($arrfieldopr) >= 3)
	{
	$x_email = (!get_magic_quotes_gpc()) ? addslashes($x_email) : $x_email;
	$advancedSearch = $advancedSearch . "`email` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_email . $arrfieldopr[2] . " AND ";
	}

// field "website"
$x_website = @$_GET["x_website"];
$z_website = @$_GET["z_website"];
$z_website = (get_magic_quotes_gpc()) ? stripslashes($z_website) : $z_website;
$arrfieldopr = explode(",", $z_website);
if ($x_website <> "" && count($arrfieldopr) >= 3)
	{
	$x_website = (!get_magic_quotes_gpc()) ? addslashes($x_website) : $x_website;
	$advancedSearch = $advancedSearch . "`website` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_website . $arrfieldopr[2] . " AND ";
	}

// field "description"
$x_description = @$_GET["x_description"];
$z_description = @$_GET["z_description"];
$z_description = (get_magic_quotes_gpc()) ? stripslashes($z_description) : $z_description;
$arrfieldopr = explode(",", $z_description);
if ($x_description <> "" && count($arrfieldopr) >= 3)
	{
	$x_description = (!get_magic_quotes_gpc()) ? addslashes($x_description) : $x_description;
	$advancedSearch = $advancedSearch . "`description` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_description . $arrfieldopr[2] . " AND ";
	}

// field "moderated"
$x_moderated = @$_GET["x_moderated"];
$z_moderated = @$_GET["z_moderated"];
$z_moderated = (get_magic_quotes_gpc()) ? stripslashes($z_moderated) : $z_moderated;
$arrfieldopr = explode(",", $z_moderated);
if ($x_moderated <> "" && count($arrfieldopr) >= 3)
	{
	$x_moderated = (!get_magic_quotes_gpc()) ? addslashes($x_moderated) : $x_moderated;
	$advancedSearch = $advancedSearch . "`moderated` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_moderated . $arrfieldopr[2] . " AND ";
	}

// field "automoderated"
$x_automoderated = @$_GET["x_automoderated"];
$z_automoderated = @$_GET["z_automoderated"];
$z_automoderated = (get_magic_quotes_gpc()) ? stripslashes($z_automoderated) : $z_automoderated;
$arrfieldopr = explode(",", $z_automoderated);
if ($x_automoderated <> "" && count($arrfieldopr) >= 3)
	{
	$x_automoderated = (!get_magic_quotes_gpc()) ? addslashes($x_automoderated) : $x_automoderated;
	$advancedSearch = $advancedSearch . "`automoderated` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_automoderated . $arrfieldopr[2] . " AND ";
	}

// field "author_from"
$x_author_from = @$_GET["x_author_from"];
$z_author_from = @$_GET["z_author_from"];
$z_author_from = (get_magic_quotes_gpc()) ? stripslashes($z_author_from) : $z_author_from;
$arrfieldopr = explode(",", $z_author_from);
if ($x_author_from <> "" && count($arrfieldopr) >= 3)
	{
	$x_author_from = (!get_magic_quotes_gpc()) ? addslashes($x_author_from) : $x_author_from;
	$advancedSearch = $advancedSearch . "`author_from` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_author_from . $arrfieldopr[2] . " AND ";
	}

// field "lang_id"
$x_lang_id = @$_GET["x_lang_id"];
$z_lang_id = @$_GET["z_lang_id"];
$z_lang_id = (get_magic_quotes_gpc()) ? stripslashes($z_lang_id) : $z_lang_id;
$arrfieldopr = explode(",", $z_lang_id);
if ($x_lang_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_lang_id = (!get_magic_quotes_gpc()) ? addslashes($x_lang_id) : $x_lang_id;
	$advancedSearch = $advancedSearch . "`lang_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_lang_id . $arrfieldopr[2] . " AND ";
	}

// field "active"
$x_active = @$_GET["x_active"];
$z_active = @$_GET["z_active"];
$z_active = (get_magic_quotes_gpc()) ? stripslashes($z_active) : $z_active;
$arrfieldopr = explode(",", $z_active);
if ($x_active <> "" && count($arrfieldopr) >= 3)
	{
	$x_active = (!get_magic_quotes_gpc()) ? addslashes($x_active) : $x_active;
	$advancedSearch = $advancedSearch . "`active` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_active . $arrfieldopr[2] . " AND ";
	}

// field "insert_user_id"
$x_insert_user_id = @$_GET["x_insert_user_id"];
$z_insert_user_id = @$_GET["z_insert_user_id"];
$z_insert_user_id = (get_magic_quotes_gpc()) ? stripslashes($z_insert_user_id) : $z_insert_user_id;
$arrfieldopr = explode(",", $z_insert_user_id);
if ($x_insert_user_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_insert_user_id = (!get_magic_quotes_gpc()) ? addslashes($x_insert_user_id) : $x_insert_user_id;
	$advancedSearch = $advancedSearch . "`insert_user_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_insert_user_id . $arrfieldopr[2] . " AND ";
	}

// field "insert_datetime"
$x_insert_datetime = @$_GET["x_insert_datetime"];
$z_insert_datetime = @$_GET["z_insert_datetime"];
$z_insert_datetime = (get_magic_quotes_gpc()) ? stripslashes($z_insert_datetime) : $z_insert_datetime;
$arrfieldopr = explode(",", $z_insert_datetime);
if ($x_insert_datetime <> "" && count($arrfieldopr) >= 3)
	{
	$x_insert_datetime = (!get_magic_quotes_gpc()) ? addslashes($x_insert_datetime) : $x_insert_datetime;
	$advancedSearch = $advancedSearch . "`insert_datetime` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_insert_datetime . $arrfieldopr[2] . " AND ";
	}

// field "modify_user_id"
$x_modify_user_id = @$_GET["x_modify_user_id"];
$z_modify_user_id = @$_GET["z_modify_user_id"];
$z_modify_user_id = (get_magic_quotes_gpc()) ? stripslashes($z_modify_user_id) : $z_modify_user_id;
$arrfieldopr = explode(",", $z_modify_user_id);
if ($x_modify_user_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_modify_user_id = (!get_magic_quotes_gpc()) ? addslashes($x_modify_user_id) : $x_modify_user_id;
	$advancedSearch = $advancedSearch . "`modify_user_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_modify_user_id . $arrfieldopr[2] . " AND ";
	}

// field "modify_datetime"
$x_modify_datetime = @$_GET["x_modify_datetime"];
$z_modify_datetime = @$_GET["z_modify_datetime"];
$z_modify_datetime = (get_magic_quotes_gpc()) ? stripslashes($z_modify_datetime) : $z_modify_datetime;
$arrfieldopr = explode(",", $z_modify_datetime);
if ($x_modify_datetime <> "" && count($arrfieldopr) >= 3)
	{
	$x_modify_datetime = (!get_magic_quotes_gpc()) ? addslashes($x_modify_datetime) : $x_modify_datetime;
	$advancedSearch = $advancedSearch . "`modify_datetime` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_modify_datetime . $arrfieldopr[2] . " AND ";
	}

// field "visitcounter"
$x_visitcounter = @$_GET["x_visitcounter"];
$z_visitcounter = @$_GET["z_visitcounter"];
$z_visitcounter = (get_magic_quotes_gpc()) ? stripslashes($z_visitcounter) : $z_visitcounter;
$arrfieldopr = explode(",", $z_visitcounter);
if ($x_visitcounter <> "" && count($arrfieldopr) >= 3)
	{
	$x_visitcounter = (!get_magic_quotes_gpc()) ? addslashes($x_visitcounter) : $x_visitcounter;
	$advancedSearch = $advancedSearch . "`visitcounter` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_visitcounter . $arrfieldopr[2] . " AND ";
	}

// field "lastvisit"
$x_lastvisit = @$_GET["x_lastvisit"];
$z_lastvisit = @$_GET["z_lastvisit"];
$z_lastvisit = (get_magic_quotes_gpc()) ? stripslashes($z_lastvisit) : $z_lastvisit;
$arrfieldopr = explode(",", $z_lastvisit);
if ($x_lastvisit <> "" && count($arrfieldopr) >= 3)
	{
	$x_lastvisit = (!get_magic_quotes_gpc()) ? addslashes($x_lastvisit) : $x_lastvisit;
	$advancedSearch = $advancedSearch . "`lastvisit` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_lastvisit . $arrfieldopr[2] . " AND ";
	}
if (strlen($advancedSearch) > 4)
	{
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
			$basicSearch .= "`name` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`email` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`website` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`description` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`author_from` LIKE '%" . trim($kw) . "%' OR ";
			if (substr($basicSearch, -4) == " OR ")
				{
				$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
				}
			$basicSearch .= ") " . $pSearchType . " ";
			}
		}
	else
		{
		$basicSearch .= "`name` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`email` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`website` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`description` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`author_from` LIKE '%" . $pSearch . "%' OR ";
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
if (@$_GET["cmd"] <> "") {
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
		}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect . "_REC"] = $startRec;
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
$strSQL = "SELECT * FROM " . $modulSelect;
buildSQL();
$rs = db_query($strSQL, $GLOBALS["conn"]);
$totalRecs = intval(db_num_rows($rs));
checkStart();
include ($sharePath . "header1.php");
$htmlPage = statusHeader($modulSelect,$modulAction);
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= searchTop();
$htmlPage .= "<input type='hidden' name='a' value=''>";
$htmlPage .= searchBottom();
$htmlPage .= "</td>";
$htmlPage .= "<td align='center'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form  action='" . $modulSelect . "list.php' method='post' name='listform'>";
$htmlPage .= "<tr align='center' height='15'><td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr class='color6' align='center'>";
$htmlPage .= "<td align='left' width='400'>";
$htmlPage .= orderChange($modulSelect,"nameOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='center' width='110'>";
$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
$htmlPage .= "</td>";
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$htmlPage .= "<td></td>";
	}
$htmlPage .= "<td>&nbsp;</td>";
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
		$x_name = @$row["name"];
		$x_email = @$row["email"];
		$x_website = @$row["website"];
		$x_moderated = @$row["moderated"];
		$x_automoderated = @$row["automoderated"];
		$x_author_from = @$row["author_from"];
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
		$htmlPage .= "<table width='100%' border=0 cellspacing='0' cellpadding='0'><tr>";
		$htmlPage .= "<td width='100%' align='left' valign='center'>";
		$htmlPage .= "<span class='phpmaker'><b>&nbsp;" . $x_name . "</b></span>";
		$htmlPage .= "</td>";
		$htmlPage .= "<td align='right' valign='center'>";
		$htmlPage .= "<b><span class='phpmaker'>";
		if (!is_null($x_email))
			{
			$htmlPage .= "<a href='mailto:" . $x_email . "'><img src='" . $imageButton . "email.gif' border='0' class='buttonBox'></a>";
			}
		$htmlPage .= "</td>";
		$htmlPage .= "<td width='4'></td>";
		$htmlPage .= "<td align='right' valign='center'>";
		if (!is_null($x_website))
			{
			$htmlPage .= "<a href='" . $x_website . "' target='blank'><img src='" . $imageButton . "home.gif' border='0' class='buttonBox'></a>";
			}
		$htmlPage .= "</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table>";
		$htmlPage .= "</td>";
		$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;<i>" . FormatDateTime($x_insert_datetime,8) . "</i></span></td>";
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		$htmlPage .= "<td align='right'><table cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td></tr>";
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
			$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(@$x_description) . "</span></td>";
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