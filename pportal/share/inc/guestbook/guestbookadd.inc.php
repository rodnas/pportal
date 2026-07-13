<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowadd) <> ewAllowadd) jumpToPage($whichBack);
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
			$x_name = @$row["name"]; 
			$x_email = @$row["email"]; 
			$x_website = @$row["website"]; 
			$x_moderated = @$row["moderated"]; 
			$x_automoderated = @$row["automoderated"]; 
			$x_author_from = @$row["author_from"]; 
			shareFromTable();
			}
		db_free_result($rs);
		break;
	case "A": // add

		// get the form values
		$x_id = @$_POST["x_id"];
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
			$w_actual_datetime = db_actual_datetime();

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
function  EW_checkMyForm(EW_this)
	{
	if (EW_this.x_name && !EW_hasValue(EW_this.x_name, "TEXT" )) {
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"nameErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_name";
                return true; 
	        }
	if (EW_this.x_email && !EW_hasValue(EW_this.x_email, "TEXT" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"emailErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_email";
                return true; 
	        }
	if (EW_this.x_email && !EW_checkemail(EW_this.x_email.value))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"emailErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_email";
                return true; 
	        }
	if (EW_this.x_description && !EW_hasValue(EW_this.x_description, "TEXTAREA" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"descriptionErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_description";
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
$htmlPage .= "<tr align='center'>";
$htmlPage .= "<td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='addform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='A'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$htmlPage .= "<tr height='25'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='62' maxlength='60' value='" . htmlspecialchars(@$x_name) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height='25'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"emailTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_email' size='52' maxlength='50' value='" . htmlspecialchars(@$x_email) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height='25'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"websiteTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_website' size='52' maxlength='50' value='" . htmlspecialchars(@$x_website) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
include ($sharePath."sharefieldinput.php");
footer("add");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.addform.fieldFocus.value)
	{
	case "x_name" : document.addform.x_name.focus();
		break;
	case "x_email" : document.addform.x_email.focus();
		break;
	case "x_description" : document.addform.x_description.focus();
		break;
	default : document.addform.x_name.focus();
		break;
	}
-->
</script>
