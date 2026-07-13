<?php 
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();
$nocopy = true;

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

// field "shortname"
$x_shortname = @$_GET["x_shortname"];
$z_shortname = @$_GET["z_shortname"];
$z_shortname = (get_magic_quotes_gpc()) ? stripslashes($z_shortname) : $z_shortname;
$arrfieldopr = explode(",", $z_shortname);
if ($x_shortname <> "" && count($arrfieldopr) >= 3)
	{
	$x_shortname = (!get_magic_quotes_gpc()) ? addslashes($x_shortname) : $x_shortname;
	$advancedSearch = $advancedSearch . "`shortname` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_shortname . $arrfieldopr[2] . " AND ";
	}

// field "password"
$x_password = @$_GET["x_password"];
$z_password = @$_GET["z_password"];
$z_password = (get_magic_quotes_gpc()) ? stripslashes($z_password) : $z_password;
$arrfieldopr = explode(",", $z_password);
if ($x_password <> "" && count($arrfieldopr) >= 3)
	{
	$x_password = (!get_magic_quotes_gpc()) ? addslashes($x_password) : $x_password;
	$advancedSearch = $advancedSearch . "`password` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_password . $arrfieldopr[2] . " AND ";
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

// field "group_id"
$x_group_id = @$_GET["x_group_id"];
$z_group_id = @$_GET["z_group_id"];
$z_group_id = (get_magic_quotes_gpc()) ? stripslashes($z_group_id) : $z_group_id;
$arrfieldopr = explode(",", $z_group_id);
if ($x_group_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_group_id = (!get_magic_quotes_gpc()) ? addslashes($x_group_id) : $x_group_id;
	$advancedSearch = $advancedSearch . "`group_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_group_id . $arrfieldopr[2] . " AND ";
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
			$basicSearch .= "`shortname` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`password` LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= "`email` LIKE '%" . trim($kw) . "%' OR ";
			if (substr($basicSearch, -4) == " OR ")
				{
				$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
				}
			$basicSearch .= ") " . $pSearchType . " ";
			}
		}
	else
		{
		$basicSearch .= "`shortname` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`password` LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= "`email` LIKE '%" . $pSearch . "%' OR ";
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
		}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect . "_REC"] = $startRec;
	}

buildWhere();
// default order
$defaultOrder = "";
$defaultOrderType = "";

// default filter
//$defaultFilter = "(id = " . @$_SESSION[$whichSystem . "status_UserID"] . " OR group_id > " . @$_SESSION[$whichSystem . "status_UserLevel"] . ")";
$defaultFilter = "";
// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2)
	{
	$defaultFilter = "";
	}
else if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = "group_id=1 OR group_id > 2";
	}
else
	{
	$defaultFilter = "active=1 AND (group_id=1 OR group_id > 2)";
	}
checkOrder();

// build SQL
$strSQL = "SELECT * FROM " . $modulSelect;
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
$htmlPage .= "</td>";
$htmlPage .= "<td align='center'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form method='post' name='listform'>";
$htmlPage .= "<tr align='center' height='15'><td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr align='center' class='color6'>";
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"shortnameOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"emailOrderHead");
$htmlPage .= "</td>";
if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
	@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3)
	{
	$htmlPage .= "<td align='left'>";
	$htmlPage .= orderChange($modulSelect,"group_idOrderHead");
	$htmlPage .= "</td>";
	}
