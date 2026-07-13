<?php
// Module properties
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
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
$x_topic_id = @$_POST["x_topic_id"];
$x_item_id = @$_POST["x_item_id"];
$x_name = @$_POST["x_name"];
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
		$x_topic_id = @$row["topic_id"];
		$x_item_id = @$row["item_id"];
		$x_name = @$row["name"];
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update

		// get the form values
		$x_topic_id = @$_POST["x_topic_id"];
		$x_item_id = @$_POST["x_item_id"];
		$x_name = @$_POST["x_name"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// topic_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_topic_id) : $x_topic_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`topic_id`"] = $theValue;

			// name
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`name`"] = $theValue;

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
	if (EW_this.x_name && !EW_hasValue(EW_this.x_name, "TEXT" )) {
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"nameErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_name";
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
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='center'><td valign='top'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" enctype=\"multipart/form-data\" method='post' name='editform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='U'>";
$htmlPage .= "<input type='hidden' name='key' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_topic_id' value='" . htmlspecialchars(@$x_topic_id) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2'  class='maindatabox'>";
$x_topic_id = @$_SESSION[$whichSystem.$modulSelect . "_masterkey"]; // restore master key from session
$strmassql = "SELECT ".viewModulParam($modulSelect,"topicTable").".* FROM " . viewModulParam($modulSelect,"topicTable");
$strmassql .= " WHERE ";	
$strmassql .= "(".viewModulParam($modulSelect,"topicTable").".id = " . $x_topic_id  . ")";	
$rsMas = db_query($strmassql, $conn);
if (db_num_rows($rsMas) > 0)
	{
	$rowmas = db_fetch_array($rsMas);
	$x_topicname = @$rowmas["name"];
	if (!empty($rowmas["description"]))
		{
		$x_topicname.=$descriptionSign;
		}
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"topic_idTitle")."</span></td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_topicname . "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";

	}
$htmlPage .= "<input type='hidden' name='x_topic_id' value='".htmlspecialchars(@$x_topic_id)."'>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='100' maxlength='100' value='" . htmlspecialchars(@$x_name) . "'></span>&nbsp;</td>";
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
	case "x_description" : document.editform.x_description.focus();
		break;
	default : document.editform.x_name.focus();
		break;
	}
-->
</script>
