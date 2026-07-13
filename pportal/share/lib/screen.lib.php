<?php
function topMenu()
	{
	$topMenuHTML = "<div id='topMenuBox'>";
	$topMenuHTML .= "<table class=topMenuTable>";
	$topMenuHTML .= "<tr>";
	$menuCounter=sizeof($GLOBALS["topMenuDim"]);
	for ($menuCount = 0;$menuCount < $menuCounter;$menuCount++)
		{
		if ((modulPermission($GLOBALS["modul"][$GLOBALS["topMenuDim"][$menuCount]]["name"]) & ewAllowview) == ewAllowview)
			{
			$topMenuHTML .= "<td align='center'>";
			$actualAction = viewModul($GLOBALS["topMenuDim"][$menuCount],"action");
			if (empty($actualAction))
				{ 
				$topMenuHTML .= "<a href='index.php?modulSelect=".$GLOBALS["topMenuDim"][$menuCount]."&modulAction=list&cmd=resetall' class='topMenuText'>";
				}
			else
				{
				$topMenuHTML .= "<a href='index.php?modulSelect=".$GLOBALS["topMenuDim"][$menuCount]."&modulAction=".$actualAction."&cmd=resetall' class='topMenuText'>";
				}
			$topMenuHTML .= "<p>";
			$topMenuHTML .= $GLOBALS["modul"][$GLOBALS["topMenuDim"][$menuCount]]["title"];
			$is_newitemcount = viewModulParam($GLOBALS["topMenuDim"][$menuCount],"is_newitemcount");
			if ($is_newitemcount==1 &&
				(@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
				@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3))
				{
				if ((modulPermission(viewModul($GLOBALS["topMenuDim"][$menuCount],"name")) & ewAllowview) == ewAllowview)
					{
					$topMenuFilter = "active=1 AND is_read != 1 OR is_read IS NULL";
					$topMenuSQL = "SELECT COUNT(*) AS topMenuCount FROM ".$GLOBALS["topMenuDim"][$menuCount]." WHERE " .$topMenuFilter;
					$topMenuRs = db_query($topMenuSQL, $GLOBALS["conn"]);
					$topMenuRow = db_fetch_array($topMenuRs);
					$topMenuCount = @$topMenuRow["topMenuCount"];
					if ($topMenuCount > 0)
						{
						$topMenuHTML .= "<br><span class='newitemcounttext'>(".$topMenuCount."&nbsp;".viewModulParam($GLOBALS["modulSelect"],"newitem").")</span>";
						}
					}
				}
			$topMenuHTML .= "</p>";
			$topMenuHTML .= "</a>";
			$topMenuHTML .= "</td>";
			if (!empty($GLOBALS["topMenuSeparator"])) $topMenuHTML .= $GLOBALS["topMenuSeparator"];
			}
		}
	$topMenuHTML .= "</tr>";
	$topMenuHTML .= "</table>";
	$topMenuHTML .= "</div>";
	return $topMenuHTML;
	}

function makeTreeService(&$Page,&$name,$MysqlTable,$treecountSQL,$treeAdmin)
	{
print_r('hurra<br>');
//	$imgfolder0="<img src='".$GLOBALS["imagePath"]."/folder.gif' alt='' width='20' height='20'>";
//	$imgfolder1="<img src='".$GLOBALS["imagePath"]."/folderopen.gif' alt='' width='20' height='20'>";
	$x_treeAdmin = $treeAdmin;
	if ($x_treeAdmin &&
		($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3))
		{
		$usage="(".$MysqlTable.".publicuse=0 OR ".$MysqlTable.".publicuse=1)";
		}
	else
		{
		$usage="(".$MysqlTable.".publicuse=0 OR ".$MysqlTable.".publicuse=1) and ".$MysqlTable.".active=1";
		}
//	$result=db_query("SELECT * FROM ".$MysqlTable." WHERE ".$usage." Order by name", $GLOBALS["conn"]);
	$makeTreeSQL = "SELECT ";
	if (!empty($GLOBALS["makeTreeFields"]))
		{
		$makeTreeSQL .= $GLOBALS["makeTreeFields"];
		}
	else
		{
		$makeTreeSQL .= "*";
		}
	$makeTreeSQL .= " FROM ";
	if (!empty($GLOBALS["makeTreeFrom"]))
		{
		$makeTreeSQL .= $GLOBALS["makeTreeFrom"];
		}
	else
		{
		$makeTreeSQL .= $MysqlTable;
		}
//	$makeTreeSQL .= " WHERE tree_id Like '1#%'";
	$makeTreeSQL .= " WHERE ";

	if (!empty($GLOBALS["makeTreeWhere"]))
		{
		$makeTreeSQL .= $usage.$GLOBALS["makeTreeWhere"];
		}
	else
		{
		$makeTreeSQL .= $usage;
		}
	
	$makeTreeSQL .= " ORDER BY id";
	$result=db_query($makeTreeSQL, $GLOBALS["conn"]);
//	$result=db_query("SELECT * FROM ".$MysqlTable." WHERE ".$usage." Order by id ASC", $GLOBALS["conn"]);
/*
	if(db_num_rows($result)==0 )
		{
		return "<div align=center>No Folders Available</div><br><br>";
		}
*/
//print_r('hurra1<br>');
//print_r('<pre>');
//	$reset($Folder0);
	$x_treeAdmin = $treeAdmin;
	$usage="publicuse=0 OR publicuse=1";
	$result=mysqli_query($GLOBALS['conn'],"SELECT * FROM ".$MysqlTable." WHERE ".$usage." Order by name");
	while($Folder0=list($id,$name,$bgcolor,$fgcolor,$description,$active,$lang_id,$insert_user_id,$insert_datetime,$modify_user_id,$modify_datetime,$parent_id,$publicuse,$tree_id,$visitcounter,$lastvisit)=mysqli_fetch_array($result))
		{
		$table[$parent_id][$id]=$name;
		$partable[$id]=$parent_id;
		$Folder[$id]=$Folder0;
		};
//print_r($Folder0);
	unset($Folder0);
	$levels=treeLevelsService(0,$table,0);
	if(!isset($Folder[$Page]["name"]))
		{
		$Folder[$Page]["name"]="Home";
		}
	$name=$Folder[$Page]["name"];
	if (isset($_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"])) 
		$levelexpand = $_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"];
	else $levelexpand = 1;
	if($Page==0)
		{
		if(!isset($_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"]))
			{
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"]=1;
			}
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"]=-$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"];
		if (isset($_GET["treefull"])) $treeFullOpen = $_GET["treefull"];
		else $treeFullOpen = "";
/*
		if (isset($_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"])) 
			$levelexpand = $_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"];
		else $levelexpand = 1;
*/
		if (isset($_GET['Page'])) $treePage = $_GET['Page'];
		else $treePage = "";
		if (!ISSET($levelexpand) || empty($treePage)) $levelexpand = 1;
		if (ISSET($treePage))
			{
			if ($treePage == 'open')
				{
				$levelexpand = 100000;
				}
			else
				{
				$levelexpand = 1;
				}
			$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levelexpand"] = $levelexpand;
			}
/*
		if($_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"]<0)
			{
			$levelexpand=1;
			}
		else
			{
			$levelexpand=100000;
			}
*/
		$results="<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
		$results.="<tr height='2'><td></td></tr>";
		$results.="<tr><td valign='center' align='left' width=100%>";
		$results.="<table border='0' cellspacing='0' cellpadding='0'><tr><td align='left'>&nbsp;";
		if ($levelexpand == 1)
			{
			$results.="<a href='?Page=open'>";
			$results.="<img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"openButton")."' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"treeFullOpen")."' class='buttonBox'>";
			}
		else
			{
			$results.="<a href='?Page=close'>";
			$results.="<img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"closeButton")."' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"treeFullClose")."' class='buttonBox'>";
			}
		$results.="</a></td>";
		$results.="<td><span class='treeMenuText'>";
		if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
			{
//			treeItemCounter($Folder0[$key]["tree_id"]."%'");
			$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[0]["tree_id"]."%'");
			if (!empty($treeItemCounter))
				{
				$results.=" (".$treeItemCounter.")";
				}
			}
		$results.="</span>";
		$results.="</td>";
		$results.="</tr></table></td>";
		$results.="<td>";
		if ($GLOBALS["modulSelect"] != "pportal_topic")
			{
			if (viewModul($GLOBALS["modulSelect"],"treeItemSubmenu")==1)
				{
				$results.=treeItemAddEnable(0);
				}
			}
		$results.="</td>";
		$results.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
		$results.="</tr></table>";
		$results.=treeExpandService(0,$table,$partable,$Folder,$Page,0,$levelexpand);
		}
	else
		{
		$results="<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
		$results.= "<tr height='2'><td></td></tr>";
		$results.="<tr><td align='left' width=100%>";
		$results.="<table border='0' cellspacing='0' cellpadding='0'><tr><td valign='center' align='left'>&nbsp;";
		$results.="<a href='?Page=0'>";
		if ($levelexpand == 1)
			{
			$results.="<img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"openButton")."' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"treeFullOpen")."' class='buttonBox'>";
			}
		else
			{
			$results.="<img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"closeButton")."' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"treeFullClose")."' class='buttonBox'>";
			}
		$results.="</a></td>";
		$results.="<td><span class='treeMenuText'>";
		if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
			{
//			treeItemCounter($Folder0[$key]["tree_id"]."%'");
			$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$Page]["tree_id"]."%'");
			if (!empty($treeItemCounter))
				{
				$results.=" (".$treeItemCounter.")";
				}
			}
		$results.="</span>";
		$results.="</td>";
		$results.="</tr></table></td>";
		$results.="<td>";
		if ($GLOBALS["modulSelect"] != "pportal_topic")
			{
			if (viewModul($GLOBALS["modulSelect"],"treeItemSubmenu")==1)
				{
				$results.=treeItemAddEnable(0);
				}
			}
		$results.="</td>";
		$results.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
		$results.="</tr></table>";
		$id=$Page;
		$results.=treeNodesService($id,$table,$partable,$Folder,$Page,$levels);
		$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."expandtree"]=1;
		}
	$results.="<tr height='2'><td></td></tr>";
	return $results;
	}

function  treeLevelsService($parent_id,$table,$level)
	{
	$_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levels"][$parent_id]=$level;
	if (isset($table[$parent_id]))
		{
		while(list($key,$val)=each($table[$parent_id]))
			{
			if (isset($table[$key]))
				{
				treeLevelsService($key,$table,$level+1);
				}
			}
		}
	return $_SESSION[$GLOBALS["whichSystem"].$GLOBALS["modulSelect"]."levels"];
	}

