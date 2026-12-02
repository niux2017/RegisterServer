<?php


//phpinfo();

$mssqldriver = '{SQL Server}'; 
//三句任选一句就可以了
$hostname='172.30.0.135\YJCS';//服务器地址或IP，有端口要用逗号链接。
$dbname='MIIS6.0cs';//数据库名
$username='sa';//用户名
$password='P@ssw0rd';//数据库密码
 
//使用ODBC方式连接
$dbDB= new PDO("odbc:Driver=$mssqldriver;Server=$hostname;Database=$dbname", $username, $password);
var_dump($dbDB);
$sql = "SELECT * FROM Instrument";
foreach ($dbDB->query($sql) as $row) {
    var_dump($row);
}


//$connectionInfo = array("UID"=>'sa', "PWD"=>'P@ssw0rd', "Database"=>'SFd');
//sqlsrv_connect( '', $connectionInfo);
