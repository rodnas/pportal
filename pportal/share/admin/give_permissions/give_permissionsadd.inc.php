<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
$whose_permissions = str_replace("_permissions","",$modulSelect);
$whose_id = str_replace("s_permissions","",$modulSelect)."_id";
if (($ewCurSec & ewAllowadd) <> ewAllowadd) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);
// get action
$a = @$_POST["a"];
$x_errorText = @$_POST["errorText"];
$x_fieldFocus = @$_POST["fieldFocus"];
if (empty($a))
	{
	$key = @$_GET["key"];
	if ($key <> "")
		{
		$a = "C"; // copy record
		}
	else
		{
		$a = "I"; // display blank record
		}
	}
$sqlKey = "id=" . "" . $key . "";
switch ($a)
	{
	case "C": // get a record to display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn);
		if (db_num_rows($rs) == 0)
			{
			jumpToPage($whichBack);
			}
		else
			{
			$row = db_fetch_array($rs);

			// get the field contents
			$x_whose_id = @$row[$whose_id]; 
			$x_permission_id = @$row["permission_id"]; 
			$x_allowview = @$row["allowview"]; 
			$x_allowadd = @$row["allowadd"]; 
			$x_allowedit = @$row["allowedit"]; 
			$x_allowdelete = @$row["allowdelete"]; 
			shareFromTable();
			}
		db_free_result($rs);
		break;
	case "A": // add

		// get the form values
		$x_id = @$_POST["x_id"];
		$x_whose_id = @$_POST["x_".$whose_id];
		$x_permission_id = @$_POST["x_permission_id"];
		$x_allowview = convertBooleanToInt(@$_POST["x_allowview"]);
		$x_allowadd = convertBooleanToInt(@$_POST["x_allowadd"]);
		$x_allowedit = convertBooleanToInt(@$_POST["x_allowedit"]);
		$x_allowdelete = convertBooleanToInt(@$_POST["x_allowdelete"]);
		$x_allowadmin = 0;
		$x_ewcursec = 0;
		if ($x_allowadd == 1) $x_ewcursec += 1;
		if ($x_allowdelete == 1) $x_ewcursec += 2;
		if ($x_allowedit == 1) $x_ewcursec += 4;
		if ($x_allowview == 1) $x_ewcursec += 8;
		if ($x_allowadmin == 1) $x_ewcursec += 16;
		shareFromPost();
		// Duplicate controll
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE ".$whose_id."='" . $x_whose_id . "'";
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
			$fieldList["allowdelete"] = $theValue;

			// alloweadmin
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowadmin) : $x_allowadmin;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["allowadmin"] = $theValue;

			// ewcursec
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_ewcursec) : $x_ewcursec;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["ewcursec"] = $theValue;

			// active
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_active) : $x_active;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["active"] = $theValue;

			shareFieldConv();			

			// insert into database
			$strSQL = "INSERT INTO " . $modulSelect . " (";
			$strSQL .= implode(",", array_keys($fieldList));
			$strSQL .= ") VALUES (";
			$strSQL .= implode(",", array_values($fieldList));
			$strSQL .= ")";
		 	db_query($strSQL, $conn) or die(db_error());
			jumpToPage($whichBack);
			break;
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
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"whose_idErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_group_id";
                return true; 
	        }
	if (EW_this.x_permission_id && !EW_hasValue(EW_this.x_permission_id, "TEXT" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"permission_idErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_permission_id";
                return true; 
	        }
	document.addform.errorText.value = "";
	document.addform.fieldFocus.value = "";
	return true; 
	}

// end JavaScript -->
</script>
<?php
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='addform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='A'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_active' value='1'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"whose_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td width='600' class='color6'>";
if (@$_SESSION[$whichSystem.$modulSelect . "_masterkey"] <> "")
	{
	$whose_name = "";
	$x_whose_id = $_SESSION[$whichSystem.$modulSelect . "_masterkey"];
	$o_x_whose_id = $x_whose_id;
	if ($x_whose_id != NULL)
		{
		$sqlwrk = "SELECT * FROM ".$whose_permissions;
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
$sqlwrk = "SELECT permissions.id,permissions.name,".$modulSelect.".".$whose_id;
$sqlwrk .= " FROM permissions LEFT JOIN ".$modulSelect;
$sqlwrk .= " ON permissions.id = ".$modulSelect.".permission_id";
$sqlwrk .= " AND ".$modulSelect.".".$whose_id."=".$x_whose_id;
$sqlwrk .= " WHERE ".$modulSelect.".permission_id IS NULL";
//$sqlwrk .= " AND permissions.active <> 0";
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
$htmlPage .= "</tr></table></td></tr>";
include ($sharePath."sharefieldinput.php");
footer("add");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.addform.fieldFocus.value)
	{
	case "x_group_id" : document.addform.x_group_id.focus();
		break;
	case "x_name" : document.addform.x_permission_id.focus();
		break;
	default : document.addform.x_permission_id.focus();
		break;
	}
-->
</script>
