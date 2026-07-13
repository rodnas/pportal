<?php

// Modul properties
changeYesNoReally($modulSelect);
$w_prevmodul = viewModulParam($modulSelect,"prevmodul");
if (isset($w_prevmodul) && !empty($w_prewmodul))
	{
	$whichBack = "list&modulSelect=".$w_prevmodul;
	}
if (viewModul($modulSelect,"back")!="")
	{
	$whichBack = "list&modulSelect=".viewModulParam($modulSelect,"back");
	}
shareFieldInit();
if (viewModul($modulSelect,"noView")==1)
	{
	$noView = true;
	}
//$noCopy = true;
if (viewModul($modulSelect,"notreeview")!=1)
	{
	$noAdd = true;
	}

// get search criteria for advanced search

// get search criteria for basic search
$pSearch = @$_POST["psearch"];
$pSearchOriginal = $pSearch;
$pSearchType = @$_POST["psearchtype"];
if ($pSearch <> "")
	{
	$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = "";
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
			$basicSearch .= $modulSelect.".name LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= $modulSelect.".description LIKE '%" . trim($kw) . "%' OR ";
			if (substr($basicSearch, -4) == " OR ")
				{
				$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
				}
			$basicSearch .= ") " . $pSearchType . " ";
			}
		}
	else
		{
		$basicSearch .= $modulSelect.".name LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= $modulSelect.".description LIKE '%" . $pSearch . "%' OR ";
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
		$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
		$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
		$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = 0;
		}
	elseif (strtoupper($cmd) == "RESETALL")
		{		
		$searchWhere = ""; //reset search criteria
		$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = $searchWhere;
		$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
		$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
		$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = 0;
		}	
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect."_REC"] = $startRec;
	}

$x_category = @$_GET["x_category"];
if (!empty($x_category))
	{
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = 0;
	$_SESSION[$whichSystem.$modulSelect . "x_category"] = $x_category;
	}

$x_Page = @$_GET["Page"];
if (!isset($x_Page))
	{
	$x_Page = $_SESSION[$whichSystem.$modulSelect . "x_tree_page"];
	}
else
	{
	if ($x_Page <> 0)
		{
		$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = $x_Page;
		}
	else
		{
		$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = 0;
		}
	$searchWhere = ""; //reset search criteria
	$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = "";
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
	}
if (isset($x_Page) && !empty($x_Page))
	{
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
	$x_description = "";
	$treeSQL = "SELECT * FROM ".$modulSelect." WHERE id=".$x_Page;
	$treers = db_query($treeSQL, $conn);
	if ($treers && $treerow = db_fetch_array($treers))
		{
		$x_tree_id = $treerow["tree_id"];
		$x_description = $treerow["description"];
		}
	else
		{
		$x_tree_id = "";
		}
	db_free_result($treers);
	$searchWhere = ""; //reset search criteria
	$_SESSION[$whichSystem.$modulSelect . "_searchWhere"] = $searchWhere;
	$startRec = 1; //reset start record counter (reset command)
	$_SESSION[$whichSystem.$modulSelect . "_REC"] = $startRec;
	if (!empty($x_tree_id))
		{
		$searchWhere .= $modulSelect . ".tree_id LIKE '".$x_tree_id."%'";
		}
	$_SESSION[$whichSystem.$modulSelect . "_searchWhere"] = $searchWhere;
	}

$pSearchOriginal = $_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"];
$x_category = @$_SESSION[$whichSystem.$modulSelect . "x_category"];
$x_tree_page = @$_SESSION[$whichSystem.$modulSelect . "x_tree_page"];

buildWhere();
// default order
$defaultOrder = "";
$defaultOrderType = "";
// default filter
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = "";
	}
else
	{
	$defaultFilter = $modulSelect.".active=1";
	}

checkOrder();
// build SQL
$strSQL = "SELECT id, name, description, insert_datetime, insert_user_id, active, is_read, '".$modulSelect."' AS modulname FROM ".$modulSelect;
if ($pSearchOriginal <> "")
	{
	buildSQLUnion();
	if (viewModul($modulSelect,"noHome")!=1)
		{
		$homeSQL=str_replace("_topic","_home",$strSQL);
		$strSQL .= " UNION ".$homeSQL;
		}
	if (viewModul($modulSelect,"nextmodul")!="")
		{
		$itemSQL=str_replace("_topic","_item",$strSQL);
		$strSQL .= " UNION ".$itemSQL;
		}
	if ($GLOBALS["GroupBy"] <> "")
		{
		$GLOBALS["strSQL"] .= " GROUP BY " . $GLOBALS["GroupBy"] . " ";
		}
	if ($GLOBALS["OrderBy"] <> "")
		{
		$GLOBALS["strSQL"] .= " ORDER BY " . $GLOBALS["OrderBy"] . " " . @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"];
		}
	}
