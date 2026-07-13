<?php
$whichBack = "index.php?modulAction=list";
$x_partner_id = $_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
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
$x_parent_id = @$_POST["x_parent_id"];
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
		$x_parent_id = @$row["parent_id"];
		shareFromTable();
		db_free_result($rs);		
		break;
	case "U": // update
		// get the form values
		$x_name = @$_POST["x_name"];
		$x_parent_id = @$_POST["x_parent_id"];
		shareFromPost();
		if (!empty($x_parent_id))
			{
			$x_tree_id = "";
			$parentSQL = "SELECT * FROM " . $modulSelect . " WHERE id=".$x_parent_id;
			$parentrs = db_query($parentSQL, $conn);
			if ($parentrs && $parentrow = db_fetch_array($parentrs))
				{
				$x_tree_id .= $parentrow["tree_id"];
				}
			$x_tree_id .= $x_id."#";
			}
		else
			{
			$x_tree_id = $x_id."#";
			}
		db_free_result($parentrs);
		// Duplicate controll
		$strSQL = "SELECT * FROM " . $modulSelect;
		$strSQL .= " WHERE name='" . $x_name . "'";
		$strSQL .= " AND parent_id='" . $x_parent_id . "'";
		$strSQL .= " AND id!='" . $x_id . "'";
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) != 0) 
			{	
			$x_errorText = viewModulParam($modulSelect,"duplicateErrMsg");
			$x_fieldFocus = "x_name";
			}
		db_free_result($rs);
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array

			// tree_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_tree_id) : $x_tree_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`tree_id`"] = $theValue;

			// name
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_name) : $x_name;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`name`"] = $theValue;

			// parent_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_parent_id) : $x_parent_id;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "0";
			$fieldList["`parent_id`"] = $theValue;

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
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"nameTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_name' size='70' maxlength='100' value='" . htmlspecialchars(@$x_name) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"parent_idTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'>";
$htmlPage .= "<table border='0' cellspacing='0' cellpadding='0'><tr><td>";
$htmlPage .= "<td><span class='phpmaker'>";
if (empty($x_parent_id))
	{
	$x_parent_id = 0;
	} // set default value
$x_parent_idList = "<select name=\"x_parent_id\"><option value=\"\">----------</option>";
$cbo_x_parent_id_js = ""; // initialise
$sqlwrk = "SELECT * FROM " . $modulSelect . " WHERE id!=".$x_id;
$rswrk = db_query($sqlwrk, $conn);
if ($rswrk)
	{
	$rowcntwrk = 0;
	while ($datawrk = db_fetch_array($rswrk))
		{
		$x_parent_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
		if ($datawrk["id"] == @$x_parent_id)
			{
			$x_parent_idList .= " selected";
			}
		$x_parent_idList .= ">" . $datawrk["name"] . "</option>";
		$rowcntwrk++;
		}
	}
db_free_result($rswrk);
$x_parent_idList .= "</select>";
$htmlPage .= $x_parent_idList;
$htmlPage .= "</span>&nbsp;&nbsp;</td>";
$htmlPage .= "<td>";
$htmlPage .= "</td></tr></table></td>";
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
	default : document.editform.x_name.focus();
		break;
	}
-->
</script>
