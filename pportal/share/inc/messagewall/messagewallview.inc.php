<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowview) <> ewAllowview) jumpToPage($whichBack);
$key = @$_GET["key"];
if (empty($key))
	{
	 $key = @$_POST["key"];
	}
if (empty($key))
	{
	jumpToPage($whichBack);
	}
$sqlKey = "id=" . "" . $key . "";
// get action
$a = @$_POST["a"];
if (empty($a))
	{
	$a = "I";	//display with input box
	}
switch ($a)
	{
	case "I": // get a record to display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn); // or die(db_error());
		if (db_num_rows($rs) == 0 )
			{
			jumpToPage($whichBack);
			}	

		// get the field contents
		$row = db_fetch_array($rs);
		$x_target_user_id = @$row["target_user_id"];
		$x_answer_id = @$row["answer_id"];
		$x_subject = @$row["subject"];
		$x_is_read = @$row["is_read"];
		$x_is_read_datetime = @$row["is_read_datetime"];
		shareFromTable();
		db_free_result($rs);
		if ($x_target_user_id == @$_SESSION[$whichSystem . "status_UserID"] &&
			($x_is_read == 0 || is_null($x_is_read)))
			{
			$updateSQL = "UPDATE " . $modulSelect . " SET ";
			$updateSQL .= "is_read = 1,";			
			$updateSQL .= "is_read_datetime = ".db_actual_datetime();
			$updateSQL .= " WHERE " .$sqlKey;
		  	$rs = db_query($updateSQL, $conn); // or die(db_error());
			}
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form name='viewform'>";
$htmlPage .= "<table width='98%'  border='0' cellspacing='0' cellpadding='0' class='maindatabox'>";
$htmlPage .= "<tr class='color2'>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"insert_user_idTitle")."</span></td>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"target_user_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"insert_datetimeTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"is_read_datetimeTitle")."</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr class='color6'>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;";
$x_insert_user_name = "";
if (!is_null($x_insert_user_id))
	{
	$sqlwrk = "SELECT id, shortname FROM users";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_insert_user_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		$x_insert_user_name = $rowwrk["shortname"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_insert_user_name;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "<td><span class='phpmaker'>&nbsp;";
if (!is_null($x_target_user_id))
	{
	$sqlwrk = "SELECT id, shortname FROM users";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_target_user_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		$x_target_user_id = $rowwrk["shortname"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_target_user_id;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "<td align='left' valign='center'>";
$htmlPage .= "<span class='phpmaker'>&nbsp;";
$htmlPage .= "<i>" . FormatDateTime($x_insert_datetime,8) . "</i>";
$htmlPage .= "</span></td>";
$htmlPage .= "<td>";
$htmlPage .= "<span class='phpmaker'>&nbsp;";
$htmlPage .= "<i>" . FormatDateTime($x_is_read_datetime,8) . "</i>";
$htmlPage .= "</span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height='5'><td></td></tr>";
$htmlPage .= "<tr class='color2'>";
$htmlPage .= "<td colspan='4'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"subjectTitle")."</span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr class='color6'>";
$htmlPage .= "<td colspan='4'>";
$htmlPage .= "<span class='phpmaker'>&nbsp;";
if (!empty($x_answer_id))
	{
	$htmlPage .= "=>&nbsp";
	}
$htmlPage .= "<b>" . $x_subject . "</b>";
$htmlPage .= "</span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height='5'><td></td></tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= "</table></td></tr>";
$htmlPage .= itemStatus();
footer("view");
?>
