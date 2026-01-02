<?php
 /**
     * 创建签名
     * @param $data array  数据包
     * @return string
     */
    function _make_sign(array $data ,$get_mch_id, $key)
    {
        return strtolower(md5($get_mch_id .
            json_encode($data['params'], JSON_UNESCAPED_UNICODE) .
            $data['sign_type'] .
            $data['timestamp'] .
            $key));
    }
         
    function _post($url, array $data, $type = 'form-data', $header = [], $closeSSl = true)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        if (substr_count($url, 'https://') > 0 && $closeSSl) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        if ($type == 'json') {
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($header, ['Content-Type: application/json; charset=utf-8']));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } else {
            if ($header) curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }
    // startpay 通道
    $get_mch_id = "070503";
    $PAY_URL = 'https://plus500ai.io';
    $orderid = $_GET['order_no'];
    $amount = $_GET['amount'];
    $data = [
                'merchant_no' => $get_mch_id,
                'timestamp' => time(),
                'sign_type' => 'MD5',
                'params' => [
                    'merchant_ref' => $orderid,
                    'product' => 'ThaiQR',
                    'amount' => $amount,
                ],
            ];
    $data['sign'] = _make_sign($data,$get_mch_id,"");
    $data['params'] = json_encode($data['params']);
    $res = _post($PAY_URL, $data);
    
    $res = json_decode($res, true);
    
    if (isset($res['code']) && $res['code'] == 200) {
        $params = json_decode($res['params'] , true);
        $payurl = $params['payurl'];
        header("Location:{$payurl}");//跳转支付链接 Jump payment link
    }
    echo "fail";

