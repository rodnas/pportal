<?php
$description_title = viewModulParam($modulSelect,"descriptionTitle");
$htmlPage .= "<tr valign='top'>";
$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"descriptionTitle")."</span>&nbsp;</td>";
$htmlPage .= "<td class='color6'><span class='contentSubText'><textarea class=contentSubText name='x_description' cols='82' rows='10'>" . @$x_description . "</textarea><script language=\"JavaScript1.2\">editor_generate('x_description');</script></span>&nbsp;</td>";
$htmlPage .= "</tr>";
$comment_title = viewModulParam($modulSelect,"commentTitle");
if (!empty($comment_title))
	{
	$htmlPage .= "<tr valign='top'>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"commentTitle")."</span>&nbsp;</td>";
	$htmlPage .= "<td class='color6'><span class='phpmaker'><textarea name='x_comment' cols='82' rows='10'>" . @$x_comment . "</textarea><script language=\"JavaScript1.2\">editor_generate('x_comment');</script></span>&nbsp;</td>";
	$htmlPage .= "</tr>";
	}
if (@$_SESSION[$whichSystem . "status_UserLevel"] == 2) 
	{ // system admin 
	$htmlPage .= "<tr>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"itemlang")."</span>&nbsp;</td>";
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

if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
	$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
	{
	if (!empty($x_bgcolor))
		$bgcolor=$x_bgcolor;
	else
		$bgcolor="color6";
	$htmlPage .= "<tr valign='top'>";
	$htmlPage .= "<td class='color2'><span class='phpmaker'>".viewModulParam($modulSelect,"bgcolor")."</span>&nbsp;</td>";
	if (!empty($x_bgcolor))
		{
		$bgcolor=$x_bgcolor;
		$htmlPage .= "<td bgcolor='" . $bgcolor. "'>";
		}
	else
		{
		$htmlPage .= "<td class='" . $bgcolor. "'>";
		}

	$htmlPage .= "<span class='phpmaker'>";
	include ($sharePath."cfg/colorpalette.cfg");
	$x_color_idList = "<select name=\"x_bgcolor\" size='5'><option value=\"\">".viewModulParam($modulSelect,"itemselect")."</option>";
	$cbo_x_color_id_js = ""; // initialise
	foreach ($enableColor as $actualColor) 
		{	
		$x_color_idList .= "<option value=\"" . htmlspecialchars($actualColor) . "\"";
		if ($x_bgcolor == @$actualColor)
			{
			$x_color_idList .= " selected";
			}
		$x_color_idList .= " style='border:none;background-color:".$actualColor.";'>" . $actualColor . "</option>";
		}
	$x_color_idList .= "</select>";
	$htmlPage .= $x_color_idList;
	$htmlPage .= "</td>";
	$htmlPage .= "</tr>";
	}
else
	{
	$htmlPage .= "<input type='hidden' name='x_active' value='" . $x_active . "'>";
	}

if ($modulAction == "add")
	{
	$fieldList["active"] = 1;
	}
else if ($modulAction == "edit")
	{
	$htmlPage .= activateTr("x_active","active");
	}
?>
