<?php
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();
$noView = true;
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);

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
if (@$_GET["cmd"] <> "")
	{
	$cmd = $_GET["cmd"];
	if (strtoupper($cmd) == "RESET")
		{
		$searchWhere = ""; //reset search criteria
		$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = $searchWhere;
		}
	elseif (strtoupper($cmd) == "RESETALL")
		{		
		$searchWhere = ""; //reset search criteria
		$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = $searchWhere;
		}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect."_REC"] = $startRec;
	}

buildWhere();

// default order
$defaultOrder = "modify_datetime";
$defaultOrderType = "DESC";

// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2)
	{
	$defaultFilter = "";
	}
else if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = "id=1 OR id > 2";
	}
else
	{
	$defaultFilter = "active=1 AND (id=1 OR id > 2)";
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
$htmlPage .= "<form  action='index.php?modulAction=".$modulAction."' method='post' name='listform'>";
$htmlPage .= "<tr align='center' height='15'><td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr class='color6' align='center'>";
$htmlPage .= "<td width=100% align='center'>";
$htmlPage .= orderChange($modulSelect,"nameOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='center' width='130'>";
$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td align='center' width='130'>";
$htmlPage .= orderChange($modulSelect,"modify_datetimeOrderHead");
$htmlPage .= "</td>";
$htmlPage .= "<td></td>";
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
		$bgcolor = "color4"; // row color
		if (($recCount % 2) <> 0)
			{ // display alternate color for rows
			$bgcolor = "color5";
			}

		// load key for record
		$key = @$row["id"];
		$x_id = @$row["id"];
		$x_name = @$row["name"];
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
		$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;" . $x_name . "&nbsp;</span></td>";
		$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;&nbsp;" . FormatDateTime($x_insert_datetime,9) . "&nbsp;&nbsp;</span></td>";
		$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;&nbsp;" . FormatDateTime($x_modify_datetime,9) . "&nbsp;&nbsp;</span></td>";
		$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
		$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
		if ((modulPermission("groups_permissions") & ewAllowview) == ewAllowview)
			{ 
			$htmlPage .= "<td valign='center' align='right' ><table  border='0' cellspacing='0' cellpadding='0'><tr valign='center'>";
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
		$htmlPage .= "<td width='5'>&nbsp;</td>";
		$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr><td>";
		$htmlPage .= subMenu($modulSelect);
		$htmlPage .= "</td></tr></table></td>";
		$htmlPage .= "</table></td></tr>";
		if (!empty($x_description))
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