function treeNodesService($id,$table,$partable,$Folder0,$Page,$levels)
	{
	$rez0="";
//	$imgfolder0="<img src='".$GLOBALS["imagePath"]."/folder.gif' alt='' width='20' height='20'>";
//	$imgfolder1="<img src='".$GLOBALS["imagePath"]."/folderopen.gif' alt='' width='20' height='20'>";
	$imgfolder0="";
	$imgfolder1="";
	$imgwidth="";
	if(isset($table[$id]))
		{
		$lisd=$table[$id];
		$id0=$id; $fiplevel=$levels[$id];
		while(list($key,$val)=each($lisd))
			{
			if($Page==$key)
				{
				$rez0.="<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr bgcolor='".$GLOBALS["treeActualBgColor"]."'>";
				$rez0.="<td width='1'><img src='".$GLOBALS["imagePath"]."tr.gif' width='".(($levels[$id]+1)*10)."' height='1'></td>";
				$rez0.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."treebulletred.gif'></td>";
				$rez0.="<td valign='center' align='left' width=100%>";
				$rez0.=$imgwidth.$imgfolder1."<a href='?Page=".$Folder0[$key]["id"]."' class='treeMenuText' style='color: red;'>".$Folder0[$key]["name"];
				if (!empty($Folder0[$key]["description"]) && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] != 1)
					{
					$rez0.=$GLOBALS["descriptionSign"];
					}
				if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
					{
					treeItemCounter($Folder0[$key]["tree_id"]."%'");
					$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$key]["tree_id"]."%'");
					if (!empty($treeItemCounter))
						{
						$rez0.=" (".$treeItemCounter.")";
						}
					}
				$rez0.="</span></a>";
				$rez0.="</td>";
				$rez0.="<td>";
				$rez0.=treeItemSubMenu($Folder0[$key]["id"],$Folder0[$key]["active"],$Folder0[$key]["is_read"]);
				$rez0.="</td>";
				$rez0.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
				$rez0.="</tr>";
/*
				if (!empty($Folder0[$key]["description"]))
					{
					$rez0.="<tr>";
					$rez0.="<td width='1'><img src='".$imagePath."tr.gif' width='".(($fiplevel+1)*10)."' height='1'></td>";
					$rez0.="<td style='border-style:groove;groove;border-color:#000000;border-width:thin'>";
					$rez0.="<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
					$rez0.="<tr height='30' bgcolor='" . $bgcolor . "' valign='top' align='left'>";
					$rez0.="<td width='10'></td>";
					$rez0.="<td><span class='phpmaker'>" . textWrapper($Folder0[$key]["description"]) . "</span></td>";
					$rez0.="<td width='10'></td>";
					$rez0.="</tr></table></td>";
					$rez0.="</tr>";
					}
*/
				$rez0.="</table>";
				}
			else
				{
				$rez0.="<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr>";
				$rez0.="<td width='1'><img src='".$GLOBALS["imagePath"]."tr.gif' width='".(($levels[$id]+1)*10)."' height='1'></td>";
				$rez0.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."treebullet.gif'></td>";
				$rez0.="<td valign='center' align='left' width=100%>";
				$rez0.=$imgwidth.$imgfolder0."<a href='?Page=".$Folder0[$key]["id"]."' class='treeMenuText'>".$Folder0[$key]["name"];
				if (!empty($Folder0[$key]["description"]) && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] != 1)
					{
					$rez0.=$GLOBALS["descriptionSign"];
					}
				if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
					{
					treeItemCounter($Folder0[$key]["tree_id"]."%'");
					$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$key]["tree_id"]."%'");
					if (!empty($treeItemCounter))
						{
						$rez0.=" (".$treeItemCounter.")";
						}
					}
				$rez0.="</span></a>";
				$rez0.="</td>";
				$rez0.="<td>";
				$rez0.=treeItemSubMenu($Folder0[$key]["id"],$Folder0[$key]["active"],$Folder0[$key]["is_read"]);
				$rez0.="</td>";
				$rez0.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
				$rez0.="</tr></table>";
				}
			}
		}
	$res="";
	while ($id!=0)
		{
		$fip=$partable[$id];
		$fiplevel=$levels[$fip];
		$fiplist=$table[$fip];
		$rez="";
		while(list($key,$val)=each($fiplist))
			{
			if($Page==$key)
				{
				if ($fiplevel==0 && viewModulParam($GLOBALS["modulSelect"],"treeMainItemsHead")==1)
					{
					$rez.="<table border='0' width='100%' cellspacing='0' cellpadding='0' class=treeitemheadbox><tr>";
					$rez.="<td valign='center' align='left' width=100%><span class=treeitemmenu>&nbsp;";
					$rez.=$Folder0[$key]["name"];
					$rez.="</span></td>";
					$rez.="</tr></table>";
					}
				$rez.="<table bgcolor='".$GLOBALS["treeActualBgColor"]."' border='0' width='100%' cellspacing='0' cellpadding='0'><tr bgcolor='".$GLOBALS["treeActualBgColor"]."'>";
				$rez.="<td width='1'><img src='".$GLOBALS["imagePath"]."tr.gif' width='".(($fiplevel+1)*10)."' height='1'></td>";
				$rez.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."treebulletred.gif'></td>";
				$rez.="<td valign='center' align='left' width=100%>";
				$rez.=$imgwidth.$imgfolder1."<a href='?Page=".$Folder0[$key]["id"]."' class='treeMenuText' style='color: red;'>".$Folder0[$key]["name"];
				if (!empty($Folder0[$key]["description"]) && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] != 1)
					{
					$rez.=$GLOBALS["descriptionSign"];
					}
				if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
					{
					treeItemCounter($Folder0[$key]["tree_id"]."%'");
					$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$key]["tree_id"]."%'");
					if (!empty($treeItemCounter))
						{
						$rez.=" (".$treeItemCounter.")";
						}
					}
				$rez.="</span></a>";
				$rez.="</td>";
				$rez.="<td>";
				$rez.=treeItemSubMenu($Folder0[$key]["id"],$Folder0[$key]["active"],$Folder0[$key]["is_read"]);
				$rez.="</td>";
				$rez.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
				$rez."</tr>";
/*
				if (!empty($Folder0[$key]["description"]))
					{
					$rez.="<tr>";
					$rez.="<td width='1'><img src='".$imagePath."tr.gif' width='".(($fiplevel+1)*10)."' height='1'></td>";
					$rez.="<td style='border-style:groove;groove;border-color:#000000;border-width:thin'>";
					$rez.="<table border=0 width='100%' cellspacing='0' cellpadding='0'>";
					$rez.="<tr height='30' bgcolor='" . $bgcolor . "' valign='top' align='left'>";
					$rez.="<td width='10'></td>";
					$rez.="<td><span class='phpmaker'>" . textWrapper($Folder0[$key]["description"]) . "</span></td>";
					$rez.="<td width='4'></td>";
					$rez.="</tr></table></td>";
					$rez.="</tr>";
					}
*/
				$rez.="</table>".$rez0;
				}
			else
				{
				if ($fiplevel==0 && viewModulParam($GLOBALS["modulSelect"],"treeMainItemsHead")==1)
					{
					$rez.="<table border='0' width='100%' cellspacing='0' cellpadding='0' class=treeitemheadbox><tr>";
					$rez.="<td valign='center' align='left' width=100%><span class=treeitemmenu>&nbsp;";
					$rez.=$Folder0[$key]["name"];
					$rez.="</span></td>";
					$rez.="</tr></table>";
					}
				$rez.="<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr>";
				$rez.="<td width='1'><img src='".$GLOBALS["imagePath"]."tr.gif' width='".(($fiplevel+1)*10)."' height='1'></td>";
				$rez.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."treebullet.gif'></td>";
				$rez.="<td valign='center' align='left' width=100%>";
				$rez.=$imgwidth.$imgfolder0."<a href='?Page=".$Folder0[$key]["id"]."' class='treeMenuText'>".$Folder0[$key]["name"];
				if (!empty($Folder0[$key]["description"]) && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] != 1)
					{
					$rez.=$GLOBALS["descriptionSign"];
					}
				if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
					{
					$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$key]["tree_id"]."%'");
					treeItemCounter($Folder0[$key]["tree_id"]."%'");
					if (!empty($treeItemCounter))
						{
						$rez.=" (".$treeItemCounter.")";
						}
					}
				$rez.="</span></a>";
				$rez.="</td>";
				$rez.="<td>";
				$rez.=treeItemSubMenu($Folder0[$key]["id"],$Folder0[$key]["active"],$Folder0[$key]["is_read"]);
				$rez.="</td>";
				$rez.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
				$rez.="</tr></table>";
				}
			if($id==$key)
				{
				$rez.=$res; $res="";
				}
			}
		$res.=$rez;
		$id=$partable[$id];
		}
	return $rez;
	}

function treeExpandService($parent_id,$table,$partable,$Folder0,$Page,$level,$levelexpand)
	{
	$list=$table[$parent_id]; $width=($level+1)*10; $result='';
	if (isset($list))
		{
		while(list($key,$val)=each($list))
			{
			if($level<$levelexpand)
				{
				if ($level==0 && viewModulParam($GLOBALS["modulSelect"],"treeMainItemsHead")==1)
					{
					$result.="<table border='0' width='100%' cellspacing='0' cellpadding='0' class=treeitemheadbox><tr>";
					$result.="<td valign='center' align='left' width=100%><span class=treeitemmenu>&nbsp;";
					$result.=$Folder0[$key]["name"];
					$result.="</span></td>";
					$result.="</tr></table>";
					}
				$result.="<table border='0' width='100%' cellspacing='0' cellpadding='0'><tr>";
				$result.="<td width='1'><img src='".$GLOBALS["imagePath"]."tr.gif' width='".$width."' height='1'></td>";
				$result.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."treebullet.gif'></td>";
				$result.="<td valign='center' align='left' width=100%>";
				$result.="<a href='?Page=".$Folder0[$key]["id"]."' class='treeMenuText'>".$Folder0[$key]["name"];
				if (!empty($Folder0[$key]["description"]) && $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] != 1)
					{
					$result.=$GLOBALS["descriptionSign"];
					}
				if (viewModul($GLOBALS["modulSelect"],"notreecount")!=1)
					{
					treeItemCounter($Folder0[$key]["tree_id"]."%'");
					$treeItemCounter = treeCounter($GLOBALS["treecountSQL"]."'".$Folder0[$key]["tree_id"]."%'");
					if (!empty($treeItemCounter))
						{
						$result.=" (".$treeItemCounter.")";
						}
					}
				$result.="</span></a>";
				$result.="</td>";
				$result.="<td>";
				$result.=treeItemSubMenu($Folder0[$key]["id"],$Folder0[$key]["active"],$Folder0[$key]["is_read"]);
				$result.="</td>";
				$result.="<td width='2' valign='top'><img src='".$GLOBALS["imagePath"]."tr.gif'></td>";
				$result.="</tr></table>";
				}
			if (isset($table[$key]))
				{
				$result.=treeExpandService($key,$table,$partable,$Folder0,$Page,$level+1,$levelexpand);
				}
			}
		}
	return $result;
	}

function treeItemSubMenu($p_treeItem,$p_treeItemActive,$p_treeItemNew)
	{
	$treeItemSubmenu = "";
	if (viewModul($GLOBALS["modulSelect"],"treeItemSubmenu")==1)
		{
		$treeItemPrev = $p_treeItem;
		if ($GLOBALS["modulSelect"] == "pportal_topic")
			{
			$treePartnerSQL = "SELECT * FROM ".$GLOBALS["modulSelect"]." WHERE bportal_id=".$p_treeItem;
			$treePartnerSQL .= " AND partner_id=".$_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
			$treePartnerRs = db_query($treePartnerSQL, $GLOBALS["conn"]);
			$p_treeItem="";
			if ($treePartnerRs && $treePartnerRow = db_fetch_array($treePartnerRs))
				{
				$p_treeItem = $treePartnerRow["id"];
				$x_description = $treePartnerRow["description"];
				$p_treeItemActive = $treePartnerRow["active"];
				}
			}
		if (!empty($p_treeItem))
			{
			if ($GLOBALS["onlyView"] != 1 ) $treeItemSubmenu = treeItemActive($p_treeItem,$p_treeItemActive,$p_treeItemNew);
//			$treeItemSubmenu .=treeItemOpen($p_treeItem);
			$treeItemSubmenu .=treeItemViewEnable($p_treeItem);
			if ($GLOBALS["onlyView"] != 1 ) $treeItemSubmenu .=treeItemEditEnable($p_treeItem);
			if ($GLOBALS["onlyView"] != 1 ) $treeItemSubmenu .=treeItemDeleteEnable($p_treeItem);
			if ($GLOBALS["modulSelect"] != "pportal_topic")
				{
				if ($GLOBALS["onlyView"] != 1 ) $treeItemSubmenu .=treeItemAddEnable($p_treeItem);
				}
			}
		else
			{
			if ($GLOBALS["onlyView"] != 1 ) $treeItemSubmenu .=treeItemAddEnable($treeItemPrev);
			}
		}
	return $treeItemSubmenu;
	}

