<?php
function buildSQL()
	{
	// build SQL
	if ($GLOBALS["defaultFilter"] <> "")
		{
		$GLOBALS["whereClause"] .= "(" . $GLOBALS["defaultFilter"] . ") AND ";
		}
	if ($GLOBALS["dbwhere"] <> "" )
		{
		$GLOBALS["whereClause"] .= "(" . $GLOBALS["dbwhere"] . ") AND ";
		}
	if (($GLOBALS["ewCurSec"] & ewAllowList) <> ewAllowList)
		{
		$GLOBALS["whereClause"] .= "(0=1) AND ";
		}
	if (substr($GLOBALS["whereClause"], -5) == " AND ")
		{
		$GLOBALS["whereClause"] = substr($GLOBALS["whereClause"], 0, strlen($GLOBALS["whereClause"])-5);
		}
	if ($GLOBALS["whereClause"] <> "")
		{
		$GLOBALS["strSQL"] .= " WHERE " . $GLOBALS["whereClause"];
		}
	if ($GLOBALS["GroupBy"] <> "")
		{
		$GLOBALS["strSQL"] .= " GROUP BY " . $GLOBALS["GroupBy"] . " ";
		}
	if ($GLOBALS["OrderBy"] <> "")
		{
		$GLOBALS["strSQL"] .= " ORDER BY " . $GLOBALS["OrderBy"] . " " . @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"];
		}
	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2)
		{
//		echo "strSQL: [".$GLOBALS["strSQL"]."]<br>"; // comment out this line to view the SQL
		}
	}

function buildSQLUnion()
	{
	// build SQL
	if ($GLOBALS["defaultFilter"] <> "")
		{
		$GLOBALS["whereClause"] .= "(" . $GLOBALS["defaultFilter"] . ") AND ";
		}
	if ($GLOBALS["dbwhere"] <> "" )
		{
		$GLOBALS["whereClause"] .= "(" . $GLOBALS["dbwhere"] . ") AND ";
		}
	if (($GLOBALS["ewCurSec"] & ewAllowList) <> ewAllowList)
		{
		$GLOBALS["whereClause"] .= "(0=1) AND ";
		}
	if (substr($GLOBALS["whereClause"], -5) == " AND ")
		{
		$GLOBALS["whereClause"] = substr($GLOBALS["whereClause"], 0, strlen($GLOBALS["whereClause"])-5);
		}
	if ($GLOBALS["whereClause"] <> "")
		{
		$GLOBALS["strSQL"] .= " WHERE " . $GLOBALS["whereClause"];
		}
	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2)
		{
//		echo "strSQL: [".$GLOBALS["strSQL"]."]<br>"; // comment out this line to view the SQL
		}
	}

function checkOrder()
	{
	// check for an Order parameter
	$GLOBALS["OrderBy"] = "";
	if (@$_GET["order"] <> "")
		{
		$GLOBALS["OrderBy"] = $_GET["order"];
		// check if an ASC/DESC/NOSORT toggle is required
		if (@$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OB"] == $GLOBALS["OrderBy"])
			{
			if (@$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] == "ASC")
				{
				$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] = "DESC";
				}
			else if (@$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] == "DESC")
				{
				$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] = "NOSORT";
				$GLOBALS["OrderBy"] = "";
				}
			else
				{
				$_SESSION_[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] = "ASC";
				}
			}
		else
			{
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] = "ASC";
			}
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OB"] = $GLOBALS["OrderBy"];
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"] = 1;
		}
	else
		{
		$GLOBALS["OrderBy"] = @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OB"];
		if ($GLOBALS["OrderBy"] == "")
			{
			$GLOBALS["OrderBy"] = $GLOBALS["defaultOrder"];
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OB"] = $GLOBALS["OrderBy"];
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_OT"] = $GLOBALS["defaultOrderType"];
			}
		}
	}

