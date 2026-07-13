<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
$whose_permissions = str_replace("_permissions","",$modulSelect);
$whose_id = str_replace("s_permissions","",$modulSelect)."_id";
if (($ewCurSec & ewAllowedit) <> ewAllowedit) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);
$key = @$_GET["key"];
if (empty($key))
	{
	$key = @$_POST["key"];
	}
if (empty($key))
	{
	jumpToPage($whichBack);
	}

//ob_start();
$sqlKey = "id=" . "" . $key . "";
// get action
$a = @$_POST["a"];
$x_errorText = @$_POST["errorText"];
$x_fieldFocus = @$_POST["fieldFocus"];
if (empty($a))
	{
	$a = "I";	//display with input box
	}
// get fields from form
$x_id = @$_POST["x_id"];
$x_whose_id = @$_POST["x_".$whose_id];
$x_permission_id = @$_POST["x_permission_id"];
$x_allowview = convertBooleanToInt(@$_POST["x_allowview"]);
$x_allowadd = convertBooleanToInt(@$_POST["x_allowadd"]);
$x_allowedit = convertBooleanToInt(@$_POST["x_allowedit"]);
$x_allowdelete = convertBooleanToInt(@$_POST["x_allowdelete"]);
shareFromPost();
switch ($a)
	{
	case "I": // get a record to display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (!($row = db_fetch_array($rs)))
			{
			jumpToPage($whichBack);
			}

		// get the field contents
		$x_whose_id = @$row[$whose_id]; 
		$x_permission_id = @$row["permission_id"]; 
		$x_allowview = convertIntToBoolean(@$row["allowview"]);
		$x_allowadd = convertIntToBoolean(@$row["allowadd"]);
		$x_allowedit = convertIntToBoolean(@$row["allowedit"]);
		$x_allowdelete = convertIntToBoolean(@$row["allowdelete"]);
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update

		// get the form values
		$x_whose_id = @$_POST["x_".$whose_id];
		$x_permission_id = @$_POST["x_permission_id"];
		$x_allowview = convertBooleanToInt(@$_POST["x_allowview"]);
		$x_allowadd = convertBooleanToInt(@$_POST["x_allowadd"]);
		$x_allowedit = convertBooleanToInt(@$_POST["x_allowedit"]);
		$x_allowdelete = convertBooleanToInt(@$_POST["x_allowdelete"]);
		$x_ewcursec = 0;
		$x_allowadmin = 0;
		if ($x_allowadd == 1) $x_ewcursec += 1;
		if ($x_allowdelete == 1) $x_ewcursec += 2;
		if ($x_allowedit == 1) $x_ewcursec += 4;
		if ($x_allowview == 1) $x_ewcursec += 8;
		if ($x_allowadmin == 1) $x_ewcursec += 16;
		shareFromPost();
		// Duplicate controll
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE id!=".$x_id;
		$strSQL .= " AND ".$whose_id."='" . $x_whose_id . "'";
		$strSQL .= " AND permission_id='" . $x_permission_id . "'";
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) != 0) 
			{	
			$x_errorText = viewModulParam($modulSelect,"duplicateErrMsg");
			$x_fieldFocus = "x_permission_id";
			}
		db_free_result($rs);
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// whose_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_whose_id) : $x_whose_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList[$whose_id] = $theValue;

			// permission_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_permission_id) : $x_permission_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["permission_id"] = $theValue;

			// allowview
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowview) : $x_allowview;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["allowview"] = $theValue;

			// allowadd
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowadd) : $x_allowadd;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["allowadd"] = $theValue;

			// allowedit
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowedit) : $x_allowedit;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["allowedit"] = $theValue;

			// allowdelete
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowdelete) : $x_allowdelete;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`allowdelete`"] = $theValue;

			// ewcursec
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_ewcursec) : $x_ewcursec;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["ewcursec"] = $theValue;

			// active
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_active) : $x_active;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["active"] = $theValue;

			shareFieldConv();			

			// update
			$updateSQL = "UPDATE " . $modulSelect . " SET ";
			foreach ($fieldList as $key=>$temp)
				{
				$updateSQL .= "$key = $temp, ";			
				}
			if (substr($updateSQL, -2) == ", ")
				{
				$updateSQL = substr($updateSQL, 0, strlen($updateSQL)-2);
				}
			$updateSQL .= " WHERE ".$sqlKey;
		  	$rs = db_query($updateSQL, $conn) or die(db_error());
			jumpToPage($whichBack);
			}		
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<script language=\"JavaScript\" src=\"" . $sharePath . "js/ew.js\"></script>";
?>
<script language="JavaScript">
<!-- start Javascript
_editor_url = "<?php echo $sharePath ?>/js/";                     // URL to htmlarea files
var win_ie_ver = parseFloat(navigator.appVersion.split("MSIE")[1]);
if (navigator.userAgent.indexOf('Mac')        >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Windows CE') >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Opera')      >= 0) { win_ie_ver = 0; }
if (win_ie_ver >= 5.5)
	{
	document.write('<scr' + 'ipt src="' +_editor_url+ 'editor.js" language="JavaScript"></scr' + 'ipt>');
	}
else
	{
	document.write('<scr'+'ipt>function editor_generate() { return false; }</scr'+'ipt>');
	}