function treeItemActive($p_treeItem,$p_treeItemActive,$p_treeItemNew)
	{
	$treeItemActive = "";
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$treeItemActive .= "<td width='40' align='center'><span class='phpmaker'>";
		if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd || ($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit) 
			{ 
			$treeItemActive .= "<a href='index.php?modulTable=".$GLOBALS["modulSelect"]."&changeYesNo=active&actPermission=".$p_treeItemActive."&key_record=" . urlencode($p_treeItem) . "'>";
			}
		$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
		$treeItemNewPict = "";
		if ($is_newitemcount!=1 &&
			($p_treeItemNew != 1 || is_null($p_treeItemNew)))
			{
			$treeItemNewPict = "new";
			}

		if (!is_null($p_treeItemActive) && $p_treeItemActive <> 0) 
			{
			$treeItemActive .= "<img src='".$GLOBALS["imageButton"]."pipa20x20".$treeItemNewPict.".gif' border='0' title='".$GLOBALS["enable"]["yes"]."' class='buttonBox'>";
			}
		else
			{
			$treeItemActive .= "<img src='".$GLOBALS["imageButton"]."x20x20".$treeItemNewPict.".gif' border='0' title='".$GLOBALS["enable"]["no"]."' class='buttonBox'>";
			}
		if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd || ($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit) 
			{ 
			$treeItemActive .= "</a>";
			}
		$treeItemActive .= "</span></td>";
		}
	return $treeItemActive;
	}

function treeItemOpen($p_treeItem)
	{
	$treeItemOpen = "";
	if (viewModul($GLOBALS["modulSelect"],"nextmodul")!="")
		{
		if (($GLOBALS["ewCurSec"] & ewAllowView) == ewAllowView) 
			{ 
			$treeItemOpen .= "<td>";
			if ($p_treeItem != NULL)
				{
				$treeItemOpen .= "<a href='index.php?modulSelect=".viewModul($GLOBALS["modulSelect"],"nextmodul")."&modulAction=list&key_m=" . urlencode($p_treeItem) . "&cmd=reset'>";
				}
			else
				{
				$treeItemOpen .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$treeItemOpen .= "<img src='" . $GLOBALS["imageButton"] . "dictionary20x20.gif' border='0' name='view' title='".viewModulParam($GLOBALS["modulSelect"],"topic_open")."'></a></td>";
			}
		}
	return $treeItemOpen;
	}

function treeItemViewEnable($p_treeItem)
	{
	$treeItemEnable = "";
	if (($GLOBALS["ewCurSec"] & ewAllowView) == ewAllowView) 
		{ 
		if (!isset($GLOBALS["noView"]) || !$GLOBALS["noView"])
			{
			$treeItemEnable .= "<td>";
			if ($p_treeItem != NULL)
				{
				$treeItemEnable .= "<a href='index.php?modulAction=view&key=" . $p_treeItem . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$treeItemEnable .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$treeItemEnable .= "<img src='" . $GLOBALS["imageButton"] . "view20x20.gif' border='0' name='view' title='".viewModulParam($GLOBALS["modulSelect"],"viewTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
//			$treeItemEnable .= "<td><img src='" . $GLOBALS["imageButton"] . "nobutton20x20.gif' border='0' class='buttonBox'></td>";
			}
		}
	return $treeItemEnable;
	}

function treeItemEditEnable($p_treeItem)
	{
	$treeItemEnable = "";
	if (($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit) 
		{ 
		if (!isset($GLOBALS["noEdit"]) || !$GLOBALS["noEdit"])
			{
			$treeItemEnable .= "<td>";
			if ($p_treeItem != NULL)
				{
				$treeItemEnable .= "<a href='index.php?modulAction=edit&key=" . $p_treeItem . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$treeItemEnable .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$treeItemEnable .= "<img src='" . $GLOBALS["imageButton"] . "edit20x20.gif' border='0' name='edit' title='".viewModulParam($GLOBALS["modulSelect"],"editTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
			$treeItemEnable .= "<td><img src='" . $GLOBALS["imageButton"] . "nobutton20x20.gif' border='0' class='buttonBox'></td>";
			}
		}
	return $treeItemEnable;
	}

function treeItemDeleteEnable($p_treeItem)
	{
	$treeItemEnable = "";
	if (($GLOBALS["ewCurSec"] & ewAllowDelete) == ewAllowDelete) 
		{ 
		if (!isset($GLOBALS["noDelete"]) || !$GLOBALS["noDelete"])
			{
			$treeItemEnable .= "<td>";
			if ($p_treeItem != NULL)
				{
				$treeItemEnable .= "<a href='index.php?modulAction=delete&key=" . $p_treeItem . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$treeItemEnable .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$treeItemEnable .= "<img src='" . $GLOBALS["imageButton"] . "delete20x20.gif' border='0' name='delete' title='".viewModulParam($GLOBALS["modulSelect"],"deleteTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
			$treeItemEnable .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0' class='buttonBox'></td>";
			}
		}
	return $treeItemEnable;
	}

function treeItemAddEnable($p_treeItem)
	{
	$treeItemEnable = "";
	if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd)
		{ 
		$treeItemEnable.="<td>";
		$treeItemEnable.="<a href='?modulAction=add&parent_id=".$p_treeItem."' class='header'><img src='" . $GLOBALS["imageButton"] . "plus20x20.gif' border='0' name='view' title='".viewModulParam($GLOBALS["modulSelect"],"addTitle")."' class='buttonBox'></span></a>";
		$treeItemEnable.="</td>";
		}		
	return $treeItemEnable;	
	}
function modulHeader($p_search)
	{
	$result="";
	$menuCounter=sizeof($GLOBALS["topMenuDim"]);
	for ($menuCount = 0;$menuCount < $menuCounter;$menuCount++)
		{
		if ($GLOBALS["topMenuDim"][$menuCount]["name"] == $p_search)
			$result = $GLOBALS["topMenuDim"][$menuCount]["title"];
		}
	return $result;
	}

function header2()
	{
	$header2 = "<div id='statusBox'>";
	$header2 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
	$header2 .= "<tr>";
	$header2 .= "<td width='80' align='right'><span class='statusText'>". date('Y.m.d.<br>',time()) . "</span></td>";
	$header2 .= "<td align='center'><span class='statusText'><p>".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["title"]."</p></td>";
	$header2 .= "<td width='80'><span class='statusText'><p>&nbsp</p></span></td>";
	$header2 .= "</tr>";
	$header2 .= "</table>";
	$header2 .= "</div>";
	$header2 .= "<div id='contentBox'>";
	return $header2;
	}

function header3()
	{
	$header3 = "<div id='statusBox'>";
	$header3 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'><p>";
	$header3 .= "<tr>";
	$header3 .= "<td width='80' align='right'><span class='statusText'><p>". date('Y.m.d.<br>',time()) . "</p></span></td>";
	$header3 .= "<td align='center'><span class='statusText'><p>".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["title"]."</p></td>";
	$header3 .= "<td width='80'><span class='statusText'><p>&nbsp</p></span></td>";
	$header3 .= "</tr>";
	$header3 .= "</table>";
	$header3 .= "</div>";

	$header3 .= "<div id='statusBox2'>";
	$header3 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
	$header3 .= "<tr>";
	$header3 .= "<td align='center'><span class='statusText2'><p>".viewModulParam($GLOBALS["modulSelect"],$GLOBALS["modulAction"]."Title")."</p></td>";
	$header3 .= "</tr>";
	$header3 .= "</table>";
	$header3 .= "</div>";

	if (isset($GLOBALS["x_errorText"]) && $GLOBALS["x_errorText"] != "")
		{
		$header3 .= "<div id='errorMessageBox'>";
		$header3 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
		$header3 .= "<tr><td align='center'><p>";
		$header3 .= "<span class='errorMessageText'>";
		$header3 .= $GLOBALS["x_errorText"];
		$header3 .= "</p></span>";
		$header3 .= "</td></tr></table>";
		$header3 .= "</div>";
		}
	$header3 .= "<div id='contentBox'>";
	return $header3;
	}

function statusHeader($p_modulSelect,$p_modulAction)
	{
	$header3 = "";
//	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] != -1 )
	if ($GLOBALS["onlyView"] != 1 && $_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] > 1)
		{
		$header3 = "<div id='statusBox'>";
		$header3 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'><p>";
		$header3 .= "<tr>";
		$header3 .= "<td width='80' align='right'><span class='statusText'><p>". date('Y.m.d.<br>',time()) . "</p></span></td>";
		$header3 .= "<td align='center'><span class='statusText'><p>".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["title"]."</p></td>";
		$header3 .= "<td width='80'><span class='statusText'><p>&nbsp</p></span></td>";
		$header3 .= "</tr>";
		$header3 .= "</table>";
		$header3 .= "</div>";
		if ($p_modulAction != "list")
			{
			$header3 .= "<div id='statusBox2'>";
			$header3 .= "<table border='0' cellspacing='0' cellpadding='0'>";
			$header3 .= "<tr>";
			$header3 .= "<td align='center'><span class='statusText2'><p>".viewModulParam($p_modulSelect,$p_modulAction."Title")."</p></td>";
			$header3 .= "</tr>";
			$header3 .= "</table>";
			$header3 .= "</div>";
			}
		if (isset($GLOBALS["x_errorText"]) && $GLOBALS["x_errorText"] != "")
			{
			$header3 .= "<div id='errorMessageBox'>";
			$header3 .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
			$header3 .= "<tr><td align='center'><p>";
			$header3 .= "<span class='errorMessageText'>";
			$header3 .= $GLOBALS["x_errorText"];
			$header3 .= "</p></span>";
			$header3 .= "</td></tr></table>";
			$header3 .= "</div>";
			}
		}
	$header3 .= "<div id='contentBox'>";
	return $header3;
	}

function activateTd($which_field)
	{
	$activatetd = "<td class='color6'><span class='phpmaker'>";
	if ($GLOBALS[$which_field]) 
		{
		$activatetd .= "<INPUT NAME='".$which_field."' TYPE='checkbox' CHECKED value='true'>";
		}
	else
		{
		$activatetd .= "<INPUT NAME='".$which_field."' TYPE='checkbox' value='false'>";
		}
	$activatetd .= "</td>";
	return $activatetd;
	}

function activateTr($which_field,$which_head)
	{
	$activatetr = "";
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$activatetr = "<tr>";
		$activatetr .= "<td class='color2'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],$which_head)."&nbsp;</span></td>";
		$activatetr .= "<td class='color6'><span class='phpmaker'>";
		if ($GLOBALS[$which_field]) 
			{
			$activatetr .= "<INPUT NAME='".$which_field."' TYPE='checkbox' CHECKED value='true'>";
			}
		else
			{
			$activatetr .= "<INPUT NAME='".$which_field."' TYPE='checkbox' value='false'>";
			}
		$activatetr .= "</td>";
		$activatetr .= "</tr>";
		}
	else
		{
		$activatetr .= "<input type='hidden' name='".$which_field."' value='" . htmlspecialchars($GLOBALS[$which_field]) . "'>";
		}
		return $activatetr;
	}

// Switch active
function activeTd($x_which_field,$yes_tooltip,$no_tooltip)
	{
	$back_text = "";
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
/*
		if (!isset($GLOBALS["bgcolor"]))
			$GLOBALS["bgcolor"] = $GLOBALS["color6"];
		else
			$GLOBALS["bgcolor"] = $GLOBALS["bgcolor"];
*/
		$back_text .= "<td align='center'>&nbsp;";
		$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
		$itemNewPict = "";
		if ($is_newitemcount==1 &&
			($GLOBALS["x_is_read"] != 1 || is_null($GLOBALS["x_is_read"])))
			{
			$itemNewPict = "new";
			}
		if (!is_null($x_which_field) && $x_which_field <> 0) 
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."pipa".$itemNewPict.".gif' border='0' title='".$yes_tooltip."'>";
			}
		else
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."x".$itemNewPict.".gif' border='0' title='".$no_tooltip."'>";
			}
		$back_text .= "</td>";
		}
	return $back_text;
	}
	
// Switch active
function changeYesNo($which_permission,$x_which_field,$yes_tooltip,$no_tooltip)
	{
	$back_text = "";
	if (($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3) && $GLOBALS["onlyView"] != 1)
		{
		$back_text .= "<td align='center'>";
		if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd || ($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit) 
			{ 
			$back_text .= "<a href='index.php?modulTable=";
			if (isset($GLOBALS["x_modulname"])) $back_text .= $GLOBALS["x_modulname"];
			else $back_text .= $GLOBALS["modulSelect"];
			$back_text .= "&changeYesNo=".$which_permission."&actPermission=".$x_which_field."&key_record=" . urlencode($GLOBALS["x_id"]) . "'>";
			}
		$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
		$itemNewPict = "";
		if ($is_newitemcount==1 &&
			($GLOBALS["x_is_read"] != 1 || is_null($GLOBALS["x_is_read"])))
			{
			$itemNewPict = "new";
			}
		if (!is_null($x_which_field) && $x_which_field <> 0) 
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."pipa".$itemNewPict.".gif' border='0' title='".$yes_tooltip."'>";
			}
		else
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."x".$itemNewPict.".gif' border='0' title='".$no_tooltip."'>";
			}
		if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd || ($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit) 
			{ 
			$back_text .= "</a>";
			}
		$back_text .= "</td>";
		}
	return $back_text;
	}

