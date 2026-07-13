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
$x_target_user_id = @$_POST["x_target_user_id"];
$x_subject = @$_POST["x_subject"];
$x_is_read = @$_POST["x_is_read"];;
$x_is_read_datetime = @$_POST["x_is_read_datetime"];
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
		$x_target_user_id = @$row["target_user_id"];
		$x_answer_id = @$row["answer_id"];
		$x_subject = @$row["subject"];
		$x_is_read = @$row["is_read"];
		$x_is_read_datetime = @$row["is_read_datetime"];
		shareFromTable();
		db_free_result($rs);
		break;
	case "U": // update
		$tkey = "" . $key . "";

		// get the form values
		$x_target_user_id = @$_POST["x_target_user_id"];
		$x_answer_id = @$_POST["x_answer_id"];
		$x_subject = @$_POST["x_subject"];
		$x_is_read = 0;
		$x_is_read_datetime = @$_POST["x_is_read_datetime"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// x_target_user_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes(x_target_user_id) : $x_target_user_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["target_user_id"] = $theValue;

			// subject
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_subject) : $x_subject;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["subject"] = $theValue;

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
	if (EW_this.x_target_user_id && !EW_hasValue(EW_this.x_target_user_id, "TEXT" )) {
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"target_user_idErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_target_user_id";
                return true; 
	        }
	if (EW_this.x_subject && !EW_hasValue(EW_this.x_subject, "TEXT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"subjectErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_subject";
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
$htmlPage .= "<input type='hidden' name='key' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_id' value='" . htmlspecialchars(@$x_answer_id) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";

$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"target_user_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'>";
$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
$htmlPage .= "<td><span class='phpmaker'>";
$htmlPage .= "<input type='hidden' name='x_target_user_id' value='" . htmlspecialchars(@$x_target_user_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_subject' value='" . htmlspecialchars(@$x_subject) . "'>";
$sqlwrk = "SELECT id, shortname FROM users";
$sqlwrk_where = "";
$sqlwrk_where .= "id = " . $x_target_user_id;
if ($sqlwrk_where <> "" )
	{
	$sqlwrk .= " WHERE " . $sqlwrk_where;
	}
$rswrk = db_query($sqlwrk, $conn);
$x_target_user_name = "";
if ($rswrk && $rowwrk = db_fetch_array($rswrk))
	{
	$x_target_user_name = $rowwrk["shortname"];
	}
db_free_result($rswrk);
$htmlPage .= $x_target_user_name;
$htmlPage .= "</span>&nbsp;&nbsp;</td>";
$htmlPage .= "<td>";
$htmlPage .= "</td></tr></table></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr height='25'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"subjectTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if (!empty($x_answer_id))
	{
	$htmlPage .= "=>&nbsp";
	}
$htmlPage .= htmlspecialchars(@$x_subject) . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
include ($sharePath."sharefieldinput.php");
footer("delete");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.editform.fieldFocus.value)
	{
	case "x_target_user_id" : document.editform.x_target_user_id.focus();
		break;
	case "x_subject" : document.editform.x_subject.focus();
		break;
	case "x_description" : document.editform.x_description.focus();
		break;
	default : document.editform.x_target_user_id.focus();
		break;
	}
-->
</script>
