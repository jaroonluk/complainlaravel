<?php

$hostdb = '10.101.106.2';
//$hostdb = 'localhost';
$userdb = 'complaintu';    // MySQL username
$passdb = " 6hVo^KGF5km!bX";   // MySQL password
$namedb = 'complaint'; // MySQL database name      gedatabase
$port = 3306;

//$hostdb = '10.104.177.88:6033';
//$userdb = 'eoffice';    // MySQL username
//$passdb = "ZA52VPv4Vj3ewtFb";   // MySQL password
//$namedb = 'eoffice'; // MySQL database name      gedatabase

//$dbconn = mysqli_connect($hostdb, $userdb, $passdb) or die ("Not!  host  ??????");
$dbconn = new mysqli($hostdb, $userdb, $passdb, $namedb,$port);
$dbconn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
$dbconn->options(MYSQLI_OPT_RECONNECT, true);

if ($dbconn->connect_error) {
    die("Connection failed: " . $dbconn->connect_error);
}

echo "Connected successfully";

// การปิดการเชื่อมต่อ (ควรปิดเมื่อทำงานเสร็จ)
$dbconn->close();

?>