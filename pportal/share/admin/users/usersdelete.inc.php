<?php
// Module properties
$whichBack = "index.php?modulAction=list";
shareFieldInit();
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage($whichBack);
if (@$_SESSION[$whichSystem . "status_UserLevel"] != 2 && @$_SESSION[$whichSystem . "status_UserLevel"] != 3) 
	jumpToPage($baseModul);
// single delete record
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
if (empty($a))
	{
	$a = "I";	// display
	}

switch ($a)
	{
	case "I": // display
		$strSQL = "SELECT * FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs = db_query($strSQL, $conn) or die(db_error());
		if (db_num_rows($rs) == 0 )
			{
			jumpToPage($whichBack);
			}	
		// get the field contents
		$row = db_fetch_array($rs);
		$x_user_id = $x_id;
		$x_shortname = @$row["shortname"];
		$x_password = @$row["password"];
		$x_email = @$row["email"];
		$x_group_id = @$row["group_id"];
		$x_lang_id = @$row["lang_id"];
		$x_visitcounter = @$row["visitcounter"];
		$x_lastvisit = @$row["lastvisit"];
		$x_id = @$row["id"];
		$x_user_id = @$row["user_id"];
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
		shareFromTable();
		db_free_result($rs);
		break;
	case "D": // delete
		$strSQL = "DELETE FROM " . $modulSelect . " WHERE " . $sqlKey;
		$rs =	db_query($strSQL, $conn) or die(db_error());
		$strSQL = "DELETE FROM " . $modulSelect . "_permissions WHERE user_id=" . "".$key."";
		$rs =	db_query($strSQL, $conn) or die(db_error());
		jumpToPage($whichBack);
		break;
	}
include ($sharePath . "header1.php");
$htmlPage = header3();
$htmlPage .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
$htmlPage .= "<tr><td valign='top' align='center'>";
$htmlPage .= "<form method='post' name='deleteform'>";
$htmlPage .= "<input type='hidden' name='a' value='D'>";
$htmlPage .= "<input type='hidden' name='key' value='" . $key . "'>";
$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' class='maindatabox'>";
$htmlPage .= "<tr>";
$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"shortnameTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_shortname . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"emailTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_email . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"websiteTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_website . "</span>&nbsp;</td>";
$htmlPage .= "</tr>";
if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
	@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3)
	{
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"levelTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>";
	if ($x_group_id != NULL)
		{
		$sqlwrk = "SELECT id, name FROM groups";
		$sqlwrk_where = "";
		$sqlwrk_where .= "id = " . $x_group_id;
		if ($sqlwrk_where <> "" )
			{
			$sqlwrk .= " WHERE " . $sqlwrk_where;
			}
		$rswrk = db_query($sqlwrk, $conn);
		if ($rswrk && $rowwrk = db_fetch_array($rswrk))
			{
			$x_group_id = $rowwrk["name"];
			}
		db_free_result($rswrk);
		}
	$htmlPage .= $x_group_id;
	$htmlPage .= "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
if (!is_null($x_lang_id))
	{
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"lang_idTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>";
	$sqlwrk = "SELECT id, name, pictURL FROM language";
	$sqlwrk_where = "";
	$sqlwrk_where .= "id = " . $x_lang_id;
	if ($sqlwrk_where <> "" ) 
		{
		$sqlwrk .= " WHERE " . $sqlwrk_where;
		}
	$rswrk = db_query($sqlwrk, $conn);
	if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
		{
		$x_lang_id = $rowwrk["name"];
		}
	if (!is_null($rowwrk["pictURL"])) 
		{ 
		$htmlPage .= "<img src='" .$imageButton. $rowwrk["pictURL"] . "' border='0'>";
		} 
	else 
		{
		$htmlPage .= $rowwrk["name"];
		}
	db_free_result($rswrk);
	$htmlPage .= "</span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	$htmlPage .= activeTr($x_active,"active",$enable["yes"],$enable["no"]);
	if ((modulPermission(viewModul("basket","name")) & ewAllowview) == ewAllowview)
		{
		$htmlPage .= "</table></td></tr>";
		$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td align='center' colspan='2' bgcolor ='#CCCCCC' style='border-style:groove;border-color:#000066;border-width:thin'><font color='#000066' class='phpmaker'><strong>".viewModulParam($modulSelect,"users_ordersTitle")."</strong></font></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "</table></td></tr>";
		$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"surnameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_surname . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"forenameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_forename . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"countryTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_country . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"zipcodeTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_zipcode . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"cityTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_city . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"addressTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_address . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"phoneTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_phone . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"cellphoneTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_cellphone . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		}
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"newsletterTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'>";
	if ($x_newsletter != 0) 
		{
		$htmlPage .= "<img src='".$imageButton."pipa.gif' border='0'>";
		}
	else    	
		{
		$htmlPage .= "<img src='".$imageButton."x.gif' border='0'>";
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
		$htmlPage .= "</table></td></tr>";
		$htmlPage .= "<table width='60%' border='0' cellspacing='1' cellpadding='2' bgcolor='#CCCCCC'>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td width='100' class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_surnameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_surname . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_forenameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_forename . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_countryTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_country . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_zipcodeTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_zipcode . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_cityTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_city . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"carry_addressTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_carry_address . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td align='left' colspan='2' bgcolor ='#CCCCCC' style='border-style:solid;groove;border-color:#000066;border-width:thin'><font color='#000066' class='phpmaker'><strong>".viewModulParam($modulSelect,"users_billTitle")."</strong></font></td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_surnameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_surname . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_forenameTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_forename . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_countryTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_country . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_zipcodeTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_zipcode . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_cityTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_city . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		$htmlPage .= "<tr>";
		$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bill_addressTitle")."</span>&nbsp;</td>";
		$htmlPage .= "<td class='color6'><span class='phpmaker'>" . $x_bill_address . "</span>&nbsp;</td>";
		$htmlPage .= "</tr>";
		}
	}
footer("delete");
?>
