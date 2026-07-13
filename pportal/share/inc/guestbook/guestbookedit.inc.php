<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowedit) <> ewAllowedit) jumpToPage($whichBack);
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
$x_name = @$_POST["x_name"];
$x_email = @$_POST["x_email"];
$x_website = @$_POST["x_website"];
$x_moderated = @$_POST["x_moderated"];
$x_automoderated = @$_POST["x_automoderated"];
$x_author_from = @$_POST["x_author_from"];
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
		$x_name = @$row["name"];
		$x_email = @$row["email"];
		$x_website = @$row["website"];
		$x_moderated = @$row["moderated"];
		$x_automoderated = @$row["automoderated"];
		$x_author_from = @$row["author_from"];
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update
		// get the form values
		$x_name = @$_POST["x_name"];
		$x_email = @$_POST["x_email"];
		$x_website = @$_POST["x_website"];
		$x_moderated = @$_POST["x_moderated"];
		$x_automoderated = @$_POST["x_automoderated"];
		$x_author_from = @$_POST["x_author_from"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// name
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["name"] = $theValue;

			// email
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_email) : $x_email;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["email"] = $theValue;

			// website
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_website) : $x_website;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["website"] = $theValue;

			// moderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_moderated) : $x_moderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["moderated"] = $theValue;

			// automoderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_automoderated) : $x_automoderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["automoderated"] = $theValue;

			// author_from
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_author_from) : $x_author_from;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["author_from"] = $theValue;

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
function  EW_checkMyForm(EW_this)
	{
	if (EW_this.x_name && !EW_hasValue(EW_this.x_name, "TEXT" )) {
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"nameErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_name";
                return true; 
	        }
	if (EW_this.x_email && !EW_hasValue(EW_this.x_email, "TEXT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"emailErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_email";
                return true; 
	        }
	if (EW_this.x_email && !EW_checkemail(EW_this.x_email.value))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"emailErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_email";
                return true; 
	        }
	if (EW_this.x_description && !EW_hasValue(EW_this.x_description, "TEXTAREA" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"descriptionErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_description";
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
$htmlPage .= "<tr align='center'>";
$htmlPage .= "<td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='editform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='U'>";
$htmlPage .= "<input type='hidden' name='key' value='" . htmlspecialchars(@$x_id) ."'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='30' maxlength='60' value='" . htmlspecialchars(@$x_name) ."'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"emailTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_email' size='30' maxlength='50' value='" . htmlspecialchars(@$x_email) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"websiteTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_website' size='30' maxlength='50' value='" . htmlspecialchars(@$x_website) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
include ($sharePath."sharefieldinput.php");
footer("edit");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.editform.fieldFocus.value)
	{
	case "x_name" : document.editform.x_name.focus();
		break;
	case "x_email" : document.editform.x_email.focus();
		break;
	case "x_description" : document.editform.x_description.focus();
		break;
	default : document.editform.x_name.focus();
		break;
	}
-->
</script>
