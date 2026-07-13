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
			$x_target_user_id = @$row["insert_user_id"];
			$x_answer_id = @$row["id"];
			$x_subject = @$row["subject"];
			$x_is_read = @$row["is_read"];
			$x_is_read_datetime = @$row["is_read_datetime"];
			shareFromTable();
			$x_predescription = $x_description;
			$x_description = "";
			}
		db_free_result($rs);
		if ($x_is_read == 0 || is_null($x_is_read))
			{
			$updateSQL = "UPDATE " . $modulSelect . " SET ";
			$updateSQL .= "is_read = 1,";			
			$updateSQL .= "is_read_datetime = ".db_actual_datetime();
			$updateSQL .= " WHERE " .$sqlKey;
		  	$rs = db_query($updateSQL, $conn); // or die(db_error());
			}
		break;
	case "A": // add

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

			// x_answer_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes(x_answer_id) : $x_answer_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["answer_id"] = $theValue;

			// subject
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_subject) : $x_subject;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["subject"] = $theValue;

			shareFieldConv();			

			// insert into database
			$strSQL = "INSERT INTO " . $modulSelect . " (";
			$strSQL .= implode(",", array_keys($fieldList));
			$strSQL .= ") VALUES (";
			$strSQL .= implode(",", array_values($fieldList));
			$strSQL .= ")";
		 	db_query($strSQL, $conn); // or die(db_error());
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
	if (EW_this.x_target_user_id && !EW_hasValue(EW_this.x_target_user_id, "TEXT" )) {
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"target_user_idErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_target_user_id";
                return true; 
	        }
	if (EW_this.x_subject && !EW_hasValue(EW_this.x_subject, "TEXT" ))
		{
		document.addform.errorText.value = "<?php echo viewModulParam($modulSelect,"subjectErrMsg"); ?>";
		document.addform.fieldFocus.value = "x_subject";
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
$htmlPage .= "<input type='hidden' name='x_answer_id' value='" . htmlspecialchars(@$x_answer_id) . "'>";
$htmlPage .= "<input type='hidden' name='x_predescription' value='" . htmlspecialchars(@$x_predescription) . "'>";
$htmlPage .= "<table border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"target_user_idTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'>";
$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
$htmlPage .= "<td><span class='phpmaker'>";
if (empty($x_answer_id))
	{
	if (empty($x_target_user_id))
		{
		$x_target_user_id = 0;
		} // set default value
	$x_target_user_idList = "<select name=\"x_target_user_id\"><option value=\"\">----------</option>";
	$cbo_x_target_user_id_js = ""; // initialise
	$sqlwrk = "SELECT id, shortname FROM users WHERE id != ".$_SESSION[$whichSystem . "status_UserID"];
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk)
		{
		$rowcntwrk = 0;
		while ($datawrk = db_fetch_array($rswrk))
			{
			$x_target_user_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
			if ($datawrk["id"] == @$x_target_user_id)
				{
				$x_target_user_idList .= " selected";
				}
			$x_target_user_idList .= ">" . $datawrk["shortname"] . "</option>";
			$rowcntwrk++;
			}
		}
	db_free_result($rswrk);
	$x_target_user_idList .= "</select>";
	$htmlPage .= $x_target_user_idList;
	$htmlPage .= "</span>&nbsp;&nbsp;</td>";
	$htmlPage .= "<td>";
	$htmlPage .= "</td></tr></table></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr height='25'>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"subjectTitle")." *</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_subject' size='52' maxlength='50' value='" . htmlspecialchars(@$x_subject) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
else
	{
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
	$htmlPage .= "<td class='color6'><span class='phpmaker'>&nbsp;=>&nbsp;" . htmlspecialchars(@$x_subject) . "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	if (!empty($x_predescription))
		{
		$htmlPage .= "<tr valign='top'>";
		$htmlPage .= "<td colspan=2 class='color6' align='left' style='border-style:groove;border-color:#000000;border-width:thin'>";
		$htmlPage .= "<span class='phpmaker'><i>".viewModulParam($modulSelect,"answerTitle").":</i><b><br>&nbsp;" . htmlspecialchars(@$x_predescription) . "</span></td>";
		$htmlPage .= "</tr>";
		}
	}
include ($sharePath."sharefieldinput.php");
footer("add");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.addform.fieldFocus.value)
	{
	case "x_target_user_id" : document.addform.x_target_user_id.focus();
		break;
	case "x_subject" : document.addform.x_subject.focus();
		break;
	case "x_description" : document.addform.x_description.focus();
		break;
	default : document.addform.x_name.focus();
		break;
	}
-->
</script>