else
	{
	buildSQL();
	}
$rs = db_query($strSQL, $conn);
$totalRecs = intval(db_num_rows($rs));

checkStart();
include ($sharePath . "header1.php");
$htmlPage = statusHeader($modulSelect,$modulAction);
//$htmlPage .= "<div id='contentBox'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= searchTop();
$htmlPage .= "<input type='hidden' name='a' value=''>";
$htmlPage .= "<table border=0 width='100%' class='color1' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='left'><td>";
$treecountSQL = "SELECT COUNT(*) AS treecounter";
$treeItemTable = viewModulParam($modulSelect,"itemtable");
if (!empty($treeItemTable))
	{
	$treecountSQL .= " FROM ".$modul[$modulSelect]["itemtable"];
	$treecountSQL .= " LEFT JOIN ".$modulSelect . " ON " . $modul[$modulSelect]["itemtable"].".".$modul[$modulSelect]["codefield"]."=".$modulSelect.".id";
	}
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$treecountSQL .= " WHERE ".$modulSelect.".tree_id LIKE " ;
	}
else
	{
	$treecountSQL .= " WHERE " . $modulSelect . ".active=1 AND ".$modulSelect.".tree_id LIKE ";
	}
$Page = $x_tree_page;
$treeAdmin = true;
$treeTable = $modulSelect;
if (viewModul($modulSelect,"notreeview")!=1 && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 1)
	{
	$is_treeItemSubmenu = $modul[$modulSelect]["treeItemSubmenu"];
	$modul[$modulSelect]["treeItemSubmenu"]=0;
	$htmlPage .= makeTreeService($Page,$name,$treeTable,$treecountSQL,$treeAdmin);
	$modul[$modulSelect]["treeItemSubmenu"]=$is_treeItemSubmenu;
	}
else
	{
	$htmlPage .= makeTreeService($Page,$name,$treeTable,$treecountSQL,$treeAdmin);
	}
