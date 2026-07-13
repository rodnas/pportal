<?php
// Modul properties
changeYesNoReally($modulSelect);
$w_prevmodul = viewModulParam($modulSelect,"prevmodul");
if (isset($w_prevmodul) && !empty($w_prevmodul))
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
//	$noView = true;
	}
$noCopy = true;
if (viewModul($modulSelect,"notreeview")!=1)
	{
//	$noAdd = true;
	}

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
			$basicSearch .= viewModulParam($modulSelect,"mainTable").".tree_id LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= viewModulParam($modulSelect,"mainTable").".name LIKE '%" . trim($kw) . "%' OR ";
			$basicSearch .= viewModulParam($modulSelect,"mainTable").".description LIKE '%" . trim($kw) . "%' OR ";
			if (substr($basicSearch, -4) == " OR ")
				{
				$basicSearch = substr($basicSearch, 0, strlen($basicSearch)-4);
				}
			$basicSearch .= ") " . $pSearchType . " ";
			}
		}
	else
		{
		$basicSearch .= viewModulParam($modulSelect,"mainTable").".tree_id LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= viewModulParam($modulSelect,"mainTable").".name LIKE '%" . $pSearch . "%' OR ";
		$basicSearch .= viewModulParam($modulSelect,"mainTable").".description LIKE '%" . $pSearch . "%' OR ";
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
if (ISSET($_POST["x_partner_id"]))
// && $_POST["x_partner_id"] <> $_SESSION[$GLOBALS["whichSystem"] . "partner_id"]) 
	{
	$x_partner_id = $_POST["x_partner_id"];
	$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = "";
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = 0;
	$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"] = 1;
	$_SESSION[$GLOBALS["whichSystem"] . "partner_id"] = $x_partner_id;
	$searchWhere = "";
	}
else
	{
	$x_Page = @$_GET["Page"];
	if (isset($_SESSION[$GLOBALS["whichSystem"] . "partner_id"]))
	$x_partner_id = $_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
	}
if (!empty($x_partner_id) && $x_partner_id != "ALL")
	{
	$strSQL = "SELECT * FROM partner WHERE id=" . $x_partner_id;
	$rs = db_query($strSQL, $conn) or die(db_error());
		{
//		jumpToPage($whichBack);
		}
	// get the field contents
	$datawrk = db_fetch_array($rs);
	shareFromTable();
	$cssFileName = "css/".strtolower($datawrk["name"]).".css";
	$_SESSION[$whichSystem . "cssFileName"] = $cssFileName;
	$imagePath = "img/".strtolower($datawrk["name"])."/";
	$_SESSION[$whichSystem . "imagePath"] = $imagePath;
	$imageButton = $imagePath . "button/";
//	$_SESSION[$whichSystem . "imageButton"] = $imageButton;
	$_SESSION[$whichSystem . "partnerName"] = strtolower($datawrk["name"]);
	db_free_result($rs);
	}
else
	{
	$_SESSION[$whichSystem . "cssFileName"] = "";
	$_SESSION[$whichSystem . "imagePath"] = "";
	$_SESSION[$whichSystem . "partnerName"] = "";
	}
if (!empty($_SESSION[$whichSystem . "partnerName"]))
	{
	include("cfg/".$_SESSION[$whichSystem."partnerName"].".cfg.php");
	}
else
	{
	include("cfg/config.cfg.php");
	}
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
	$_SESSION[$whichSystem.$modulSelect . "x_tree_page"] = $x_Page;
	$x_Page = $_SESSION[$whichSystem.$modulSelect . "x_tree_page"];
	$_SESSION[$whichSystem.$modulSelect."_searchWhere"] = "";
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	}