function changeYesNoReally($p_modulSelect)
	{
	if (isset($_GET["changeYesNo"])) $x_changeYesNo = $_GET["changeYesNo"];
	else $x_changeYesNo = "";
	if (isset($_GET["modulTable"])) $x_modulTable = $_GET["modulTable"];
	else $x_modulTable = $GLOBALS["modulSelect"];
	if (!empty($x_changeYesNo))
		{
		$w_actual_datetime = db_actual_datetime();
		$x_key_record = $_GET["key_record"];
		$x_actPermission = intval($_GET["actPermission"]);
		if ($x_actPermission != 1)
			{
			$x_newPermission = 1;
			}
		else
			{
			$x_newPermission = 0;
			}
		$updatePermissionSQL = "UPDATE " . $x_modulTable . " SET ";
		$updatePermissionSQL .= "modify_user_id = ".@$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"]. ",";			
		$updatePermissionSQL .= "modify_datetime = '".$w_actual_datetime."',";			
		$updatePermissionSQL .= $x_changeYesNo."=".$x_newPermission;			
		$updatePermissionSQL .= " WHERE id= '".$x_key_record."'";
		$updatePermissionSQLrs = db_query($updatePermissionSQL, $GLOBALS["conn"]); //or die(db_error());
		}
	}

function activeTr($x_which_field,$which_head,$yes_tooltip,$no_tooltip)
	{
	$back_text = "";
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$back_text .= "<tr>";
		$back_text .= "<td class='color2'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],$which_head)."&nbsp;</span></td>";
		$back_text .= "<td class='color6'>";
		$itemNewPict="";
		if ($which_head == "active")
			{
			$is_newitemcount = viewModulParam($GLOBALS["modulSelect"],"is_newitemcount");
			if (isset($is_newitemcount) &&
				($GLOBALS["x_is_read"] != 1 || is_null($GLOBALS["x_is_read"])))
				{
				$itemNewPict="new";
				}
			}
		if (!is_null($x_which_field) && $x_which_field <> 0) 
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."pipa".$itemNewPict.".gif' border='0' title='".$yes_tooltip."'>";
			}
		else
			{
			$back_text .= "<img src='".$GLOBALS["imageButton"]."x".$itemNewPict.".gif' border='0' title='".$no_tooltip."'>";
			}
		$back_text .= "</td>";
		$back_text .= "</tr>";
		}
		return $back_text;
	}

function footer($p_modulFooter)
	{
	$footer = "";
	if (!empty($p_modulFooter))
		{
		$footer .= "<div id='navigationBox'>";
		$footer .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
		$footer .= "<tr>";
		$footer .= "<td width='10'></td>";
		$footer .= "<td width='165'></td>";
		if ($p_modulFooter!="view")
			{
			$buttonsize = getimagesize(urldecode($GLOBALS["imageButton"]."ok.gif"));
			$footer .= "<td align='center'><input type='submit' name='Action' value='&nbsp;' style='width:" . $buttonsize[0] . ";height:" . $buttonsize[1] . ";background-color:transparent;background-image: url(".$GLOBALS["imageButton"]."ok.gif);background-repeat:no-repeat;background-position:center;border:0' title='".viewModulParam($GLOBALS["modulSelect"],$p_modulFooter."Title")."'></td>";
			}
		else
			{
			$footer .= "<td align='center'>&nbsp;</td>";
			}			
		$footer .= "<td width='165' align='right'>";
		if (!empty($GLOBALS["whichBack"]))
			{
//			$footer .= "<a href='index.php?modulAction=".$GLOBALS["whichBack"]."'><img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a>";
			$footer .= "<a href='".$GLOBALS["whichBack"]."'><img src='".$GLOBALS["imageButton"].viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a>";
			}
		$footer .= "</td>";
		$footer .= "<td width='10'></td>";


		$footer .= "</tr>";
		$footer .= "</form>";
		$footer .= "</table>";
//		$footer .= "</form>";
		$footer .= "</div>";
		}
//	$footer .= "</td></tr>";
//	$footer .= advert("bottomline",viewModul($GLOBALS["modulSelect"],"bottomlineadvert"));
//	$footer .= "</table>";
//	$footer .= "</form>";
// Footer

	$footer .= pportal_plus("topFooter");
	$footer .= "<div id='footerBox'>";
	$footer .= "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
	$footer .= "<tr>";
	$footer .= "<td align='left'><span class='footerText'><p>".$GLOBALS["copyright"]."</p></span></td>";
	$footer .= "</tr>";
	$footer .= "</table>";
	$footer .= "</div>";
	$footer .= "</div>";
	$footer .= "</body>";
	$footer .= "</html>";
	$GLOBALS["htmlPage"] .= $footer;
	ECHO $GLOBALS["htmlPage"];
//	debug("debug.txt",true);
	}

function srch_footer()
	{
	$srch_footer = "</table>";
	$srch_footer .= "</td></tr>";
	$srch_footer .= "<tr height='10'><td align='center'>";
	$buttonsize = getimagesize(urldecode($GLOBALS["imageButton"] . "ok.gif"));
	$srch_footer .= "<input type='submit' name='Action' value='&nbsp;' style='width:" . $buttonsize[0] . ";height:" . $buttonsize[1] . ";background-color:transparent;background-image: url(images/public/" . $actdesign . "/button/ok.gif);background-repeat:no-repeat;background-position:center;border:0'>";
	$srch_footer .= "</td></tr>";
	$srch_footer .= "</form>";
	$srch_footer .= "</table>";
	return $srch_footer;
	}
