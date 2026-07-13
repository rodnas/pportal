<?php
// Module properties
if (($ewCurSec & ewAllowdelete) <> ewAllowdelete) jumpToPage("index.php?modulAction=list");
// single delete record
$key = @$_GET["key"];
if (empty($key))
	{
	$key = @$_POST["key"];
	}
if (empty($key))
	{
	jumpToPage("index.php?modulAction=list");
	}
$sqlKey = "id=" . "" . $key . "";
$strSQL = "DELETE FROM " . $modulSelect . " WHERE " . $sqlKey;
$rs =	db_query($strSQL, $conn) or die(db_error());
ob_end_clean();
jumpToPage("index.php?modulAction=list");
?>