if (!empty($x_Page))
	{
	$_SESSION[$whichSystem.$modulSelect . "pSearchOriginal"] = "";
	$_SESSION[$whichSystem.$modulSelect . "x_category"] = "";
	$treeSQL = "SELECT * FROM ".viewModulParam($modulSelect,"mainTable")." WHERE id=".$x_Page;
	$treeRs = db_query($treeSQL, $conn);
	$x_description="";
	if ($treeRs && $treeRow = db_fetch_array($treeRs))
		{
		$x_tree_id = $treeRow["tree_id"];
		$x_description = $treeRow["description"];
		}
	else
		{
		$x_tree_id = "";
		}
	db_free_result($treeRs);
	$treePartnerSQL = "SELECT * FROM ".$modulSelect." WHERE bportal_id=".$x_Page;
	$treePartnerSQL .= " AND partner_id=".$_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
	$treePartnerRs = db_query($treePartnerSQL, $conn);
	if ($treePartnerRs && $treePartnerRow = db_fetch_array($treePartnerRs))
		{
		$x_description = $treePartnerRow["description"];
		}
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
$defaultOrder = "modify_datetime";
$defaultOrderType = "DESC";
// default filter
if (isset($_SESSION[$GLOBALS["whichSystem"] . "partner_id"]))
	$actualPartner_id = $_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
else
	$actualPartner_id = "";
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$defaultFilter = "(".$modulSelect.".partner_id IS NULL OR ".$modulSelect.".partner_id=".$actualPartner_id.")";
	}
else
	{
	$defaultFilter = $modulSelect.".active=1";
	}

checkOrder();
// build SQL
$strSQL = "SELECT ".viewModulParam($modulSelect,"mainTable").".*, ";
$strSQL .= $modulSelect.".name AS partnerName,".$modulSelect.".description AS partnerDescription,";
$strSQL .= $modulSelect.".active AS partnerActive";
$strSQL .= " FROM ".$modulSelect;
$strSQL .= " RIGHT JOIN ".viewModulParam($modulSelect,"mainTable"). " ON " . $modulSelect.".id=".viewModulParam($modulSelect,"mainTable").".id";
buildSQL();
$rs = db_query($strSQL, $conn);
$totalRecs = intval(db_num_rows($rs));

checkStart();
include ($sharePath . "header1.php");
$htmlPage = statusHeader($modulSelect,$modulAction);
//$htmlPage .= "<div id='contentBox'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= searchTop();
$htmlPage .= "<input type='hidden' name='a' value=''>";
$htmlPage .= pportal_plus("fastCalc");

//if (isset($fastCalc)) $htmlPage .= $fastCalc;

if (!empty($x_partner_id) && $x_partner_id != "ALL")
	{
	$htmlPage .= "<table border=0 width='100%' class='color1' cellspacing='0' cellpadding='0'>";
	$htmlPage .= "<tr align='left'><td>";
	$treecountSQL = "SELECT COUNT(*) AS treecounter";
	$treecountSQL .= " FROM ".$modul[$modulSelect]["itemtable"];
	$treecountSQL .= " LEFT JOIN ".$modulSelect . " ON " . $modul[$modulSelect]["itemtable"].".".$modul[$modulSelect]["codefield"]."=".$modulSelect.".id";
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
	$treeTable = viewModulParam($modulSelect,"mainTable");
	$htmlPage .= "<tr valign='top'><td>";
	$makeTreeFields = "bportal_topic.id,";
	$makeTreeFields .= "bportal_topic.name,";
	$makeTreeFields .= "bportal_topic.bgcolor,";
	$makeTreeFields .= "bportal_topic.fgcolor,";
	$makeTreeFields .= "if(pportal_topic.description IS NULL,bportal_topic.description,pportal_topic.description) AS description,";
	$makeTreeFields .= "if(pportal_topic.active IS NULL OR pportal_topic.active=1,bportal_topic.active,pportal_topic.active) AS active,";
	$makeTreeFields .= "bportal_topic.lang_id,";
	$makeTreeFields .= "bportal_topic.insert_user_id,";
	$makeTreeFields .= "bportal_topic.insert_datetime,";
	$makeTreeFields .= "bportal_topic.modify_user_id,";
	$makeTreeFields .= "bportal_topic.modify_datetime,";
	$makeTreeFields .= "bportal_topic.parent_id,";
	$makeTreeFields .= "bportal_topic.publicuse,";
	$makeTreeFields .= "bportal_topic.tree_id,";
	$makeTreeFields .= "bportal_topic.visitcounter,";
	$makeTreeFields .= "bportal_topic.lastvisit,";
	$makeTreeFields .= "bportal_topic.is_read,";
	$makeTreeFields .= "pportal_topic.active AS pactive";

	$makeTreeFrom = "bportal_topic ";
	$makeTreeFrom .= " LEFT JOIN pportal_topic ON pportal_topic.bportal_id=bportal_topic.id and pportal_topic.partner_id=".$x_partner_id;
//	$makeTreeFrom .= " LEFT JOIN partner ON partner.id=pportal_topic.partner_id";
	if (!($treeAdmin &&
		($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)))
		{
		$makeTreeWhere = " and (pportal_topic.active IS NULL or pportal_topic.active=1)";
		}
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
	}
