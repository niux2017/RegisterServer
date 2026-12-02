<?php
require_once  (dirname(__FILE__)."/worker/dbquerywork.php"); 

/**
 * Description of server
 *
 * @author 刘俊
 */
$db = new  CDbQueryWork(); 
$db->start();

class SoapHandle{

public function  __construct(){
        
}

   /**
* api接口
* @param   {'patientID': '2020123456'， 'startTime':'20210101'，'endTime':'20210105'}
*获取病人预约信息
*/
function queryPatientInfo($param){
    $paramArr = json_decode($param, TRUE); 
    global $db;
    $ret = $db->queryPatient($paramArr);
    return $ret;
}

   /**
* api接口
* @param   {'barCode': '0000123456'}
*患者签到
*/
function registerBySeqNo($param){
    $paramArr =  json_decode($param, TRUE);
    global $db;
    $db->start();    
    $ret = $db->registerBySeqNo($paramArr);
    return $ret;
    }
}

 
