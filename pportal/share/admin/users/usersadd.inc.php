<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowadd) <> ewAllowadd) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);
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
		$strSQL .= " AND (id = " . @$_SESSION[$whichSystem . "status_UserID"] . " OR group_id > " . @$_SESSION[$whichSystem . "status_UserLevel"] . ")";
		$rs = db_query($strSQL, $conn);
		if (db_num_rows($rs) == 0)
			{
			jumpToPage($whichBack);
			}
		else
			{
			$row = db_fetch_array($rs);

			// get the field contents
			$x_id = @$row["id"];
			$x_shortname = @$row["shortname"];
			$x_password = @$row["password"];
			$x_password2 = @$row["password"];
			$x_group_id = @$row["group_id"];
			$x_email = @$row["email"];
			$x_website = @$row["website"];
			$x_surname = @$row["surname"];
			$x_forename = @$row["forename"];
			$x_country = @$row["country"];
			$x_zipcode = @$row["zipcode"];
			$x_city = @$row["city"];
			$x_address = @$row["address"];
			$x_phone = @$row["phone"];
			$x_cellphone = @$row["cellphone"];
			$x_newsletter = @$row["newsletter"];
			$x_carry_surname = @$row["carry_surname"];
			$x_carry_forename = @$row["carry_forename"];
			$x_carry_country = @$row["carry_country"];
			$x_carry_zipcode = @$row["carry_zipcode"];
			$x_carry_city = @$row["carry_city"];
			$x_carry_address = @$row["carry_address"];
			$x_bill_surname = @$row["bill_surname"];
			$x_bill_forename = @$row["bill_forename"];
			$x_bill_country = @$row["bill_country"];
			$x_bill_zipcode = @$row["bill_zipcode"];
			$x_bill_city = @$row["bill_city"];
			$x_bill_address = @$row["bill_address"];
			$x_record = @$row["record"];
			$x_lang_id = @$row["lang_id"];
			$x_active = @$row["active"]; 
			$x_insert_user_id = @$row["insert_user_id"]; 
			$x_insert_datetime = @$row["insert_datetime"]; 
			$x_modify_user_id = @$row["moidify_user_id"]; 
			$x_modify_datetime = @$row["modify_datetime"]; 
			$x_visitcounter = @$row["visitcounter"];
			$x_lastvisit = @$row["lastvisit"];
			}
		db_free_result($rs);
		break;
	case "A": // add

		// get the form values
		$x_id = @$_POST["x_id"];
		$x_shortname = @$_POST["x_shortname"];
		$x_password = @$_POST["x_password"];
		$x_password2 = @$_POST["x_password2"];
		$x_group_id = @$_POST["x_group_id"];
		$x_email = @$_POST["x_email"];
		$x_website = @$_POST["x_website"];
		$x_surname = @$_POST["x_surname"];
		$x_forename = @$_POST["x_forename"];
		$x_country = @$_POST["x_country"];
		$x_zipcode = @$_POST["x_zipcode"];
		$x_city = @$_POST["x_city"];
		$x_address = @$_POST["x_address"];
		$x_phone = @$_POST["x_phone"];
		$x_cellphone = @$_POST["x_cellphone"];
		$x_newsletter = @$_POST["x_newsletter"];
		$x_carry_surname = @$_POST["x_carry_surname"];
		$x_carry_forename = @$_POST["x_carry_forename"];
		$x_carry_country = @$_POST["x_carry_country"];
		$x_carry_zipcode = @$_POST["x_carry_zipcode"];
		$x_carry_city = @$_POST["x_carry_city"];
		$x_carry_address = @$_POST["x_carry_address"];
		$x_bill_surname = @$_POST["x_bill_surname"];
		$x_bill_forename = @$_POST["x_bill_forename"];
		$x_bill_country = @$_POST["x_bill_country"];
		$x_bill_zipcode = @$_POST["x_bill_zipcode"];
		$x_bill_city = @$_POST["x_bill_city"];
		$x_bill_address = @$_POST["x_bill_address"];
		$x_lang_id = @$_POST["x_lang_id"];
		$x_active = @$_POST["x_active"];
		$x_insert_user_id = @$_POST["x_insert_user_id"];
		$x_insert_datetime = @$_POST["x_insert_datetime"];
		$x_modify_user_id = @$_POST["x_modify_user_id"];
		$x_modify_datetime = @$_POST["x_modify_datetime"];
		$x_visitcounter = @$_POST["x_visitcounter"];
		$x_lastvisit = @$_POST["x_lastvisit"];

		// Duplicate controll
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE shortname='" . $x_shortname . "'";
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) != 0) 
			{	
			$x_errorText = "Már van ilyen felhasználó!";
			$x_fieldFocus = "x_shortname";
			}
		if ($x_errorText == 'NULL' || $x_errorText == "")		
			{
			// add the values into an array
			// shortname
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_shortname) : $x_shortname;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`shortname`"] = $theValue;

			// password
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_password) : $x_password;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`password`"] = $theValue;

			// group_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_group_id) : $x_group_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`group_id`"] = $theValue;

			// email
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_email) : $x_email;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`email`"] = $theValue;

			// website
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_website) : $x_website;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`website`"] = $theValue;

			// surname
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_surname) : $x_surname;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`surname`"] = $theValue;

			// forename
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_forename) : $x_forename;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`forename`"] = $theValue;

			// country
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_country) : $x_country;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`country`"] = $theValue;

			// zipcode
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_zipcode) : $x_zipcode;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`zipcode`"] = $theValue;

			// city
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_city) : $x_city;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`city`"] = $theValue;

			// address
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_address) : $x_address;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`address`"] = $theValue;

			// phone
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_phone) : $x_phone;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`phone`"] = $theValue;

			// cellphone
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_cellphone) : $x_cellphone;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`cellphone`"] = $theValue;

			// newsletter
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_newsletter) : $x_newsletter;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`newsletter`"] = $theValue;

			// carry_surname
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_surname) : $x_carry_surname;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_surname`"] = $theValue;

			// carry_forename
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_forename) : $x_carry_forename;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_forename`"] = $theValue;

			// carry_country
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_country) : $x_carry_country;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_country`"] = $theValue;

			// carry_zipcode
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_zipcode) : $x_carry_zipcode;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_zipcode`"] = $theValue;

			// carry_city
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_city) : $x_carry_city;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_city`"] = $theValue;

			// carry_address
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_carry_address) : $x_carry_address;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`carry_address`"] = $theValue;

			// bill_surname
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_surname) : $x_bill_surname;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_surname`"] = $theValue;

			// bill_forename
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_forename) : $x_bill_forename;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_forename`"] = $theValue;

			// bill_country
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_country) : $x_bill_country;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_country`"] = $theValue;

			// bill_zipcode
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_zipcode) : $x_bill_zipcode;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_zipcode`"] = $theValue;

			// bill_city
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_city) : $x_bill_city;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_city`"] = $theValue;

			// bill_address
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_bill_address) : $x_bill_address;
			$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
			$fieldList["`bill_address`"] = $theValue;

			// lang_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_lang_id) : $x_lang_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`lang_id`"] = $theValue;

			// active
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_active) : $x_active;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`active`"] = $theValue;

			// insert_user_id
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_insert_user_id) : $x_insert_user_id;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`insert_user_id`"] = $theValue;

			// insert_datetime
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_insert_datetime) : $x_insert_datetime;
			$theValue = ($theValue != "") ? " '" . ConvertDateToMysqlFormat($theValue) . "'" : "NULL";
			$fieldList["`insert_datetime`"] = $theValue;

			// visitcounter
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_visitcounter) : $x_visitcounter;
			$theValue = ($theValue != "") ? intval($theValue) : "NULL";
			$fieldList["`visitcounter`"] = $theValue;

			// lastvisit
			$theValue = (!get_magic_quotes_gpc()) ? addslashes($x_lastvisit) : $x_lastvisit;
			$theValue = ($theValue != "") ? " '" . ConvertDateToMysqlFormat($theValue) . "'" : "NULL";
			$fieldList["`lastvisit`"] = $theValue;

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
function carryfill()
	{
	if (document.addform.x_carry.value==0)
		{
		document.addform.x_carry.value = 1;
		document.addform.x_carry_surname.value = document.addform.x_surname.value;
		document.addform.x_carry_forename.value = document.addform.x_forename.value;
		document.addform.x_carry_country.value = document.addform.x_country.value;
		document.addform.x_carry_zipcode.value = document.addform.x_zipcode.value;
		document.addform.x_carry_city.value = document.addform.x_city.value;
		document.addform.x_carry_address.value = document.addform.x_address.value;
		}
	else
		{
		document.addform.x_carry.value = 0;
		document.addform.x_carry_surname.value = '';
		document.addform.x_carry_forename.value = '';
		document.addform.x_carry_country.value = '';
		document.addform.x_carry_zipcode.value = '';
		document.addform.x_carry_city.value = '';
		document.addform.x_carry_address.value = '';
		}
	}