else
	{
//	$htmlPage .= fromdictionary("SELECT `id`, `name` FROM partner","partner_id","id",$x_partner_id,viewModulParam($modulSelect,"partnerNameTitle"));
	}
$htmlPage .= searchBottom();
$htmlPage .= "</td>";
$htmlPage .= "<td align='center'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<form method='post' name='listform' action='index.php?modulAction=".$GLOBALS["modulAction"] . "'>";
notLoggedTextView();

if ($noSelectPartner !=1)
	{
	$htmlPage .= "<tr align='center' height='15'><td class='color5'>";
	$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color6'>";
	$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr>";
//	$htmlPage .= "<td>";
	$htmlPage .= "<td><span class='phpmaker'>";
	if (empty($x_partner_id))
		{
		$x_partner_id = 0;
		} // set default value
	$x_partner_idList = "<select name=\"x_partner_id\" onChange=\"document.forms['listform'].submit();\" class='dictionaryselect'>";
	$x_partner_idList .= "<option value=\"\">---- ". viewModulParam($modulSelect,"partnerNameTitle") ." ----</option>";
	$cbo_x_partner_id_js = ""; // initialise
	$sqlwrk = "SELECT id, name FROM partner";
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk)
		{
		$rowcntwrk = 0;
		while ($datawrk = db_fetch_array($rswrk))
			{
			$x_partner_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
			if ($datawrk["id"] == @$x_partner_id)
				{
				$x_partner_idList .= " selected";
				}
			$x_partner_idList .= ">" . $datawrk["name"] . "</option>";
			$rowcntwrk++;
			}
		}
	db_free_result($rswrk);
	$x_partner_idList .= "</select>";
	$htmlPage .= $x_partner_idList;
	$htmlPage .= "</span></td>";
	$htmlPage .= "<td>";
	$htmlPage .= "</td><td width='10'></td>";
	$htmlPage .= "<td>";
	$htmlPage .= "<a href='index.php?modulSelect=partner&modulAction=list&cmd=resetall'>";
	$htmlPage .= "<img src='" . $imageButton . "dictionary.gif' border=0 name='dictionary' Alt='".viewModulParam($modulSelect,"partnerNameTitle")."' class='buttonBox'>";
	$htmlPage .= "</a>";
	$htmlPage .= "</td>";
	if (!empty($x_partner_id) && $x_partner_id != "ALL" &&
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] > 1)
		{
		$htmlPage .= "<td>";
		$htmlPage .= "<a href='index.php?modulSelect=pportal_plus&modulAction=list&cmd=resetall'>";
		$htmlPage .= "<img src='" . $imageButton . "pportalplus.gif' border=0 name='pportalplus' Alt='".viewModulParam($modulSelect,"partnerNameTitle")."' class='buttonBox'>";
		$htmlPage .= "</a>";
		$htmlPage .= "</td>";
		}
	$htmlPage .= "</tr></table></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</td>";
	}
