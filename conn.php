<?php
//$hostdb = '10.104.177.123';   // MySQl host  -->127.0.0.1 -- 202.28.94.203  "202.28.94.208";
$hostdb = '10.104.177.88:6033';
//    $userdb = 'jaroonluk';    // MySQL username
//   $passdb = '26072527';    // MySQL password
//   $namedb = 'eoffice'; // MySQL database name      gedatabase

$userdb = 'eoffice';    // MySQL username
$passdb = "ZA52VPv4Vj3ewtFb";   // MySQL password
$namedb = 'eoffice'; // MySQL database name      gedatabase

//$dbconn = mysql_connect($hostname_dbconn, $username_dbconn, $password_dbconn) or trigger_error(mysql_error(),E_USER_ERROR);
//mysql_query("SET NAMES 'tis620' COLLATE 'tis620_thai_ci';");
//mysql_select_db($database_dbconn, $dbconn);
	
$dbconn = mysql_connect($hostdb, $userdb, $passdb) or die ("Not!  host  ??????");
mysql_select_db($namedb) or die ("can't connect db");

//$link = mysql_connect('localhost', 'root', '');
//mysql_select_db('DB_hotspot', $link);
mysql_query("set NAMES utf8 ");

// return $link;
//}

$m[1] = "มกราคม";
$m[2] = "กุมภาพันธ์";
$m[3] = "มีนาคม";
$m[4] = "เมษายน";
$m[5] = "พฤษภาคม";
$m[6] = "มิถุนายน";
$m[7] = "กรกฎาคม";
$m[8] = "สิงหาคม";
$m[9] = "กันยายน";
$m[10] = "ตุลาคม";
$m[11] = "พฤศจิกายน";
$m[12] = "ธันวาคม";

$sm[1] = "ม.ค.";
$sm[2] = "ก.พ.";
$sm[3] = "มี.ค.";
$sm[4] = "เม.ย.";
$sm[5] = "พ.ค.";
$sm[6] = "มิ.ย.";
$sm[7] = "ก.ค.";
$sm[8] = "ส.ค.";
$sm[9] = "ก.ย.";
$sm[10] = "ต.ค.";
$sm[11] = "พ.ย.";
$sm[12] = "ธ.ค.";

$today = getdate();
$mm = $today['mon'];
$mday = $today['mday'];
$year = $today['year'] + 543;
?>