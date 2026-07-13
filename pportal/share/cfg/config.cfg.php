<?php 
// user levels
define("ewAllowAdd", 1, true);
define("ewAllowDelete", 2, true);
define("ewAllowEdit", 4, true);
define("ewAllowView", 8, true);
define("ewAllowList", 8, true);
define("ewAllowSearch", 8, true);
define("ewAllowAdmin", 16, true);

$shareAdminPath = $sharePath . "admin/";
$shareModulsPath = $sharePath . "inc/";
$imageButton = $imagePath . "button/";

$languageChange = @$_GET["language"];
if ($languageChange != 0)
	{
	$_SESSION[$whichSystem . "status_UserLangID"] = $languageChange;
	}
if (@$_SESSION[$whichSystem. "status_UserLangID"] == "")
	{
	$_SESSION[$whichSystem . "status_UserLangID"] = 1;
	}
$guestUser = "Guest";
$descriptionSign = " /#/";
$treeActualBgColor = "#e1e0cc";
?>