function subMenu($p_modulSelect)
	{
	$subMenuHTML = "";
//	if (!isset($GLOBALS["which_action"])) $GLOBALS["which_action"] = $GLOBALS["which_modul"];
	if (!isset($GLOBALS["plus_param"])) $GLOBALS["plus_param"] = "";
	$subMenuHTML .= "<tr><td valign='center' align='center'>";
	$subMenuHTML .= "<table border=0 cellspacing='0' cellpadding='0'>";
	$subMenuHTML .= "<tr align='center' valign='center'>";
	$subMenuHTML .= "<td></td>";
	$subButtonSize = getimagesize(urldecode($GLOBALS["imageButton"] . 'view.gif'));
	$subWidthSize = $subButtonSize[0];
	$subHeightSize = $subButtonSize[1]+4;
	$subMenuHTML .= "<td height='".$subHeightSize."'>&nbsp;</td>";
	if (($GLOBALS["ewCurSec"] & ewAllowView) == ewAllowView) 
		{ 
		if (!isset($GLOBALS["noView"]) || !$GLOBALS["noView"])
			{
			$subMenuHTML .= "<td>";
			if ((@$GLOBALS["row"]["id"] != NULL))
				{
				$subMenuHTML .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=view&key=" . urlencode($GLOBALS["x_id"]) . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$subMenuHTML .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$subMenuHTML .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"viewButton")."' border='0' name='view' title='".viewModulParam($GLOBALS["modulSelect"],"viewTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
//			$subMenuHTML .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0'></td>";
			}

		}
	if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd && $GLOBALS["onlyView"] != 1  &&
		($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 || $_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3))
		{ 
		$subMenuHTML .= "<td>";
		if (!isset($GLOBALS["noCopy"]) || !$GLOBALS["noCopy"])
			{
			if ((@$GLOBALS["row"]["id"] != NULL))
				{
				$subMenuHTML .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=add&key=" . urlencode($GLOBALS["x_id"]) . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$subMenuHTML .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$subMenuHTML .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"copyButton")."' border='0' name='copy' title='".viewModulParam($GLOBALS["modulSelect"],"copyTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
//			$subMenuHTML .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0'></td>";
			}

		} 
	if (($GLOBALS["ewCurSec"] & ewAllowEdit) == ewAllowEdit && $GLOBALS["onlyView"] != 1) 
		{ 
		if (!isset($GLOBALS["noEdit"]) || !$GLOBALS["noEdit"])
			{
			$subMenuHTML .= "<td>";
			if ((@$GLOBALS["row"]["id"] != NULL))
				{
				$subMenuHTML .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=edit&key=" . urlencode($GLOBALS["x_id"]) . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$subMenuHTML .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$subMenuHTML .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"editButton")."' border='0' name='edit' title='".viewModulParam($GLOBALS["modulSelect"],"editTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
//			$subMenuHTML .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0'></td>";
			}

//		$subMenuHTML .= "<td>&nbsp;</td>";
		}
	if (($GLOBALS["ewCurSec"] & ewAllowDelete) == ewAllowDelete && $GLOBALS["onlyView"] != 1) 
		{ 
		if (!isset($GLOBALS["noDelete"]) || !$GLOBALS["noDelete"])
			{
			$subMenuHTML .= "<td>";
			if ((@$GLOBALS["row"]["id"] != NULL))
				{
				$subMenuHTML .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=delete&key=" . urlencode($GLOBALS["x_id"]) . $GLOBALS["plus_param"]."'>";
				}
			else
				{
				$subMenuHTML .= "<a href=\"" . "javascript:alert('Invalid Record! Key is null');" . "\">";
				}
			$subMenuHTML .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"deleteButton")."' border='0' name='delete' title='".viewModulParam($GLOBALS["modulSelect"],"deleteTitle")."' class='buttonBox'></a></td>";
			}

		else
			{
//			$subMenuHTML .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0'></td>";
			}

		$subMenuHTML .= "<td>&nbsp;</td>";
		} 
//	$subMenuHTML .= "<td>&nbsp;</td>";
	$subMenuHTML .= "</tr></table>";
	$subMenuHTML .= "</td></tr>";
	return $subMenuHTML;
	}

function navigation($p_modulSelect)
	{
	// Navigation form 
	$navigation = "";
	$navigation .= "</div>";
	if (viewModulParam($GLOBALS["modulSelect"],"noNavigation") != 1	&& $_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] > 1)
		{
		$navigation .= "<div id='navigationBox'>";
		if ($GLOBALS["totalRecs"] > 0)
			{
			$GLOBALS["rsEof"] = ($GLOBALS["totalRecs"] < ($GLOBALS["startRec"] + $GLOBALS["displayRecs"]));
			$GLOBALS["PrevStart"] = $GLOBALS["startRec"] - $GLOBALS["displayRecs"];
			if ($GLOBALS["PrevStart"] < 1) $GLOBALS["PrevStart"] = 1;
			$GLOBALS["NextStart"] = $GLOBALS["startRec"] + $GLOBALS["displayRecs"];
			if ($GLOBALS["NextStart"] > $GLOBALS["totalRecs"] ) $GLOBALS["NextStart"] = $GLOBALS["startRec"];
			$GLOBALS["LastStart"] = intval(($GLOBALS["totalRecs"]-1)/$GLOBALS["displayRecs"])*$GLOBALS["displayRecs"]+1;
			if ($GLOBALS["startRec"] > $GLOBALS["totalRecs"])
				{
				$GLOBALS["startRec"] = $GLOBALS["totalRecs"];
				}
			$GLOBALS["stopRec"] = $GLOBALS["startRec"] + $GLOBALS["displayRecs"] - 1;
			$GLOBALS["recCount"] = $GLOBALS["totalRecs"] - 1;
			if ($GLOBALS["rsEof"])
				{
				$GLOBALS["recCount"] = $GLOBALS["totalRecs"];
				}
			if ($GLOBALS["stopRec"] > $GLOBALS["recCount"])
				{
				$GLOBALS["stopRec"] = $GLOBALS["recCount"];
				}
			$navigation .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
			$navigation .= "<tr valign='center' width='165'><td width='10'></td><td width='180' align='left'><span class='navigationText'>";
			$navigation .= viewModulParam($GLOBALS["modulSelect"],"item")." <b>" . $GLOBALS["startRec"] . " - " . $GLOBALS["stopRec"] . " / " . $GLOBALS["totalRecs"] . "</b> </span></td>";
			$navigation .= "<form name='navigation'>";
			$navigation .= "<td align='center' valign='top'>";
			$navigation .= "<table border='0' cellspacing='0' cellpadding='0'>";
			$navigation .= "<tr><td align='left'><span class='navigationText'>".viewModulParam($GLOBALS["modulSelect"],"page")."&nbsp;</span></td>";
			// first page button
			if ($GLOBALS["startRec"] == 1)
				{
				$navigation .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0' class='buttonBox'></td>";
				}
			else
				{
				$navigation .= "<td><a href='index.php?start=1'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"firstButton")."' border=0 name='first' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"firstTitle")."'></a></td>";
				}
			// previous page button
			if ($GLOBALS["PrevStart"] == $GLOBALS["startRec"])
				{
				$navigation .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0' class='buttonBox'></td>";
				}
			else
				{
				$navigation .= "<td><a href='index.php?start=" . $GLOBALS["PrevStart"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"prevButton")."' border=0 name='backward' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"prevTitle")."'></a></td>";
				}
			// current page number
			$navigation .= "<td><span class='navigationText'><input type='text' name='pageno' value='";
			$navigation .= intval(($GLOBALS["startRec"]-1)/$GLOBALS["displayRecs"])+1;
			$navigation .= "' size='4' style='text-align:right'></span></td>";
			$navigation .= "<td width='30' align='left'><span class='navigationText'>/<b>";
			$navigation .= intval(($GLOBALS["totalRecs"]-1)/$GLOBALS["displayRecs"])+1;
			$navigation .= "</b>&nbsp;</span></td>";
			// next page button
			if ($GLOBALS["NextStart"] == $GLOBALS["startRec"])
				{
				$navigation .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0' class='buttonBox'></td>";
				}
			else
				{
				$navigation .= "<td><a href='index.php?start=" . $GLOBALS["NextStart"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"nextButton")."' border=0 name='forward' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"nextTitle")."'></a></td>";
				}
			// last page button 
			if ($GLOBALS["LastStart"] == $GLOBALS["startRec"])
				{
				$navigation .= "<td><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"noButton")."' border='0' class='buttonBox'></td>";
				}
			else
				{
				$navigation .= "<td><a href='index.php?start=" . $GLOBALS["LastStart"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"lastButton")."' border=0 name='last' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"lastTitle")."'></a></td>";
				}
			if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd)
			{
				if ((!isset($GLOBALS["noAdd"]) || !$GLOBALS["noAdd"]) && (!isset($GLOBALS["treeAdmin"]) || !$GLOBALS["treeAdmin"]))
					{
					$navigation .= "<td>";
					$navigation .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=add" . $GLOBALS["plus_param"]."'>";
				$navigation .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"addButton")."' border=0 name='plus' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"addTitle")."'></a></td>";
					}
				}
			$navigation .= "</form>";	
			$navigation .= "</td></tr></table></td>";
			$navigation .= "<td width=165' align='right'>";
			if (!empty($GLOBALS["whichBack"]))
				{
//				$navigation .= "<a href='index.php?modulAction=" . $GLOBALS["whichBack"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a>";
				$navigation .= "<a href='" . $GLOBALS["whichBack"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a>";
				}
			$navigation .= "</td>";
			$navigation .= "<td width='10'></td>";
			}
		else
			{
			$navigation .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
			$navigation .= "<tr>";
			$navigation .= "<td width='180'></td>";
			$navigation .= "<td align='center'><span class='navigationText'>";
			if (($GLOBALS["ewCurSec"] & ewAllowList) == ewAllowList)
				{
				$navigation .= "Nincs találat!";
				}
			else
				{
				$navigation .= "Nincs jogosultság!";
				}
			$navigation .= "</span></td>";
			if (($GLOBALS["ewCurSec"] & ewAllowAdd) == ewAllowAdd)
				{
				if (!isset($GLOBALS["noAdd"]) || !$GLOBALS["noAdd"])
					{
					$navigation .= "<td>";
					$navigation .= "<a href='index.php?modulSelect=".$p_modulSelect."&modulAction=add" . $GLOBALS["plus_param"]."'>";
					$navigation .= "<img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"addButton")."' border=0 name='plus' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"addTitle")."'></a></td>";
					}
				}
			$navigation .= "</td>";
			$navigation .= "<td width='165'></td>";
			if (!empty($GLOBALS["whichBack"]))
				{
//				$navigation .= "<td align='right'><a href='index.php?modulAction=" . $GLOBALS["whichBack"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a></td>";
				$navigation .= "<td align='right'><a href='" . $GLOBALS["whichBack"] . "'><img src='" . $GLOBALS["imageButton"] . viewModulParam($GLOBALS["modulSelect"],"backButton")."' border=0 name='back' class='buttonBox' title='".viewModulParam($GLOBALS["modulSelect"],"backTitle")."'></a></td>";
				}
			$navigation .= "<td width='10'></td>";
			}
		$navigation .= "</td></tr></table>";
		$navigation .= "</div>";
		}
	return $navigation;
	}