function billfill()
	{
	if (document.addform.x_bill.value==0)
		{
		document.addform.x_bill.value = 1;
		document.addform.x_bill_surname.value = document.addform.x_carry_surname.value;
		document.addform.x_bill_forename.value = document.addform.x_carry_forename.value;
		document.addform.x_bill_country.value = document.addform.x_carry_country.value;
		document.addform.x_bill_zipcode.value = document.addform.x_carry_zipcode.value;
		document.addform.x_bill_city.value = document.addform.x_carry_city.value;
		document.addform.x_bill_address.value = document.addform.x_carry_address.value;
		}
	else
		{
		document.addform.x_bill.value = 0;
		document.addform.x_bill_surname.value = '';
		document.addform.x_bill_forename.value = '';
		document.addform.x_bill_country.value = '';
		document.addform.x_bill_zipcode.value = '';
		document.addform.x_bill_city.value = '';
		document.addform.x_bill_address.value = '';
		}
	}

function  EW_checkMyForm(EW_this)
	{
	if (EW_this.x_shortname && !EW_hasValue(EW_this.x_shortname, "TEXT" ))
		{
		document.addform.errorText.value = "Üres Felhasználói név!";
		document.addform.fieldFocus.value = "x_shortname";
		return true; 
	        }
	if (EW_this.x_password && !EW_hasValue(EW_this.x_password, "PASSWORD" ))
		{
		document.addform.errorText.value = "Üres Jelszó!";
		document.addform.fieldFocus.value = "x_password";
		return true;
	        }
	if (EW_this.x_password2 && !EW_hasValue(EW_this.x_password2, "PASSWORD" ))
		{
		document.addform.errorText.value = "Üres Jelszó megerõsítése!";
		document.addform.fieldFocus.value = "x_password2";
		return true;
	        }
	if (EW_this.x_password.value != EW_this.x_password2.value)
		{
		document.addform.errorText.value = "Hibás Jelszó megerõsítés!";
		document.addform.fieldFocus.value = "x_password2";
		return true;
	        }
	if (EW_this.x_email && !EW_hasValue(EW_this.x_email, "TEXT" ))
		{
		document.addform.errorText.value = "Üres E-mail!";
		document.addform.fieldFocus.value = "x_email";
		return true; 
	        }
	if (EW_this.x_email && !EW_checkemail(EW_this.x_email.value))
		{
		document.addform.errorText.value = "Hibás E-mail!";
		document.addform.fieldFocus.value = "x_email";
	        return true; 
	        }
	/*
	if (EW_this.x_lang_id && !EW_hasValue(EW_this.x_lang_id, "SELECT" ))
		{
		document.addform.errorText.value = "Hibás Nyelv!";
		document.addform.fieldFocus.value = "x_lang_id";
	        return true; 
	        }
	*/
	document.addform.errorText.value = "";
	document.addform.fieldFocus.value = "";
	return true;
	}
