<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowedit) <> ewAllowedit) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2) 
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
$x_name = @$_POST["x_name"];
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
		$x_modul = @$row["modul"];
		$x_name = @$row["name"];
		$x_allowview = convertIntToBoolean(@$row["allowview"]);
		$x_allowadd = convertIntToBoolean(@$row["allowadd"]);
		$x_allowedit = convertIntToBoolean(@$row["allowedit"]);
		$x_allowdelete = convertIntToBoolean(@$row["allowdelete"]);
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update

		// get the form values
		$x_modul = @$_POST["x_modul"];
		$x_name = @$_POST["x_name"];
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
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE id!=".$x_id." AND modul='" . $x_modul . "'";
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) != 0) 
			{	
			$x_errorText = viewModulParam($modulSelect,"duplicateErrMsg");
			$x_fieldFocus = "x_modul";
			}
		db_free_result($rs);
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array
			// modul
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_modul) : $x_modul;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`modul`"] = $theValue;

			// name
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`name`"] = $theValue;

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

			// allowadmin
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_allowadmin) : $x_allowadmin;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["allowadmin"] = $theValue;

			// ewcursec
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_ewcursec) : $x_ewcursec;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["ewcursec"] = $theValue;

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
			break;
			}
	}		
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<script language=\"JavaScript\" src=\"" . $sharePath . "js/ew.js\"></script>";
?>
<script language="JavaScript">
<!-- start Javascript
function  EW_checkMyForm(EW_this)
	{
	if (EW_this.x_modul && !EW_hasValue(EW_this.x_modul, "TEXT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"modulErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_modul";
                return true; 
	        }
	if (EW_this.x_name && !EW_hasValue(EW_this.x_name, "TEXT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"nameErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_name";
                return true; 
	        }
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
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"modulTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_modul' size='90' maxlength='100' value='" . htmlspecialchars(@$x_modul) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='90' maxlength='100' value='" . htmlspecialchars(@$x_name) . "'></span>&nbsp;</td>";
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
footer("edit");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.editform.fieldFocus.value)
	{
	case "x_modul" : document.editform.x_modul.focus();
		break;
	case "x_name" : document.editform.x_name.focus();
		break;
	default : document.editform.x_modul.focus();
		break;
	}
-->
</script>