function searchTop()
	{
	if (($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3))
		{
		$leftWidth = viewModulParam($GLOBALS["modulSelect"],"leftWidthAdmin");
		}
	else
		{
		$leftWidth = viewModulParam($GLOBALS["modulSelect"],"leftWidthUser");
		}
	?>
	<?php
$searchtop = "<div class='leftSidebox'>";
	$searchtop = "<tr valign='top' align='center'><td width='".$leftWidth."' class='leftSideBox'>";
//	if (!isset($GLOBALS["which_action"])) $GLOBALS["which_action"] = $GLOBALS["which_modul"];
//	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] != -1 &&
	if ($GLOBALS["modulSelect"]!="pportal_topic")
		{
		$searchtop .= "<table border=0 width='100%' class='color1' cellspacing='0' cellpadding='0'>";
		$searchtop .= "<form action='index.php?modulAction=". $GLOBALS["modulAction"] . "' method='post' name='listsrch'>";
		$searchtop .= "<tr height='5'><td class='color3'></td></tr>";
		if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] > 1)
			{
			if ((modulPermission(viewModul("message_wall","name")) & ewAllowview) == ewAllowview)
				{
				$messageFilter = "active=1 AND is_read != 1";
				$messageFilter .= " AND target_user_id=".$_SESSION[$GLOBALS["whichSystem"] . "status_UserID"];
				$messagesql = "SELECT COUNT(*) AS messcount FROM message_wall WHERE " .$messageFilter;
				$messagers = db_query($messagesql, $GLOBALS["conn"]);
				$messagerow = db_fetch_array($messagers);
				$messagecount = @$messagerow["messcount"];
				if ($messagecount > 0)
					{
					$searchtop .= "<tr valign='center' align='left'>";
					$searchtop .= "<td align='center'>";
					$searchtop .= "<table width='100%' border=0 class='color1' cellspacing='1' cellpadding='2'>";
					$searchtop .= "<tr valign='center'>";
					$searchtop .= "<td width='50' align='center'>";
					$searchtop .= "<a href='index.php?modulSelect=message_wall&modulAction=list&cmd=resetall'>";
					$searchtop .= "<img src='" .$GLOBALS["modul"]["message_wall"]["icon"] . "' border=0 name='newmessage_wall' title='".viewModul("message_wall","title")."'></a>";
					$searchtop .= "</td>";
					$searchtop .= "<td>";
					$searchtop .= "<span class='phpmaker'><b>".$messagecount."</b>&nbsp;".viewModulParam($GLOBALS["modulSelect"],"newitem")."</span>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "</table>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "<tr height='5'><td class='color3'></td></tr>";
					}
				}
			}
		if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
			@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3)
			{
			if ((modulPermission(viewModul("advert_item","name")) & ewAllowview) == ewAllowview)
				{
				$advertFilter = "active=1 AND is_read != 1 OR is_read IS NULL";
				$advertSQL = "SELECT COUNT(*) AS advertcount FROM advert_item WHERE " .$advertFilter;
				$advertrs = db_query($advertSQL, $GLOBALS["conn"]);
				$advertrow = db_fetch_array($advertrs);
				$advertcount = @$advertrow["advertcount"];
				if ($advertcount > 0)
					{
					$searchtop .= "<tr valign='center' align='left'>";
					$searchtop .= "<td align='center'>";
					$searchtop .= "<table width='100%' border=0 class='color1' cellspacing='1' cellpadding='2'>";
					$searchtop .= "<tr valign='center'>";
					$searchtop .= "<td width='50' align='center'>";
					$searchtop .= "<a href='index.php?modulSelect=advert_item&modulAction=list&cmd=resetall'>";
					$searchtop .= "<img src='" .$GLOBALS["modul"]["advert_item"]["icon"] . "' border=0 name='newadvert' title='".viewModul("advert_item","title")."'></a>";
					$searchtop .= "</td>";
					$searchtop .= "<td>";
					$searchtop .= "<span class='phpmaker'><b>".$advertcount."</b>&nbsp;".viewModulParam("advert","newitem")."</span>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "</table>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "<tr height='5'><td class='color3'></td></tr>";
					}
				}
			}
		if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 2 ||
			@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 3)
			{
			if ((modulPermission(viewModul("support_item","name")) & ewAllowview) == ewAllowview)
				{
				$supportFilter = "active=1 AND is_read != 1 OR is_read IS NULL";
				$supportSQL = "SELECT COUNT(*) AS supportcount FROM support_item WHERE " .$supportFilter;
				$supportrs = db_query($supportSQL, $GLOBALS["conn"]);
				$supportrow = db_fetch_array($supportrs);
				$supportcount = @$supportrow["supportcount"];
				if ($supportcount > 0)
					{
					$searchtop .= "<tr valign='center' align='left'>";
					$searchtop .= "<td align='center'>";
					$searchtop .= "<table width='100%' border=0 class='color1' cellspacing='1' cellpadding='2'>";
					$searchtop .= "<tr valign='center'>";
					$searchtop .= "<td width='50' align='center'>";
					$searchtop .= "<a href='index.php?modulSelect=support_item&modulAction=list&cmd=resetall'>";
					$searchtop .= "<img src='" .$GLOBALS["modul"]["support_item"]["icon"] . "' border=0 name='newsupport_item' title='".viewModul("support_item","title")."'></a>";
					$searchtop .= "</td>";
					$searchtop .= "<td>";
					$searchtop .= "<span class='phpmaker'><b>".$supportcount."</b>&nbsp;".viewModulParam($GLOBALS["modulSelect"],"newitem")."</span>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "</table>";
					$searchtop .= "</td>";
					$searchtop .= "</tr>";
					$searchtop .= "<tr height='5'><td class='color3'></td></tr>";
					}
				}
			}
		$searchtop .= "<tr valign='top' align='left'>";
		$searchtop .= "<td align='center'><span class='phpmaker'><b>".viewModulParam($GLOBALS["modulSelect"],"search")."</b></span></td>";
		$searchtop .= "</tr>";
		$searchtop .= "<tr valign='top' align='center'>";
		$searchtop .= "<td><span class='phpmaker'><input type='text' name='psearch' value='".stripcslashes($GLOBALS["pSearchOriginal"])."' size='20'></span></td>";
		$searchtop .= "</tr>";
/* 2005.10.15. New version
		$searchtop .= "<tr valign='top' align='right'>";
		$searchtop .= "<td align='left'><span class='phpmaker'>";
		$searchtop .= "<input type='radio' name='psearchtype' value='' checked>".viewModulParam($GLOBALS["modulSelect"],"exact")."<br>";
		$searchtop .= "<input type='radio' name='psearchtype' value='AND'>".viewModulParam($GLOBALS["modulSelect"],"allword")."<br>";
		$searchtop .= "<input type='radio' name='psearchtype' value='OR'>".viewModulParam($GLOBALS["modulSelect"],"anyword")."</span></td>";
		$searchtop .= "</tr>";
*/
		$searchtop .= "<tr valign='top' align='center'>";
		$searchtop .= "<td>";
		$searchtop .= "<span class='phpmaker'>";
		$searchtop .= "</span>";
		$searchtop .= "</td>";
		$searchtop .= "</tr>";
		$searchtop .= "<tr width='100%' >";
		$searchtop .= "<td align='right'>";
		$searchtop .= "<table>";
		$searchtop .= "<tr align='right'>";
		$buttonsize = getimagesize(urldecode($GLOBALS["imageButton"] . "ok.gif"));
//		$tdwidth = $buttonsize[0]+5;
/*
		$searchtop .= "<td>";
		$searchtop .= "<span class='phpmaker'><a href='index.php?modulAction=srch'><img src='" . $GLOBALS["imageButton"] . "srch.gif' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"asrch")."' name='all' class='buttonBox'></a></span>";
		$searchtop .= "</td>";
*/
		$searchtop .= "<td>";
		if ((!empty($GLOBALS["sqlfilter"]) && $GLOBALS["sqlfilter"] <> "ALL") || !empty($GLOBALS["searchWhere"]))
			{
			$searchtop .= "<span class='phpmaker'><a href='index.php?modulAction=" . $GLOBALS["modulAction"] . "&cmd=RESET'>";
			$searchtop .= "<img src='" . $GLOBALS["imageButton"] . "all.gif' border='0' title='".viewModulParam($GLOBALS["modulSelect"],"showall")."' name='all' class='buttonBox'>";
			$searchtop .= "</a></span>";
			}
		$searchtop .= "</td>";
		$searchtop .= "<td><span class='phpmaker'>";
		$searchtop .= "<input type='submit' name='Submit' value='&nbsp;'  style='width:" . $buttonsize[0]. ";height:" . $buttonsize[1]. ";background-color:transparent;background-image: url(" . $GLOBALS["imageButton"] . "ok.gif);background-repeat:no-repeat;background-position:center;border:0' title='".viewModulParam($GLOBALS["modulSelect"],"srch")."' class='buttonBox'></span></td>";
		$searchtop .= "</tr>";
		$searchtop .= "</form>";
		$searchtop .= "</table>";
		$searchtop .= "</td>";
		$searchtop .= "</tr>";
		$searchtop .= "<tr height='5'><td class='color3'></td></tr>";
		}
	return $searchtop;
	}

function searchBottom()
	{
	$searchbottom = "";
/*
	if ($GLOBALS["counter"] == "1")
		{
		$statfull = $GLOBALS["docrootPath"]."counter/allcounter.txt";
		if  (is_file($statfull))
			{
			if ($faf = fopen( $statfull, "r"))
				{
				flock( $faf, 1) ;
				while (!feof($faf))
					{
					$sorf = fgets($faf, 1024);
					}
				flock($faf, 3);
				fclose($faf);
				}
		
			}
		else
			{
			touch($statfull);
			}
		$searchbottom .= "<tr height='10'><td class='color3'></td></tr>";
		$searchbottom .= "<tr class='color3'><td align='center'>";
		$searchbottom .= "<span class='phpmaker'><b>".viewModulParam($GLOBALS["modulSelect"],"visitor")."</b></span>";
		$searchbottom .= "</td></tr>";
		$searchbottom .= "<tr class='color3' align='center' height='4'><td></td></tr>";
		$searchbottom .= "<tr class='color3' align='center'><td>";
		$searchbottom .= "<table border='0' width='90%' cellspacing='0' cellpadding='0' class='visitcounterbox'>";
		$searchbottom .= "<tr><td align='right'>";
		$searchbottom .= "<span class='phpmaker'>".$sorf."&nbsp;</span>";
		$searchbottom .= "</td></tr>";
		$searchbottom .= "</table>";
		$searchbottom .= "</td></tr>";
		}
*/
	if (!empty($GLOBALS["llogoLeft"]))
		{
		$searchbottom .= "<tr height='10'><td class='color3'></td></tr>";
		$searchbottom .= "<tr align='center' class='color1'><td class='color3'>";
		$searchbottom .= "<table border='0' width='100%' cellspacing='0' cellpadding='0'>";
		$searchbottom .= "<tr class='color3'><td align='center'>";
		$searchbottom .= "<span class='phpmaker'><img src='".$GLOBALS["imagePath"].$GLOBALS["llogoLeft"]."' border=0></span>";
		$searchbottom .= "</td></tr>";
		$searchbottom .= "</table>";
		$searchbottom .= "</td></tr>";
		}
//	$searchbottom .= "<tr height='5'><td class='color3'></td></tr>";
	$searchbottom .= "</td></tr></table>";
//$searchbottom .= "</div>";
//	$searchbottom .= "<div id='contentBox'>";

	return $searchbottom;
	}
