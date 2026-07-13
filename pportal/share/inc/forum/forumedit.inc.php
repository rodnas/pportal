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
$x_moderated = @$_POST["x_moderated"];
$x_automoderated = @$_POST["x_automoderated"];
shareFromPost();
switch ($a)
	{
	case "I": // get a record to display
		$tkey = "" . $key . "";
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE id=" . $tkey;
		$rs = db_query($strSQL,$conn) or die(db_error());
		if (!($row = db_fetch_array($rs)))
			{
			jumpToPage($whichBack);
			}

		// get the field contents
		$x_topic_id = @$row["topic_id"];
		$x_quote = @$row["quote"];
		$x_moderated = @$row["moderated"];
		$x_automoderated = @$row["automoderated"];
		$x_answer_user_id = @$row["answer_user_id"];
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update
		$tkey = "" . $key . "";

		// get the form values
		$x_topic_id = @$_POST["x_topic_id"];
		$x_quote = @$_POST["x_quote"];
		$x_moderated = @$_POST["x_moderated"];
		$x_automoderated = @$_POST["x_automoderated"];
		$x_answer_user_id = @$_POST["x_answer_user_id"];
		$x_base_id = @$_POST["x_id"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array
			$w_actual_datetime = db_actual_datetime();

			// moderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_moderated) : $x_moderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["moderated"] = $theValue;

			// automoderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_automoderated) : $x_automoderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["automoderated"] = $theValue;

			// base_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_base_id) : $x_base_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["base_id"] = $theValue;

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
			$updateSQL .= " WHERE id=".$tkey;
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
	if (EW_this.x_topic_id && !EW_hasValue(EW_this.x_topic_id, "SELECT" ))
		{
		document.editform.errorText.value = "<?php echo viewModulParam($modulSelect,"topic_idErrMsg"); ?>";
		document.editform.fieldFocus.value = "x_topic_id";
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
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='editform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='U'>";
$htmlPage .= "<input type='hidden' name='key' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_topic_id' value='" . $x_topic_id . "'>";
$htmlPage .= "<input type='hidden' name='x_quote' value='" . $x_quote . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_user_id' value='" . $x_answer_user_id . "'>";
$htmlPage .= "<table width='100%' border='0' cellspacing='1' cellpadding='2'>";
if ($x_errorText !== NULL && $x_errorText !== "")
	{
	$htmlPage .= "<tr align='center'>";
	$htmlPage .= "<td bgcolor ='#CCCCCC' style='border-style:groove;border-color:red;border-width:thin;'><font color='red' class='phpmaker'><strong>" . $x_errorText . "&nbsp;</strong></font></td>";
	$htmlPage .= "</tr>";
	}
$htmlPage .= "<tr align='center'>";
$htmlPage .= "<td valign='top'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"insert_user_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
$x_shortname = "";
$x_email = null;
$x_website = null;
if (!is_null($x_insert_user_id)) 
	{
	$sqlwrk = "SELECT * FROM users ";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_insert_user_id;
	if ($sqlwrk_where <> "" ) 
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
		{
		$x_shortname = $rowwrk["shortname"];
		$x_email = $rowwrk["email"];
		$x_website = $rowwrk["website"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_shortname;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"topic_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if (!is_null($x_topic_id))
	{
	$sqlwrk = "SELECT id, name FROM " . $modulSelect . "_topic";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_topic_id;
	if ($sqlwrk_where <> "" )
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk))
		{
		$x_topic_id = $rowwrk["name"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_topic_id;
$htmlPage .= "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
if (!empty($x_quote))
	{
	if (!is_null($x_answer_user_id)) 
		{
		$sqlwrk = "SELECT * FROM users";
		$sqlwrk_where = "";
		$sqlwrk_where .= "id = " . $x_answer_user_id;
		if ($sqlwrk_where <> "" ) 
			{
			$sqlwrk .= " WHERE " . $sqlwrk_where;
			}
		$rswrk = db_query($sqlwrk,$conn);
		if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
			{
			$x_answer_user_id = $rowwrk["shortname"];
			}
		db_free_result($rswrk);
		}
	$htmlPage .= "<tr valign='top'>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"quoteTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'>";
	$htmlPage .= "<table border=0 width='100%' cellspacing='1' cellpadding='2'>";
	$htmlPage .= "<tr height='30' class='color2' valign='top' align='left'>";
	$htmlPage .= "<td width='10'></td>";
	$htmlPage .= "<td align='left' style='border-style:groove;border-color:#000000;border-width:thin'>";
	$htmlPage .= "<span class='phpmaker'><i>".viewModulParam($modulSelect,"quoteTitle").":</i><b>&nbsp;".$x_answer_user_id."</b><br><br>" . htmlspecialchars(@$x_quote) . "</span></td>";
	$htmlPage .= "<td width='10'></td>";
	$htmlPage .= "</tr></table></td>";
	$htmlPage .= "</tr>";
	}
include ($sharePath."sharefieldinput.php");
footer("edit");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch(document.editform.fieldFocus.value)
	{
	case "x_description" : document.editform.x_description.focus();
		break;
	default : document.editform.x_topic_id.focus();
		break;
	}
-->
</script>
