<?php
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
$x_partner_id = $_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
shareFieldInit();
if (($ewCurSec & ewAllowadd) <> ewAllowadd) jumpToPage($whichBack);
// get action
$a = @$_POST["a"];
$x_errorText = @$_POST["errorText"];
$x_fieldFocus = @$_POST["fieldFocus"];
if (empty($a))
	{
	$key = @$_GET["key"];
	$x_bportal_id = $key;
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
		$strSQL = "SELECT * FROM " . viewModulParam($modulSelect,"mainTable") . " WHERE " . $sqlKey;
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
			shareFromTable();
			}
		db_free_result($rs);
		break;
	case "A": // add

		// get the form values
		$x_name = @$_POST["x_name"];
		$x_bportal_id = @$_POST["x_bportal_id"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// name
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`name`"] = $theValue;
			shareFieldConv();			

			// bportal_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bportal_id) : $x_bportal_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bportal_id`"] = $theValue;

			// partner_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_partner_id) : $_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`partner_id`"] = $theValue;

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
$htmlPage = statusHeader($modulSelect,$modulAction);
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
/*
	if (EW_this.x_pictureorig && !EW_hasValue(EW_this.x_pictureorig, "TEXT" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"pictURLErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_pictureorig";
                return true; 
	        }
*/
	if (EW_this.x_name && !EW_hasValue(EW_this.x_name, "TEXT" )) {
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"nameErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_name";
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
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" enctype=\"multipart/form-data\" method='post' name='addform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='A'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_bportal_id' value='" . htmlspecialchars(@$x_bportal_id) . "'>";
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
$htmlPage .= "<tr valign='top'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='70' maxlength='100' value='" . htmlspecialchars(@$x_name) . "'></span>&nbsp;</td>";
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
	case "x_description" : document.addform.x_description.focus();
		break;
	default : document.addform.x_name.focus();
		break;
	}
-->
</script>