// end JavaScript -->
</script>
<?php
$htmlPage .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr align='center'>";
$htmlPage .= "<td valign='top' align='center'>";
$htmlPage .= "<form onSubmit=\"return EW_checkMyForm(this);\" method='post' name='addform'>";
$htmlPage .= "<input type='hidden' name='errorText' value='" . $x_errorText . "'>";
$htmlPage .= "<input type='hidden' name='fieldFocus' value='" . $x_fieldFocus . "'>";
$htmlPage .= "<input type='hidden' name='a' value='A'>";
$htmlPage .= "<input type='hidden' name='x_lang_id' value='" . @$_SESSION[$whichSystem . "status_UserLangID"] . "'>";
$htmlPage .= "<input type='hidden' name='x_active' value='1'>";
$htmlPage .= "<input type='hidden' name='x_insert_user_id' value='" . @$_SESSION[$whichSystem . "status_UserID"] . "'>";
$htmlPage .= "<input type='hidden' name='x_insert_datetime' value='" . date('Y.m.d H:i:s<br>',time()) . "'>";
$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"shortnameTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_shortname' size='22' maxlength='20' value='" . htmlspecialchars(@$x_shortname) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"passwordTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='password' name='x_password' value='" . @$x_password . "' size=22 maxlength=20></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"password2Title")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='password' name='x_password2' value='" . @$x_password2 . "' size=22 maxlength=20></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"emailTitle")." *</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_email' size='50' maxlength='50' value='" . htmlspecialchars(@$x_email) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"websiteTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_website' size='50' maxlength='50' value='" . htmlspecialchars(@$x_website) . "'></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"levelTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if (empty($x_group_id))
	{
	$x_group_id = 0;
	} // set default value
