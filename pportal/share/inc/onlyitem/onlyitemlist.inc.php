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
		$basicSearch .= "`name` LIKE '%" . $pSearch . "%' OR ";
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
$defaultOrder = viewModulParam($modulSelect,"defaultOrder");
if (empty($defaultOrder)) $defaultOrder = "insert_datetime";
$defaultOrderType = viewModulParam($modulSelect,"defaultOrderType");
if (empty($defaultOrderType)) $defaultOrderType = "DESC";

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
$htmlPage .= "<td align='left' width='100%'>";
$htmlPage .= orderChange($modulSelect,"nameOrderHead");
$htmlPage .= "</td>";
$insertTimeSort = viewModulParam($modulSelect,"insert_datetimeOrderHead");
if (!empty($insertTimeSort))
	{
	$htmlPage .= "<td align='center' width='110'>";
	$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
	$htmlPage .= "</td>";
	}
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
//	$htmlPage .= "<td></td>";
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
		shareFromTable();
		if (viewModulParam($modulSelect,'listType')=='browse')
			{
			if (!empty($x_bgcolor))
				{
				$bgcolor=$x_bgcolor;
				$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='center'>";
				}
			else
				{
				$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='center'>";
				}
			$htmlPage .= "<td align='left'><table width=100% border=0 cellspacing='0' cellpadding='0'>";
			$htmlPage .= "<tr align='center'>";
			$htmlPage .= "<td width='10'></td>";
			$htmlPage .= "<td align='left'>";
			$htmlPage .= "<span class='phpmaker'>" . $x_name . "&nbsp;</span>";
			$htmlPage .= "</td></tr></table></td>";
			if (!empty($insertTimeSort))
				{
				if (!is_null($x_insert_user_id)) 
					{
					$sqlwrk = "SELECT * FROM users";
					$sqlwrk_where = "";
					$sqlwrk_where .= "id = " . $x_insert_user_id;
					if ($sqlwrk_where <> "" ) 
						{
						$sqlwrk .= " WHERE " . $sqlwrk_where;
						}
					$rswrk = db_query($sqlwrk, $GLOBALS["conn"]);
					if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
						{
						$x_insert_user_id = $rowwrk["shortname"];
						}
					db_free_result($rswrk);
					}
				$htmlPage .= "<td align='center'>";
				$htmlPage .= "<table>";
				$htmlPage .= "<tr><td align='center'><span class='phpmaker'>&nbsp;<b>".htmlspecialchars($x_insert_user_id)."</b>&nbsp;</span></td></tr>";
				$htmlPage .= "<tr><td align='center'><span class='phpmaker'>&nbsp;".FormatDateTime($x_insert_datetime,8) . "&nbsp;</span></td></tr>";
				$htmlPage .= "</table>";
				$htmlPage .= "</td>";
				}
			$htmlPage .= "<td align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
			if ($_SESSION[$whichSystem . "status_UserLevel"] > 1)
				{
				$htmlPage .= "<td align='right'>";
				}
			else
				{
				$htmlPage .= "<td align='right' colspan=2>";
				}
			$htmlPage .= changeYesNo("active",$x_active,$GLOBALS["enable"]["yes"],$GLOBALS["enable"]["no"]);
			$htmlPage .= "<td align='right'>";
			$htmlPage .= "<table border=0 cellspacing='0' cellpadding='0'><tr><td>";
			$htmlPage .= subMenu($modulSelect);
			$htmlPage .= "</td></tr></table></td></tr>";
			$htmlPage .= "</table></td></tr>"; 
			if (!empty($x_description) && viewModul($modulSelect,"noviewdescription")!=1)
				{
				if (!empty($x_bgcolor))
					{
					$bgcolor=$x_bgcolor;
					$htmlPage .= "<tr bgcolor='" . $bgcolor. "'>";
					}
				else
					{
					$htmlPage .= "<tr class='" . $bgcolor. "'>";
					}
				$htmlPage .= "<td colspan='8'>";
				$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr height='30' valign='top' align='left'>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(substr(@$x_description,0,200)) . "...</span></td>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "</tr></table></td>";
				$htmlPage .= "</tr>";
				}
			}
		else if (viewModulParam($modulSelect,'listType')=='full')
			{
			if (viewModulParam($modulSelect,"nameView") == 1 ||
				$_SESSION[$whichSystem . "status_UserLevel"] <> 1)
				{
				if (!empty($x_bgcolor))
					{
					$bgcolor=$x_bgcolor;
					$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='center'>";
					}
				else
					{
					$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='center'>";
					}
				$htmlPage .= "<td align='left'><table width=100% border=0 cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr align='center'>";
				$htmlPage .= "<td width='4'></td>";
				$htmlPage .= "<td align='left'>";
				$htmlPage .= "<span class='phpmaker'><b>" . $x_name . "&nbsp;</b></span>";
				$htmlPage .= "</td></tr></table></td>";
				$htmlPage .= "<td align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
				if ($_SESSION[$whichSystem . "status_UserLevel"] > 1)
					{
					$htmlPage .= "<td align='right'>";
					}
				else
					{
					$htmlPage .= "<td align='right' colspan=3>";
					}
				$htmlPage .= changeYesNo("active",$x_active,$GLOBALS["enable"]["yes"],$GLOBALS["enable"]["no"]);
				$htmlPage .= "<td align='right'>";
				$htmlPage .= "<table border=0 cellspacing='0' cellpadding='0'><tr><td>";
				$htmlPage .= subMenu($modulSelect);
				$htmlPage .= "</td></tr></table></td></tr>";
				$htmlPage .= "</table></td></tr>"; 
				}
			if (!empty($x_description) && viewModul($modulSelect,"noviewdescription")!=1)
				{
				if (!empty($x_bgcolor))
					{
					$bgcolor=$x_bgcolor;
					$htmlPage .= "<tr bgcolor='" . $bgcolor. "'>";
					}
				else
					{
					$htmlPage .= "<tr class='" . $bgcolor. "'>";
					}
				$htmlPage .= "<td colspan='8'>";
				$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr height='30' valign='top' align='left'>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(@$x_description) . "</span></td>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "</tr></table></td>";
				$htmlPage .= "</tr>";
				}
			}
		}
	}
$htmlPage .= "</form>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table>";
$htmlPage .= "</td>";
//$htmlPage .= advert("right",viewModul($modulSelect,"rightadvert"));
$htmlPage .= "</tr></table>";
$htmlPage .= navigation($modulSelect);
$htmlPage .= "</form>";
footer("");
db_free_result($rs);
?>