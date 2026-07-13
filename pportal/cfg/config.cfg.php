<?php 
// database connect
$databaseType = "mysql";
$languageType = "hu";
switch(strtolower($_SERVER['HTTP_HOST'])) {
	case 'pportal.rod':
	case 'localhost':
		$databaseServer = "localhost";
		$databaseSelect = "pportal";
		$databaseUser = "root";
		$databasePassword = "";
		break;
	case 'pportal.rod:81':
	case 'localhost:81':		// Laragon
		$databaseServer = "localhost:3307";
		$databaseSelect = "pportal";
		$databaseUser = "root";
		$databasePassword = "";
		break;
	case 'pportal.rod:8012':
	case 'localhost:8012':
		$databaseServer = "localhost:3308";
		$databaseSelect = "pportal";
		$databaseUser = "root";
		$databasePassword = "";
		break;
	case 'localhost.docker:8100':	// Docker
		$databaseServer = "database:3306";
		$databaseSelect = "pportal";
		$databaseUser = "root";
		$databasePassword = "tiger";
		break;
	case 'localhost.server':	// Guest Ubuntu Server
	case 'localhost.desktop':	// Guest Ubuntu Server
		$databaseServer = "localhost";
		$databaseSelect = "mysys";
		$databaseUser = "pportal";
		$databasePassword = "123";
		break;
	default:
		$databaseServer = "localhost";
		$databaseUser = "root";
		$databasePassword = "";
		$databaseSelect = "pportal";
		break;
}
$whichSystem = "pportal_";
$baseModul = "index.php?modulAction=list&modulSelect=pportal_topic&cmd=resetall";
$homeModul = "pportal_topic";
$registrationModul = "index.php?modulSelect=users&modulAction=registration";
$developerHome = "http://rodnas.fw.hu";
$docrootPath = "../../docroot/pportal/";
$sharePath = "share/";
$modulsPath = "inc/";
$background = "";
$windowWidth = "1012";
$textWraplen = 100;
$header = "";
$footer = "";
$logoLeft = "";
$topBanner = "";
$logoRight = "";
$adminMail = "sandor@netrisk.hu";
$advertTopCount = 0;
$advertTopLineCount = 0;
$advertRightCount = 0;
$advertLeftCount = 0;
$advertBottomCount = 0;
$advertBottomLineCount = 0;
$advertNo = 1;
$visitorCounter = "0";
$basket = "0";
$pageHorizontal = '<center>';
$fastCalc = "";
$topMenuSeparator = "";
if (!empty($_SESSION[$whichSystem . "cssFileName"])) $cssFileName = $_SESSION[$whichSystem."cssFileName"];
else $cssFileName = "css/bportal.css";
if (!empty($_SESSION[$whichSystem . "imagePath"])) $imagePath = $_SESSION[$whichSystem . "imagePath"];
else $imagePath = "img/bportal/";
if (!empty($_SESSION[$whichSystem . "partnerName"])) include("cfg/".$_SESSION[$whichSystem."partnerName"].".cfg.php");
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 1) $onlyView = 0;
else $onlyView = 0;
if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 1) $noSelectPartner = 0;
else $noSelectPartner = 0;
?>
