<?php
error_reporting(0);
define('IS_AJAX', isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');
if(!IS_AJAX) {
  die('Restricted access');
}
session_start();
include_once("functions.php");
include_once("local.php");

$functions = new FunctionCall();
$params = array('connection' => $connection);

if($_REQUEST['task']=='verifyCaptcha'){
  $captcha = $_REQUEST['captcha'];
  if ($_SESSION["captcha_code"] !== $captcha){
    echo 'false';
  }else{
    echo 'true';
  }
}
if($_REQUEST['task']=='getBranchNames'){
  $result = $functions->getBranchNames($params);
  echo $result;
}
if($_REQUEST['task']=='getCarBrands'){
    $result = $functions->getCarBrands($params);
    echo $result;
}
if($_REQUEST['task']=='getCarModels'){
    $params['carBrand'] = $_REQUEST['brandId'];
    $result = $functions->getCarMOdelList($params);
    echo $result;
}
if($_REQUEST['task']=='getPrices'){
  $params['id'] = $_REQUEST['modelId'];
  $result = $functions->getPrices($params);
  echo $result;
}
if($_REQUEST['task']=='getCarDetails'){
  $params['modelId'] = $_REQUEST['modelId'];
  $params['brandId'] = $_REQUEST['brandId'];
  $result = $functions->getCarDetails($params);
  echo $result;
}
if($_REQUEST['task']=='saveBooking'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->saveBooking($params);
  echo $result;
}
if($_REQUEST['task']=='saveSourceBooking'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->saveSourceBooking($params);
  echo $result;
}
if($_REQUEST['task']=='saveServiceQuery'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->saveServiceQuery($params);
  echo $result;
}
if($_REQUEST['task']=='saveEnrollEnquiry'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->saveEnrollEnquiry($params);
  echo $result;
}
if($_REQUEST['task']=='getEnrollCode'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->getEnrollCode($params);
  echo $result;
}
if($_REQUEST['task']=='otpVerification'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->otpVerification($params);
  echo $result;
}
if($_REQUEST['task']=='newPendingEntry'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->newPendingEntry($params);
  echo $result;
}
if($_REQUEST['task']=='getFaqsNames'){
  $params['id'] = $_REQUEST['id'];
  $params['table'] = $_REQUEST['table'];
  $params['key'] = $_REQUEST['key'];
  $result = $functions->getFaqsNames($params);
  echo $result;
}
if($_REQUEST['task']=='primeSignup'){
  $params = array_merge($params,$_REQUEST);
  $random_alpha = md5(rand());
  $captcha_code = substr($random_alpha, 0, 6);
  $_SESSION["prime_signup_code"] = $captcha_code;
  $params['otp'] = $captcha_code;
  $result = $functions->primeSignup($params);
  print_r($result);
}
if($_REQUEST['task']=='sendCareerEnquiry'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->sendCareerEnquiry($params);
  echo $result;
}
if($_REQUEST['task']=='validateCouponCode'){
  $params = array_merge($params,$_REQUEST);
  $result = $functions->validateCouponCode($params);
  echo $result;
}
?>