$htmlPage .= "<td class='color1'>";
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
if ($pSearchOriginal != "")
	{
	$htmlPage .= "<tr class='color6' align='center'>";
	$htmlPage .= "<td align='left'>";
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
	if (viewModulParam($modulSelect,"topic_countTitle")!=NULL)
		{
		$htmlPage .= "<td align='right'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"topic_countTitle")."</span></td>";
		}
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$htmlPage .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"active")."</span></td>";
		}
	$htmlPage .= "<td>&nbsp;</td>";
	//$htmlPage .= "<td>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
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
if (empty($x_partner_id) || $x_partner_id == "ALL")
	{
	$htmlPage .= "<tr valign='top'><td>";
	$htmlPage .= "</td>";
	$htmlPage .= "</form>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "</table>";
	$htmlPage .= "</td>";
	$htmlPage .= advert("right",viewModul($modulSelect,"rightadvert"));
	$htmlPage .= "</tr></table>";
	$htmlPage .= "<center>";
	$htmlPage .= "<table height='5' border='0' width='100%' cellspacing='0' cellpadding='0'>";
	$htmlPage .= "<tr><td></td>";
	if (!empty($GLOBALS["whichBack"]))
		{
		$htmlPage .= "<td align='right'><a href='index.php?modulAction=" . $GLOBALS["whichBack"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' title='".viewModulParam($modulSelect,"backTitle")."'></a></td>";
		}
	$htmlPage .= "<td width='10'></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table>";
	}
else if ($pSearchOriginal == "")
	{
	if (!empty($x_description) && viewModul($modulSelect,"noviewdescription")!=1)
		{
		$htmlPage .= "<tr valign='top'><td>";
		$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
		$htmlPage .= "<tr height='30' class='bgcolor' valign='top' align='left'>";
		$htmlPage .= "<td width='10'></td>";
//		$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(@$x_description) . "</span></td>";
		$htmlPage .= "<td><span class='phpmaker'>" . @$x_description . "</span></td>";
		$htmlPage .= "<td width='10'></td>";
		$htmlPage .= "</tr></table>";
		$htmlPage .= "</td></tr>";
		}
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
			if (!empty($x_description))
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
			if (!empty($row["description"]) && $_SESSION[$whichSystem."status_UserLevel"] != 1)
				{
				$x_name.=$descriptionSign;
				}
			shareFromTable();
			if (empty($x_description))
				{
				$noEdit = false;
				$noDelete = false;
				}
			else
				{
				$noEdit = true;
				$noDelete = true;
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
			$htmlPage .= "<td align='left'><span class='phpmaker'>&nbsp;".$x_name . "&nbsp;</span></td>";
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
				$htmlPage .= "<td align='right'><span class='phpmaker'>&nbsp;" . $x_topic_count . "&nbsp;</span></td>";
				}
			$htmlPage .= changeYesNo("active",$x_active,$enable["yes"],$enable["no"]);
			$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr>";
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
			$htmlPage .= "<td valign='center' align='right'><table border=0 cellspacing='0' cellpadding='0'><tr><td>";
			$htmlPage .= subMenu($modulSelect);
			$htmlPage .= "</td></tr></table></td></tr>";
			$htmlPage .= "</table></td></tr>";
/*
			if (!empty($x_description) && viewModul($modulSelect,"noviewdescription")!=1)
				{
				$htmlPage .= "<tr><td colspan='8'>";
				$htmlPage .= "<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
				$htmlPage .= "<tr height='30' bgcolor='" . $bgcolor . "' valign='top' align='left'>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "<td><span class='phpmaker'>" . textWrapper(substr(@$x_description,0,200)) . "...</span></td>";
				$htmlPage .= "<td width='10'></td>";
				$htmlPage .= "</tr></table></td>";
				$htmlPage .= "</tr>";
				}
*/
			}
		}
	$htmlPage .= "</form>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "</table>";
	$htmlPage .= "</td>";
	$htmlPage .= advert("right",viewModul($modulSelect,"rightadvert"));
	$htmlPage .= "</tr></table>";
	if ($_SESSION[$whichSystem.$modulSelect . "x_tree_page"]==0)
		{
		$htmlPage .= navigation($modulSelect);
		}
	}
//$htmlPage .= "</form>";
footer("");
db_free_result($rs);
?>