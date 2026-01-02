<?php 

    function toppayCreate($payMoney, $orderNum){
        // platform public key, from Secret key config
    $platPublicKey = 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCE7ed4uoNoLJh2e/82HeqHPF4MCuC3P0TQI0SGH/BFSpA4bdwD3Gyu+t/l4w2SzhdX/8PcNRNoNs/wHUMI2z16qyKrDea6DgQk8taXO0Rx8eFIqvHzLjYlFHNOR3eHVkUGAle42pPkC1ajymBkBikg8iGGePhzeSd60xbNtBuYqQIDAQAB';
        // 商户私钥，商户自己生成
        // mchchant private key
        $mchPrivateKey = 'MIICeAIBADANBgkqhkiG9w0BAQEFAASCAmIwggJeAgEAAoGBAK+7C2XIiwG5dNgNuyByDMUSmDRCMNBUk9oRKRlLPySaKVCajgS4I9d46R21Q+MRb3qJ+00zlv+msVeTxyZHd4rQQ1ulmHu3Uab1ga7cidNixNodWeejv9EyupzTV/d1Fz/PLNfwJXLi2xXGFDAAiBGnDtvNHnww3DxHFEfYG75vAgMBAAECgYBfnate71ZLUuhzokz+I3A1Tp/IV3eN82cbURkGrT2nIcZ3GBFMGhFObXiR9I4Cn/sDNs6ou/heFAoMd9j1SA+Pbe/VfP31Lnsqi8ImPcPI8D06bmvDexppBOjd2rlcaJKGupV3EvHGwo3rF2InR+Oj/APeP3ZrwReiwK5/bSxbIQJBAOGO8syncDmSsxq1Hhj/TStARz7fvafrqhfqa1u+XoLpc6bKvK7Pfqji+h87GTTMQILHDF8oGggDTpGLt5GBGb8CQQDHcouaTsuxxxJqrYmQVRIb4IiInRV7Kln7Fu5ENdmSp3IF77s1yR+bgcUiU7XxLjPivlI5MsXHykbvoAKBSadRAkEAqXq6bxHkni3fS9MJIWk7N6NdpR2CqNjHfp7SOiYpZ544Gvw8l/Eqz4V0wOCsCOLsGher8Rf1r02kzHG55aemiwJBAMFFyuqZeOKp2rrtt+TZy1agWy6nqm1UOSYMrpAC7vgis2f1TCFu6OY09uew3xr8fuM3M06iWO6mod8L2+GVkkECQQCecdJ6Ku2HR1fdoMmHuj6ntk3ijUJx4FGz6Z1d3XzD9ui8Qmp4utYQ9n9dFV0i/JfxwdoTPxkBQHNU89tlMINe';
        // 商户ID，从商户信息中获取
        // merchent ID from idntask, from User info
        $merchantCode = 'S820220923130112000087';
        // 支付金额 pay money
        
        // 支付方式 参考： https://merchant.toppay.asia/interface/#payment-method
        // Payment method of your choice refer: https://merchant.toppay.asia/interface/#payment-method
        $method = '';
        // 商户订单号
        // Merchant system unique order number
        
        // 描述
        // The virtual account description
        $productDetail = 'Pay';
        $dateTime = date("YmdHis",time());
        // 邮箱
        // Customer's email address
        $email = 'data@gamil.com';
        // 手机号码
        // Customer's mobile number
        $phone = '082112345678';
        // 在付款确认页面显示的转账对象
        // Display name on bank confirmation display
        $name = 'Plus500AI';
        // 回调地址
        // url for callback
        $notifyUrl = "http://api.betme8888.com/Home/Login/notifyurl2";
        // 订单过期时间 Order expiration time
        // 非必填
        $expiryPeriod = '1000';
    
        $params = array(
            'merchantCode' => $merchantCode,
            'payMoney' => $payMoney,
            'method' => $method,
            'orderNum' => $orderNum,
            'productDetail' => $productDetail,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'notifyUrl' => $notifyUrl,
            'dateTime' => $dateTime,
            'expiryPeriod' => $expiryPeriod
        );
    
        ksort($params);
        $params_str = '';
        foreach ($params as $key => $val) {
            $params_str = $params_str . $val;
        }
    
    
        $sign = pivate_key_encrypt($params_str, $mchPrivateKey);
    
        $params['sign'] = $sign;
   
        $params_string = json_encode($params);
        $url = 'https://openapi.toppay.asia/gateway/prepaidOrder';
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