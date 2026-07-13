<?php
/*
if (version_compare(phpversion(), '5.6.40', '>'))
	{
	echo 'Current PHP version: '.phpversion().'<br>';
	echo 'Does not work!<br>';
	die();
	}
*/
error_reporting(0); // -1 full error view

$sessionID = session_id();
if(empty($sessionID)) {
	session_id('pportal');
	session_start();
}

ob_start();
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // always modified
header("Cache-Control: no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false); 
header("Pragma: no-cache"); // HTTP/1.0 
include ("cfg/config.cfg.php");
include ($sharePath."cfg/config.cfg.php");
include ($sharePath."lng/share_".$languageType.".lng.php");
include ("lng/lng_".$languageType.".lng.php");
include ($sharePath."db/db_".$databaseType.".db.php");
include ($sharePath."lib/function.lib.php");
include ($sharePath."lib/sql.lib.php");
include ($sharePath."lib/screen.lib.php");
include ($sharePath."lib/phpmkrfn.lib.php");
if (isset($_SESSION[$whichSystem.'SESSIONID'])) $sessionLive=$_SESSION[$whichSystem.'SESSIONID'];
if (!isset($sessionLive) && $visitorCounter == 1)
	{
	$statFull = $docrootPath."counter/allcounter.txt";
	if  (is_file($statFull))
		{
		if ($faf = fopen( $statFull, "r"))
			{
			flock( $faf, 1);
			while (!feof( $faf ))
				{
				$guestCounter = fgets($faf, 1024);
				}
			flock($faf, 3);
			fclose($faf );
			}
		}
	else
		{
		touch($statFull);
		}
	if ($faf = fopen( $statFull, "w"))
		{
		flock($faf, 2);
		$guestCounter=$guestCounter+1;
		fputs($faf, $guestCounter);
		flock($faf, 3);
		fclose ($faf);
		}
	else
		{
		// Can't open allcounter.txt
		}
	$_SESSION[$whichSystem."SESSIONID"] = session_id();
	}
//session_unregister($whichSystem."modulSelect");
$modulSelect = $_SESSION[$whichSystem."modulSelect"];
if (isset($_POST["modulSelect"])) 
	{
	$modulSelect=$_POST["modulSelect"]; 
	$_SESSION[$whichSystem."modulSelect"] = $modulSelect;
	}
else if (isset($_GET["modulSelect"])) 
	{
	$modulSelect=$_GET["modulSelect"]; 
	$_SESSION[$whichSystem."modulSelect"] = $modulSelect;
//	session_unregister($whichSystem."modulAction");
	}
else if (isset($_SESSION[$whichSystem."modulSelect"])) 
	{
	$modulSelect=$_SESSION[$whichSystem."modulSelect"]; 
	}
if (isset($_POST["modulAction"])) 
	{
	$modulAction=$_POST["modulAction"]; 
	$_SESSION[$whichSystem."modulAction"] = $modulAction;
	}
else if (isset($_GET["modulAction"])) 
	{
	$modulAction=$_GET["modulAction"]; 
	$_SESSION[$whichSystem."modulAction"] = $modulAction;
	}
else if (empty($modulAction))
	{
//	session_unregister($whichSystem."modulAction");
	$modulAction=$_SESSION[$whichSystem."modulAction"]; 
	}
if (isset($modulSelect))
	{
	if ($modulSelect == "login" || $modulSelect == "logout")
		{
		@session_unset();
		@session_destroy();
		jumpToPage($baseModul);
		}
	}
else
	{
	$modulSelect = $homeModul;
	$_SESSION[$whichSystem."modulSelect"] = $modulSelect;
	$modulAction="list"; 
	$_SESSION[$whichSystem."modulAction"] = $modulAction;
	}
$modulImagePath = $docrootPath . viewModulParam($modulSelect,"imgpath");
if ($modulAction == "list")
	{
	$displayRecs = viewModulParam($modulSelect,"displayRecs");
	$recRange = viewModulParam($modulSelect,"recRange");
	$dbwhere = "";
	$masterDetailWhere = "";
	$GroupBy = "";
	$searchWhere = "";
	$advancedSearch = "";
	$basicSearch = "";
	$whereClause = "";
	$noView = viewModulParam($modulSelect,"noView");
	$noCopy = viewModulParam($modulSelect,"noCopy");
	$noEdit = viewModulParam($modulSelect,"noEdit");
	$noAdd = viewModulParam($modulSelect,"noAdd");
	$noDelete = viewModulParam($modulSelect,"noDelete");
	$plus_param="";
	}
// open connection to the database
$conn = db_connect($databaseServer, $databaseUser, $databasePassword, $databaseSelect);
//mysqli_query("set names latin2");
mysqli_query($conn,"set names utf8");
$ewCurSec = modulPermission($modulSelect);
$languageInclude = "moduls/languages/".$modulSelect."_".$languageType.".inc";
if (file_exists($languageInclude))
	{
	include ($languageInclude);
	}
$modulIncludeLib = $modul[$modulSelect]["modul"].".php";
if (file_exists($modulIncludeLib))
	{
	include ($modulIncludeLib);
	}
$modulInclude = $modul[$modulSelect]["modul"].$modulAction.".inc.php";

/*
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"]==2)
	{
	echo 'Server: ['.$_SERVER['SERVER_NAME'].']<br>';
	echo "modulSelect:[".$modulSelect."]<br>";
	echo "modulAction:[".$modulAction."]<br>";
	echo "modulIncludeLib:[".$modulIncludeLib."]<br>";
	echo "modulInclude:[".$modulInclude."]<br>";
	echo "modulImagePath:[".$modulImagePath."]<br>";
	echo "Realpath:[".realpath($modulImagePath)."]<br>";
	}
*/
include ($modulInclude);
// close connection
if (isset($conn))
	{
	db_close($conn);
	}
?>