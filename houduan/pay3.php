<?php
// uupay
function PARAM_BUILD($data){
    ksort($data);
    $url = "";
    foreach ($data as $key => $val) {
        if ($val != '') {
            if($url==""){
                $url = $url . $key . "=" . $val;
            }else{
                $url = $url . "&" . $key . "=" . $val;
            }
        }
    }
    return $url;
}

function CURL_POST($url, $data){
    $ch = curl_init();
    $headers = array(
        "Content-type: application/json;charset='utf-8'",  //content-type设置
        "Accept: application/json",                        //content-type设置
        "Cache-Control: no-cache",
        "Pragma: no-cache",
    );
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_POST, true);//POST请求
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}
$request_url = "http://api.mx.uupays.net/openapi/pay/channel ";
$des_key = "68a50fa0673c11edb6f4495725892d7c";//可在商户管理界面获取
$md5_key = "499eee03b2484be2ac8ef47b5377f69c";//可在商户管理界面获取
$merchant_no = "2022-TOP24";//可在商户管理界面获取
//业务请求参数
$params = [];
$params['method'] = "payment.url.create";
$params['amount'] = $_GET['amount'];
$params['merTransNo'] = $_GET['order_no'];

$params['userPhone'] = "021180040661524978";


//排序，组装加密参数
$url_params = PARAM_BUILD($params);
//out>> amount=1.00&method=payout.order.create&merTransNo=1668419396633&bankName=HSBC&userName=RYAN HAUS SAPI DE CV&bankRef=021180040661524978
//AES加密
$aes_str = openssl_encrypt($url_params, 'aes-256-ecb', $des_key, 0);
//out>>> V57A3GsTkdhuWp7l/LClFyNmjZqCFRo/inn00LH8KMxBXOYsLl2B+ffRZ5IZqmmA

//MD5加密
$sign = md5($aes_str . $md5_key);
//out>>> 9b4c5d38f5700796ebf4d24725611c17

//请求参数
$requestParams = [];
$requestParams['params'] = $aes_str;
$requestParams['sign'] = $sign;
$requestParams['merchantNo'] = $merchant_no;
//out>>> {"params":"V57A3GsTkdhuWp7l\/LClFyNmjZqCFRo\/inn00LH8KMxBXOYsLl2B+ffRZ5IZqmmA","$sign":"3BAhnpGSxhR7cwr1ypn3fMfEup5vmXZM12","merchantNo":"Test1111"}
//请求


$result = CURL_POST($request_url,json_encode($requestParams));
$r = json_decode($result,true);
$payurl = $r['result'];
header("Location:{$payurl}");//跳转支付链接 Jump payment link
