<?php
//$actitem;
//$actcolor = $color2;
/*
$key = @$_GET["key"];
if ($key !=0 )
	{
	$actitem0 = $key;
	if ($actitem0 > $displayRecs)
		{
		if ($displayRecs <> 0)
			{
			$pagecounter = $actitem0/$displayRecs;
			}
		settype($pagecounter,"integer");
		$actitem1 = $pagecounter * $displayRecs;
		$actitem = $actitem0 - $actitem1;
		}
	else
		{
		$actitem = $key;
		}
	}
else
	{
	$actitem = 1;
	}
*/
$header1 = "<html>";
$header1 .= "<head>";
$header1 .= "<title>".$systemTitle."</title>";
$header1 .= "<LINK href=\"". $cssFileName ."\" type=\"text/css\" rel=\"STYLESHEET\">";
$header1 .= "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf8\" \/>";
$header1 .= "<script language=\"JavaScript\">";
$header1 .= "_editor_url='".$sharePath."js/';";                     // URL to htmlarea files
$header1 .= "_images_url='".$imagePath."editor/';";
$header1 .= "</script>";
$header1 .= "<script language=\"JavaScript\" src=\"" . $GLOBALS["sharePath"] . "js/ew.js\"></script>";
$header1 .= "<script language=\"JavaScript\" src=\"" . $GLOBALS["sharePath"] . "js/advert.js\"></script>\n";
$header1 .= "<script language=\"JavaScript\" src=\"" . $GLOBALS["sharePath"] . "js/editor.js\"></script>\n";

if (isset($fastCalc))
	{
	$header1 .= "<script>";
	$header1 .= "function gotarif()";
	$header1 .= "{";
	$header1 .= "var x = document.form1.biztositas.value;";
	$header1 .= "if (x==1) var cel = \"location.href='kotelezo/kotelezo_biztositas.php'\";";
	$header1 .= "if (x==2) var cel = \"location.href='casco/casco_dijszamitas.php'\";";
	$header1 .= "if (x==3) var cel = \"location.href='lakasbiztositas/lakas_dijszamitas.php'\";";
	$header1 .= "if (x==4) var cel = \"location.href='utasbiztositas/utasbiztositas.php'\";";
	$header1 .= "setTimeout(cel,0);";
	$header1 .= "}";
	$header1 .= "</script>";
	}

$header1 .= "</head>";
if (!empty($background))
	{
	$header1 .= "<body background='" . $image_public . $background . "' leftmargin='0' topmargin='0' marginheight='0' marginwidth='0'>";
	}
else
	{
	$header1 .= "<body class='backgroundColor' leftmargin='0' topmargin='0' marginheight='0' marginwidth='0'>";
	}
$header1 .= $pageHorizontal;
$header1 .= "<div id='htmlPage'>";
// Logo, Banner, Developer
//$header1 .= "<div id='topHeaderBox'>";

$header1 .= pportal_plus("topHeader");
$header1 .= pportal_plus("topAdvert");
//$header1 .= "</div>";
// Top menu
$header1 .= topMenu();
$header1 .= pportal_plus("afterTopMenu");
// Service box
//if ($_SESSION[$whichSystem . "status_UserLevel"] < 2)
//	{
if ($onlyView != 1 )
	{
	$header1 .= "<div id='serviceBox'>";
	$header1 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
	$header1 .= "<tr align='center' valign='center'>";
	$header1 .= "<td align='left'>";
	}
if ($_SESSION[$whichSystem . "status_UserLevel"] < 2)
	{
	include ($sharePath . "login_try.php");
	if ($onlyView != 1 )
		{
		$header1 .= "</td>";
		}
	} 
else 
	{
	if ($onlyView != 1 )
		{
		$header1 .= "<table border=0 align='left' cellspacing='0' cellpadding='0'>";
		$header1 .= "<tr><td align='left'>&nbsp;";
		$header1 .= "<a href='index.php?modulSelect=".viewModul("users","name")."&modulAction=edit&key=" . @$_SESSION[$whichSystem . "status_UserID"] . "&whichBack=".$homeModul."'>";
		$header1 .= "<img src='" . $imageButton . "own.gif' border=0 name='own' title='".viewModulParam("users","mydata")."'>";
		$header1 .= "</a></td>";
		$header1 .= "<td><span class='serviceText'><p>&nbsp;";
		$header1 .= @$_SESSION[$whichSystem . "status_User"] . "</p></span></td>";
		$header1 .= "</tr></table></td>";
		$header1 .= "<td align='right'>";
		$header1 .= "<table border='0' cellspacing='0' cellpadding='0'><tr>";
		$header1 .= isModul("users");
		$header1 .= isModul("groups");
		$header1 .= isModul("permissions");
		$header1 .= isModul("config");
		$header1 .= isModul("newsletter");
		$header1 .= isModul("advert_topic");
		$header1 .= isModul("support_item");
		$header1 .= isModul("messagewall");
		}
	}
if ($onlyView != 1 )
	{
	if (isset($adminMail) && !empty($adminMail))
		{
		$header1 .= "<td align='right'><a href='mailto:" . $adminMail . "'><img src='" . $imageButton . "email.gif' border=0 name='email' class='buttonBox' title='".viewModulParam($modulSelect,"email")."'></a></td>";
		}
	$header1 .= isModul("help_item");
	if ($_SESSION[$whichSystem . "status_UserLevel"] != 1)
		{
		$header1 .= "<td><a href='index.php?modulSelect=logout'>";
		$header1 .= "<img src='" . $imageButton . "logout.gif' border=0 name='logout' class='buttonBox' title='".viewModulParam($modulSelect,"logout")."'>";
		$header1 .= "</a></td>";
		}
	$header1 .= "</td></tr></table>";
	$header1 .= "</td>";
	$header1 .= "</tr>";
	$header1 .= "</table>";
	$header1 .= "</td>";
	$header1 .= "</tr>";
	$header1 .= "</div>";
	}
// Main message line
if (!empty($mainMessage))
	{
	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] != 1 && $onlyView != 1)
		{
		$header1 .= "<div id='mainMessageBox'>";
		$header1 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
		$header1 .= "<tr><td align='center'><p>";
		$header1 .= "<span class='mainMessageText'>";
		$header1 .= $mainMessage;
		$header1 .= "</p></span>";
		$header1 .= "</td></tr></table>";
		$header1 .= "</div>";
		}
	}
//$header1 .= advert("topline",viewModul($modulSelect,"toplineadvert"));
echo $header1;