// end JavaScript -->
</script>
<script language="JavaScript">
<!-- start Javascript
function  EW_checkMyForm(EW_this)
	{
	if (EW_this.x_group_id && !EW_hasValue(EW_this.x_group_id, "SELECT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"group_idErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_group_id";
                return true; 
	        }
	if (EW_this.x_permission_id && !EW_hasValue(EW_this.x_permission_id, "TEXT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"permission_idErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_permission_id";
                return true; 
	        }
	document.editform.errorText.value = "";
	document.editform.fieldFocus.value = "";
	return true; 
	}

// end JavaScript -->
</script>
<?php
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='editform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='U'>";
$htmlPage .= "<input type='hidden' name='key' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"whose_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td width='600' class='color6'>";
if ($_SESSION[$whichSystem.$modulSelect . "_masterkey"] <> "")
	{
	$x_whose_id = $_SESSION[$whichSystem.$modulSelect . "_masterkey"];
	$x_whose_name = "";
	$o_x_whose_id = $x_whose_id;
	if ($x_whose_id != NULL)
		{
		$sqlwrk = "SELECT id, name FROM ".$whose_permissions;
		$sqlwrk_where = "";
		$sqlwrk_where .= "id = " . $x_whose_id;
		if ($sqlwrk_where <> "" )
			{
			$sqlwrk .= " WHERE " . $sqlwrk_where;
			}
		$rswrk = db_query($sqlwrk, $conn);
		if ($rswrk && $rowwrk = db_fetch_array($rswrk))
			{
			if ($modulSelect == "users_permissions")
				{
				$x_whose_name = $rowwrk["shortname"];
				}
			else if ($modulSelect == "groups_permissions")
				{
				$x_whose_name = $rowwrk["name"];
				}
			}
		db_free_result($rswrk);
		}
	$htmlPage .= "<span class='phpmaker'>&nbsp;".$x_whose_name."</span>";
	$htmlPage .= "<input type='hidden' name='x_".$whose_id."' value='".htmlspecialchars(@$o_x_whose_id)."'>";
	}
else
	{
	$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
	$htmlPage .= "<td><span class='phpmaker'>";
	if (empty($x_whose_id))
		{
		$x_whose_id = 0;
		} // set default value
	$x_whose_idList = "<select name=\"x_".$whose_id."\"><option value=\"\">----------</option>";
	$cbo_x_whose_id_js = ""; // initialise
	$sqlwrk = "SELECT id, name FROM ".$whose_permissions;
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk)
		{
		$rowcntwrk = 0;
		while ($datawrk = db_fetch_array($rswrk))
			{
			$x_whose_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
			if ($datawrk["id"] == @$x_whose_id)
				{
				$x_whose_idList .= " selected";
				}
			$x_whose_idList .= ">" . $datawrk["name"] . "</option>";
			$rowcntwrk++;
			}
		}
	db_free_result($rswrk);
	$x_whose_idList .= "</select>";
	$htmlPage .= $x_whose_idList;
	$htmlPage .= "</span>&nbsp;&nbsp;</td>";
	$htmlPage .= "<td>";
//	$htmlPage .= "<a href='dictionarylist.php?whichdb=" . $which_modul . "_topic&header=".$modul_header." téma&cmd=resetall'><img src='" . $imageButton . "dictionary.gif' border=0 name='dictionary' Alt='Kódszótár'></a>";
	$htmlPage .= "</td></tr></table></td>";
	}
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"permission_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'>";
$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
$htmlPage .= "<td><span class='phpmaker'>";
$x_permission_idList = "<select name=\"x_permission_id\"><option value=\"\">----------</option>";
$cbo_x_permission_id_js = ""; // initialise
$sqlwrk = "SELECT id, name FROM permissions ";
//$sqlwrk .= " WHERE permissions.active <> 0";
$rswrk = db_query($sqlwrk, $conn);
if ($rswrk)
	{
	$rowcntwrk = 0;
	while ($datawrk = db_fetch_array($rswrk))
		{
		$x_permission_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
		if ($datawrk["id"] == @$x_permission_id)
			{
			$x_permission_idList .= " selected";
			}
		$x_permission_idList .= ">" . $datawrk["name"] . "</option>";
		$rowcntwrk++;
		}
	}
db_free_result($rswrk);
$x_permission_idList .= "</select>";
$htmlPage .= $x_permission_idList;
$htmlPage .= "</span>&nbsp;&nbsp;</td>";
$htmlPage .= "<td>";
//	$htmlPage .= "<a href='dictionarylist.php?whichdb=" . $which_modul . "_topic&header=Fórum téma&cmd=resetall'><img src='" . $imageButton . "dictionary.gif' border=0 name='dictionary' Alt='Kódszótár'></a>";
$htmlPage .= "</td></tr></table></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr align='center'><td colspan='2'><table border=0 width='100%' cellspacing='0' cellpadding='0'><tr class='color2'>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"viewTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"addTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"editTitle")."</span></td>";
$htmlPage .= "<td align='center'><span class='phpmaker'>&nbsp;".viewModulParam($modulSelect,"deleteTitle")."</span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr align='center' class='color6'>";
$htmlPage .= activateTd("x_allowview");
$htmlPage .= activateTd("x_allowadd");
$htmlPage .= activateTd("x_allowedit");
$htmlPage .= activateTd("x_allowdelete");
$htmlPage .= "</td>";
$htmlPage .= "</tr></table></td></tr>";
include ($sharePath."sharefieldinput.php");
footer("edit");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.editform.fieldFocus.value)
	{
	case "x_permission_id" : document.editform.x_permission_id.focus();
		break;
	default : document.editform.x_permission_id.focus();
		break;
	}
-->
</script>
