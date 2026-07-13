-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: pportal
-- ------------------------------------------------------
-- Server version	10.4.24-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `pportal`
--

/*!40000 DROP DATABASE IF EXISTS `pportal`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `pportal` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;

USE `pportal`;

--
-- Table structure for table `advert_home`
--

DROP TABLE IF EXISTS `advert_home`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advert_home` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `active` smallint(5) unsigned DEFAULT 1,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advert_home`
--

LOCK TABLES `advert_home` WRITE;
/*!40000 ALTER TABLE `advert_home` DISABLE KEYS */;
INSERT INTO `advert_home` VALUES (1,'Reklámok',NULL,NULL,'<FONT size=6>Reklámok</FONT>',1,1,2,'2006-09-25 21:31:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `advert_home` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advert_item`
--

DROP TABLE IF EXISTS `advert_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advert_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `topic_id` int(10) unsigned NOT NULL DEFAULT 0,
  `active` smallint(5) unsigned DEFAULT 1,
  `name` varchar(100) COLLATE latin1_general_ci DEFAULT '',
  `jumpURL` varchar(255) COLLATE latin1_general_ci DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `term_datetime` datetime DEFAULT NULL,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advert_item`
--

LOCK TABLES `advert_item` WRITE;
/*!40000 ALTER TABLE `advert_item` DISABLE KEYS */;
INSERT INTO `advert_item` VALUES (7,2,1,'alsó reklám 2','',NULL,NULL,'alsó reklám 2',NULL,1,2,'2006-08-30 10:03:18',NULL,NULL,NULL,NULL,1,'2006-08-30 10:03:18',2),(6,2,1,'alsó reklám 1','',NULL,NULL,'alsó reklám1',NULL,1,2,'2006-08-28 10:42:17',NULL,NULL,NULL,NULL,1,'2006-08-28 10:42:17',2),(5,1,1,'felsõ reklám 1','',NULL,NULL,'felsõ reklám 1',NULL,1,2,'2006-08-28 10:35:19',NULL,NULL,NULL,NULL,1,'2006-08-28 10:35:19',2),(8,2,1,'alsó reklám 3','',NULL,NULL,'alsó reklám 3',NULL,1,2,'2006-08-30 10:06:14',NULL,NULL,NULL,NULL,1,'2006-08-30 10:06:14',2),(9,3,1,'alalsó elsõ','',NULL,NULL,'alalsó elsõ',NULL,1,2,'2006-08-30 13:44:58',NULL,NULL,NULL,NULL,1,'2006-08-30 13:44:58',2),(10,1,1,'második','',NULL,NULL,'második',NULL,1,2,'2009-08-23 22:47:50',NULL,NULL,NULL,NULL,1,'2009-08-23 22:47:50',2);
/*!40000 ALTER TABLE `advert_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advert_item_partner`
--

DROP TABLE IF EXISTS `advert_item_partner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advert_item_partner` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `topic_id` int(10) unsigned NOT NULL DEFAULT 0,
  `partner_id` int(10) unsigned NOT NULL DEFAULT 0,
  `active` smallint(5) unsigned DEFAULT 1,
  `name` varchar(100) COLLATE latin1_general_ci DEFAULT '',
  `jumpURL` varchar(255) COLLATE latin1_general_ci DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `term_datetime` datetime DEFAULT NULL,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advert_item_partner`
--

LOCK TABLES `advert_item_partner` WRITE;
/*!40000 ALTER TABLE `advert_item_partner` DISABLE KEYS */;
/*!40000 ALTER TABLE `advert_item_partner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `advert_topic`
--

DROP TABLE IF EXISTS `advert_topic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advert_topic` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `active` smallint(5) unsigned DEFAULT 1,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `parent_id` int(10) unsigned NOT NULL DEFAULT 0,
  `publicuse` smallint(5) unsigned NOT NULL DEFAULT 0,
  `tree_id` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advert_topic`
--

LOCK TABLES `advert_topic` WRITE;
/*!40000 ALTER TABLE `advert_topic` DISABLE KEYS */;
INSERT INTO `advert_topic` VALUES (1,'Felsõ',NULL,NULL,NULL,1,1,2,'2006-07-31 14:39:20',2,'2006-08-30 10:02:24',0,0,'1#',NULL,NULL,1,'2006-08-30 10:02:24',2),(2,'alsó',NULL,NULL,NULL,1,1,2,'2006-07-31 14:39:48',2,'2006-08-30 10:02:40',0,0,'2#',NULL,NULL,1,'2006-08-30 10:02:40',2),(3,'alalsó',NULL,NULL,NULL,1,1,2,'2006-08-30 11:01:12',NULL,NULL,2,0,'2#3#',NULL,NULL,1,'2006-08-30 11:01:12',2);
/*!40000 ALTER TABLE `advert_topic` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bportal_home`
--

DROP TABLE IF EXISTS `bportal_home`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bportal_home` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `active` smallint(5) unsigned DEFAULT 1,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bportal_home`
--

LOCK TABLES `bportal_home` WRITE;
/*!40000 ALTER TABLE `bportal_home` DISABLE KEYS */;
INSERT INTO `bportal_home` VALUES (6,'Alap Portál 2',NULL,NULL,'<TABLE class=color1 cellSpacing=0 cellPadding=0 width=\"100%\" border=0>\r\n<TBODY>\r\n<TR>\r\n<TD vAlign=top align=left width=194><IMG src=\"img/base/client.gif\" border=0></TD>\r\n<TD vAlign=top align=left width=300>\r\n<H1 class=contentMainAddress>Online biztosítások kedvezménnyel</H1>\r\n<P class=contentText>Biztosítási portálunk segítségével pár perc alatt kiszámolhatja, melyik biztosító milyen díjjal kínál szerzõdést, és azt kényelmesen, egyszerûen online meg is kötheti.<BR><B></B><BR><B>Miért érdemes minket választania?</B> Mert egy kényelmes szolgáltatáson túlmenõen jelentõs kedvezményel kötheti meg a legjobb szerzõdéseket, a kedvezmény mértéke akár 48% is lehet.<BR><BR>\r\n<P class=contentText><B>Minden szolgáltatásunk díjmentes</B>, így jelentõs megtakarításokat érhet el.<BR><BR><BR><br></TD></TR></TBODY></TABLE></FONT><BR>',1,1,2,'2006-09-06 13:28:28',2,'2006-10-24 17:57:38',NULL,NULL,1,'2006-09-07 16:12:37',2),(5,'Alap Portál 1',NULL,NULL,'<FONT size=6>Alap Portál Home 1.</FONT> ',0,1,2,'2006-09-06 11:13:04',2,'2006-09-26 15:51:00',NULL,NULL,1,'2006-09-07 16:34:51',2);
/*!40000 ALTER TABLE `bportal_home` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bportal_item`
--

DROP TABLE IF EXISTS `bportal_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bportal_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `topic_id` int(10) unsigned NOT NULL DEFAULT 0,
  `name` varchar(100) COLLATE latin1_general_ci DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `pictURL` varchar(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `active` smallint(5) unsigned DEFAULT 1,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bportal_item`
--

LOCK TABLES `bportal_item` WRITE;
/*!40000 ALTER TABLE `bportal_item` DISABLE KEYS */;
INSERT INTO `bportal_item` VALUES (1,10,'alpont 1',NULL,NULL,'alpont 1','',1,1,2,'2006-08-25 09:29:37',2,'2006-09-26 15:51:28',NULL,NULL,NULL,NULL,NULL),(2,10,'alpont 2',NULL,NULL,'alpont 2','',1,1,2,'2006-08-25 09:29:49',2,'2006-09-26 15:30:08',NULL,NULL,NULL,NULL,NULL),(4,10,'alpont 3',NULL,NULL,'<P>alpont 3 </P>\r\n<P>fdfdfdfd</P>\r\n<P>dfdfdfdf</P>\r\n<P>dfdfdfdfd</P>\r\n<P>&nbsp;</P>','',1,1,2,'2006-08-25 13:38:35',2,'2006-09-26 15:51:40',NULL,NULL,1,'2006-09-07 16:39:26',2);
/*!40000 ALTER TABLE `bportal_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bportal_topic`
--

DROP TABLE IF EXISTS `bportal_topic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bportal_topic` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `bgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `fgcolor` varchar(7) COLLATE latin1_general_ci DEFAULT NULL,
  `description` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `active` smallint(5) unsigned DEFAULT 1,
  `lang_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_user_id` int(10) unsigned NOT NULL DEFAULT 0,
  `insert_datetime` datetime DEFAULT NULL,
  `modify_user_id` int(10) unsigned DEFAULT NULL,
  `modify_datetime` datetime DEFAULT NULL,
  `parent_id` int(10) unsigned NOT NULL DEFAULT 0,
  `publicuse` smallint(5) unsigned NOT NULL DEFAULT 0,
  `tree_id` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `visitcounter` int(10) unsigned DEFAULT NULL,
  `lastvisit` datetime DEFAULT NULL,
  `is_read` smallint(5) unsigned DEFAULT NULL,
  `is_read_datetime` datetime DEFAULT NULL,
  `is_read_user_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=41 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bportal_topic`
--

LOCK TABLES `bportal_topic` WRITE;
/*!40000 ALTER TABLE `bportal_topic` DISABLE KEYS */;
INSERT INTO `bportal_topic` VALUES (1,'Kötelezõ biztosítás',NULL,NULL,'<TABLE cellSpacing=0 cellPadding=0 border=0>\r\n<TBODY>\r\n<TR>\r\n<TD vAlign=top align=left><A name=#begin></A>\r\n<P class=contentMainAddress><B>Kötelezõ gépjármû-felelõsségbiztosítás</B> \r\n<BR>Minden, amit a kötelezõ biztosításról tudni kell<BR>\r\n<P class=contentText>Tudta-e, hogy ma Magyarországon már 9 biztosító \r\nrészvénytársaságnál és 3 biztosító egyesületnél is lehetõsége van kötelezõ \r\ngépjármû-felelõsségbiztosítást (kgfb) kötni? Sot, egy jó döntéssel akár több \r\nezer forintot is megspórolhat! Tájékozódjon a lehetõségekrol, ismerje meg a \r\nszerzõdéskötés feltételeit.</SPAN><BR></P></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD class=contentSeparator width=400 height=1></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD vAlign=top align=left>\r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m0\"><B>Hatályba \r\nlépett az új kormányrendelet</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m1\"><B>szerzõdésre \r\nkötelezettek</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m2\"><B>A KGFB \r\nszolgáltatása</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m3\"><B>A KGFB \r\nhatálya alá tartozó jármûvek</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m4\"><B>A KGFB \r\nterületi hatálya</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m5\"><B>A \r\nszerzõdéskötés feltételei</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m6\"><B>A biztosítás \r\nidõtartama</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText \r\nhref=\"#m7\"><B>Flotta</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m8\"><B>Díj, a \r\ndíjfizetés módja és gyakorisága</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m9\"><B>A szerzõdés \r\nmegszûnése</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m10\"><B>A biztosítás \r\nszüneteltetése</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m11\"><B>Bonus-malus \r\nrendszer</B></A> </LI></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD class=contentSeparator width=400 height=1></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD vAlign=top align=left>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m0></A><B>Új \r\nkormányrendelet 2004. július 1-tol</B></SPAN> <BR><BR>2004. július 01-tól \r\nmegváltozott a gépjármû üzembentartójának kötelezõ \r\ngépjármû-felelõsségbiztosításáról (KGFB) szóló kormányrendelet. Az alábbiakban \r\nösszefoglaljuk a legfontosabb tudnivalókat:<BR><BR><A class=contentJump \r\nhref=\"#begin\">Lap tetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A \r\nname=m1></A><B>szerzõdéskötésre kötelezettek</B></SPAN> <BR><BR>A \r\nkormányrendelet értelmében szerzõdéskötésre kötelezett: a <B>gépjármû \r\ntulajdonosa</B>, illetve a gépjármû <B>forgalmi engedélyébe bejegyzett \r\nüzembentartó</B>.<BR><BR>A régi típusú forgalmi engedélyben jelenleg \r\n\"tulajdonos\" megjelölés szerepel, nem pedig üzembentartó, ettõl függetlenül a \r\nrégi típusú forgalmi engedélyben bejegyzett személy/személyek [jogi személy(ek), \r\ntermészetes személy(ek)] jogosult(ak) és kötelezett(ek) szerzõdéskötésre. Az új \r\ntípusú forgalmi engedélyben elsõsorban az üzembentartó adatai szerepelnek, de \r\nfelhívjuk a figyelmet arra, hogy a jogszabály lehetõséget biztosít arra, hogy ha \r\naz üzembentartóval nem megegyezõ a tulajdonos személye, akkor a tulajdonos is \r\nköthessen biztosítást.<BR><BR>Nem lehet szerzõdõ a gépjármû bérlõje, használója \r\nstb. még abban az esetben sem, ha a bérleti, haszonbérleti, használati stb. \r\nszerzõdésben azt határozták meg, hogy a felelõsségbiztosítási szerzõdés \r\nkötésének kötelezettsége a bérlõt, használót terheli. A bérlet, haszonbérlet \r\nvagy Kölcsönszerzõdés, ugyanis nem eredményez az üzembentartó személyében \r\nbekövetkezõ változást. Ennek megfelelõen a hivatkozott bérleti, használati \r\nszerzõdések olyan jellegû kikötései, amelyek a biztosításkötési kötelezettséget \r\nmeghatározzák, a biztosítóval szemben nem hatályosak.<BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A>&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m2></A><B>A KGFB \r\nszolgáltatása</B></SPAN><BR><BR>A korábbi szabályok alapján a biztosító \r\nhelytállási kötelezettsége korlátlan volt. A kormányrendelet 2001-tol korlátozta \r\na biztosítók kötelezõ helytállási kötelezettségét.<BR><BR>A személyi sérüléses \r\nkároknál változott a káreseményenkénti kártérítési limit. A korábbi <B>300 \r\nmillió</B> forintban megállapított kártérítési plafon személyenkénti limitet \r\njelentett. Az új szabályozás <B>1.250 millió</B> forintra emelte a biztosító \r\nkáreseményenkénti helytállási kötelezettségét, de ez az összeghatár független a \r\nkárosultak számától. Dologi károk esetén a káreseményenkénti <B>500 milliós</B> \r\nösszeghatár nem változott.<BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A> \r\n<P class=contentSubText><SPAN class=menu><A name=m3></A><B>A KGFB hatálya alá \r\ntartozó jármûvek</B></SPAN><BR><BR>A KRESZ (1/1975.(II.5.) KPM-BM rendelet) 1. \r\nSzámú függelékének II/b. pontjában meghatározott gépjármû, valamint (bár nem \r\ngépjármûvek a KRESZ szerint, de a Kormányrendelet alkalmazásában annak \r\ntekintendõ).<BR><BR>A kormányrendelet 2. melléklete a következõ gépjármû \r\nkategóriákat állapítja meg: \r\n<UL>\r\n<LI class=contentSubText type=square><B>személygépkocsi</B> (hengermérettõl \r\nfüggõ kategóriák: legfeljebb 850 cm3-ig, 851-1150 cm3, 1151-1500 cm3, 1501-2000 \r\ncm3, 2001-3000 cm3, 3001 cm3-tol), \r\n<LI class=contentSubText type=square><B>motorkerékpár</B> (hengermérettõl függõ \r\nkategóriák: legfeljebb 150 cm3-ig, 151-350 cm3, 351 cm3-tol), \r\n<LI class=contentSubText type=square><B>autóbusz</B> (férohelytol függõ \r\nkategóriák: 10-19 férohelyig, 20-79 férohelyig, 80 férohelytol), \r\n<LI class=contentSubText type=square><B>trolibusz</B>, \r\n<LI class=contentSubText type=square><B>tehergépkocsi</B> (teherbírástól függõ \r\nkategóriák: 2t alatt; 2t és 6t között; 6t vagy afelett), \r\n<LI class=contentSubText type=square><B>vontató</B>, \r\n<LI class=contentSubText type=square><B>nehéz pótkocsi</B>, \r\n<LI class=contentSubText type=square><B>könnyu pótkocsi</B>, \r\n<LI class=contentSubText type=square><B>személygépkocsi-utánfutó</B>, \r\n<B>lakókocsi</B>, \r\n<LI class=contentSubText type=square><B>motorkerékpár-utánfutó</B>, \r\n<LI class=contentSubText type=square><B>mezõgazdasági vontató</B>, \r\n<LI class=contentSubText type=square><B>lassú jármû</B>, \r\n<LI class=contentSubText type=square><B>munkagép</B>, \r\n<LI class=contentSubText type=square><B>segédmotoros-kerékpár</B>. \r\n</LI></UL><BR>\r\n<P class=contentSubText>Felhívjuk a figyelmet arra, hogy két új kategóriát (3000 \r\ncm3 hengerûrtartalom feletti személygépjármû és munkagép) hoztak létre 2001. \r\njanuár 1-jével.<BR><BR><A class=contentJump href=\"#begin\">Lap tetejére</A>&nbsp; \r\n<BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m4></A><B>A KGFB területi \r\nhatálya</B></SPAN><BR><BR>Az új szabályozás értelmében a szerzõdés területi \r\nhatálya az Európai Gazdásági Térség és Svájc területe, valamint a nemzetközi \r\nzöldkártya rendszer azon országainak területére terjed ki, amelyek nemzeti \r\nirodájával a magyar Nemzeti Iroda megállapodást kötött. A nemzetközi \r\nmegállapodásban résztvevõ országok listáját a <A class=contentTextUnderline \r\nhref=\"http://www.pszaf.hu/\" target=_blank>PSZÁF</A> teszi közzé.<BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A>&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=menu><A name=m5></A><B>A szerzõdéskötés \r\nfeltételei</B></SPAN><BR><BR>A kötelezõ gépjármû-felelõsségbiztosítási szerzõdés \r\nmegkötése érdekében ajánlattal kell fordulni a biztosítóhoz. A kötelezõ \r\ngépjármû-felelõsségbiztosítási ajánlatot a biztosító nem utasíthatja el. Az \r\najánlat-elfogadási kötelezettség független a gépjármû korától, mûszaki \r\nállapotától (a gépjármû forgalomra való alkalmasságának megítélése az erre \r\njogosított hatóság feladata), az üzembentartó személyétol.<BR><BR>Ajánlattétel \r\nelõtt tisztázni kell, hogy a szerzõdõ <B>tulajdonszerzés</B> miatt vagy \r\nugyanazon gépjármûhöz kapcsolódó korábbi szerzõdés <B>felmondása</B> miatt \r\nszándékozik-e biztosítást kötni.<BR><BR>Ha a szerzõdõ által bemutatott \r\nbizonylatok és/vagy igazolások alapján megállapítható, hogy a gépjármûre kötött \r\nkorábbi kötelezõ gépjármû-felelõsségbiztosítás anélkül szûnt meg, hogy a \r\ngépjármû a szerzõdõ tulajdonából kikerült volna (felmondás bármelyik fél \r\nrészérol), a díjjal nem fedezett idõszakra esõ esetleges díjhátralékot \r\negyösszegben be kell fizettetni a kormányrendelet mellékletének 11. § (2) \r\nbekezdése alapján. Díjhátralék legfeljebb a tárgyévet megelõzõ év január elsõ \r\nnapjától követelheto. Ez arra az esetre is érvényes, ha az ügyfél egyáltalán nem \r\ntudja igazolni kötelezõ gépjármû-felelõsségbiztosítás megkötését.<BR><BR><SPAN \r\nclass=contentText>Az új kormányrendelet (190/2004.) megkülönböztet a rendszerbe \r\núj belépõt, ill. már szerzõdéssel rendelkezõ üzembentartót. Minden új KGFB \r\nszerzõdés megkötésénél nyilatkoznia kell az üzembentartónak, hogy a rendszerbe \r\núj belépõ-e, illetve rendelkezik/rendelkezett-e azonos gépjármû-kategóriába \r\ntartozó (személygépkocsi, motorkerékpár, autóbusz, tehergépkocsi, vontató, \r\nmezõgazdasági vontató) KGFB szerzõdéssel.</SPAN> <BR><BR><B>Új \r\nbelépõ</B><BR><BR>Új belépõnek minosül az, aki két éven belül nem volt azonos \r\ngépjármû-kategóriába KGFB biztosítás szerzõdõje. Új belépõ esetén a szerzõdés \r\nbonus-malus besorolása csak A00 lehet, a szerzõdéshez a késõbbiekben sem lehet \r\nbonus elõzményt rögzíteni.<BR><BR><B>Nem új belépõ két éven belül rendelkezett \r\nKGFB szerzõdéssel</B><BR><BR>Amennyiben két éven belül rendelkezett azonos \r\ngépjármû-kategóriába tartozó KGFB szerzõdéssel, Ön nem számít új belépõnek a \r\nrendszerbe. Ebben az esetben a két éven belül megszûnt szerzõdésrol \r\n\"Kártörténeti igazolást\" kell beszereznie elõzménybiztosítójától, és azt az új \r\nszerzõdéséhez - legkésõbb a szerzõdéskötéstol számított 90 napon belül - be kell \r\nküldenie. Az új szerzõdést A00 bonus-malus besorolásnak megfelelõ díjon lehet \r\nmegkötni, majd a Kártörténeti igazolás benyújtását követõen, a szerzõdés \r\nbonus-malus besorolása az igazolás tartalmának megfelelõen, visszameõleges \r\nhatállyal módosításra kerül (Pl. a Kártörténeti igazolás alapján a b-m besorolás \r\nB10, akkor a szerzõdés kezdetére visszameõlegesen 50%-kal csökken a biztosítás \r\ndíja). <B>FONTOS: amennyiben a Kártörténeti igazolást 90 napon belül nem küldi \r\nmeg, a szerzõdést a kockázatviselés kezdetére visszameõleges hatállyal a \r\nlegkedvezõtlenebb M04-es besorolásnak megfelelõ díjra módosítja a \r\nbiztosító.</B><BR><BR><B>Nem új belépõ jelenleg is rendelkezik KGFB \r\nszerzõdéssel</B><BR><BR>Amennyiben jelenleg is rendelkezik azonos \r\njármûkategóriába tartozó gépjármûre KGFB szerzõdéssel, Ön nem számít új \r\nbelépõnek a rendszerbe. Ebben az esetben a párhuzamosan üzemeltetett gépjármûre \r\nvonatkozó KGFB szerzõdés biztosítójától egy igazolást kell kérni, és legkésõbb a \r\nszerzõdéskötéstol számított 90 napon belül be kell küldeni az új biztosítási \r\nszerzõdéshez. Az igazolás tartalmát a kormányrendelet meghatározza, a \r\nnyomtatvány elnevezése: Igazolás kötelezõ felelõsségbiztosításról. Az új \r\nszerzõdést A00 bonus-malus besorolás alapján lehet megkötni, de amennyiben a \r\nkorábban kötött KGFB szerzõdés az érdekviszony megszûnése miatt hatályát veszti, \r\na megszûnõ szerzõdés kedvezõbb bonus fokozata átvihetõ egy másik, azonos \r\ngépjármû-kategóriába tartozó KGFB szerzõdésre. <B>FONTOS: amennyiben nem küld 90 \r\nnapon belül igazolást a párhuzamosan futó KGFB szerzõdésrol, a biztosító a \r\nlegkedvezõtlenebb M04-es besorolásnak megfelelõ díjra módosítja a \r\nszerzõdést.</B><BR><BR><SPAN class=contentTextUnderline><B>Díjnemfizetéssel \r\nmegszûnõ szerzõdés csak annál a biztosítónál lehet újrakötni, ahol az \r\nmegszûnt</B></SPAN><BR><BR>Ha a biztosítási szerzõdés a biztosítási idõszak \r\ntartama alatt díjnemfizetés miatt szûnik meg, az üzembentartó az adott \r\nbiztosítási idõszak hátralévõ részére fedezetet nyújtó szerzõdést annál a \r\nbiztosítónál köteles megkötni, ahol a biztosítási szerzõdése díjnemfizetéssel \r\nszûnt meg. Az üzembentartó új ajánlatát kizárólag az a biztosító jogosult és \r\nköteles elfogadni, ahol a szerzõdés az adott biztosítási évben díjnemfizetéssel \r\nszûnt meg. A szerzõdés hatálya alatt további felelõsségbiztosítási szerzõdés \r\nugyanarra a biztosítási idõszakra érvényesen nem köthetõ. A biztosító károsult \r\nkövetelését akkor is köteles kielégíteni, ha a káreset a biztosítási szerzõdés \r\ndíjnemfizetés miatt történõ megszûnését követõ 30 napon belül következik be. Azt \r\nezt követõ idõszakra azokat a szabályokat kell alkalmazni, mint amikor az \r\nüzembentartó nem rendelkezik szerzõdéssel (Kártalanítási Számla)<BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A name=m6></A><B>A biztosítás \r\nidõtartama</B></SPAN><BR><BR>A kötelezõ gépjármû-felelõsségbiztosítás \r\nalapesetben határozatlan tartamú. Biztosítási idõszakon a naptári évet kell \r\nérteni, <B>a biztosítási évforduló minden év december 31. \r\nnapja</B>.<BR><BR>Határozott idõtartamú szerzõdés megkötésére meghatározott \r\nesetekben kerülhet sor. Ebbe a körbe tartoznak a \"P\" (próba), \"V\" (vám), \"Z\" \r\n(magyar határig érvényes) és \"E\" (elveszett vagy ellopott) rendszámmal ellátott \r\ngépjármûvek, illetõleg azok a forgalomból kivont gépjármûvek, amelyek csak \r\nútvonal engedéllyel közlekedhetnek<BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A \r\nname=m7></A><B>Flotta</B></SPAN><BR><BR>Magánszemélyekkel, gazdálkodó \r\nszervezetekkel, illetve vállalkozókkal abban az esetben köthetõ keretszerzõdés \r\n(flotta), ha a biztosítani kívánt <B>gépjármûveik száma legalább 5 db</B>. A \r\nszerzõdés kötésének feltétele, hogy a keret-megállapodásban biztosított \r\ngépjármûveknél egyazon (magán vagy jogi) személy legyen a forgalmi engedélybe \r\nüzembentartóként bejegyezve.<BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A name=m8></A><B>A KGFB díja, a \r\ndíjfizetés módja és gyakorisága</B></SPAN><BR><BR>A díj megállapítására \r\nvonatkozó korábbi szabályok megváltoztak, a biztosítót a díj a kockázatviselés \r\nkezdetének napjától a kockázatviselés végének napjáig illeti meg.<BR><BR>A \r\ndíjfizetés módja: \r\n<UL>\r\n<LI class=contentSubText type=square><B>készpénz átutalási megbízás</B> (csekk), \r\n\r\n<LI class=contentSubText type=square><B>lakossági csoportos díjbeszedés</B> \r\n(amikor a díj beszedésére a megbízást a biztosító, vagy az általa meghatalmazott \r\njogi személy indítja el), \r\n<LI class=contentSubText type=square><B>lakossági banki átutalás</B>, \r\n<LI class=contentSubText type=square><B>vállalkozói számláról történõ banki \r\nátutalás</B>. </LI></UL><BR>\r\n<P class=contentSubText>A díjfizetés gyakorisága:<BR><BR>A határozatlan \r\nidõtartamra kötött szerzõdések esetén az - ügyfél választásától függõen - a \r\ndíjfizetés lehet: \r\n<UL>\r\n<LI class=contentSubText type=square><B>éves,</B> \r\n<LI class=contentSubText type=square><B>féléves,</B> \r\n<LI class=contentSubText type=square><B>negyedéves,</B> </LI></UL><BR>\r\n<P class=contentSubText>Határozott idõtartamra kötött szerzõdések díja a \r\nszerzõdéskötéskor egy összegben esedékes. <BR>\r\n<P class=contentSubText>A díj befizetésérol és ezzel a szerzõdés fennállásáról a \r\ncsekket, illetve átutalásos teljesítés esetén a biztosító által küldött \r\nbizonylatot, az üzembentartó köteles a forgalmi engedéllyel együtt tartani, és \r\njogszabály által meghatározott esetekben felmutatni. Felhívjuk a figyelmet, hogy \r\nbár a csekk vagy bizonylat felmutatását jogszabály elõírja, de ennek megléte, \r\nvagy hiánya nem jelenti a biztosítási szerzõdés meglétét, vagy hiányát. Ezt a \r\ntényt a kötvénynyilvántartó igazolja.<BR><BR>A forgalmi engedélyre nem \r\nkötelezett gépjármûvek esetén a díj megfizetését a gépjármûvön elhelyezett \r\ntanúsító jelzés mutatja, amely egyben a biztosítás meglétét is igazolja. Ennek \r\nhiányában a gépjármû közúti forgalomban nem vehet részt.<BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A name=m9></A><B>A szerzõdés \r\nmegszûnése</B></SPAN><BR><BR>A biztosítási szerzõdés megszûnésének lehetséges \r\nokai: \r\n<UL>\r\n<LI class=contentSubText type=square><B>érdekmúlás</B> \r\n<LI class=contentSubText type=square><B>felmondás</B> </LI></UL><BR>\r\n<P class=contentSubText>A biztosítási szerzõdés \r\nmegszûnik:<BR><BR><B>határozatlan idõre szóló biztosítási szerzõdés \r\nesetében</B><BR>\r\n<P class=contentSubTextLeftMargin20>érdekmúlás jogcímén, az érdekmúlás jogi \r\ntényének hatályával, ha a szerzõdõnek a vagyontárgy megóvásában fennálló érdeke \r\nmegszûnt, és ezt bejelenti a biztosítónak: \r\n<UL>\r\n<LI class=contentSubText type=square><B>a gépjármû tulajdonjogában bekövetkezett \r\nváltozás; </B>\r\n<LI class=contentSubText type=square><B>gépjármû forgalomból történõ végleges \r\nkivonása; </B>\r\n<LI class=contentSubText type=square><B>biztosítási esemény bekövetkezésének \r\nlehetetlenülése</B> (pl. garanciális csere, ideértve a gépjármûnek nem \r\nbiztosítási esemény következtében történõ megsemmisülését, helyreállíthatatlanná \r\nválását vagy ellopását is.); \r\n<LI class=contentSubText type=square><B>amikor a gépjármû megsemmisült, \r\nhelyreállíthatatlanná vált, illetve helyreállítása gazdaságtalanná vált és ez \r\nutóbbi miatt kivonják a forgalomból. </B></LI></UL><BR>\r\n<P class=contentSubTextLeftMargin20>A biztosítási érdek megszûnését a \r\nszerzõdõnek hatósági okirat (pl.: forgalomból történõ kivonás), adásvételi \r\nszerzõdés vagy egyéb okirat bemutatásával igazolnia kell. A biztosító társaság \r\nkockázatviselése ezen okiratok keletkezése napján szûnik meg. \r\n<UL>\r\n<LI class=contentSubText type=square><B>Felmondás jogcímén</B> biztosítási \r\névfordulóra (december 31.), bármelyik szerzõdõ félnek ezen idõpontot megelõzõen \r\nlegalább 30 nappal történt írásbeli felmondásával. A szerzõdés más idõponttal \r\nnem mondható fel, az ügyfél a szerzõdést évközben nem szüntetheti meg. \r\n</LI></UL><BR>\r\n<P class=contentSubText><B>A határozott idõtartamra kötött szerzõdés esetén a \r\nbiztosítási határnap elteltével.</B><BR>\r\n<P class=contentSubText>A biztosítási szerzõdések érdekmúlás, díj-nemfizetés \r\nvagy felmondás miatti megszûnésérol a biztosító köteles tájékoztatni a \r\nBelügyminisztérium központi gépjármû-nyilvántartó szervét. Az ügyfél utólagos \r\ndíjfizetési szándéka esetén, ha már törlésre és jelentésre került a szerzõdés, \r\ncsak új szerzõdés kötése lehetséges.<BR><BR>A BM kötvény és a \r\ngépjármû-nyilvántartó legalább negyedévenkénti összevetésével ellenorzi a \r\nbiztosítási fedezet meglétét, és összeállítja az érvényes biztosítással nem \r\nrendelkezõk listáját. Amely gépjármû a következõ listán is szerepel, azt a BM \r\nbiztosítatlannak tekinti, és errol értesíti az üzembentartó lakóhelye szerinti \r\njegyzõt, aki felszólítja az üzembentartót a biztosítási fedezet meglétének 8 \r\nnapon belüli igazolására. Ha ez nem történik meg, a jegyzõ a rendszámtáblát \r\nhatározattal visszavonja.<BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A> \r\n<P class=contentSubText><SPAN class=liMenuText><A name=m10></A><B>A biztosítás \r\nszüneteltetése</B></SPAN><BR><BR>Az érvényes jogszabály alapján lehetõség van a \r\nbiztosítási szerzõdés, illetõleg a díjfizetési kötelezettség szüneteltetésére, \r\nha a szerzõdõ a gépjármûvet legalább kettõ, de legfeljebb hat hónapig a \r\nforgalomból ideiglenesen kivonja. Nem vonatkozik a szüneteltetés lehetõsége a \r\nmotorkerékpárra, a segédmotor-kerékpárra és egyéb forgalmi engedélyre nem \r\nkötelezett jármûvekre kötött szerzõdés esetében.<BR><BR>A szüneteltetés írásbeli \r\nbejelentését akkor lehet elfogadni, ha a gépjármû ideiglenes üzemen kívül \r\nhelyezését a hatóság a forgalmi engedélybe bejegyezte vagy errol szóló \r\ntanúsítványt adott ki, és azt a biztosított (üzembentartó) bejelentéskor a \r\nbiztosítónak bemutatta.<BR><BR>Ha a gépjármû hat hónapnál hosszabb ideig nem \r\nüzemel, a biztosítottnak a gépjármûvet véglegesen ki kell vonatni.<BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A>&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m11></A><B>Bonus-malus \r\nrendszer</B></SPAN><BR><BR>A bonus-malus rendszer csak arra a \r\ngépjármû-üzembentartóra (természetes- vagy jogi személy) vonatkozik, aki a \r\ngépjármûvére határozatlan idõre szóló, egyedi biztosítási szerzõdést kötött. Az \r\núj szabályozás kiterjesztette a rendszert a személyautókon túl a buszokra, \r\ntehergépjármûvekre, vontatókra, mezõgazdasági vontatókra és \r\nmotorkerékpárokra.<BR><BR>A gépjármû-üzembentartókat un. bonus-malus osztályba \r\nkell sorolni, és az abban elért fokozatuk alapján kerül sor a biztosítási díj \r\nmegállapítására. Mivel a buszokra, tehergépjármûvekre, vontatókra, mezõgazdasági \r\nvontatókra és motorkerékpárokra a rendszer csak 2001-ben indul, ezért A0-tól \r\neltéro besorolásuk csak 2003. január 1-jével lehetséges. Az elsõ megfigyelési \r\nidõszak 2001. július 1-jétol 2002. június 30-ig tart.<BR><BR>A mindenkor \r\nérvényes díjszabás szerinti alapdíjakat, valamint az egyes bonus-malus \r\nfokozatokhoz tartozó díjakat a korábbiakkal ellentétben 2001-tol a biztosítók \r\negyedileg határozzák meg, vagyis a rendszer lényege - a biztosítók közötti \r\nmozgás biztosítása érdekében - a bonus-malus fokozatokba történõ besorolás \r\nnyilvántartása. Az egyes fokozatokhoz tartozó kedvezmények és pótdíjak mértékét, \r\nés ezek alsó és felsõ korlátját a biztosítók önállóan határozzák meg, akár \r\névente is változtathatják.<BR><BR>Tekintettel arra, hogy személygépjármûveknél a \r\nbonus-malus rendszer 1992. óta mûködik, 2002-ben a legmagasabb bonus fokozat B10 \r\nlehet. A többi gépjármû fokozata, mivel a megfigyelési idõszak 2001-ben indul, \r\ncsak A0 lehet, B01-es, vagy bármilyen malus fokozatú csak 2003-tól állapítható \r\nmeg. <BR>\r\n<P class=contentSubText><B>A bonus-malus rendszert meghatározó alapfogalmak:</B> \r\n<BR>\r\n<P class=contentSubTextLeftMargin40><B>megfigyelési</B> és <B>kárkifizetési \r\nidõszak:</B> Adott biztosítási évet két évvel megelõzõ év július 1-jétol a \r\nkövetkezõ év június 30-ig terjedõ idõszak. <BR><BR><B>bonus</B> (kármentességi \r\ndíjengedmény): Ha a gépjármûvel kapcsolatban a megfigyelési idõszakban \r\nkárkifizetés nem történt, vagy a károsult(tak)nak kifizetett teljes kártérítési \r\nösszeget a károkozó gépjármû üzembentartója (biztosított) az errol szóló \r\nértesítést követõ hatvan napon belül saját elhatározásából visszafizette a \r\nbiztosító társaságnak, akkor az üzembentartó kármentességi díjengedményre \r\njogosult, amely az jelenti, hogy besorolási fokozata 1 fokozattal javul a \r\nmegfigyelési idõszakot követõ év január 1-jével. <BR><BR><B>malus</B> (károkozás \r\nmiatti pótdíj): Ha a megfigyelési idõszakban a gépjármûvel bármikor okozott \r\nkárral kapcsolatban elsõ kárkifizetés történt, a megfigyelési idõszakot követõ \r\nnaptári évben az üzembentartó az elsõ kárkifizetések számától függõen pótdíjat \r\nköteles fizetni, egy figyelembe vett kár esetén két fokozatot, két figyelembe \r\nvett kár esetén négy fokozatot, három figyelembe vett kár esetén hat fokozatot \r\nromlik a szerzõdõ bonus-malus besorolása a tárgyévihez képest. Ha a szerzõdõ \r\nnégy figyelembe vett kárt okozott, akkor az M 4-es bonus-malus osztályba kerül. \r\n<BR>\r\n<P class=contentSubText>Amennyiben egy adott kárügyben csak június 30-a után \r\ntörténik elsõ kárkifizetés, az ehhez kapcsolódó pótdíj felszámítására csak a \r\nmegfigyelési idõszak utáni évet követõ év január 1-jével kerülhet sor. <BR>\r\n<P class=contentSubText><B>A bonus-malus fokozat átvitele más szerzõdésre</B> \r\n<BR>\r\n<P class=contentSubTextLeftMargin40>A bonus-malus rendszer az üzembentartó \r\nszemélyéhez kötõdik, és nem a gépjármûhöz. Ennek megfelelõen a gépjármû eladása, \r\ncseréje stb. esetén (amelyek a kötelezõ felelõsségbiztosítási szerzõdés \r\nmegszûnését eredményezik), az új üzembentartóra \"nem száll át\" a korábbi \r\nkötelezõ gépjármû-felelõsségbiztosítási szerzõdés alapján elért bonus-malus \r\nfokozat.<BR><BR>A bonus-malus rendszer érvényesítése során jelentkezõ elõnyök és \r\nhátrányok (díjengedmény vagy pótdíj felszámítása) mindenkor a gépjármû \r\nüzembentartójához (tulajdonosához) kapcsolódnak függetlenül attól, hogy a \r\nkárokozásnál a gépjármûvet az üzembentartó személyesen vagy engedélyével bárki \r\nmás személy vezette.<BR><BR>Ha a gépjármûvet a károkozás idején az üzembentartó \r\nvagy egyébként jogosan használó személy engedélye nélkül vezették, és ezt a \r\nkörülményt az üzembentartó bizonyítja (feljelentéssel és a feljelentés nyomán \r\nkeletkezett hatósági határozattal, vagy egyéb módon közhitelûen), az okozott kár \r\nnem terheli az üzembentartó bonus-malus osztályba sorolását.<BR><BR>Az \r\nüzembentartó már megszerzett bonus-malus fokozata megmarad, és az arra jogosító \r\nidõtartam tovább folyik, ha a szerzõdés megszûnik - <B>kivéve a díj-nemfizetés \r\nmiatti megszûnést</B> -, és a szerzõdés megszûnésétol számított kettõ éven belül \r\na biztosított új szerzõdést köt akár ugyanazon, akár más \r\nbiztosítónál.<BR><BR>?Élõ? biztosítási szerzõdésrol nem lehet átvinni a már \r\nmegszerzett bonus fokozatot az üzembentartó másik meglévõ, vagy újabban vásárolt \r\ngépjármû biztosítására.<BR><BR>Ha az üzembentartó egy adott gépjármûre már \r\nrendelkezik szerzõdéssel és annak hatálya alatt másik, azonos jármûkategóriába \r\ntartozó gépjármûre is szerzõdést köt (párhuzamos üzemeltetés), az új szerzõdést \r\nA00-ba kell sorolni. Ha a kedvezõbb besorolású gépjármû szerzõdése érdekmúlás \r\nmiatt megszûnik, akkor a megszûnt szerzõdésen megszerzett bonus osztályba \r\nsorolás a szerzõdés megszûnését követõ nappal bármely, ugyanazon \r\ngépjármû-kategóriába tartozó gépjármûre (személygépkocsi, motorkerékpár, \r\nautóbusz, tehergépkocsi, vontató, mezõgazdasági vontató) az adott üzembentartó \r\náltal kötött, hatályban lévõ szerzõdésre érvényesíthetõ.<BR><BR>\r\n<P class=contentSubText><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A>&nbsp; <BR><BR><BR></P></TD></TR></TBODY></TABLE>',1,1,2,'2006-07-31 09:18:27',2,'2006-09-26 15:46:10',0,0,'1#',NULL,NULL,1,'2006-08-11 09:53:36',2),(2,'Casco biztosítás',NULL,NULL,'<TABLE cellSpacing=0 cellPadding=0 border=0>\r\n<TBODY>\r\n<TR>\r\n<TD vAlign=top align=left><A name=#begin></A>\r\n<P class=contentMainAddress><STRONG>CASCO biztosítás</STRONG><BR>Minden, amit a \r\ncasco biztosításról tudni kell<BR>\r\n<P class=contentText><STRONG>CASCO</STRONG> <STRONG>kalkulátorunk</STRONG> \r\nsegítségével számos ajánlat közül tudja kiválasztani, az Ön igényeinek \r\nlegmegfelelõbb szerzõdést. Ajánlataink a teljes körû <STRONG>casco</STRONG> \r\nszolgáltatásait tartalmazzák, azaz kiterjed a töréskárra, elemi károkra, lopásra \r\nés részlopásra valamint az önálló üvegkárra. A következõkben részletes \r\ntájékoztatást adunk a <STRONG>CASCO biztosítással</STRONG> \r\nkapcsolatban.<BR></P></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD class=contentSeparator height=1></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD vAlign=top align=left>\r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m1\"><B>Mely \r\nkockázatokra nyújt fedezetet a CASCO</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m2\"><B>Mire nem \r\nterjed ki a CASCO biztosítás</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m3\"><B>A biztosító \r\nmentesülése</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m4\"><B>A CASCO \r\nterületi hatálya</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m5\"><B>szerzõdõ, \r\nbiztosított, kedvezményezett</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m6\"><B>CASCO \r\nbiztosítás: bonus-malus rendszer</B></A> \r\n<LI class=liMenuText type=square><A class=liMenutext href=\"#m7\"><B>Szükséges \r\nvédelmi elõírások a lopás kockázatra</B></A> \r\n<LI class=liMenuText type=square><A class=liMenuText href=\"#m8\"><B>Hasznos \r\ntanácsok</B></A> </LI></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD class=contentSeparator height=1></TD></TR>\r\n<TR>\r\n<TD height=15></TD></TR>\r\n<TR>\r\n<TD vAlign=top align=left>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m1></A><B>Mely \r\nkockázatokra nyújt fedezetet a \r\n<STRONG>CASCO</STRONG></B></SPAN><BR><BR><B>Teljeskörû CASCO:</B><BR>\r\n<P class=contentSubTextLeftMargin40><B>Elemi kár</B>, a gépjármûvet, \r\nalkatrészét, tartozékát károsító tûz, villámcsapás, robbanás, földcsuszamlás, \r\nko- és földomlás, természetes üreg vagy talajszint alatti építmény beomlása, \r\nlegalább 15m/mp sebességu szélvihar, felhoszakadás, árvíz, belvíz, egyéb \r\nvízelöntés, jégverés, lezúduló hótömeg és hónyomás által okozott \r\nkár.<BR><BR><B>Töréskár</B>, mely a gépjármû alkatrészeiben, tartozékaiban \r\nbaleseti erõhatás által keletkezett sérülésekre, továbbá idegen személy által \r\nokozott rongálásra nyújt fedezetet.<BR><BR><B>Lopáskár</B>, a megfelelõen lezárt \r\nés az elõírtak szerint mûködtetett biztonságtechnikai berendezések mellett a \r\ngépjármû, vagy alkatrészeinek ill. tartozékainak ellopása, elrablása; valamint e \r\ncselekményekkel vagy kísérletükkel összefüggésben keletkezett \r\nsérülése<BR><BR><B>Üvegtörés</B>, mely a gépjármû ablaküvegeiben baleseti \r\njelleggel keletkezett sérülések, továbbá idegen személy által okozott rongálás \r\nsorán keletkezett károk megtérülését szolgálja.<BR><BR>A CASCO biztosítás a \r\ngépjármû széria kivitelû tartozékaiban keletkezett károkra nyújt szolgáltatást. \r\nAz utólag beépített vagy a szériakivitel felett rendelt tartozékok csak abban az \r\nesetben biztosítottak, ha az ajánlatban felsorolásra kerültek, és az extra \r\ntartozékok pótdíját megfizették.<BR><BR><BR>\r\n<P class=contentSubText><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A>&nbsp;&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=menu><A name=m2></A><B>Mire nem terjed ki a \r\nCASCO biztosítás</B></SPAN><BR><BR>Az olyan károkra, amelyek háborús jellegû \r\neseményekkel vagy bármilyen tömegmegmozdulással, terrorcselekményekkel, \r\nversennyel, sugárzó anyagok és termékek hatásával összefüggésben keletkeztek. \r\n<BR><BR>Az olyan tûz- és robbanáskárokra, amelyek a gépjármû hatósági engedély \r\nnélkül átalakítása miatt, vagy az alapbiztosítás fedezeti körébe nem tartozó \r\ntöréskárával okozati összefüggésben következtek be. <BR><BR>A biztosítási \r\nfeltételekben részletezett olyan alkatrészek és tartozékok káraira, amelyeket \r\nle-, illetve kiszerelt állapotban tároltak. <BR><BR>A szerzõdéskötést követõen \r\nbeépített azon extratartozékokra, amelyeket a szerzõdés mellékleteként nem \r\ntüntettek fel. <BR><BR>Azon töréskárok, amelyek nem baleseti jelleggel, pl. \r\nalkatrész anyagfáradásából eredõ törés, hûtõfolyadék megfagyásából adódó \r\nmechanikus károk miatt keletkeztek. <BR><BR>Különleges gépjármûben - például \r\ndaruval felszerelt gépjármû, markológép stb. annak munkavégzése közben \r\nbekövetkezõ károkra. <BR><BR>Nem téríti meg a biztosító a lopás- és \r\npoggyászkárt, ha az nemesfémbol, drágakövekbol készült ékszerekben vagy azok \r\nfelhasználásával készült tárgyakban, készpénzben, értékpapírban, értékcikkben, \r\nokmányokban, valamint a személyi használat körét meghaladó vagyontárgyakban - \r\npéldául munkaeszközök, kereso tevékenységgel kapcsolatos egyéb vagyontárgyakban \r\n(árukban) - keletkezett. <BR><BR>Amelyek szándékos bûncselekménynek biztosított \r\náltali kísérlete vagy elkövetése során következtek be. <BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A>&nbsp;&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m3></A><B>A biztosító \r\nmentesülése</B></SPAN><BR><BR>A biztosító mentesül a kár megtérítése alól, ha a \r\nkárt jogellenesen és szándékosan vagy súlyosan gondatlanul \r\nokozták.<BR><BR><B>Ilyen magatartás:</B> <BR>\r\n<P class=contentSubTextLeftMargin40>ha a gépjármûvet érvényes gépjármûvezetõi \r\nengedély nélkül vezették; <BR><BR>ha a gépjármûvezetést károsan befolyásoló \r\ngyógyszer hatása alatt, illetve 0,8 ezrelék véralkohol szintet elérõ alkoholos \r\nbefolyásoltság állapotában vezették <BR><BR>ha a gépjármû vezetõjének \r\nszervezetében kábítószer használata kimutatható; <BR><BR>ha a (gép)jármûvet \r\ntúlterhelték vagy üzemeltetését vontatását szakszerutlenül végezték; <BR><BR>ha \r\na káresemény - a forgalmi engedély érvényességétol függetlenül - a (gép)jármû \r\nbiztonsági berendezéseinek súlyosan elhanyagolt mûszaki állapotával \r\nösszefüggésben következett be. <BR><BR>a biztosító a lopáskár esetén mentesül a \r\nbiztosítási összeg kifizetése alól, ha a védelmi rendszer az elõírásoknak nem \r\nfelelt meg. <BR>\r\n<P class=contentSubText><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A>&nbsp;&nbsp;<BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m4></A><B>Mi a CASCO \r\nterületi hatálya</B></SPAN><BR><BR>A CASCO biztosítások általában Európa \r\nterületén érvényesek, de a pontos meghatározás eltéro az egyes biztosítóknál. \r\n<BR><BR><B>Allianz Hungária Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>Európa és Törökország egész területe. A \r\nhatálya nem terjed ki - Észtország, Lettország és Litvánia kivételével - a volt \r\nSzovjetunió területén bekövetkezett biztosítási eseményekre. <BR>\r\n<P class=contentSubText><B>AEGON Magyarország Általános Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>A szerzôdés Európa területére - ideértve \r\nTörökország teljes területét is - érvényes. Nem terjed ki a biztosítás hatálya \r\nMacedóniára, Bosznia-Hercegovinára, illetve a volt Szovjetunió utódállamaira, \r\nkivéve Észtország, Lettország, Litvánia területét <BR>\r\n<P class=contentSubText><B>Argosz Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>Európa földrajzi értelemben vett része. <BR>\r\n<P class=contentSubText><B>UNIQA Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>Európa valamint Törökország teljes területe. \r\n<BR>\r\n<P class=contentSubText><B>Európa Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>A szerzõdés Magyarország, és a Nemzetközi \r\nZöld Kártya Egyezmény európai tagországainak területén hatályos.<BR><BR><BR>\r\n<P class=contentSubText><B>Generali-Providencia Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>Európa területe (Európa földrajzi értelemben \r\nértendo, azaz a volt Szovjetunió utódállamainak ázsiai területére és Törökország \r\názsiai területére a biztosítási védelem nem terjed ki.) <BR>\r\n<P class=contentSubText><B>UNION Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>A szerzõdés Magyarország, valamint a \r\nNemzetközi Zöld Kártya Egyezményben részes azon országok területére terjed ki, \r\namelyekkel a Nemzeti Iroda kétoldalú megállapodást kötött. Kiterjed a biztosítás \r\nhatálya azon országok területére is, amelyek Nemzeti Irodájával a magyar Nemzeti \r\nIroda külön megállapodást kötött. Az egyezmény valamelyik résztvevõje tagságának \r\nesetleges felfüggesztése a területi hatály adott országban történõ idõleges \r\nfelfüggesztését is jelenti <BR>\r\n<P class=contentSubtext><B>OTP-Garancia Biztosító Rt.</B> <BR>\r\n<P class=contentSubTextLeftMargin40>Európa területe beleértve Törökország egész \r\nterületét. Nem terjed ki a volt Szovjetunió utódállamaira, kivéve Észtországot, \r\nLettországot és Litvániát. <BR>\r\n<P class=contentSubText><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A>&nbsp;&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m5></A><B>szerzõdõ, \r\nbiztosított, kedvezményezett</B></SPAN><BR><BR><B>szerzõdõ:</B> a jármû \r\ntulajdonosa, vagy más olyan személy, akinek a jármû megóvásához ér&shy;deke \r\nfuzodik, vagy a szerzõdést a tulajdonos javára köti. A díjfizetési \r\nkötelezett&shy;ség a szerzõdõ felet terheli.<BR><BR><B>Biztosított:</B> a jármû \r\ntulajdonosa, a biztosító szolgáltatására a biztosított jogosult, ha a \r\nszerzõdésben nincs kedvezményezett megnevezve.<BR><BR><B>Kedvezményezett:</B> ha \r\na szerzõdésben kedvezményezett van megnevezve, a biztosító szolgáltatására o \r\njogosult, a káresemény idõpontjában fennálló kedvezményezetti joga erejéig. \r\n<BR><BR><A class=contentJump href=\"#begin\">Lap tetejére</A>&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m6></A><B>Hogyan mûködik \r\na bónusz-rendszer a CASCO biztosításoknál</B></SPAN><BR><BR>Hasonlóan a \r\n\"kötelezõ\"-höz a CASCO biztosításnál is mûködik bonusz-rendszer, azaz a \r\nbiztosítók kedvezménnyel jutalmazzák azon ügyfeleiket, akik nem vették igénybe a \r\nszerzõdés szolgáltatásait. Jó tudni, hogy a megszerzett bonusz (kármentes évek) \r\ntovábbvihetõ, azaz a biztosítók elfogadják és a díj kialakításánál figyelembe \r\nveszik (a szabályzatba foglalt feltételekkel) a korábban megszerzett IGAZOLT \r\nkármentes évek számát.<BR><BR>A bonusz mértéke a legtöbb biztosítónál egy-egy \r\nkármentes év után 5%, de van olyan biztosító is, ahol három igazolt kármentes év \r\nután már 50% díjengedmény adható!<BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A>&nbsp;&nbsp; <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m7></A><B>Milyen védelem \r\nmellet vállalják a biztosítók a lopás kockázatát</B></SPAN><BR><BR>Rendszerünk \r\nCASCO díjszámító programja, a biztosítók díjajánlatánál megadja azt is, hogy az \r\nadott biztosító, az adott gépjármûre milyen védelmi elõírásokat követel \r\nmeg.<BR><BR>Lehetséges védelmi eszközök: \r\n<UL>\r\n<LI class=contentSubText type=square>gyári INDÍTÁSGÁTLÓ (immobilizer) \r\n<LI class=contentSubText type=square>utólag beépített INDÍTÁSGÁTLÓ (immobilizer) \r\n\r\n<LI class=contentSubText type=square>gyári RIASZTÓ \r\n<LI class=conTentSubText type=square>utólag beépített RIASZTÓ \r\n<LI class=contentSubtext type=square>RIASZTÓ + INDÍTÁSGÁTLÓ \r\n<LI class=contentSubText type=square>GPS \r\n<LI class=contentSubtext type=square>RABLÁSGÁTLÓ \r\n<LI class=contentSubText type=square>egyéb mechanikai védelem (kormányzár, \r\nsebességváltózár) </LI></UL><BR>\r\n<P class=contentSubText>A biztosítani kívánt gépkocsi típusától függõen, több \r\nvédelmi eszköz együttes meglétét is elõírhatják a biztosítók.<BR><BR>Az utólag \r\nbeszerelt védelmi eszközök közül csak a MABISZ által megfelelõnek minosítettek \r\nfogadhatók el. FONTOS, hogy az elõírt védelem meglétét, lopáskár esetén a \r\nbiztosítottnak igazolnia kell. <BR><BR><A class=contentJump href=\"#begin\">Lap \r\ntetejére</A> <BR>\r\n<P class=contentSubText><SPAN class=liMenuText><A name=m8></A><B>Hasznos \r\ntanácsok</B></SPAN><BR><BR><B>Soha ne tartsa a gépjármûben:</B> \r\n<UL>\r\n<LI class=contentSubText type=square>forgalmi engedélyt, törzskönyvet, szerviz \r\nkönyvet, személyes iratokat, \r\n<LI class=contentSubText type=square>a gépjármû pótkulcsát, \r\n<LI class=contentSubText type=square>a riasztó, vagy indításgátló \r\ntartalékvezérlojét, </LI></UL><BR>\r\n<P class=contentSubText>mivel ezeket a gépkocsi ellopása esetén a biztosító \r\nkárszakértojének köteles átadni és ezek hiánya a kár elutasítását vonhatja maga \r\nután. <BR><BR>- A gépkocsi indítókulcsának elveszését, bármilyen okból történõ \r\nzárcserét, a biztonságtechnikai berendezések cseréjét, bovítését haladéktalanul \r\njelentse be a biztosítónak.<BR><BR>- A gépkocsiból - bármilyen okból (tankolás, \r\nkapunyitás, koccanás ) - való kiszálláskor az indítókulcsot mindig vegye \r\nmagához. <BR><BR>- Használt gépkocsi vásárlásakor, az elõzõ tulajdonostól \r\npróbálja megtudni, hogy a gépkocsi felszereltségébol mik az utólag, \r\nextratartozékként beszerelt alkatrészek (pl. légkondicionáló, különleges \r\nkeréktárcsa, elektroakusztika stb.) Ez azért fontos, mert a szériafelszereltség \r\naz alapdíjban biztosított, míg az extrafelszereltségre csak külön díj \r\nmegfizetése esetén nyújt szolgáltatást a biztosító. <BR><BR>- A gépkocsiban lévõ \r\nvédelmi rendszerekrol (riasztó, indításgátló) - amennyiben nem a gyári \r\nszériafelszereltség része - orizze meg a számlát, vagy tanúsítványt, mert \r\nlopáskár esetén a biztosító kérheti. Ha mindez nem áll rendelkezésére, szerezzen \r\nbe egy szakszervizben igazolást a gépjármûben található védelmi rendszerekrol \r\nmely tartalmazza a rendszer mûködõképességét és mûködési mechanizmusát (pl. \r\nriasztó: ugrókódos, nyitás és törésérzékelõ, emelésérzékelõ, védi az utasteret \r\nstb.) <BR><BR>- Az utólag beépített védelmi rendszereknél csak a MABISZ által \r\nmegfelelõnek minosített eszközök fogadhatók el. <BR><BR>- Új CASCO kötése \r\nesetén, amennyiben korábban is rendelkezett ilyen szerzõdéssel és nem vette \r\nigénybe szolgáltatásait, kérjen igazolást a kármentes évekrol, mert ez jelentos \r\nkedvezményt jelenthet. <BR><BR>- Fontos tudni, hogy van olyan biztosító \r\n(Generali-Providencia Biztosító Rt.) ahol az egy biztosítási éven belül \r\nkifizetett károk összegével csökken a biztosítási összeg, kivéve ha a \r\nbiztosított az éves díjat megfelelõen kiegészíti. Mit jelent ez a gyakorlatban: \r\npl. a biztosítási év 3. hónapjában a biztosító töréskárra kifizetett 500eFt-ot, \r\na kár helyre lett állítva. Ugyanennek a biztosítási évnek a 10. hónapjában \r\nellopják a gépkocsit. A biztosító az önrész levonása után megalapította a \r\ngépkocsi káridõponti értéke példánkban 3 millió Ft, elvileg a biztosítónak ezt \r\naz összeget kellene kifizetni, de mivel korábban már nyújtott szolgáltatást \r\nezért csak 2,5 millió Ft-ot fog kifizetni, kivéve ha az elsõ kár után a \r\nbiztosított az éves díjat megfelelõen kiegészítette. <BR><BR><A \r\nclass=contentJump href=\"#begin\">Lap tetejére</A> <BR>\r\n<P class=contentSubText>&nbsp;<BR><BR><BR></P></TD></TR></TBODY></TABLE>',1,1,2,'2006-07-31 09:34:43',2,'2006-09-26 15:23:40',0,0,'2#',NULL,NULL,1,'2006-08-11 09:55:22',2),(3,'Díjszámítás',NULL,NULL,'<p>\r\n<A class=liMenuText\r\nhref=\"http://netrisk/www/netrisk/biztositas_dijszamitas/kotelezo_biztositas/kotelezo_biztositas.php\" \r\ngyik.php? g><B>Díjszámítás</B></A> \r\n</p>',1,1,2,'2006-07-31 11:27:02',2,'2006-09-06 09:52:40',1,0,'1#3#',NULL,NULL,1,'2006-08-30 13:15:14',2);
/*!40000 ALTER TABLE `bportal_topic` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-15  4:28:29