$x_group_idList = "<select name=\"x_group_id\"><option value=\"\">----------</option>";
$cbo_x_group_id_js = ""; // initialise
$sqlwrk = "SELECT id, name FROM groups WHERE id>=".@$_SESSION[$whichSystem . "status_UserLevel"];
$rswrk = db_query($sqlwrk, $conn);
if ($rswrk)
	{
	$rowcntwrk = 0;
	while ($datawrk = db_fetch_array($rswrk))
		{
		$x_group_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
		if ($datawrk["id"] == @$x_group_id)
			{
			$x_group_idList .= " selected";
			}
		$x_group_idList .= ">" . $datawrk["name"] . "</option>";
		$rowcntwrk++;
		}
	}
db_free_result($rswrk);
$x_group_idList .= "</select>";
$htmlPage .= $x_group_idList;
$htmlPage .= "</span>&nbsp;&nbsp;</td>";
$htmlPage .= "</tr>";
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{ // system admin 
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"lang_idTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>";
	if (empty($x_lang_id))
		{
		$x_lang_id = 0;
		} // set default value
	$x_lang_idList = "<select name=\"x_lang_id\">";
	$cbo_x_lang_id_js = ""; // initialise
	$sqlwrk = "SELECT id, name FROM language";
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk)
		{
		$rowcntwrk = 0;
		while ($datawrk = db_fetch_array($rswrk))
			{
			$x_lang_idList .= "<option value=\"" . htmlspecialchars($datawrk["id"]) . "\"";
			if ($datawrk["id"] == @$x_lang_id)
				{
				$x_lang_idList .= " selected";
				}
			$x_lang_idList .= ">" . $datawrk["name"] . "</option>";
			$rowcntwrk++;
			}
		}
	db_free_result($rswrk);
	$x_lang_idList .= "</select>";
	$htmlPage .= $x_lang_idList;
	$htmlPage .= "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
else
	{
	$htmlPage .= "<input type='hidden' name='x_lang_id' value='" . @$_SESSION[$whichSystem . "status_UserLangID"] . "'>";
	}