$htmlPage .= "<td align='left'>";
$htmlPage .= orderChange($modulSelect,"lang_idOrderHead");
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
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 1 OR
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] > 3)
	{
	$noadd = true;
	$nodelete = true;
	$noedit = true;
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
		$x_id = @$row["id"];
		$x_shortname = @$row["shortname"];
		$x_password = @$row["password"];
		$x_email = @$row["email"];
		$x_group_id = @$row["group_id"];
		$x_lang_id = @$row["lang_id"];
		$x_visitcounter = @$row["visitcounter"];
		$x_lastvisit = @$row["lastvisit"];
		$x_active = @$row["active"];
		$x_insert_user_id = @$row["insert_user_id"];
		$x_insert_datetime = @$row["insert_datetime"];
		$x_modify_user_id = @$row["modify_user_id"];
		$x_modify_datetime = @$row["modify_datetime"];
		$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
		if (isset($is_newitemcount) &&
			(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
			@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3))
			{
			$GLOBALS["x_is_read"] = @$GLOBALS["row"]["is_read"]; 
			}
		if (!empty($x_bgcolor))
			{
			$bgcolor=$x_bgcolor;
			$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "' align='center'>";
			}
		else
			{
			$htmlPage .= "<tr height='25' class='" . $bgcolor. "' align='center'>";
			}
		$htmlPage .= "<td><span class='phpmaker'>&nbsp;" . $x_shortname . "</span></td>";
		$htmlPage .= "<td><span class='phpmaker'>&nbsp;" . $x_email . "</span></td>";
		if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
			@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3)
			{
			$htmlPage .= "<td><span class='phpmaker'>&nbsp;";
			if ($x_group_id != NULL)
				{
				$sqlwrk = "SELECT id, name FROM groups";
				$sqlwrk_where = "";
				$sqlwrk_where .= "id = " . $x_group_id;
				if ($sqlwrk_where <> "" )
					{
					$sqlwrk .= " WHERE " . $sqlwrk_where;
					}
				$rswrk = db_query($sqlwrk, $conn);
				if ($rswrk && $rowwrk = db_fetch_array($rswrk))
					{
					$x_group_id = $rowwrk["name"];
					}
				db_free_result($rswrk);
				}
			$htmlPage .= $x_group_id;
			$htmlPage .= "</span></td>";
			}
		$htmlPage .= "<td><span class='phpmaker'>&nbsp;";
		if (!is_null($x_lang_id)) 
			{
			$sqlwrk = "SELECT `id`, `name`, `pictURL`  FROM `language`";
			$sqlwrk_where = "";
			$sqlwrk_where .= "`id` = " . $x_lang_id;
			if ($sqlwrk_where <> "" ) 
				{
				$sqlwrk .= " WHERE " . $sqlwrk_where;
				}
			$rswrk = db_query($sqlwrk, $conn);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_lang_id = $rowwrk["name"];
				}
//			db_free_result($rswrk);
			}
		if (!is_null($rowwrk["pictURL"])) 
			{ 
			$htmlPage .= "<img src='" . $GLOBALS["imageButton"] . $rowwrk["pictURL"] . "' border='0'>";
			} 
		else 
			{
			$htmlPage .= $rowwrk["name"];
			}
		$htmlPage .= "</span></td>";
		$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
			$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
			{
			if ((modulPermission("users_permissions") & ewAllowview) == ewAllowview)
				{ 
				$htmlPage .= "<td valign='center' align='right' ><table  border='0' cellspacing='1' cellpadding='2'><tr valign='center'>";
				$subbuttonsize = getimagesize(urldecode($imageButton . 'dictionary.gif'));
				$subwidthsize = $subbuttonsize[0]+2;
				$htmlPage .= "<td width=" . $subwidthsize . ">";
				if ((@$row["id"] != NULL))
					{
					$htmlPage .= "<a href='index.php?modulSelect=".$modulSelect."_permissions&modulAction=list&key_m=" . urlencode($x_id) . "&cmd=reset'>";
					}
				else
					{
					$htmlPage .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
					}
				$htmlPage .= "<img src='" . $imageButton . "dictionary.gif' border='0' name='view' title='".viewModulParam($modulSelect,"permissionsTitle")."'></a></td>";
				$htmlPage .= "</tr></table></td>";
				}
			}
		$htmlPage .= "<td width='5'>&nbsp;</td>";
//		$htmlPage .= "</td><td><table>";
		$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td></tr>"; 
		$htmlPage .= "</table></td></tr>";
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