function checkStart()
	{
	// check for a START parameter
	if (@$_GET["start"] <> "")
		{
		$GLOBALS["startRec"] = $_GET["start"];
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"] = $GLOBALS["startRec"];
		}
	elseif (@$_GET["pageno"] <> "")
		{
		$GLOBALS["pageno"] = $_GET["pageno"];
		if (is_numeric($GLOBALS["pageno"]))
			{
			$GLOBALS["startRec"] = ($GLOBALS["pageno"] - 1)*$GLOBALS["displayRecs"] + 1;
			if ($GLOBALS["startRec"] <= 0)
				{
				$GLOBALS["startRec"] = 1;
				}
			elseIf ($GLOBALS["startRec"] >= (($GLOBALS["totalRecs"]-1)/$GLOBALS["displayRecs"])*$GLOBALS["displayRecs"]+1)
				{
				$GLOBALS["startRec"] = (($GLOBALS["totalRecs"]-1)/$GLOBALS["displayRecs"])*$GLOBALS["displayRecs"] + 1;
				}
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"] = $GLOBALS["startRec"];
			}
		else
			{
			$GLOBALS["startRec"] = @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"];
			if (!is_numeric($GLOBALS["startRec"]))
				{			
				$GLOBALS["startRec"] = 1; // reset start record counter
				$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"] = $GLOBALS["startRec"];
				}
			}
		}
	else
		{
		$GLOBALS["startRec"] = @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"];
		if (!is_numeric($GLOBALS["startRec"]))
			{		
			$GLOBALS["startRec"] = 1; // reset start record counter
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"] . "_REC"] = $GLOBALS["startRec"];
			}
		}	
	}

function buildWhere()
	{
	// build dbwhere
	if ($GLOBALS["masterDetailWhere"] <> "" )
		{
		$GLOBALS["dbwhere"] .= "(" . $GLOBALS["masterDetailWhere"] . ") AND ";
		}
	if ($GLOBALS["searchWhere"] <> "" )
		{
		$GLOBALS["dbwhere"] .= "(" . $GLOBALS["searchWhere"] . ") AND ";
		}
	if (strlen($GLOBALS["dbwhere"]) > 5)
		{
		$GLOBALS["dbwhere"] = substr($GLOBALS["dbwhere"], 0, strlen($GLOBALS["dbwhere"])-5); // trim rightmost AND
		}
	}

function buildSearch()
	{
	// build search criteria
	if ($GLOBALS["advancedSearch"] <> "")
		{
		$GLOBALS["searchWhere"] = $GLOBALS["advancedSearch"]; //advanced search
		}
	elseIf ($GLOBALS["basicSearch"] <> "")
		{
		$GLOBALS["searchWhere"] = $GLOBALS["basicSearch"]; //basic search
		}
	}

function saveSearch()
	{
	// save search criteria
	if ($GLOBALS["searchWhere"] <> "")
		{
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."_searchWhere"] = $GLOBALS["searchWhere"];	
		$GLOBALS["startRec"] = 1; //reset start record counter (new search)
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."_REC"] = $GLOBALS["startRec"];
		}
	else
		{
		$GLOBALS["searchWhere"] = @$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."_searchWhere"];
		}
	}


function treeCounter($p_treeActualSQL)
	{
	$treeActualRs = db_query($p_treeActualSQL, $GLOBALS["conn"]);
	$treeActualRow = db_fetch_array($treeActualRs);
	$treeCounter = $treeActualRow["treecounter"];
	db_free_result($treeActualRs);
	return $treeCounter;
	}

function tableExist($p_tableName)
	{
	$is_table = true;
	$tableExistSQL = "SELECT * FROM ".$p_tableName . " LIMIT 1";
	$tableExistRs = db_query($tableExistSQL, $conn);
	if (empty($tableExistRs))
		{
		$is_table = false;
		}
	return $is_table;		
	}

/* backup the db OR just a table */
function backup_db($host,$user,$pass,$name,$tables = '*')
	{
/*
	// if mysqldump is on the system path you do not need to specify the full path
	// simply use "mysqldump --add-drop-table ..." in this case
	$dumpfname = $name . "_" . date("YmdHis").".sql";
	$command = "D:\\prog\\xampp183\\mysql\\bin\\mysqldump --add-drop-table --host=$host --user=$user ";
	if ($pass)
		{
		$command.= "--password=". $pass ." ";
		}
	$command.= $name;
	$command.= " > " . $dumpfname;
	system($command);
 
	// zip the dump file
	$zipfname = '../sql/'.$name . "_" . date("YmdHis").".zip";
	$zip = new ZipArchive();
	if($zip->open($zipfname,ZIPARCHIVE::CREATE))
		{
		$zip->addFile($dumpfname,$dumpfname);
		$zip->close();
		}
	unlink($dumpfname);
*/
	}

?>
