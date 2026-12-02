<?php
header("Content-type: h't'm/text; charset=utf-8"); 
include ('SoapDiscovery.class.php');
include ('SoapHandle.php');

if(isset($_GET) && isset($_GET['wsdl'])){
    $disco = new SoapDiscovery('SoapHandle', 'myService'); //第一个参数是类名（生成的wsdl文件就是以它来命名的），即Service类，第二个参数是服务的名字（这个可以随便写）。
    echo $disco->getWSDL();
}
else{
    $server = new SoapServer('http://localhost/RegisterServer/server.php?wsdl', array('soap_version' => SOAP_1_2)); ##此处的Service.wsdl文件是上面生成的
    $server->setClass("SoapHandle"); //注册Service类的所有方法
    $server->handle(); //处理请求
}