function itemStatus()
	{
	$itemstatus = "";
	if (!empty($GLOBALS["x_description"]))
		{
		$itemstatus .= "<tr height='20' valign='top' align='center'>";
		$itemstatus .= "<td><table width='98%' cellspacing='0' cellpadding='0' style='border-style:groove;border-width:thin'>";
		$itemstatus .= "<tr class='color2' align='left'>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "<td><span class='phpmaker'>";
		$itemstatus .= viewModulParam($GLOBALS["modulSelect"],"descriptionTitle");
		$itemstatus .= "</span>&nbsp;</td>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "</tr>";
		$itemstatus .= "<tr class='color6' align='left'>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "<td><span class='phpmaker'>";
//		$itemstatus .= textWrapper($GLOBALS["x_description"]);
		$itemstatus .= $GLOBALS["x_description"];
		$itemstatus .= "</span>&nbsp;</td>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "</tr>";
		$itemstatus .= "</table></td>";
		$itemstatus .= "</tr>";
		}

	if (!empty($GLOBALS["x_comment"]))
		{
		$itemstatus .= "<tr height='20' valign='top' align='center'>";
		$itemstatus .= "<td><table width='98%' cellspacing='0' cellpadding='0' style='border-style:groove;border-color:" . $GLOBALS["color2"] . ";border-width:thin'>";
		$itemstatus .= "<tr class='color2' align='left'>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "<td><span class='phpmaker'>";
		$itemstatus .= viewModulParam($GLOBALS["modulSelect"],"commentTitle");
		$itemstatus .= "</span>&nbsp;</td>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "</tr>";
		$itemstatus .= "<tr class='color6' align='left'>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "<td><span class='phpmaker'>";
//		$itemstatus .= textWrapper($GLOBALS["x_comment"]);
		$itemstatus .= $GLOBALS["x_comment"];
		$itemstatus .= "</span>&nbsp;</td>";
		$itemstatus .= "<td width='10'></td>";
		$itemstatus .= "</tr>";
		$itemstatus .= "</table></td>";
		$itemstatus .= "</tr>";
		}

	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$itemstatus .= "<tr height='10'><td></td></tr>";
		$itemstatus .= "<tr valign='bottom'><td align='center'>";
		$itemstatus .= "<table width='100%' border=0 cellspacing='1' cellpadding='2'>";
		$itemstatus .= "<tr class='color2'>";
		$itemstatus .= "<td width='60' align='center'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemactive")."</span></td>";
		$itemstatus .= "<td width='60'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemlang")."</span></td>";
		$itemstatus .= "<td><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemcreator")."</span></td>";
		$itemstatus .= "<td width='140'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemcreatewhen")."</span></td>";
		$itemstatus .= "<td><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemmodifier")."</span></td>";
		$itemstatus .= "<td width='140'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemmodifywhen")."</span></td>";
		if (!empty($GLOBALS["x_visitcounter"]))
			{
			$itemstatus .= "<td width='90'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemvisitcount")."</span></td>";
			$itemstatus .= "<td width='90'><span class='phpmaker'>".viewModulParam($GLOBALS["modulSelect"],"itemvisitlast")."</span></td>";
			}
		$itemstatus .= "</tr>";
		$itemstatus .= "<tr class='color6'>";
		$itemstatus .= activeTd($GLOBALS["x_active"],$GLOBALS["enable"]["yes"],$GLOBALS["enable"]["no"],$GLOBALS["x_is_read"]);
		$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>";
		if (!is_null($GLOBALS["x_lang_id"])) 
			{
			$sqlwrk = "SELECT * FROM language";
			$sqlwrk .= " WHERE id = " . $GLOBALS["x_lang_id"];
			$rswrk = db_query($sqlwrk, $GLOBALS["conn"]);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				if (!is_null($rowwrk["pictURL"])) 
					{ 
					$itemstatus .=	"<img src='" . $GLOBALS["imageButton"] . $rowwrk["pictURL"] . "' border='0'>";
					} 
				else 
					{
					$itemstatus .= $rowwrk["name"];
					}
				}
			db_free_result($rswrk);
			}
		$itemstatus .= "&nbsp;</b></span></td>";
		$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>";
		if (!is_null($GLOBALS["x_insert_user_id"])) 
			{
			$sqlwrk = "SELECT * FROM users";
			$sqlwrk .= " WHERE id = " . $GLOBALS["x_insert_user_id"];
			$rswrk = db_query($sqlwrk, $GLOBALS["conn"]);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$itemstatus .= $rowwrk["shortname"];
				}
			db_free_result($rswrk);
			} 
		else 
			{
			$itemstatus .= $GLOBALS["x_name"];
			}
		$itemstatus .= "&nbsp</b></span></td>";
		$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>" . FormatDateTime($GLOBALS["x_insert_datetime"],8) . "</b></span></td>";
		$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>";
		if (!is_null($GLOBALS["x_modify_user_id"])) 
			{
			$sqlwrk = "SELECT * FROM users";
			$sqlwrk .= " WHERE id = " . $GLOBALS["x_modify_user_id"];
			$rswrk = db_query($sqlwrk, $GLOBALS["conn"]);
			if ($rswrk && $rowwrk = db_fetch_array($rswrk)) 
				{
				$itemstatus .= $rowwrk["shortname"];
				}
			db_free_result($rswrk);
			} 
		else 
			{
//			$itemstatus .= $GLOBALS["x_name"];
			}
		$itemstatus .= "&nbsp</b></span></td>";
		$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>" . FormatDateTime($GLOBALS["x_modify_datetime"],8) . "</b></span></td>";
		if (!empty($GLOBALS["x_visitcounter"]))
			{
			$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>" . $GLOBALS["x_visitcounter"] . "</b></span></td>";
			$itemstatus .= "<td height='20' align='left'><span class='phpmaker'><b>" . FormatDateTime($GLOBALS["x_lastvisit"],8) . "</b></span></td>";
			}
		$itemstatus .= "</tr></table></td></tr>";
		}
	return $itemstatus;
	}

function orderChange($which_modul,$which_field)
	{
	$actualOrder = viewModulParam($which_modul,$which_field);
	if (ISSET($actualOrder))
		{
		$order_box = "<table cellspacing='0' cellpadding='0'><tr>";
		$order_box .= "<td><span class='phpmaker'>&nbsp;".viewModulParam($which_modul,$which_field)."</span></td>";
		$order_box .= "<td width='30' align='right'>";
		$really_order = str_replace("OrderHead","",$which_field);
		$order_box .="<a href='index.php?modulAction=list&order=" . urlencode($really_order) . "'>";
		if ($GLOBALS["OrderBy"] == $really_order) 
			{ 
		 	if (@$_SESSION[$GLOBALS["whichSystem"].$which_modul . "_OT"] == "ASC") 
				{
				$order_box .= "<img src='" . $GLOBALS["imageButton"] . "asc.gif' border='0'>";
				}
			else if (@$_SESSION[$GLOBALS["whichSystem"].$which_modul . "_OT"] == "DESC") 
				{
				$order_box .= "<img src='" . $GLOBALS["imageButton"] . "desc.gif' border='0'>";
				}
			else
				{
				$order_box .= "<img src='" . $GLOBALS["imageButton"] . "nosort.gif' border='0'>";
				}
			}
		else
			{
			$order_box .= "<img src='" . $GLOBALS["imageButton"] . "nosort.gif' border='0'>";
			}
		$order_box .= "</a>";
		$order_box .= "</td>";
		$order_box .= "</tr></table>";
		}
	else
		{
		$order_box = NULL;
		}
	return $order_box;
	}

function viewTitle($p_whichTable,$p_whichField)
	{
	if (isset($GLOBALS["title"][$p_whichTable][$p_whichField]))
		$returnResult = $GLOBALS["title"][$p_whichTable][$p_whichField];
	else
		$returnResult = "";
	return $returnResult;
	}

function viewModulShare($p_whichTitle)
	{
	if (isset($GLOBALS["modulShare"][$p_whichTitle]))
		$returnResult = $GLOBALS["modulShare"][$p_whichTitle];
	else
		$returnResult = "";
	return $returnResult;
	}

function viewErrorMsg($p_whichTable,$p_whichError)
	{
	if (isset($GLOBALS["errormsg"][$p_whichTable][$p_whichError]))
		$returnResult = $GLOBALS["errormsg"][$p_whichTable][$p_whichError];
	else
		$returnResult = "";
	return $returnResult;
	}

function viewModul($p_whichTable,$p_whichModul)
	{
	if (isset($GLOBALS["modul"][$p_whichTable][$p_whichModul]))
		$returnResult = $GLOBALS["modul"][$p_whichTable][$p_whichModul];
	else
		$returnResult = "";
	return $returnResult;
	}

function viewModulParam($p_whichTable,$p_whichModul)
	{
	$modulParam = viewModul($p_whichTable,$p_whichModul);
	if (empty($modulParam))
		{
		$modulParam = viewModulShare($p_whichModul);
		}
	return $modulParam;
	}

function fromdictionary($dictionarySQL,$dictionaryMemoryField,$dictionaryTableField,$dictionaryActualField, $dictionaryFieldTitle, $p_formName)
	{
	$dictionary = "<table border=0 width='100%' class='color1' cellspacing='0' cellpadding='0'>";
	$dictionary .= "<tr><td align='center'>";
	$dictionaryrswrk = db_query($dictionarySQL, $GLOBALS["conn"]);
	$x_dictionaryList = "<select name=\"x_".$dictionaryMemoryField."\" onChange=\"document.forms['".$p_formName."'].submit();\" class='dictionaryselect'>";
	if ($_POST["x_".$dictionaryMemoryField] == "ALL")
		$x_dictionaryList .= "<option selected value=\"ALL\">";
	else                                       
		$x_dictionaryList .= "<option value=\"ALL\">";
	$x_dictionaryList .= "---- ". $dictionaryFieldTitle." ----</option>";
	$cbo_x_dictionary_js = ""; // initialise
	if ($dictionaryrswrk)
		{
		$dictionaryrowcntwrk = 0;
		while ($datawrk = db_fetch_array($dictionaryrswrk))
			{
			$x_dictionaryList .= "<option value=\"". htmlspecialchars($datawrk[$dictionaryTableField]) . "\"";
			if ($datawrk[$dictionaryTableField] == @$dictionaryActualField)
				{
				$x_dictionaryList .= " selected";
				}
			$x_dictionaryList .= ">" . $datawrk["name"] . "</option>";
			$dictionaryrowcntwrk++;
			}
		}
	db_free_result($dictionaryrswrk);
	$x_dictionaryList .= "</select>";
	$dictionary .= $x_dictionaryList;
	$dictionary .= "</td></tr></table>";
	return $dictionary;
	}

function whichpictureview($whichpicture, $picturetitle)
	{
	if (!empty($whichpicture)) 
		{ 
		if (is_file($whichpicture))
			{
			if (empty($picturetitle))
				{
				$whichpictureview = "<img src='" . $whichpicture . "' border='0'>";
				}
			else
				{
				$whichpictureview = "<img src='" . $whichpicture . "' border='0' title='".$picturetitle."'>";
				}
			}
		else
			{
			$whichpictureview = "<img src='".$GLOBALS["imagePath"]."nopict.gif' border='0'>";
			}
		} 
	else
		{
		$whichpictureview = "<img src='".$GLOBALS["imagePath"]."nopict.gif' border='0'>";
		}
	return $whichpictureview;	

	}

function pictFrameWidth($p_pictType)
	{
	$pictwidth = viewModul($GLOBALS["modulSelect"],$p_pictType)+4;
	return $pictwidth;
	}

function pictFrameHeight($p_pictType)
	{
	$pictheight = viewModul($GLOBALS["modulSelect"],$p_pictType)+4;
	return $pictheight;
	}

function notLoggedTextView()
	{
	$notlogged_text = viewModul($GLOBALS["modulSelect"],"notlogged");
	if (@$_SESSION[$GLOBALS["whichSystem"] . "status_UserLevel"] == 1 && !empty($notlogged_text))
		{
		$GLOBALS["htmlPage"] .= "<tr bgcolor='#CCCCCC'>";
		$GLOBALS["htmlPage"] .= "<td align='center' style='border-style:groove;border-width:thin'>";
		$GLOBALS["htmlPage"] .= "<span class='header'><b>";
		$GLOBALS["htmlPage"] .= $notlogged_text;
		$GLOBALS["htmlPage"] .= "</b></span>&nbsp;</td>";
		$GLOBALS["htmlPage"] .= "</tr>";
		}
	}

function advert($where_advert,$no_advert)
	{
	if ($GLOBALS["advertNo"]<>1)
		{
	switch($where_advert)
		{
		case "right":
			if (!isset($GLOBALS["no_advertright"]) && !isset($no_advert))
				{
				advertright();
				}
			break;
		case "left":
			if (!isset($GLOBALS["no_advertleft"]) && !isset($no_advert))
				{
				echo "[kell bal reklám]<br>";
				}
			break;
		case "top":
			if (!isset($GLOBALS["no_adverttop"]) && !isset($no_advert))
				{
//				echo "[kell felsõ reklám]<br>";
				}
			break;
		case "topline":
			if (!isset($GLOBALS["no_adverttop"]) && !isset($no_advert))
				{
				adverttopline();
				}
			break;
		case "bottom":
			if (!isset($GLOBALS["no_advertbottom"]) && !isset($no_advert))
				{
				echo "[kell alsó reklám]<br>";
				}
			break;
		case "bottomline":
			if (!isset($GLOBALS["no_advertbottom"]) && !isset($no_advert))
				{
				advertbottomline();
				}
			break;
		}
		}
	}

