<?php
function modulPermission($p_permissionModul)
	{
	$permissionResult = 0;
	if (!is_null(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"])) 
		{
		$modulPermissionSQL = "SELECT permissions.modul,";
		$modulPermissionSQL .= "permissions.active AS permissionactive,";
		$modulPermissionSQL .= "groups_permissions.ewcursec AS groupewcursec,";
		$modulPermissionSQL .= "groups_permissions.active AS groupactive,";
		$modulPermissionSQL .= "users_permissions.ewcursec userewcursec,";
		$modulPermissionSQL .= "users_permissions.active AS useractive";
		$modulPermissionSQL .= " FROM permissions";
		$modulPermissionSQL .= " LEFT JOIN groups_permissions ON groups_permissions.permission_id=permissions.id";
		$modulPermissionSQL .= " LEFT JOIN groups ON groups.id=groups_permissions.group_id";
		$modulPermissionSQL .= " LEFT JOIN users_permissions ON users_permissions.permission_id=permissions.id";
		$modulPermissionSQL .= " LEFT JOIN users ON users.id=users_permissions.user_id";
		$modulPermissionSQL .= " WHERE permissions.modul='".$p_permissionModul."'";
		$modulPermissionSQL .= " AND (groups.id=" . $_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"];
		$modulPermissionSQL .= " OR users.id=".$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"].")";
		$modulPermissionRs = db_query($modulPermissionSQL, $GLOBALS["conn"]);
		if ($modulPermissionRs && $modulPermissionRow = db_fetch_array($modulPermissionRs)) 
			{
			if ($modulPermissionRow["permissionactive"]<>0)
				{
				if (!IS_NULL($modulPermissionRow["useractive"]))
					{
					if ($modulPermissionRow["useractive"] <>0)
						{
						$permissionResult = $modulPermissionRow["userewcursec"];
						}
					}
				else if (!IS_NULL($modulPermissionRow["groupactive"]))
					{
					if ($modulPermissionRow["groupactive"]<>0)
						{
						$permissionResult = $modulPermissionRow["groupewcursec"];
						}
					}
				}
			}
		}
//	return $permissionResult;
	return 15;
	}

function pictureResize($p_inputName,$p_outputName,$new_w,$new_h)
	{
	$system = explode(".",$p_inputName);
	$inputType = $system[count($system)-1];
	$inputType = strtolower($inputType);
	if (($inputType == 'jpg') or ($inputType == 'jpeg'))
		{
		$src_img = imagecreatefromjpeg($p_inputName);
		}
	if ($inputType == 'gif')
		{
		$src_img = imagecreatefromgif($p_inputName);
		}
	if ($inputType == 'png')
		{
		$src_img = imagecreatefrompng($p_inputName);
		}
	$old_x=imageSX($src_img);
	$old_y=imageSY($src_img);
	if ($old_x > $new_w || $old_y > $new_h)
		{
		if ($old_x > $old_y)
			{
			$thumb_w=$new_w;
			$thumb_h=$old_y*($new_h/$old_x);
			}
		if ($old_x < $old_y)
			{
			$thumb_w=$old_x*($new_w/$old_y);
			$thumb_h=$new_h;
			}
		if ($old_x == $old_y)
			{
			$thumb_w=$new_w;
			$thumb_h=$new_h;
			}
		}
	else
		{
		$thumb_w = $old_x;
		$thumb_h = $old_y;
		}
	$dst_img=ImageCreateTrueColor($thumb_w,$thumb_h);
	imagecopyresampled($dst_img,$src_img,0,0,0,0,$thumb_w,$thumb_h,$old_x,$old_y);
	if ((preg_match("/png/",$system[1])) || (preg_match("/gif/",$system[1])))
		{
		imagepng($dst_img,$p_outputName);
		}
	else
		{
		imagejpeg($dst_img,$p_outputName);
		}
	imagedestroy($dst_img);
	imagedestroy($src_img);
	$resized=1;
	return $resized;
	}

// Convert Integer to Boolean
function convertIntToBoolean($p_convertInt)
	{
	if ($p_convertInt == 1)
		return true;
	else
		return false;
	}

// Convert Boolean to Integer
function convertBooleanToInt($p_convertBoolean)
	{
	if ($p_convertBoolean)
		return 1;
	else
		return 0;
	}

function psearchtypeset()
	{
	if (substr($GLOBALS["pSearch"],0,2) == '\"' && 
		substr($GLOBALS["pSearch"],strlen($GLOBALS["pSearch"])-2,strlen($GLOBALS["pSearch"]))=='\"')
		{
		$GLOBALS["pSearchType"] = "";
		$GLOBALS["pSearch"] = substr($GLOBALS["pSearch"],0,strlen($GLOBALS["pSearch"])-2);
		$GLOBALS["pSearch"] = substr($GLOBALS["pSearch"],2,strlen($GLOBALS["pSearch"]));
		}
	else if (substr($GLOBALS["pSearch"],0,2) == "\'" && 
		substr($GLOBALS["pSearch"],strlen($GLOBALS["pSearch"])-2,strlen($GLOBALS["pSearch"]))=="\'")
		{
		$GLOBALS["pSearchType"] = "";
		$GLOBALS["pSearch"] = substr($GLOBALS["pSearch"],0,strlen($GLOBALS["pSearch"])-2);
		$GLOBALS["pSearch"] = substr($GLOBALS["pSearch"],2,strlen($GLOBALS["pSearch"]));
		$GLOBALS["pSearchOriginal"] = str_replace("\'", "\"", $GLOBALS["pSearchOriginal"]);	
		}
	else
		{
		$GLOBALS["pSearchType"] = "OR";
		}
	}

function shareFromTable()
	{
	$GLOBALS["x_id"] = @$GLOBALS["row"]["id"]; 
	$GLOBALS["x_bgcolor"] = @$GLOBALS["row"]["bgcolor"]; 
	$GLOBALS["x_fgcolor"] = @$GLOBALS["row"]["fgcolor"]; 
	$GLOBALS["x_description"] = @$GLOBALS["row"]["description"]; 
	$GLOBALS["x_description"] = str_replace(chr(10), "", $GLOBALS["x_description"] . "");
	$GLOBALS["x_description"] = str_replace("<P>", "", $GLOBALS["x_description"] . "");
	$GLOBALS["x_description"] = str_replace("</P>", "<br>", $GLOBALS["x_description"] . "");
	$GLOBALS["x_lang_id"] = @$GLOBALS["row"]["lang_id"]; 
	$GLOBALS["x_active"] = @$GLOBALS["row"]["active"]; 
	$GLOBALS["x_insert_user_id"] = @$GLOBALS["row"]["insert_user_id"];
	$GLOBALS["x_insert_datetime"] = @$GLOBALS["row"]["insert_datetime"];
	$GLOBALS["x_modify_user_id"] = @$GLOBALS["row"]["modify_user_id"];
	$GLOBALS["x_modify_datetime"] = @$GLOBALS["row"]["modify_datetime"];
	$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
	if (isset($is_newitemcount) &&
		(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
		@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3))
		{
		$GLOBALS["x_is_read"] = @$GLOBALS["row"]["is_read"]; 
		}
	}

function shareFromPost()
	{
	$GLOBALS["x_id"] = @$_POST["x_id"];
	$GLOBALS["x_bgcolor"] = @$_POST["x_bgcolor"];
	$GLOBALS["x_fgcolor"] = @$_POST["x_fgcolor"];
	$GLOBALS["x_description"] = @$_POST["x_description"];
	$GLOBALS["x_lang_id"] = @$_POST["x_lang_id"];
	$GLOBALS["x_active"] = convertBooleanToInt(@$_POST["x_active"]);
	$GLOBALS["x_insert_user_id"] = @$_POST["x_insert_user_id"];
	$GLOBALS["x_insert_datetime"] = @$_POST["x_insert_datetime"];
	$GLOBALS["x_modify_user_id"] = @$_POST["x_modify_user_id"];
	$GLOBALS["x_modify_datetime"] = '"'.@$_POST["x_modify_datetime"].'"';
	}

function jumpToPage($p_whichPage)
	{
	db_close($GLOBALS["conn"]);
	ob_end_clean();
	header("Location: ".$p_whichPage);
	}

function shareFieldInit()
	{
	$GLOBALS["x_id"]="";
	$GLOBALS["x_bgcolor"] = ""; 
	$GLOBALS["x_fgcolor"] = ""; 
	$GLOBALS["x_description"] = ""; 
	$GLOBALS["x_comment"] = ""; 
	$GLOBALS["x_lang_id"] = ""; 
	$GLOBALS["x_active"] = ""; 
	$GLOBALS["x_insert_user_id"] = "";
	$GLOBALS["x_insert_datetime"] = "";
	$GLOBALS["x_modify_user_id"] = "";
	$GLOBALS["x_modify_datetime"] = "";
	$GLOBALS["x_visitcounter"] = "";
	$GLOBALS["x_lastvisit"] = "";
	}

function shareFieldConv()
	{
	$GLOBALS["w_actual_datetime"] = db_actual_datetime();

	// bgcolor
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_bgcolor"]) : $GLOBALS["x_bgcolor"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$GLOBALS["fieldList"]["bgcolor"] = $theValue;

	// fgcolor
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_fgcolor"]) : $GLOBALS["x_fgcolor"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$GLOBALS["fieldList"]["fgcolor"] = $theValue;

	// description
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_description"]) : $GLOBALS["x_description"];
	$theValue = ($theValue != "") ? " '" . $theValue . "'" : "NULL";
	$GLOBALS["fieldList"]["description"] = $theValue;

	// lang_id
	$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_lang_id"]) : $GLOBALS["x_lang_id"];
	$theValue = ($theValue != "") ? intval($theValue) : "NULL";
	$GLOBALS["fieldList"]["lang_id"] = $theValue;

	if ($GLOBALS["modulAction"] == "add")
		{
		$GLOBALS["fieldList"]["active"] = 1;
		}
	else if ($GLOBALS["modulAction"] == "edit")
		{
		// active
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_active"]) : $GLOBALS["x_active"];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$GLOBALS["fieldList"]["active"] = $theValue;
		}

	if ($GLOBALS["modulAction"] == "add")
		{
		// insert_user_id
		$GLOBALS["fieldList"]["insert_user_id"] = @$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"];

		// insert_datetime
		$GLOBALS["fieldList"]["insert_datetime"] = $GLOBALS["w_actual_datetime"];
		}

	if ($GLOBALS["modulAction"] == "edit")
		{
		// modify_user_id
		$GLOBALS["fieldList"]["modify_user_id"] = @$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"];

		// modify_datetime
		$GLOBALS["fieldList"]["modify_datetime"] = '"'.$GLOBALS["w_actual_datetime"].'"';
		}

	// visitcounter
	if (!empty($GLOBALS["x_visitcounter"]))
		{
		$theValue = (!get_magic_quotes_gpc()) ? addslashes($GLOBALS["x_visitcounter"]) : $GLOBALS["x_visitcounter"];
		$theValue = ($theValue != "") ? intval($theValue) : "NULL";
		$GLOBALS["fieldList"]["visitcounter"] = $theValue;

		// lastvisit
		$GLOBALS["fieldList"]["lastvisit"] = $GLOBALS["w_actual_datetime"];
		}

	$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
	if ($is_newitemcount==1 &&
		(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
		@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3))
		{
		$GLOBALS["fieldList"]["is_read"] = 1;
		$GLOBALS["fieldList"]["is_read_datetime"] = '"'.$GLOBALS["w_actual_datetime"].'"';
		$GLOBALS["fieldList"]["is_read_user_id"] = @$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"];
		}
	}

function textWrapper($p_wrapText)
	{
	$wrappedText = "";
	if (isset($GLOBALS["textWrapLen"]))
		{
		$wrapingLen = $GLOBALS["textWrapLen"];
		}
	else
		{
		$wrapingLen = 100;
		}
	$textDim = explode(" ",$p_wrapText);
	for ($i=0;$i<count($textDim);$i++)
		{
		$wrappedText .= " ". trim(wordwrap($textDim[$i],$wrapingLen,"<br/>\n",1));
		}
	return trim($wrappedText);
	}

function debug($p_debugFileName,$p_debugging)
	{
	if ($p_debugging)
		{
		if (empty($p_debugFileName)) $p_debugFileName = "debug.txt";
		$someContent.= str_pad(" ".$_SERVER["PHP_SELF"]." ",60,"*",STR_PAD_BOTH)."\n";
		$someContent.= str_pad(" ".date('Y-m-d H:i:s',time())." ",60,"*",STR_PAD_BOTH)."\n";
		$someContent.= str_pad(" Sessions ",60,"*",STR_PAD_BOTH)."\n";
		foreach ($_SESSION as $kulcs => $ertek)
			{
			$someContent.= $kulcs.": ".$ertek."\n";
			}
		$someContent.= str_pad(" Gets ",60,"*",STR_PAD_BOTH)."\n";
		foreach ($_GET as $kulcs => $ertek)
			{
			$someContent.= $kulcs.": ".$ertek."\n";
			}
		$someContent.= str_pad(" Posts ",60,"*",STR_PAD_BOTH)."\n";
		foreach ($_POST as $kulcs => $ertek)
			{
			$someContent.= $kulcs.": ".$ertek."\n";
			}
		$someContent.= str_pad(" Globals ",60,"*",STR_PAD_BOTH)."\n";
		foreach ($GLOBALS as $kulcs => $ertek)
			{
			$someContent.= $kulcs.": ".$ertek."\n";
			}
		$someContent.= str_pad(" End ",60,"*",STR_PAD_BOTH)."\n";
		// Let's make sure the file exists and is writable first.
		if (is_file($p_debugFileName))
			{
			if (is_writable($p_debugFileName))
				{
				if (!$handle = fopen($p_debugFileName, 'a'))
					{
					echo "Cannot open file ($p_debugFileName)";
					exit;
					}
				if (fwrite($handle, $someContent) === FALSE)
					{
					echo "Cannot write to file ($p_debugFileName)";
					exit;
					}
				fclose($handle);
				}
			else
				{
				echo "The file $p_debugFileName is not writable";
				}
			}
		else
			{
			if (!$handle = fopen($p_debugFileName, 'a'))
				{
				echo "Cannot open file ($p_debugFileName)";
				exit;
				}
			if (fwrite($handle, $someContent) === FALSE)
				{
				echo "Cannot write to file ($p_debugFileName)";
				exit;
				}
			fclose($handle);
			}
		}
	} 

function is_reading()
	{
	$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
	if (!empty($is_newitemcount) &&
		(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
		@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3) &&
		($GLOBALS["x_is_read"] != 1 || is_null($GLOBALS["x_is_read"])))
		{
		$updateSQL = "UPDATE " . $GLOBALS["modulSelect"] . " SET ";
		$updateSQL .= "is_read = 1,";			
		$updateSQL .= "is_read_datetime = '".db_actual_datetime()."',";
		$updateSQL .= "is_read_user_id = " . @$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"];
		$updateSQL .= " WHERE id=" .$GLOBALS["key"];
	  	$rs = db_query($updateSQL, $GLOBALS["conn"], $GLOBALS["conn"]); //or die(db_error());
		}
	}
?>
