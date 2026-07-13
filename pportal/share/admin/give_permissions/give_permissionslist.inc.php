<?php
// Module properties
$noView = true;
$noCopy = true;
$whose_permissions = str_replace("_permissions","",$modulSelect);
$whichBack = "index.php?modulAction=list&modulSelect=".$whose_permissions."&cmd=reset";
$whose_id = str_replace("s_permissions","",$modulSelect)."_id";
$empty_table = "Nincsenek külön jogai a felhasználónak!";
changeYesNoReally($modulSelect);
if (isset($_GET["changeYesNo"])) $x_changeYesNo=$_GET["changeYesNo"];
else $x_changeYesNo="";
if (!empty($x_changeYesNo) && $x_changeYesNo != "active")
	{
	$w_actual_datetime = db_actual_datetime();
	$x_key_record = $_GET["key_record"];
	$selectPermissionSQL = "SELECT * FROM " . $modulSelect . " WHERE id=" . $x_key_record;
	$rs = db_query($selectPermissionSQL, $conn) or die(db_error());
	if (!($row = db_fetch_array($rs)))
		{
		jumpToPage($whichBack);
		}

	// get the field contents
	$p_permission_id = @$row["permission_id"]; 
	$p_allowview = convertIntToBoolean(@$row["allowview"]);
	$p_allowadd = convertIntToBoolean(@$row["allowadd"]);
	$p_allowedit = convertIntToBoolean(@$row["allowedit"]);
	$p_allowdelete = convertIntToBoolean(@$row["allowdelete"]);
	$p_allowadmin = convertIntToBoolean(@$row["allowadmin"]);
	$p_ewcursec = convertIntToBoolean(@$row["ewcursec"]);
	if (!isset($p_ewcursec) || empty($p_ewcursec)) $p_ewcursec = 0;
	if ($p_allowadd == 1) $p_ewcursec += 1;
	if ($p_allowdelete == 1) $p_ewcursec += 2;
	if ($p_allowedit == 1) $p_ewcursec += 4;
	if ($p_allowview == 1) $p_ewcursec += 8;
	if ($p_allowadmin == 1) $p_ewcursec += 16;
	$updatePermissionSQL = "UPDATE " . $GLOBALS["modulSelect"] . " SET ";
	$updatePermissionSQL .= "ewcursec = ".$p_ewcursec;			
	$updatePermissionSQL .= " WHERE id= '".$x_key_record."'";
	$updatePermissionSQLrs = db_query($updatePermissionSQL, $GLOBALS["conn"]) or die(db_error());
	}

shareFieldInit();
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);

// get the keys for master table
if (@$_GET["key_m"] <> "")
	{
	$key_m = $_GET["key_m"]; // load from query string
	$_SESSION[$whichSystem.$modulSelect . "_masterkey"] = $key_m; // save master key to session

	//reset start record counter (new master key)
	$startRec = 1;
	$_SESSION[$whichSystem.$modulSelect . "_REC"] = $startRec;
	}
else
	{
	$key_m = @$_SESSION[$whichSystem.$modulSelect . "_masterkey"]; // restore master key from session
	}
if ($key_m <> "")
	{
	$masterDetailWhere = $whose_id ." = " . $key_m  . "";
	}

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

/*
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
*/
// field "name"
$x_permission_id = @$_GET["x_permission_id"];
$z_permission_id= @$_GET["z_permission_id"];
$z_permission_id = (get_magic_quotes_gpc()) ? stripslashes($z_permission_id) : $z_permission_id;
$arrfieldopr = explode(",", $z_permission_id);
if ($x_permission_id <> "" && count($arrfieldopr) >= 3)
	{
	$x_permission_id = (!get_magic_quotes_gpc()) ? addslashes($x_permission_id) : $x_permission_id;
	$advancedSearch = $advancedSearch . "`permission_id` " . $arrfieldopr[0] . " " . $arrfieldopr[1] . $x_permission_id . $arrfieldopr[2] . " AND ";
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
$defaultOrder = "";
$defaultOrderType = "";

// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = $modulSelect.".permission_id=permissions.id ";
	}
else
	{
	$defaultFilter = $modulSelect .".active=1 AND ".$modulSelect.".permission_id=permissions.id ";
	}
