<?php
    function toppayCreate($amount, $orderNum){
    // 平台公钥，从密钥配置中获取
    // platform public key, from Secret key config
    $platPublicKey = 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCrc+nhwU0DDm73sU0waBYQZUZKKMy6TsVb1eqP5CxPhnoP/KhPhP/T8kjoJB5uxHKPB/uKtyfUV0v1Yfm4D56y4h+3GTw3iPzVB+B/55PuQAGULHWSIA48X4Mylgm+MbpkEcpkkopgt+/kd0/D8BnsPkJpQsoJq4XK1TrRRsT26wIDAQAB';
    // 商户私钥，商户自己生成
    // mchchant private key
    $mchPrivateKey = 'MIICdwIBADANBgkqhkiG9w0BAQEFAASCAmEwggJdAgEAAoGBAKhFMFf52DibpTZ1l/soWhm8c5/1cyGHOyxaZCRGIqwLmffesD0t355O2MTntQWK71GoXFDDQgUgWcQQRyCWsfP+rDuXG48q8C9wPR/zeRA+45cu/igC0/a8RgNroHjhK7kmG/E9M7Xh62ojZx3N1rCHJJR3VnndQipFiaDrb87dAgMBAAECgYEApHJ5vIC/fxMdcwuZbCsTYvN5TGpkCfBPNBlipNCmMd1kq4lGU4PxdpU347dOggw1tmgDUCqC6t+i2qnN2VtsrKG//fRyGGYeVYB+Ptd8AVNP8WiCItKS/Mh/WCGaY8WxFc64EO8WNv7nc1QAMOZ+mPPZPRk35RPbVgCyapTMZAECQQDYYuO4oCIupanMwAvFe/5thBofCPTr3c8pNCXmNZCHFw+j+5+rUDtec/fwPcgS57Fdz/aemx79xMx1oIfJgJsRAkEAxxNOERFn5oU/XCrGdHv6q4IhtH4C+puJgMuD/Ane81q1JfrYGKvAhUNxtNeVp9BdrDtJrQhcK0Vu1tkASlL/DQJAa3cRaYv97fTQk6N9NSMThQhqgKdOHCYY0HnZqK9JjA3j8qjw73/1PD+UD3hfeSQgblruPG8FwTqP4ItNZMG+QQJBAI6grCvaVqB4Ev8LvoeyU9QRNejE54l5ajiWlwc6YzvjXynI4I48b4CK46p3Useap6JAD/ciqDZwVosjieu2LvkCQDO5Sk2WZwhd++PtS+SLkGLW3kOd+Tefa25T3qd/Eva0h1paS67ZyiFM6Pr8F0QuIeCVWCmsIYnW6ynVRWPXnXo=';
    // 商户ID，从商户信息中获取
    // merchent ID from idntask, from User info
    $merchantCode = 'S820231208132521000015';
    // 支付金额 pay money
    $payMoney = $amount;
    // Payment method of your choice refer: https://doc.jayapayment.com/#3-2 - method字段
    $method = '';
    //订单类型（0-法币交易）
    $orderType = '0';
    // 商户订单号
    // Merchant system unique order number
    $orderNum = $orderNum;
    // 描述
    // The virtual account description
    $productDetail = 'Pay';
    $dateTime = date("YmdHis",time());
    // 邮箱
    // Customer's email address
    $email = 'test@test.com';
    // 手机号码
    // Customer's mobile number
    $phone = '082112345678';
    // 在付款确认页面显示的转账对象
    // Display name on bank confirmation display
    $name = 'Plus500Ai';
    // 回调地址
    // url for callback
    $notifyUrl = 'https://api.plus500ai.com/Home/Login/notifyurl2';
    // 订单过期时间 Order expiration time
    $expiryPeriod = '1000';
    $params = array(
        'merchantCode' => $merchantCode,
        'orderType' => $orderType,
        'method' => $method,
        'orderNum' => $orderNum,
        'payMoney' => $payMoney,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'notifyUrl' => $notifyUrl,
        'dateTime' => $dateTime,
        'expiryPeriod' => $expiryPeriod,
        'productDetail' => $productDetail
    );

    ksort($params);
    $params_str = '';
    foreach ($params as $key => $val) {
        $params_str = $params_str . $val;
    }


    $sign = pivate_key_encrypt($params_str, $mchPrivateKey);

    $params['sign'] = $sign;

    $params_string = json_encode($params);
    $url = 'https://openapi.jayapayment.com/gateway/prepaidOrder';
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $params_string);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($params_string))
    );
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

    //execute post
        $request = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
       
        if($httpCode == 200)
        {
            $result = json_decode($request, true);
            
            header("location:".$result['url']);
        }
        else {
            echo $httpCode;
        }
    }
    function pivate_key_encrypt($data, $pivate_key)
	{
        $pivate_key = '-----BEGIN PRIVATE KEY-----'."\n".$pivate_key."\n".'-----END PRIVATE KEY-----';
        $pi_key = openssl_pkey_get_private($pivate_key);
        $crypto = '';
        foreach (str_split($data, 117) as $chunk) {
            openssl_private_encrypt($chunk, $encryptData, $pi_key);
            $crypto .= $encryptData;
        }

        return base64_encode($crypto);
    }
    $orderid = $_GET['order_no'];
    $amount = $_GET['amount'];
    toppayCreate($amount,$orderid);

?>