<?php
$validpwd = False;
$x_loginerrorText = "";
$x_loginfieldFocus = "";
$userid = "";
$passwd = "";
if (@$_POST["login_submit"] <> "")
	{
	if (isset($_POST["loginerrorText"])) $x_loginerrorText = @$_POST["loginerrorText"];
	else $x_loginerrorText = "";
	if (isset($_POST["loginfieldFocus"])) $x_loginfieldFocus = @$_POST["loginfieldFocus"];
	else $x_loginfieldFocus = "";
	$validpwd = False;
	// setup variables
	if (isset($_POST["userid"])) $userid = @$_POST["userid"];
	else $userid = "";
	$userid = (get_magic_quotes_gpc()) ? stripslashes($userid) : $userid;	
	if (isset($_POST["passwd"])) $passwd = @$_POST["passwd"];
	else $passwd = "";
	$passwd = (get_magic_quotes_gpc()) ? stripslashes($passwd) : $passwd;
	if (!$validpwd)
		{	
		$rsUser = db_query("SELECT * FROM `users` WHERE `shortname` = '" . $userid . "'", $conn); // or die(db_error());
		if ($rowUser = db_fetch_array($rsUser))
			{
			if (strtoupper($rowUser["password"]) == strtoupper($passwd))
				{
				if ($rowUser["active"] != 1 || is_null($rowUser["active"]))
					{
					$x_loginerrorText = "Jeleleg le van tiltva!";
					$x_loginfieldFocus = "userid";
					}
				else
					{
					$_SESSION[$whichSystem . "status_User"] = $rowUser["shortname"];
				 	$_SESSION[$whichSystem . "status_UserID"] = $rowUser["id"];
				 	$_SESSION[$whichSystem . "status_UserLevel"] = $rowUser["group_id"];
				 	$_SESSION[$whichSystem . "status_UserLangID"] = $rowUser["lang_id"];
					$_SESSION[$whichSystem . "status"] = "login";
					$validpwd = True;
					if ($_SESSION[$whichSystem . "status_UserLevel"]==2 &&
						$_SESSION[$whichSystem . "status_UserID"]==2)
						{
						backup_db($databaseServer,$databaseUser,$databasePassword,$databaseSelect);
						}
					jumpToPage($baseModul);
					}
				}
			else
				{
				$x_loginerrorText = "Hibás jelszó!";
				$x_loginfieldFocus = "userid";
				}
			}
		else
			{
			$x_loginerrorText = "Hibás rövidnév!";
			$x_loginfieldFocus = "userid";
			}
		db_free_result($rsUser);
		}
	}
else
	{
	if ($_SESSION[$whichSystem . "status_User"] != $guestUser)
		{
		$rsUser = db_query("SELECT * FROM users WHERE shortname = '".$guestUser."'", $conn); //or die(db_error());
		if ($rowUser = db_fetch_array($rsUser))
			{
			$_SESSION[$whichSystem . "status_User"] = $rowUser["shortname"];
		 	$_SESSION[$whichSystem . "status_UserID"] = $rowUser["id"];
		 	$_SESSION[$whichSystem . "status_UserLevel"] = $rowUser["group_id"];
		 	$_SESSION[$whichSystem . "status_UserLangID"] = $rowUser["lang_id"];
			$_SESSION[$whichSystem . "status"] = "login";
			db_free_result($rsUser);
			$validpwd = True;
			jumpToPage($baseModul);
			}	
		}	
	}
if (!$validpwd && $onlyView != 1 )
	{
	$_SESSION[$whichSystem . "status_UserListType"] = 0;
	$header1 .= "<table border='0' cellspacing='0' cellpadding='0' align='left' valign='center'>";
//	$header1 .= "<form action='index.php?action=".$sharePath."login.php' method='post' onSubmit=\"return EW_checkMyForm(this);\" name='loginform'>";
	$header1 .= "<form method='post' name='loginform'>";
	$header1 .= "<input type='hidden' name='loginerrorText' value='" . $x_loginerrorText . "'>";
	$header1 .= "<input type='hidden' name='loginfieldFocus' value='" . $x_loginfieldFocus . "'>";
	if ($x_loginerrorText !== NULL && $x_loginerrorText !== "")
		{
		$header1 .= "<tr height='25' align='center'>";
		$header1 .= "<td colspan='8' bgcolor ='#CCCCCC' style='border-style:groove;border-color:red;border-width:thin'><font color='red' class='phpmaker'><strong>" . $x_loginerrorText . "&nbsp;</strong></font></td>";
		$header1 .= "</tr>";
		}
	$header1 .= "<tr valign='center'>";
	$header1 .= "<td align='left'>";
	$header1 .= "<a href='index.php?modulSelect=users&modulAction=registration'><img src='" . $imageButton . "who.gif' border=0 name='who' title='".viewModulParam($modulSelect,"registration")."'></a>";
	$header1 .= "</td>";
	$header1 .= "<td>&nbsp;<input type='text' name='userid' size='10' value='" . $userid . "'></td>";
	$header1 .= "<td align='left'><img src='" . $imagePath . "password.gif' border='0' title='".viewModulParam($modulSelect,"password")."'></td>";
	$header1 .= "<td><input type='password' name='passwd' size='10'></td>";
	$header1 .= "<td align='left'>&nbsp;</td>";
	$header1 .= "<td colspan='2' align='center' valign='center'>";
	$buttonsize = getimagesize(urldecode($imageButton . "ok.gif"));
	$header1 .= "<input type='submit' name='login_submit' value='&nbsp;' style='width:".$buttonsize[0].";height:".$buttonsize[1].";background-color:transparent;background-image: url(" . $imageButton . "ok.gif);border:0' title='".viewModulParam($modulSelect,"login")."'>"; 
	$header1 .= "</td>";
	$header1 .= "</tr>";
	$header1 .= "</form>";
	$header1 .= "</table>";
	}
?>