$x_whose_id = @$_POST["x_".$whose_id];
checkOrder();
// build SQL
$strSQL = "SELECT ".$modulSelect.".*,permissions.name FROM " . $modulSelect . ",permissions ";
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
$htmlPage .= "<form method='post' name='listform'>";
if ($key_m <> "")
	{
	$strmassql = "SELECT * FROM ".$whose_permissions." WHERE ";	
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
		if ($whose_permissions == "groups")
			{
			$x_name = @$row["name"];
			}
		else
			{
			$x_name = @$row["shortname"];
			}
		$x_description = @$row["description"];
		$x_active = @$row["active"];
		$x_lang_id = @$row["lang_id"];
		$x_insert_user_id = @$row["insert_user_id"];
		$x_insert_datetime = @$row["insert_datetime"];
		$x_modify_user_id = @$row["modify_user_id"];
		$x_modify_datetime = @$row["modify_datetime"];
		$htmlPage .= "<tr align='center' class='color1'><td>";
		$htmlPage .= "<table width='100%' border=0 cellspacing='0' cellpadding='0'>";
		$htmlPage .= "<tr height='25' class='maindatabox'>";
		$htmlPage .= "<td align='left'><span class='phpmaker'>&nbsp;<b>" . $x_name . "</b>&nbsp;</span></td>";
		$htmlPage .= "<td align='right'><span class='phpmaker'><i>" . FormatDateTime($x_insert_datetime,8) . "</i>&nbsp;</span></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table></td>";
		$htmlPage .= "</tr>";  
		if (!empty($x_description))
			{
			$htmlPage .= "<tr bgcolor='#CCCCCC'><td colspan='8'>";
			$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
			$htmlPage .= "<tr height='30' valign='top' align='left'>";
			$htmlPage .= "<td width='10'></td>";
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
$htmlPage .= "<td width='300' align='left'>";
$htmlPage .= orderChange($modulSelect,"nameOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td width='40'><img src='".$imageButton.viewModulParam($modulSelect,"viewButton")."' border='0' title='".viewModulParam($modulSelect,"viewTitle")."'></td>";
$htmlPage .= "<td width='40'><img src='".$imageButton.viewModulParam($modulSelect,"addButton")."' border='0' title='".viewModulParam($modulSelect,"addTitle")."'></td>";
$htmlPage .= "<td width='40'><img src='".$imageButton.viewModulParam($modulSelect,"editButton")."' border='0' title='".viewModulParam($modulSelect,"editTitle")."'></td>";
$htmlPage .= "<td width='40'><img src='".$imageButton.viewModulParam($modulSelect,"deleteButton")."' border='0' title='".viewModulParam($modulSelect,"deleteTitle")."'></td>";
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$htmlPage .= "<td width='40'><img src='".$imageButton.viewModulParam($modulSelect,"activeButton")."' border='0' title='".viewModulParam($modulSelect,"activeTitle")."'></td>";
	}
$htmlPage .= "<td width='60'></td>";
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

// move to the first record
db_data_seek($rs, $recCount);
$recActual = 0;
while (($row = db_fetch_array($rs)) && ($recCount < $stopRec)) 
	{
	$recCount++;	
	if ($recCount >= $startRec)
		{
		$recActual++;	
		$bgcolor = "color4"; // row color
		if (($recCount % 2) <> 0)
			{ // display alternate color for rows
			$bgcolor = "color5";
			}

		// load key for record
		$key = @$row["id"];
		$x_whose_id = @$row[$whose_id];
		$x_permission_id = @$row["permission_id"];
		$x_allowview = @$row["allowview"];
		$x_allowadd = @$row["allowadd"];
		$x_allowedit = @$row["allowedit"];
		$x_allowdelete = @$row["allowdelete"];
		shareFromTable();
		if (!empty($x_bgcolor))
			{
			$bgcolor=$x_bgcolor;
			$htmlPage .= "<tr height='25' bgcolor='" . $bgcolor. "'>";
			}
		else
			{
			$htmlPage .= "<tr height='25' class='" . $bgcolor. "'>";
			}
		if (!is_null($x_permission_id)) 
			{
			$sqlwrk = "SELECT * FROM permissions ";
			$sqlwrk_where = "";
			$sqlwrk_where .= "id = " . $x_permission_id;
			if ($sqlwrk_where <> "" ) 
				{
				$sqlwrk .= " WHERE " . $sqlwrk_where;
				}
			$rswrk = db_query($sqlwrk, $conn);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$x_permission_id = $rowwrk["name"];
				}
			db_free_result($rswrk);
			}
		$htmlPage .= "<td align='left'><span class='phpmaker'>&nbsp;" . $x_permission_id . "</span></td>";
		$htmlPage .= changeYesNo("allowview",$x_allowview,$enable["yes"],$enable["no"]);
		$htmlPage .= changeYesNo("allowadd",$x_allowadd,$enable["yes"],$enable["no"]);
		$htmlPage .= changeYesNo("allowedit",$x_allowedit,$enable["yes"],$enable["no"]);
		$htmlPage .= changeYesNo("allowdelete",$x_allowdelete,$enable["yes"],$enable["no"]);
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		$htmlPage .= "<td align='right'><table cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td>";
		$htmlPage .= "</tr>";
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