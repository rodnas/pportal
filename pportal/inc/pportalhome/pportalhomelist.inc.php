<?php
// Module properties
changeYesNoReally($modulSelect);
shareFieldInit();
$noCopy = false;
$noAdd = true;
$noView = true;
// get the keys for master table

// get search criteria for advanced search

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
		$basicSearch .= "`description` LIKE '%" . $pSearch . "%' OR ";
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
	$defaultFilter = viewModulParam($modulSelect,"mainTable").".active=1 AND ";
	$defaultFilter .= "(".$modulSelect.".active IS NULL OR ". $modulSelect.".active=1)";
	}

checkOrder();
// build SQL
$strSQL = "SELECT ".viewModulParam($modulSelect,"mainTable").".*, ";
$strSQL .= $modulSelect.".id AS pportal_home_id,". $modulSelect.".name AS partnerName,".$modulSelect.".description AS partnerDescription,";
$strSQL .= $modulSelect.".active AS partnerActive";
$strSQL .= " FROM ".viewModulParam($modulSelect,"mainTable");
$strSQL .= " LEFT JOIN ".$modulSelect. " ON " . $modulSelect.".bportal_id=".viewModulParam($modulSelect,"mainTable").".id";
$strSQL .= " AND (".$modulSelect.".partner_id IS NULL OR ".$modulSelect.".partner_id=".$_SESSION[$GLOBALS["whichSystem"] . "partner_id"].")";
buildSQL();
$rs = db_query($strSQL, $conn);
$totalRecs = intval(db_num_rows($rs));

checkStart();

$htmlPage .= "<tr valign=top><td><table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form method='post' name='homelistform'>";
notLoggedTextView();
$htmlPage .= "<tr valign='top'><td>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr class='color6'>";
/*
if (viewModulParam($modulSelect,'listType')=='browse')
	{
	$htmlPage .= "<td align='left'>";
	$htmlPage .= orderChange($GLOBALS["modulSelect"],"nameOrderHead");
	$htmlPage .= "</td>";
	$time_sort = viewModul($GLOBALS["modulSelect"],"insert_datetimeOrderHead");
	if (!empty($time_sort))
		{
		$htmlPage .= "<td align='center'>";
		$htmlPage .= orderChange($GLOBALS["modulSelect"],"insert_datetimeOrderHead");
		$htmlPage .= "</td>";
		}
	$htmlPage .= "<td>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
*/
// avoid starting record > total records
if ($GLOBALS["startRec"] > $GLOBALS["totalRecs"])
	{
	$GLOBALS["startRec"] = $GLOBALS["totalRecs"];
	}

// set the last record to display
$GLOBALS["stopRec"] = $GLOBALS["startRec"] + $GLOBALS["displayRecs"] - 1;
$GLOBALS["recCount"] = $GLOBALS["startRec"] - 1;

// move to the first record
db_data_seek($GLOBALS["rs"], $GLOBALS["recCount"]);
$recActual = 0;
while (($row = db_fetch_array($GLOBALS["rs"])) && ($GLOBALS["recCount"] < $GLOBALS["stopRec"]))
	{
	$GLOBALS["recCount"]++;	
	if ($GLOBALS["recCount"] >= $GLOBALS["startRec"])
		{
		$recActual++;	
		$bgcolor = "color4"; // row color
		if (($GLOBALS["recCount"] % 2) <> 0)
			{ // display alternate color for rows
			$bgcolor = "color5";
			}

		// load key for record
		$key = @$row["id"];
		$x_pportal_home_id = @$row["pportal_home_id"];
		$x_name = @$row["name"];
		$x_topic_id = @$row["topic_id"];
		$x_partnerDescription = @$row["partnerDescription"];
		$x_partnerName = @$row["partnerName"];
		$x_partnerActive = @$row["partnerActive"];
		shareFromTable();
		if (!empty($x_pportal_home_id)) $key = $x_pportal_home_id;
		if (!empty($x_pportal_home_id)) $x_id = $x_pportal_home_id;
		if (!empty($x_partnerDescription)) $x_description = $x_partnerDescription;
		if (!is_null($x_partnerActive)) $x_active = $x_partnerActive;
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
			$htmlPage .= "<td align='left'><table>";
			$htmlPage .= "<tr align='center'>";
			$htmlPage .= "<td align='left'>";
			$htmlPage .= "<span class='phpmaker'>" . $x_partnerName . "&nbsp;</span>";
			$htmlPage .= "</td></tr></table></td>";
			if (!empty($time_sort))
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
			if (!empty($x_partnerDescription))
				{
				$noEdit = false;
				$noDelete = false;
				$noCopy = true;
				}
			else
				{
				$noEdit = true;
				$noDelete = true;
				$noCopy = false;
				}
			if ($x_active!=1) $noCopy=true;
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
				$htmlPage .= "<table border=0 width='98%' cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr height='30' valign='top' align='left'>";
				$htmlPage .= "<td width='5'></td>";
				$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(substr(@$x_description,0,200)) . "...</span></td>";
				$htmlPage .= "<td width='5'></td>";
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
				$htmlPage .= "<td align='left'><table>";
				$htmlPage .= "<tr align='center'>";
				$htmlPage .= "<td align='left'>";
				$htmlPage .= "<span class='phpmaker'>" . $x_partnerName . "&nbsp;</span>";
				$htmlPage .= "</td></tr></table></td>";
				$htmlPage .= "<td align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
				if ($_SESSION[$whichSystem . "status_UserLevel"] > 1)
					{
					$htmlPage .= "<td align='right'>";
					}
				else
					{
					$htmlPage .= "<td align='right' colspan=2>";
					}
				if (!empty($x_partnerDescription))
					{
					$noEdit = false;
					$noDelete = false;
					$noCopy = true;
//					$noAdd = true;
					$htmlPage .= changeYesNo("active",$x_active,$GLOBALS["enable"]["yes"],$GLOBALS["enable"]["no"]);
					}
				else
					{
					$noEdit = true;
					$noDelete = true;
					$noCopy = false;
//					$noAdd = false;
					}
				if ($x_active!=1)
					{
					$noCopy = true;
					}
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
				$htmlPage .= "<table border=0 width='99%' cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr height='30' valign='top' align='left'>";
				$htmlPage .= "<td width='5'></td>";
				$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(@$x_description) . "</span></td>";
				$htmlPage .= "<td width='5'></td>";
				$htmlPage .= "</tr></table></td>";
				$htmlPage .= "</tr>";
				}
			}
		}
	}
if ($recCount <= 0) $htmlPage .= "<tr class='color1'><td>&nbsp;</td></tr>";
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