$htmlPage .= searchBottom();
$htmlPage .= "</td>";
$htmlPage .= "<td align='center' class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form method='post' name='listform'>";
notLoggedTextView();
$htmlPage .= "<tr align='center'><td>";
$htmlPage .= "<table border='0' width='100%' height='100%' cellspacing='0' cellpadding='0'>";
$x_listType =  viewModulParam($modulSelect,"listType");
//if ($pSearchOriginal != "" || $x_listType=="normal" || $_SESSION[$whichSystem.$modulSelect . "x_tree_page"]==0)
if ($pSearchOriginal != "" || $x_listType=="normal")
	{
	$htmlPage .= "<tr class='color6' align='center'>";
	$htmlPage .= "<td width=100% align='center'>";
	$htmlPage .= orderChange($modulSelect,"nameOrderHead");
	$htmlPage .= "</td>";
	$insertTimeSort = viewModul($modulSelect,"insert_datetimeOrderHead");
	if (!empty($insertTimeSort))
		{
		$htmlPage .= "<td align='center'>";
		$htmlPage .= orderChange($modulSelect,"insert_datetimeOrderHead");
		$htmlPage .= "</td>";
		}
	$modifyTimeSort = viewModul($modulSelect,"modify_datetimeOrderHead");
	if (!empty($modifyTimeSort))
		{
		$htmlPage .= "<td align='center'>";
		$htmlPage .= orderChange($modulSelect,"modify_datetimeOrderHead");
		$htmlPage .= "</td>";
		}
	$htmlPage .= "<td>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
//$htmlPage .= "<tr height=2><td></td></tr>";

// avoid starting record > total records
if ($startRec > $totalRecs)
	{
	$startRec = $totalRecs;
	}

// set the last record to display
$stopRec = $startRec + $displayRecs - 1;
$modulVariables[$modulSelect]["stopRec"]=$startRec + $displayRecs - 1;
$recCount = $startRec - 1;

// move to the first record
db_data_seek($rs, $recCount);
$recActual = 0;

if (($pSearchOriginal == ""  && $x_listType<>"normal"))
	{
	if (!empty($x_description) && viewModul($modulSelect,"noviewdescription")!=1)
		{
		$htmlPage .= "<tr valign='top'><td>";
		$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
		$htmlPage .= "<tr height='30' valign='top' align='left'>";
		$htmlPage .= "<td width='10'></td>";
		$htmlPage .= "<td><span class='phpmaker'>" . @$x_description . "</span></td>";
		$htmlPage .= "<td width='10'></td>";
		$htmlPage .= "</tr></table>";
		$htmlPage .= "</td></tr>";
		}
	$htmlPage .= "</form>";
	if ($_SESSION[$whichSystem.$modulSelect . "x_tree_page"]<>0)
		{
		if (viewModul($modulSelect,"nextmodul")!="")
			{
			$old_modulSelect=$modulSelect;
			$modulSelect=viewModulParam($modulSelect,"itemtable");
			$treeAdmin=false;
			$displayRecs = viewModulParam($modulSelect,"displayRecs");
			$recRange = viewModulParam($modulSelect,"recRange");
			$dbwhere = "";
			$masterDetailWhere = "";
			$searchWhere = "";
			$advancedSearch = "";
			$basicSearch = "";
			$whereClause = "";
			$pSearchOriginal = "";
			$noView = viewModulParam($modulSelect,"noView");
			$noCopy = viewModulParam($modulSelect,"noCopy");
			$noEdit = viewModulParam($modulSelect,"noEdit");
			$noAdd = viewModulParam($modulSelect,"noAdd");
			$noDelete = viewModulParam($modulSelect,"noDelete");
			$_SESSION[$whichSystem.$modulSelect . "_masterkey"] = $_SESSION[$whichSystem.$old_modulSelect . "x_tree_page"];
			include (viewModulParam($modulSelect,"modul")."list.inc.php");
//			$_SESSION[$whichSystem.$modulSelect . "_masterkey"] = "";
			$modulSelect=$old_modulSelect;
			}
		else
			{
			if (empty($x_description))
				{
				$htmlPage.= "<tr><td>&nbsp;</td></tr>";
				}
			}
		}
	else
		{
		if (viewModul($modulSelect,"noHome")!=1)
			{
			$old_modulSelect=$modulSelect;
			$modulSelect=viewModulParam($modulSelect,"hometable");
			$treeAdmin=false;
			$displayRecs = viewModulParam($modulSelect,"displayRecs");
			$recRange = viewModulParam($modulSelect,"recRange");
			$dbwhere = "";
			$masterDetailWhere = "";
			$searchWhere = "";
			$advancedSearch = "";
			$basicSearch = "";
			$whereClause = "";
			$pSearchOriginal = "";
			$noView = viewModulParam($modulSelect,"noView");
			$noCopy = viewModulParam($modulSelect,"noCopy");
			$noEdit = viewModulParam($modulSelect,"noEdit");
			$noAdd = viewModulParam($modulSelect,"noAdd");
			$noDelete = viewModulParam($modulSelect,"noDelete");
			include (viewModulParam($modulSelect,"modul")."list.inc.php");
			$modulSelect=$old_modulSelect;
			}
		else
			{
			$htmlPage.= "<tr><td>&nbsp;</td></tr>";
			}
		}

	$htmlPage .= "</table></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table>";
	$htmlPage .= "</td>";
	$htmlPage .= advert("right",viewModul($modulSelect,"rightadvert"));
	$htmlPage .= "</tr></table>";
	$htmlPage .= "<center>";
	}
else
	{
	$noView = false;
	$treeAdmin = true;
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
			$x_tree_id = @$row["tree_id"];
			$x_name = @$row["name"];
			$x_modulname = @$row["modulname"];
			if (!empty($row["description"]) && $_SESSION[$whichSystem."status_UserLevel"] != 1)
				{
				$x_name.=$descriptionSign;
				}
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
			if (viewModulParam($modulSelect,"topic_countTitle")!="")
				{
				$x_topic_count = 0;
				$sqlwrk = "SELECT COUNT(*) AS topic_count FROM ".viewModul($modulSelect,"itemtable");
				if (@$_SESSION[$whichSystem . "status_UserLevel"] < 3)
					{
					$sqlwrk_where = "";
					}
				else
					{
					$sqlwrk_where = " active=1 AND ";
					}
				$sqlwrk_where .= $modul[$modulSelect]["codefield"]." = " . $x_id;
				if ($sqlwrk_where <> "" )
					{
					$sqlwrk .= " WHERE " . $sqlwrk_where;
					}
				$x_topic_count = $rowwrk["topic_count"];
				$rswrk = db_query($sqlwrk, $conn);
				if ($rswrk && $rowwrk = db_fetch_array($rswrk))
					{
					$x_topic_count = $rowwrk["topic_count"];
					}
				db_free_result($rswrk);
				if ($x_topic_count == 0) $x_topic_count = "";
				$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".$x_name;
				if (!empty($x_topic_count)) $htmlPage .= "<br>&nbsp;(" . $x_topic_count . ")";
				$htmlPage .= "&nbsp;</span></td>";
				}
			else
				{
				$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".$x_name . "&nbsp;</span></td>";
				}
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
					$rswrk = db_query($sqlwrk, $conn);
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
			if (!empty($modifyTimeSort))
				{
				if (!is_null($x_modify_user_id)) 
					{
					$sqlwrk = "SELECT * FROM users";
					$sqlwrk_where = "";
					$sqlwrk_where .= "id = " . $x_modify_user_id;
					if ($sqlwrk_where <> "" ) 
						{
						$sqlwrk .= " WHERE " . $sqlwrk_where;
						}
					$rswrk = db_query($sqlwrk, $conn);
					if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
						{
						$x_modify_user_id = $rowwrk["shortname"];
						}
					db_free_result($rswrk);
					}
				if ($x_modify_user_id == "0") $x_modify_user_id = "";
				$htmlPage .= "<td align='center'>";
				$htmlPage .= "<table>";
				$htmlPage .= "<tr><td align='center'><span class='phpmaker'>&nbsp;<b>".htmlspecialchars($x_modify_user_id)."</b>&nbsp;</span></td></tr>";
				$htmlPage .= "<tr><td align='center'><span class='phpmaker'>&nbsp;".FormatDateTime($x_modify_datetime,8) . "&nbsp;</span></td></tr>";
				$htmlPage .= "</table>";
				$htmlPage .= "</td>";
				}
			$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
			$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
/*
			if (viewModul($modulSelect,"nextmodul")!="")
				{
				if (($ewCurSec & ewAllowView) == ewAllowView) 
					{ 
					$htmlPage .= "<td valign='center' align='right' ><table  border='0' cellspacing='0' cellpadding='0'><tr valign='center'>";
					$subbuttonsize = getimagesize(urldecode($imageButton . 'dictionary.gif'));
					$subwidthsize = $subbuttonsize[0]+2;
					$htmlPage .= "<td width=" . $subwidthsize . ">";
					if ((@$row["id"] != NULL))
						{
						$htmlPage .= "<a href='index.php?modulSelect=".viewModul($modulSelect,"nextmodul")."&modulAction=list&key_m=" . urlencode($x_id) . "&cmd=reset'>";
						}
					else
						{
						$htmlPage .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
						}
					$htmlPage .= "<img src='" . $imageButton . "dictionary.gif' border='0' name='view' title='".viewModulParam($modulSelect,"topic_open")."'></a></td>";
					$htmlPage .= "</tr></table></td>";
					$htmlPage .= "<td width='5'>&nbsp;</td>";
					}
				}
*/
			$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr><td>";
			$htmlPage .= subMenu($x_modulname);
			$htmlPage .= "</td></tr></table></td></tr>";
			$htmlPage .= "</table></td></tr>";

/*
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
*/
			}
		}
	if ($recCount <= 0)
		{
		$htmlPage .= "<td>&nbsp;</td>";
		}
	$htmlPage .= "</form>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "</table>";
	$htmlPage .= "</td>";
	$htmlPage .= advert("right",viewModulParam($modulSelect,"rightadvert"));
	$htmlPage .= "</tr></table>";
//	$htmlPage .= "</div>";
	if ($_SESSION[$whichSystem.$modulSelect . "x_tree_page"]==0)
		{
		$htmlPage .= navigation($modulSelect);
		}
	}
$htmlPage .= "</form>";
footer("");
db_free_result($rs);
function modulVariables($p_modulSelect, $p_modulVariable)
	{
	return $GLOBALS['modulVariables'][$p_modulVariable];
	}
?>