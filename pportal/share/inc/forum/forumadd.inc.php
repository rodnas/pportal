<?php
// Module properties
$whichBack = "index.php?modulSelect=".viewModulParam($modulSelect,"prevmodul")."&modulAction=list";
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
			$x_topic_id = @$row["topic_id"]; 
			$x_quote = @$row["description"];
			$x_moderated = @$row["moderated"]; 
			$x_automoderated = @$row["automoderated"]; 
			$x_answer_user_id = @$row["insert_user_id"];
			$x_answer_id = @$row["id"];
			if (!is_null(@$row["base_id"]))
				$x_base_id = @$row["base_id"];
			else
				$x_base_id = @$row["id"];
			shareFromTable();
			$x_description = "";
			}
		db_free_result($rs);
		break;
	case "A": // add

		// get the form values
		$x_topic_id = @$_POST["x_topic_id"];
		$x_quote = @$_POST["x_quote"];
		$x_moderated = @$_POST["x_moderated"];
		$x_automoderated = @$_POST["x_automoderated"];
		$x_answer_user_id = @$_POST["x_answer_user_id"];
		$x_answer_id = @$_POST["x_answer_id"];
		$x_base_id = @$_POST["x_base_id"];
		shareFromPost();
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array
			$w_actual_datetime = db_actual_datetime();

			// topic_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_topic_id) : $x_topic_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["topic_id"] = $theValue;

			// quote
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_quote) : $x_quote;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["quote"] = $theValue;

			// moderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_moderated) : $x_moderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["moderated"] = $theValue;

			// automoderated
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_automoderated) : $x_automoderated;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["automoderated"] = $theValue;

			// answer_user_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_answer_user_id) : $x_answer_user_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["answer_user_id"] = $theValue;

			// answer_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_answer_id) : $x_answer_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["answer_id"] = $theValue;

			// base_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_base_id) : $x_base_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["base_id"] = $theValue;

			shareFieldConv();			

			// insert into database
			$strSQL = "INSERT INTO " . $modulSelect . " (";
			$strSQL .= implode(",", array_keys($fieldList));
			$strSQL .= ") VALUES (";
			$strSQL .= implode(",", array_values($fieldList));
			$strSQL .= ")";
		 	db_query($strSQL, $conn) or die(db_error());
			$updateSQL = "UPDATE " . $modulSelect . " SET ";
			$updateSQL .= "answer_id = id, base_id = id";			
			$updateSQL .= " WHERE answer_id IS NULL OR answer_id='0'";
		  	$rs = db_query($updateSQL, $conn); // or die(db_error())
			$updateSQL = "UPDATE " . $modulSelect . "_topic SET ";
			$updateSQL .= "modify_user_id = ".@$_SESSION[$whichSystem . "status_UserID"]. ",";			
			$updateSQL .= "modify_datetime = ".$w_actual_datetime;			
			$updateSQL .= " WHERE id= '".$x_topic_id."'";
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
	if (EW_this.x_topic_id && !EW_hasValue(EW_this.x_topic_id, "SELECT" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"topic_idErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_topic_id";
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
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='addform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='A'>";
$htmlPage .= "<input type='hidden' name='x_id' value='" . htmlspecialchars(@$x_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_user_id' value='" . htmlspecialchars(@$x_answer_user_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_answer_id' value='" . htmlspecialchars(@$x_answer_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_base_id' value='" . htmlspecialchars(@$x_base_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_quote' value='" . htmlspecialchars(@$x_quote) . "'>";
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
if ($x_errorText !== NULL && $x_errorText !== "")
	{
	$htmlPage .= "<tr align='center'>";
	$htmlPage .= "<td bgcolor ='#CCCCCC' style='border-style:groove;border-color:red;border-width:thin;'><font color='red' class='phpmaker'><strong>" . $x_errorText . "&nbsp;</strong></font></td>";
	$htmlPage .= "</tr>";
	}
$htmlPage .= "<tr>";
$htmlPage .= "<td align='center' valign='top'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"insert_user_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>&nbsp;<b>";
$x_insert_user_id = @$_SESSION[$whichSystem . "status_UserID"];
$x_insert_user_name = "";
if (!is_null($x_insert_user_id)) 
	{
	$sqlwrk = "SELECT * FROM users";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_insert_user_id;
	if ($sqlwrk_where <> "" ) 
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk,$conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
		{
		$x_insert_user_name = $rowwrk["shortname"];
		}
	db_free_result($rswrk);
	}
$htmlPage .= $x_insert_user_name;
$htmlPage .= "</b></span></td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"topic_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'>";
if (@$_SESSION[$whichSystem.$modulSelect . "_masterkey"] <> "")
	{
	$x_topic_id = $_SESSION[$whichSystem.$modulSelect . "_masterkey"];
	$o_x_topic_id = $x_topic_id;
	if ($x_topic_id != NULL)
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
	$htmlPage .= "<span class='phpmaker'>&nbsp;".$x_topic_id."</span>";
	$htmlPage .= "<input type='hidden' name='x_topic_id' value='".htmlspecialchars(@$o_x_topic_id)."'>";
	}
else
	{
	$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
	$htmlPage .= "<td><span class='phpmaker'>";
	if (empty($x_topic_id))
		{
		$x_topic_id = 0;
		} // set default value
	$x_topic_idList = "<select name=\"x_topic_id\"><option value=\"\">----------</option>";
	$cbo_x_topic_id_js = ""; // initialise
	$sqlwrk = "SELECT id, name FROM " . $which_modul . "_topic";
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk)
		{
		$rowcntwrk = 0;
		while ($datawrk = db_fetch_array($rswrk))
			{
			$x_topic_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
			if ($datawrk["id"] == @$x_topic_id)
				{
				$x_topic_idList .= " selected";
				}
			$x_topic_idList .= ">" . $datawrk["name"] . "</option>";
			$rowcntwrk++;
			}
		}
	db_free_result($rswrk);
	$x_topic_idList .= "</select>";
	$htmlPage .= $x_topic_idList;
	$htmlPage .= "</span>&nbsp;&nbsp;</td>";
	$htmlPage .= "<td>";
	$htmlPage .= "</td></tr></table></td>";
	}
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
	$htmlPage .= "<tr class='color6' valign='top' align='left'>";
	$htmlPage .= "<td width='10'></td>";
	$htmlPage .= "<td align='left' style='border-style:groove;border-color:#000000;border-width:thin'>";
	$htmlPage .= "<span class='phpmaker'><i>".viewModulParam($modulSelect,"quoteTitle").":</i><b>&nbsp;".htmlspecialchars($x_answer_user_id)."</b><br>" . textWrapper(@$x_quote) . "</span></td>";
	$htmlPage .= "<td width='10'></td>";
	$htmlPage .= "</tr></table></td>";
	$htmlPage .= "</tr>";
	}
include ($sharePath."sharefieldinput.php");
footer("add");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.addform.fieldFocus.value)
	{
	case "x_topic_id" : document.addform.x_topic_id.focus();
		break;
	case "x_description" : document.addform.x_description.focus();
		break;
	default : document.addform.x_topic_id.focus();
		break;
	}
-->
</script>