if ((modulPermission(viewModul("basket","name")) & ewAllowview) == ewAllowview)
	{
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td align='center' colspan='2' bgcolor ='#CCCCCC' style='border-style:solid;groove;border-color:#000066;border-width:thin'><font color='#000066' class='phpmaker'><strong>".viewModulParam($modulSelect,"users_ordersTitle")."</strong></font></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"surnameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_surname' size='60' maxlength='60' value='" . htmlspecialchars(@$x_surname) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"forenameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_forename' size='60' maxlength='60' value='" . htmlspecialchars(@$x_forename) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"countryTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_country' size='60' maxlength='60' value='" . htmlspecialchars(@$x_country) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"zipcodeTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_zipcode' size='6' maxlength='4' value='" . htmlspecialchars(@$x_zipcode) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"cityTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_city' size='40' maxlength='40' value='" . htmlspecialchars(@$x_city) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"addressTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_address' size='60' maxlength='60' value='" . htmlspecialchars(@$x_address) ."'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"phoneTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_phone' size='22' maxlength='20' value='" . htmlspecialchars(@$x_phone) ."'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"cellphoneTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_cellphone' size='22' maxlength='20' value='" . htmlspecialchars(@$x_cellphone) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"newsletterTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>";
if ($x_newsletter != 0) 
	{
	$htmlPage .= "<INPUT NAME='x_newsletter' TYPE='checkbox' CHECKED value='1'>";
	}
else
	{
	$htmlPage .= "<INPUT NAME='x_newsletter' TYPE='checkbox' value='0'>";
	}
$htmlPage .= "</td>";
$htmlPage .= "</tr>";
if ((modulPermission(viewModul("basket","name")) & ewAllowview) == ewAllowview)
	{
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td align='left' colspan='2' bgcolor ='#CCCCCC' style='border-style:solid;groove;border-color:#000066;border-width:thin'><font color='#000066' class='phpmaker'><strong>".viewModulParam($modulSelect,"users_carryTitle")."</strong></font></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr align='center'>";
	$htmlPage .= "<td colspan='2' class='color6'><span class='phpmaker'>Megegyezik Felhasználó címével";
	if ($x_carry != 0) 
		{
		$htmlPage .= "<INPUT NAME='x_carry' TYPE='checkbox' CHECKED value='1' onClick='javascript:carryfill();'>";
		}
	else
		{
		$htmlPage .= "<INPUT NAME='x_carry' TYPE='checkbox' value='0' onClick='javascript:carryfill();'>";
		}
	$htmlPage .= "</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_surnameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_surname' size='60' maxlength='60' value='" . htmlspecialchars(@$x_carry_surname) ."'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_forenameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_forename' size='60' maxlength='60' value='" . htmlspecialchars(@$x_carry_forename) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_countryTitle")."Ország</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_country' size='60' maxlength='60' value='" . htmlspecialchars(@$x_carry_country) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_zipcodeTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_zipcode' size='6' maxlength='4' value='" . htmlspecialchars(@$x_carry_zipcode) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_cityTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_city' size='40' maxlength='40' value='" . htmlspecialchars(@$x_carry_city) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_addressTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_carry_address' size='60' maxlength='60' value='" . htmlspecialchars(@$x_carry_address) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td align='left' colspan='2' bgcolor ='#CCCCCC' style='border-style:solid;groove;border-color:#000066;border-width:thin'><font color='#000066' class='phpmaker'><strong>".viewModulParam($modulSelect,"users_billTitle")."</strong></font></td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr align='center'>";
	$htmlPage .= "<td colspan='2' class='color6'><span class='phpmaker'>Megegyezik a szállítási címmel";
	if ($x_bill != 0) 
		{
		$htmlPage .= "<INPUT NAME='x_bill' TYPE='checkbox' CHECKED value='1' onClick='javascript:billfill();'>";
		}
	else
		{
		$htmlPage .= "<INPUT NAME='x_bill' TYPE='checkbox' value='0' onClick='javascript:billfill();'>";
		}
	$htmlPage .= "</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "</table></td></tr>";
	$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_surnameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_surname' size='60' maxlength='60' value='" . htmlspecialchars(@$x_bill_surname) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_forenameTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_forename' size='60' maxlength='60' value='" . htmlspecialchars(@$x_bill_forename) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_countryTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_country' size='60' maxlength='60' value='" . htmlspecialchars(@$x_bill_country) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_zipcodeTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_zipcode' size='6' maxlength='4' value='" . htmlspecialchars(@$x_bill_zipcode) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_cityTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_city' size='40' maxlength='40' value='" . htmlspecialchars(@$x_bill_city) . "'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_addressTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><input type='text' name='x_bill_address' size='50' maxlength='60' value='" . htmlspecialchars(@$x_bill_address) ."'></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
footer("add");
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
switch (document.addform.fieldFocus.value)
	{
	case "x_shortname" : document.addform.x_shortname.focus();
		break;
	case "x_password" : document.addform.x_password.focus();
		break;
	case "x_password2" : document.addform.x_password2.focus();
		break;
	case "x_email" : document.addform.x_email.focus();
		break;
	default : document.addform.x_shortname.focus();
		break;
	}
-->
</script>


