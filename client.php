<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
/**
* 测试php webservice
* @param array json
*/
try {
    ini_set("soap.wsdl_cache_enabled","0");
    //$client = new SoapClient(null,
    //array('location' =>"http://172.30.34.129/RegisterServer/server.php?wsdl",'uri' => "http://172.30.34.129/RegisterServer/server.php?wsdl",
   //        'style'=>SOAP_RPC, 'use'=>SOAP_ENCODED));
    $client = new SoapClient("http://172.30.34.129/RegisterServer/server.php?wsdl");
    $param['patientID']= '2020123456';
    //$client = new SoapClient(null,
    $param['startTime']= '20210430';
    $param['endTime'] = '20210430';
    $paramStr=json_encode($param, JSON_UNESCAPED_SLASHES);
    $result=$client->queryPatientInfo($paramStr);
    var_dump($result);
    //$result = $client->__soapCall('queryPatient',  array($paramStr));
    //print_r ( "Result = %s/n", $result );
    //echo $result;

   $param['barCode']= '0000123456';
    $paramStr=json_encode($param, JSON_UNESCAPED_SLASHES);
    $rs=$client->registerBySeqNo($paramStr);
    echo $rs; 
} 
catch (SoapFault $fault){
    echo "Error: ",$fault->faultcode,", string: ",$fault->faultstring;
}
?>