function adverttopline()
	{
	$advertSQL = "SELECT * FROM advert_item";
	$advertSQL .= " WHERE active=1 AND topic_id = 1";
	$rswrk = db_query($advertSQL, $GLOBALS["conn"]);
	$GLOBALS["advertTopLineCount"] = intval(db_num_rows($rswrk));
	$adverttoplineWrite = "";
	if ($GLOBALS["advertTopLineCount"] != 0)
		{
		$adverttoplineWrite .= "<script language=\"JavaScript\" type=\"text/JavaScript\">\n";
		$adverttoplineWrite .= "<!--\n";
		$adverttoplineWrite .= "var toplineurlArray = new Array(".$GLOBALS["advertTopLineCount"].");\n"; //for URL's, increase size as necessary
		$adverttoplineWrite .= "var toplinebanArray = new Array(".$GLOBALS["advertTopLineCount"].");\n"; //for banners, increase size as necessary
		$adverttoplineWrite .= "var toplinecounter = 1;\n";
		if ($rswrk)
			{
			$rowcntwrk = 0;
			while ($datawrk = db_fetch_array($rswrk))
				{
				$adverttoplineWrite .= "toplinebanArray[".$rowcntwrk."]='".$datawrk["description"]."';\n";
				$rowcntwrk++;
				}
			}
		db_free_result($rswrk);
		//calls the changeBanner() function every 3 seconds
		//change the timer as necessary (minutes * 60000) or (seconds * 1000)
		$adverttoplineWrite .= "var toplinetimer = window.setInterval(\"toplinechangeBanner()\", 5000);\n";
		$adverttoplineWrite .= "//-->\n";
		$adverttoplineWrite .= "</script>\n";
		$adverttoplineWrite .= "<tr><td>";
		$adverttoplineWrite .= "<table class='advertbox' width='100%' cellspacing='0' cellpadding='0'>";
		$adverttoplineWrite.= "<tr class='maindatabox'>";
		$adverttoplineWrite .= "<td width='50' align='center'><font color='blue' class='header' style='font-family:Webdings;'><b>&nbsp;~~</b></font></td>";
		$adverttoplineWrite .= "<td align='center'><font color='blue' class='header'><b>";
		$adverttoplineWrite .= "<script>document.write('<SPAN id=toplineadverttext>'+toplinebanArray[0]+'</SPAN>')</script>";
		$adverttoplineWrite.= "</b></font>&nbsp;</td>";
		$adverttoplineWrite .= "<td width='50' align='center'><font color='blue' class='header' style='font-family:Webdings;'><b>&nbsp;~~</b></font></td>";
		$adverttoplineWrite .= "</tr></table></td></tr>";
		}
	$GLOBALS["htmlPage"] .= $adverttoplineWrite;
	}

function advertbottomline()
	{
	$advertSQL = "SELECT * FROM advert_item";
	$advertSQL .= " WHERE active=1 AND topic_id = 3";
	$rswrk = db_query($advertSQL, $GLOBALS["conn"]);
	$GLOBALS["advertBottomLineCount"] = intval(db_num_rows($rswrk));
	$advertbottomlineWrite = "";
	if ($GLOBALS["advertBottomLineCount"] != 0)
		{
		$advertbottomlineWrite .= "<script language=\"JavaScript\" type=\"text/JavaScript\">\n";
		$advertbottomlineWrite .= "<!--\n";
		$advertbottomlineWrite .= "var bottomlineurlArray = new Array(".$GLOBALS["advertBottomLineCount"].");\n"; //for URL's, increase size as necessary
		$advertbottomlineWrite .= "var bottomlinebanArray = new Array(".$GLOBALS["advertBottomLineCount"].");\n"; //for banners, increase size as necessary
		$advertbottomlineWrite .= "var bottomlinecounter = 1;\n";
		if ($rswrk)
			{
			$rowcntwrk = 0;
			while ($datawrk = db_fetch_array($rswrk))
				{
				$advertbottomlineWrite .= "bottomlinebanArray[".$rowcntwrk."]='".$datawrk["description"]."';\n";
				$rowcntwrk++;
				}
			}
		db_free_result($rswrk);
		//calls the changeBanner() function every 3 seconds
		//change the timer as necessary (minutes * 60000) or (seconds * 1000)
		$advertbottomlineWrite .= "var bottomlinetimer = window.setInterval(\"bottomlinechangeBanner()\", 15000);\n";
		$advertbottomlineWrite .= "//-->\n";
		$advertbottomlineWrite .= "</script>\n";
		$advertbottomlineWrite.= "<tr>";
		$advertbottomlineWrite .= "<table class='advertbox' width='100%' cellspacing='0' cellpadding='0'>";
		$advertbottomlineWrite .= "<tr class='maindatabox'>";
		$advertbottomlineWrite .= "<td width='50' align='center'><font color='blue' class='header' style='font-family:Webdings;'><b>&nbsp;~~</b></font></td>";
		$advertbottomlineWrite .= "<td align='center'><font color='blue' class='header'><b>";
		$advertbottomlineWrite .= "<script>document.write('<SPAN id=bottomlineadverttext>'+bottomlinebanArray[0]+'</SPAN>')</script>";
		$advertbottomlineWrite .= "</b></font>&nbsp;</td>";
		$advertbottomlineWrite .= "<td width='50' align='center'><font color='blue' class='header' style='font-family:Webdings;'><b>&nbsp;~~</b></font></td>";
		$advertbottomlineWrite .= "</tr></table></td></tr>";
		}
	$GLOBALS["htmlPage"] .= $advertbottomlineWrite;
	}

function advertright()
	{
	$advertSQL = "SELECT * FROM advert_item";
	$advertSQL .= " WHERE active=1 AND topic_id = 2";
	$rswrk = db_query($advertSQL, $GLOBALS["conn"]);
	$GLOBALS["advertRightCount"] = intval(db_num_rows($rswrk));
	$advertrightWrite = "";
	if ($GLOBALS["advertRightCount"] != 0)
		{
		$advertrightWrite .= "<script language=\"JavaScript\" type=\"text/JavaScript\">\n";
		$advertrightWrite .= "<!--\n";
		$advertrightWrite .= "var righturlArray = new Array(".$GLOBALS["advertRightCount"].");\n"; //for URL's, increase size as necessary
		$advertrightWrite .= "var rightbanArray = new Array(".$GLOBALS["advertRightCount"].");\n"; //for banners, increase size as necessary
		$advertrightWrite .= "var rightcounter = 1;\n";
		if ($rswrk)
			{
			$rowcntwrk = 0;
			while ($datawrk = db_fetch_array($rswrk))
				{
				$rightadvertBOX = "";
				if (!empty($datawrk["jumpURL"]))
					{
					$rightadvertBOX .= "<A HREF='".addslashes($datawrk["jumpURL"])."' target='_new'>";
					}
				if (!empty($datawrk["pictURL"]))
					{
					$rightadvertBOX .= addslashes(whichpictureview($GLOBALS["modulImagePath"].$datawrk["pictURL"],""));
					}
				else if (!empty($datawrk["description"]))
					{
					$rightadvertBOX .= addslashes($datawrk["description"]);
					}
				$advertrightWrite .= "rightbanArray[".$rowcntwrk."]=\"".$rightadvertBOX."\";\n";
				$rowcntwrk++;
				}
			}
		db_free_result($rswrk);
		//calls the changeBanner() function every 3 seconds
		//change the timer as necessary (minutes * 60000) or (seconds * 1000)
		$advertrightWrite .= "var righttimer = window.setInterval(\"rightchangeBanner()\", 5000);\n";
		$advertrightWrite .= "//-->\n";
		$advertrightWrite .= "</script>\n";
		$advertrightWrite .= "<td width='190' align='right' class='color3'>";
		$advertrightWrite .= "<table class='color1' width='100%' cellspacing='1' cellpadding='2' style='border-style:groove;border-color:" . $GLOBALS["color3"] . ";background-color:" . $GLOBALS["color1"] . ";border-width:thin;'>";
		$advertrightWrite .= "<tr><td align='center'>";
		$advertrightWrite .= "<script>document.write('<SPAN id=rightadverttext>'+rightbanArray[0]+'</SPAN>')</script>";
		$advertrightWrite .= "</td></tr>";
		$advertrightWrite .= "</table>";
		$advertrightWrite .= "</td>";
		}
	$GLOBALS["htmlPage"] .= $advertrightWrite;
	}

function isModul($p_isModul)
	{
	$isModulHTML="";
	if ((modulPermission($p_isModul) & ewAllowview) == ewAllowview)
		{
		$isModul = viewModulParam($p_isModul,"name");
		if (isset($isModul))
			{
			$isModulHTML .= "<td><a href='index.php?modulSelect=".viewModul($p_isModul,"name")."&modulAction=list&cmd=resetall'>";
			$isModulHTML .= "<img src='" . $GLOBALS["imageButton"].viewModul($p_isModul,"icon")."' border=0 name='".$p_isModul."' class='buttonBox' title='".viewModul($p_isModul,"title")."'>";
			$isModulHTML .= "</a></td>";
			}
		}
	return $isModulHTML;
	}

function treeItemCounter($p_treeItem)
	{
	$wtreecountSQL = "SELECT (SELECT COUNT(*)";
	$wtreecountSQL .= " FROM ".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["itemtable"];
	$wtreecountSQL .= " LEFT JOIN ".$GLOBALS["modulSelect"] . " ON " . $GLOBALS["modul"][$GLOBALS["modulSelect"]]["itemtable"].".".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["codefield"]."=".$GLOBALS["modulSelect"].".id";
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$wtreecountSQL .= " WHERE ".$GLOBALS["modulSelect"].".tree_id LIKE " ;
		}
	else
		{
		$wtreecountSQL .= " WHERE " . $GLOBALS["modulSelect"] . ".active=1 AND ".$GLOBALS["modulSelect"].".tree_id LIKE ";
		}
	$wtreecountSQL .= "'" . $p_treeItem . ") AS treeItemWithSub";
	$wtreecountSQL .= ", (SELECT COUNT(*)";
	$wtreecountSQL .= " FROM ".$GLOBALS["modul"][$GLOBALS["modulSelect"]]["itemtable"];
	$wtreecountSQL .= " WHERE " . $GLOBALS["modul"][$GLOBALS["modulSelect"]]["itemtable"].".topic_id=".$GLOBALS["Page"];
	if ($_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 2 ||
		$_SESSION[$GLOBALS["whichSystem"]."status_UserLevel"] == 3)
		{
		$wtreecountSQL .= "" ;
		}
	else
		{
		$wtreecountSQL .= " AND " . $GLOBALS["modulSelect"] . ".active=1";
		}
	$wtreecountSQL .= ") AS treeItemOnly";
	}

function pportal_plus($p_partnerViewPlus)
	{
	$partnerViewPlusHTML = "";
	if (isset($_SESSION[$GLOBALS["whichSystem"] . "partner_id"]) &&
		!empty($_SESSION[$GLOBALS["whichSystem"] . "partner_id"]))
		{
		$partnerViewPlusSQL = "SELECT * FROM pportal_plus";
		$partnerViewPlusSQL .= " WHERE partner_id=".$_SESSION[$GLOBALS["whichSystem"] . "partner_id"];
		$partnerViewPlusSQL .= " AND name='" . $p_partnerViewPlus."'";
		$partnerViewPlusRs = db_query($partnerViewPlusSQL, $GLOBALS["conn"]) or die(db_error());
		while (($partnerViewPlusRow = db_fetch_array($partnerViewPlusRs)))
			{
			$x_description = @$partnerViewPlusRow["description"];
			$x_active = @$partnerViewPlusRow["active"];
			if (!empty($x_description) && $x_active == 1)
				{
				$partnerViewPlusHTML .= "<div id='".$p_partnerViewPlus."Box'>";
				$partnerViewPlusHTML .= $x_description;
				$partnerViewPlusHTML .= "</div>";
				}
			}
		}
	return $partnerViewPlusHTML;
	}
	
?>
