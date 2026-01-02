<?php
namespace Admin\Controller;

class FinanceController extends AdminController{
  	private static $url = "https://wy.xlg.today/";
    private static $appSecret = "zS0zWBBSJQs=";
    
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('record_agent','audit_zc','audit','index','chongfu','fanyong_shouyi_del','record_lingqu_fy','shouyi_del','fanyong_del','record_zhitui','uti_fanyong_shifang','level_user_gx','uti_fanyong','record_jyzhi','record_fee','record_tuandui','record_lingqu','record_kjsy','myzc_quxiao','myzc_chongfa','myzc_shanchu','myzc','myzcQueren','myzr','daifu_one','daifu','daifu_fowr','actrobots','stop',
		'aiDel','pltongguo','pljujue','start_daifu');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	// usdt  代付 
	public function start_daifu($orderid,$amount,$address){
	    
	}
	public function _post($url, array $data, $type = 'form-data', $header = [], $closeSSl = true)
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
	  /**
     * 创建签名
     * @param $data array  数据包
     * @return string
     */
    //签名 signature
    public function get_sign($data = array(), $key = '') {
        //组装签名字段 签名 MD5(merchant_no+params+sign_type+timestamp+Key)-说明key 是商户秘钥
        //Assemble the signature field Signature MD5 (merchant_no+params+sign_type+timestamp+Key)-indicating that the key is the merchant secret key
        $merchant_no = isset($data['merchant_no']) ? $data['merchant_no'] : '';
        $params = isset($data['params']) ? $data['params'] : '';
        $sign_type = isset($data['sign_type']) ? $data['sign_type'] : '';
        $timestamp = isset($data['timestamp']) ? $data['timestamp'] : '';

        $sign_str = $merchant_no . $params . $sign_type . $timestamp . $key;
        $sign = md5($sign_str);//MD5签名 不区分大小写  MD5 signature is not case sensitive
        return $sign;
    }
	// entpya 代付
	public function entpay_daifu($merTransNo,$amount,$bankName,$bankRef,$userName){
	    $api_token = "c8373ba5bb6dc04fb5b70143598d1adf1ece311f";
        $post_data['merch_id'] = '74';
        $post_data['payment_id'] = 3;
        $post_data['order_sn'] = $merTransNo;
        $post_data['amount'] = $amount;
        $post_data['payer_account'] = $bankRef;
        $post_data['payer_bank'] = $bankName;
        $post_data['payer_name'] = $userName;
        $post_data['notify_url'] = 'https://api.plus500ai.io/Home/Login/entpay_daifu';
        //按字典正序排序传入的参数
        ksort($post_data);
        
        $sign_str='';
        foreach($post_data as $pk=>$pv){
            $sign_str.="{$pk}={$pv}&";
        }
        $sign_str.="key=".$api_token;
        $post_data['sign']=md5($sign_str);
        
        
        //开始提交--------------------------------------------------------------
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://e.entpay.pro/api/pay/collection');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        $output = curl_exec($ch);
        curl_close($ch);
        $this->success($output);
        
	}
	// uupay 代付 
	public function uudaifu($merTransNo,$amount,$bankName,$bankRef,$userName){
	    $request_url = "http://api.mx.uupays.net/openapi/pay/channel ";
        $des_key = "68a50fa0673c11edb6f4495725892d7c";//可在商户管理界面获取
        $md5_key = "499eee03b2484be2ac8ef47b5377f69c";//可在商户管理界面获取
        $merchant_no = "2022-TOP24";//可在商户管理界面获取
        //业务请求参数
        $params = [];
        $params['method'] = "payout.order.create";
        $params['amount'] = $amount;
        $params['merTransNo'] = $merTransNo;
        $params['bankName'] = $bankName;
        $params['bankRef'] = $bankRef;// 卡号
        $params['userName'] = $userName;
        
        //排序，组装加密参数
        $url_params = $this->PARAM_BUILD($params);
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
        //解密如下
        //$decrypt = openssl_decrypt($requestParams['params'], 'aes-256-ecb', $aes_key, 0);
        //out>>> amount=1.00&method=payout.order.create&merTransNo=1668419396633&bankName=HSBC&userName=RYAN HAUS SAPI DE CV&bankRef=021180040661524978
        $ch = curl_init();
        $headers = array(
            "Content-type: application/json;charset='utf-8'",  //content-type设置
            "Accept: application/json",                        //content-type设置
            "Cache-Control: no-cache",
            "Pragma: no-cache",
        );
        curl_setopt($ch, CURLOPT_URL, $request_url);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_POST, true);//POST请求
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestParams));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $res = curl_exec($ch);
        curl_close($ch);
       $this->success($res);

	}
	public function PARAM_BUILD($data){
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
	// 批量拒绝
	public function pljujue(){
	    
	    $ids = $_POST['id'];
	    $ids = str_replace("on,","",$ids);
	    $ids = substr($ids,0,strlen($ids)-1);
	    $where['id'] = array('in',$ids);
	    $info = M('CoinLog')->where($where)->select();
	    foreach ($info as $key => $val){
	         $data['status'] = 2;
	        
	         M('UserCoin')->where("userid=".$val['uid'])->setInc($val['coin'], $val['amount']);
	         M('UserCoin')->where("userid=".$val['uid'])->setInc('usdt', $val['fee_amount']);
	         M('CoinLog')->where(['id' => $val['id']])->save($data);
	    }
	    $this->success("操作成功");
	}
	// 批量通过
	public function pltongguo(){
	    $ids = $_POST['id'];
	    $ids = str_replace("on,","",$ids);
	    $ids = substr($ids,0,strlen($ids)-1);
	    $where['id'] = array('in',$ids);
	    $info = M('CoinLog')->where($where)->select();
	    foreach ($info as $key => $val){
	         $data['status'] = 1;
	         M('CoinLog')->where(['id' => $val['id']])->save($data);
	         M('UserCoin')->where("userid=".$val['uid'])->setDec($val['coin'].'d', $val['amount']);
	    }
	    $this->success("操作成功");
	}
	public function stop() {
	    $userid=$_POST['userid'];
      	if(!is_numeric($userid)){
          $this->error("未经授权！");
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          $this->error("未经授权！");
        }
        
        $id = $_POST['kjid'];
        
        $min_info = M('MiningList')->where(['id' => $id])->find();
        $mining_info = M('Mining')->where(['id' => $min_info['kji_id']])->find();
        
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        // 当前状态
        if($min_info['status'] == 4) {
          
            // 继续，扣除所需费用
            
    		if($usercoin['usdt']<$user_zong){
    		    $this->error("账户余额不足,无法激活！");
    		
    		}
    		// 扣除金额，并激活
            M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
            M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 2, 'act_time' => time()]);
        
            // 消费记录
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$min_info['kji_id'],'addtime'=>time(),'protype'=>19,'status'=>1));
            
        } else if($min_info['status'] == 2) {
            
        
            M('UserCoin')->where('userid='.$userid)->setInc('usdt', $mining_info['start_price']);
            M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 4, 'stop_time' => time()]);
            
            // 暂停，返还费用
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']+$mining_info['start_price']),'type'=>1,'name'=>'returnconsumption','remark'=>'机器人做单返还','protypemas'=>'消费记录','kji_id'=>$min_info['kji_id'],'addtime'=>time(),'protype'=>19,'status'=>1));
            
        }
        $this->success("操作成功");
       
        
	}
			// 激活机器人
	public function actrobots() {
	    $userid=$_POST['userid'];
      	if(!is_numeric($userid)){
      	    $this->error("未经授权！");
          
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("未经授权！");
        }
      
        
        $id = $_POST['kjid'];
        
        // 激活所需金额
        $info = M('MiningList')->where(['id' => $id])->find();
        if($info['is_seller'] == 1) {
            $this->error("出售待确认中,请勿重复操作！");
           
        }
        
        $mining_info = M('Mining')->where(['id' => $info['kji_id']])->find();
       
        // 赠送机器人激活，免费
	   // if($mining_info['sta_zs'] == 1) {
	   //     M('MiningList')->where(['id' => $id])->save(['status' => 2, 'act_time' => time()]);
	        
	   //     echo json_encode(array('status'=>1,'info'=>[],'message'=> "激活成功"));exit;
	   // }

        // 用户拥有的金额
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        if($usercoin['usdt'] < $mining_info['start_price']) {
             $this->error("钱包余额不足，激活该机器人失败！");
            
        }
        
        
        // 是否第一次激活【排除0号】
        $is_jihuo = M('MiningList')->where(['zengsong' => 1, 'userid' => $userid, 'status' => ['neq', 3]])->find();
         
        // 第一次激活，给上级返佣，
        if(!$is_jihuo) {
      
        }
        
      
        // 扣除金额，并激活
        M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
       
        M('MiningList')->where(['id' => $id])->save(['status' => 2,'act_time' => time()]);
        
        // 消费记录
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$id,'addtime'=>time(),'protype'=>19,'status'=>1));
      
         $this->success("激活成功");
	  
        
	}
	public function daifu(){
	    $id = $_POST['id'];
	    $type = $_POST['type'];
	    $info = M('CoinLog')->where(['id' => $id])->find();
	    if($info['memo'] != '银行卡提现'){
	        
	        //$this->start_daifu();
	         $this->error("钱包提现不支持api代付");
	    }

        // $apiurl = 'https://pay.okex.gift';
        // $appkey = 'G1KP7HWa5b4=';
        // $with_data = [
        //     'appid' => $appkey ,
        //     'name' => $info['coin'],
        //     'to' => $info['to'],
        //     'amount' => $info['amount'] ,
        // ];

        // $res = request_post($apiurl.'/address/withdraw',  $with_data);
        // if($res['status'] == 1){
        //     M('UserCoin')->where("userid=".$info['uid'])->setDec($info['coin'].'d', $info['amount']);
        //     M('CoinLog')->where('id='. $info['id'] )->save(['status' => 1 , 'hash'=> $res['data']['hash']]);

        //     $this->success($res['message']);
        // }else{
        //     $this->error($res['message']);
        // }
        // die;
	    $bank = M('UserBank')->where('userid='.$info['uid'])->find();
	    $mch_order_no = date('Ymdhis').time();
	    
	    M('CoinLog')->where(['id' => $id])->save(['hash'=>$mch_order_no,'status'=>4]);
	    
	    
	    if($info['memo'] != '银行卡提现'){
	        $qianbao = M('qianbao_address')->where('userid='.$info['uid'])->find();
	        if($qianbao['name'] != 'usdt_trc20'){
	            $this->error('只支持TRC20代付');
	        }
	        $this->start_daifu($mch_order_no,$info['amount'],$qianbao['address']);
	        // $this->error("钱包提现不支持api代付");
	    }
	    
	    $bankName = $bank['bankaddr'];
	    $bankRef = $bank['bankcard'];
	    $userName = $bank['name'];
	    
	    if($bank['bank'] == "NEQUI"){
	         $amount = $info['amount']*5000;
	         $this->entpay_daifu($mch_order_no,$amount,$bank['bank'],$bankRef,$userName);
	    }else{
	         $amount = $info['amount']*19;
	         $this->uudaifu($mch_order_no,$amount,$bankName,$bankRef,$userName);
	    }
	   
	}
	
	// 代付通道
	public function daifu_one($orderid,$amount,$bankaccount,$name,$bankcode,$bankName){
	    $accountType = 3;
	    if(strlen($bankaccount) == 18){
	        $accountType = 20;
	    }
	    $ArrayField = [
        'mchId' => 11104,
        'mchOrderNo' => $orderid,
        'amount' => intval($amount*100),
        'accountType' => $accountType,
        'accountName'=>$name,
        'bankName'=>$bankName,
        'accountNo'=>$bankaccount,
        'bankCode'=>$bankcode,
        'remark'=>'pay',
        'reqTime' => date('YmdHis'),
        'notifyUrl' => 'https://api.plus500ai.io/Home/Login/daifu_one_notify',
        'remarks'=>'pay'
        ];
        ksort($ArrayField);
        $str = '';
        foreach ($ArrayField as $key => $value) {
            $str .= $key . '=' . $value . '&';
        }
      
        $md5key = 'b0REAXdQQwBTaXbP5EDBXM72ygBEOB9nvAkSA8OTnjde4v3I9uNRjrUsJqK84ghhs3B33Y2yHOXlG1mBBfzaZ1FZE3itRQ4VdyPeYLS0tuakO0vjucU98xtWxyLq8jqC';  //md5密钥
       
        $sign = strtoupper(md5($str . 'key=' . $md5key));
        $ArrayField['sign'] = $sign;
       
        $payUrl = "https://api.bellaafrodita.com/api/agentpay/apply";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$payUrl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSLVERSION, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $ArrayField);
        $datas = curl_exec($ch);
        curl_close($ch);
        $r = json_decode($datas,true);
        
       
       
        if($r['retCode'] == 'FAIL'){
            $this->error($r['retMsg']);
            
        }else{
            $this->success("提交成功");
        }
	}
    public function audit() {
	    $id = $_POST['id'];
	    $type = $_POST['type'];
	   // M('CoinLog')->where(['id' => $id])->save(['status' => $type]);
	    
	    // 如果是审核通过，需要上分
	    if($type == 1) {
	        $info = M('CoinLog')->where(['id' => $id])->find();
	        M('UserCoin')->where("userid=".$info['uid'])->setInc($info['coin'], $info['amount']);
	        
	        // 赠送机器人
	       // $user = M('User')->where('id='.$info['uid'])->find();
	      //  zengsong_ai($user['zt_ren'], $info['amount'],$info['uid']);
	    }
	    
	    $res = M('CoinLog')->where(['id' => $id])->save(['status' => $type]);
	    $res || $this->error("操作失败");
	    $this->success("操作成功");
	}
	
	public function audit_zc() {
	    $id = $_POST['id'];
	    $type = $_POST['type'];
	   // M('CoinLog')->where(['id' => $id])->save(['status' => $type]);
	    
	    // 如果是审核通过，需要上分
	    $data = [];
	    $data['status'] = $type;
	    $info = M('CoinLog')->where(['id' => $id])->find();
	    M('UserCoin')->where("userid=".$info['uid'])->setDec($info['coin'].'d', $info['amount']);
	    if($type == 1) {
	        // 补齐信息
	        $data['from'] = $_POST['from'];
	        $data['hash'] = $_POST['hash'];
	    } else {
	        M('UserCoin')->where("userid=".$info['uid'])->setInc($info['coin'], $info['amount']);
	        M('UserCoin')->where("userid=".$info['uid'])->setInc('usdt', $info['fee_amount']);

	    }
	    
	    $res = M('CoinLog')->where(['id' => $id])->save($data);
	    $res || $this->error("操作失败");
	    $this->success("操作成功");
	}
	
	public function chongfu(){
		$chongfu=M()->query('select * from tw_mining_list where sta_zs=3 group by userid having count(*) >1');
		print_r($chongfu);
		exit;
	}
	
	public function fanyong_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('MiningFanyong')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		$ok_xg=M('MiningFanyong')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
	
	public function shouyi_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('Finance')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		$ok_xg=M('Finance')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
	public function fanyong_shouyi_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('Finance')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		$ok_xg=M('Finance')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
	//日释放明细
	public function uti_fanyong_shifang($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = 16;
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$kjss=M('Mining')->field('price,name')->where('id='.$v['kji_id'])->find();
			$list[$k]['price'] = ($kjss['price']);
			$list[$k]['name'] = ($kjss['name']);
			$kjsslist=M('MiningList')->field('time_add,num_usdt_zong,time_dq')->where('id='.$v['kjis_id'])->find();
			$list[$k]['time_gm'] = addtime($kjsslist['time_add']);
			$list[$k]['time_dq'] = addtime($kjsslist['time_dq']);
			$list[$k]['kji_price_zong'] = $kjsslist['num_usdt_zong'];
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['kj_name'] = '-';
			if($v['kji_id']>0){
				$tuandui=M('Mining')->field('name')->where('id='.$v['kji_id'])->find();
				if($tuandui){
					$list[$k]['kj_name'] = $tuandui['name'];
				}
			}
			$list[$k]['fee'] = $typearr[$v['type']].$v['fee'];
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//UTI返佣明细
	public function uti_fanyong($field = NULL, $name = NULL,$starttime=null,$endtime=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caoz_mobile') {
				$where['caozid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caozid') {
				$where['caozid'] = $name;
			}else {
				$where[$field] = $name;
			}
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['time_add'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['time_add'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['time_add'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$count = M('MiningFanyong')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('MiningFanyong')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['caozid'])->find();
			if($userxx2){
				$list[$k]['cz_username'] = $userxx2['username'];
				$list[$k]['cz_mobile'] = $userxx2['mobile'];
			}
			$list[$k]['kj_name'] = '-';
			if($v['kji_id']>0){
				$tuandui=M('Mining')->field('name')->where('id='.$v['kji_id'])->find();
				if($tuandui){
					$list[$k]['kj_name'] = $tuandui['name'];
				}
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['time_add']);
			$list[$k]['time_dq'] = addtime($v['time_dq']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//全部明细
	public function index($field = NULL, $name = NULL,$protype=null,$starttime=null,$endtime=null){
	    
	    
		$where = array();
		
		if(session('admin_id') != 1) {
		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
           if($user_admin['xq_id']) {
               $arr1 = explode(',',$user_admin['xq_id']);  
               array_push($arr1, $user_admin['id']);
               $where['userid'] = ['in', $arr1];
           } else {
               $where['userid'] = ['in', [$user_admin['id']]];
           }
        }
		
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if($field == 'username'){
			    $where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}

		if($protype){
			switch ($protype) {
			    case 0:
			        $where['protype'] = 0;
			        break;
			    case 1:
			        $where['protype'] = 6;
			        break;
			    case 2:
			        $where['protype'] = 5;
			        $where['coin'] = 'jyzhi';
			        break;
			    case 3:
			        $where['protype'] = 19;
			        $where['name'] = 'consumption';
			        $where['remark'] = ['neq', '冻结机器人做单本金'];
			        break;
			    case 4:
			        $where['protype'] = 19;
			        $where['remark'] = '冻结机器人做单本金';
			        break;
			    case 5:
			        $where['protype'] = 19;
			        $where['name'] = 'returnconsumption';
			        break;
			}
			
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$coin=$_GET['coin'];
		if($coin){
			$where['coin'] = $coin;
		}
		

		$count = M('Finance')->where($where)->count();
				
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
		  
 			$userxx=M('User')->where('id='.$v['userid'])->find();
		
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username')->where('id='.$v['userid'])->find();
			
			if($userxx2){
				$list[$k]['czmobile'] = $userxx2['username'];
			}
			$list[$k]['fee'] = $typearr[$v['type']].$v['fee'];
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		
// 		$coin=M('Coin')->field('name,js_yw')->where('id>1')->select();
// 		$this->assign('coin', $coin);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

	public function record_agent($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
	    $where = array();

// 		if(session('admin_id') != 1) {
// 		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
//           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
//           if($user_admin['xq_id']) {
//               $arr1 = explode(',',$user_admin['xq_id']);  
//               array_push($arr1, $user_admin['id']);
//               $where['uid'] = ['in', $arr1];
//           } else {
//               $where['uid'] = ['in', [$user_admin['id']]];
//           }
//         }
		
		if ($field && $name) {
		    if ($field == 'mobile') {
				$where['uid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if($field == 'username'){
			    $where['uid'] = M('User')->where(array('username' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		
		}
		
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}

		$count = M('TeamRebate')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
	
		$list = M('TeamRebate')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
			
		foreach ($list as $k => $v) {
		    if($v['uid'] != 0 ){
		        $userxx=M('User')->field('username,mobile')->where('id='.$v['uid'])->find();
    			if($userxx){
    				$list[$k]['username'] = $userxx['username'];
    				$list[$k]['mobile'] = $userxx['mobile'];
    			}
		    }
			
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['down_uid'])->find();
			if($userxx2){
				$list[$k]['cz_username'] = $userxx2['username'];
				$list[$k]['cz_mobile'] = $userxx2['mobile'];
			}
			$list[$k]['addtime'] = addtime($v['create_time']);
		}

		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//奖励经验值明细
	public function record_jyzhi($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if(session('admin_id') != 1) {
		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
           if($user_admin['xq_id']) {
               $arr1 = explode(',',$user_admin['xq_id']);  
               array_push($arr1, $user_admin['id']);
               $where['userid'] = ['in', $arr1];
           } else {
               $where['userid'] = ['in', [$user_admin['id']]];
           }
        }
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caoz_mobile') {
				$where['caozid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caozid') {
				$where['caozid'] = $name;
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = array('in','5,14,18');
		$where['coin'] = 'jyzhi';
		$where['type'] = 1;
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['caozid'])->find();
			if($userxx2){
				$list[$k]['cz_username'] = $userxx2['username'];
				$list[$k]['cz_mobile'] = $userxx2['mobile'];
			}
			$list[$k]['kj_name'] = '-';
			if($var['kji_id']>0){
				$tuandui=M('Mining')->field('name')->where('id='.$var['kji_id'])->find();
				if($tuandui){
					$list[$k]['kj_name'] = $tuandui['name'];
				}
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//团队手续费分红明细
	public function record_fee($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = array('in','11,12');
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['caozid'])->find();
			if($userxx2){
				$list[$k]['cz_username'] = $userxx2['username'];
				$list[$k]['cz_mobile'] = $userxx2['mobile'];
			}
			$list[$k]['level_name'] = '-';
			if($v['level_tuandui']>0){
				$tuandui=M('LevelTuandui')->field('name')->where('id='.$v['level_tuandui'])->find();
				if($tuandui){
					$list[$k]['level_name'] = $tuandui['name'];
				}
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//团队奖励明细
	public function record_tuandui($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caoz_mobile') {
				$where['caozid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caozid') {
				$where['caozid'] = $name;
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = array('in','9,10');
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['caozid'])->find();
			if($userxx2){
				$list[$k]['cz_username'] = $userxx2['username'];
				$list[$k]['cz_mobile'] = $userxx2['mobile'];
			}
			$list[$k]['level_name'] = '-';
			if($var['level_tuandui']>0){
				$tuandui=M('LevelTuandui')->field('name')->where('id='.$var['level_tuandui'])->find();
				if($tuandui){
					$list[$k]['level_name'] = $tuandui['name'];
				}
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//直推奖励明细
	public function record_zhitui($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caoz_mobile') {
				$where['caozid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'caozid') {
				$where['caozid'] = $name;
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = 8;
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$userxx2=M('User')->field('username,mobile')->where('id='.$v['caozid'])->find();
			if($userxx2){
				$list[$k]['czusername'] = $userxx2['username'];
				$list[$k]['czmobile'] = $userxx2['mobile'];
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//矿机领取收益
	public function record_lingqu($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = 7;
		$where['protypemas'] = '领取收益';
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//矿机领取收益
	public function record_lingqu_fy($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = 7;
		$where['protypemas'] = '领取返佣收益';
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//矿机收益
	public function record_kjsy($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if(session('admin_id') != 1) {
		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
           if($user_admin['xq_id']) {
               $arr1 = explode(',',$user_admin['xq_id']);  
               array_push($arr1, $user_admin['id']);
               $where['userid'] = ['in', $arr1];
           } else {
               $where['userid'] = ['in', [$user_admin['id']]];
           }
        }
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if($field == 'username'){
			    $where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			}else {
				$where[$field] = $name;
			}
		}
		if($num_min>0 && $num_max>0){
			$where['fee'] =  array(array('EGT',$num_min),array('ELT',$num_max));
		}else if($num_min>0){
			$where['fee'] = array('EGT',$num_min);
		}else if($num_max>0){
			$where['fee'] = array('ELT',$num_max);
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['addtime'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$where['protype'] = 6;
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$kjss=M('Mining')->field('price,name')->where('id='.$v['kji_id'])->find();
			$list[$k]['price'] = ($kjss['price']);
			$list[$k]['name'] = ($kjss['name']);
			$kjsslist=M('MiningList')->field('time_add,num_usdt_zong,time_dq')->where('id='.$v['kjis_id'])->find();
			$list[$k]['time_gm'] = addtime($kjsslist['time_add']);
			$list[$k]['time_dq'] = addtime($kjsslist['time_dq']);
			$list[$k]['kji_price_zong'] = $kjsslist['num_usdt_zong'];
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['fee'] = $typearr[$v['type']].$v['fee'];
			$list[$k]['addtime'] = addtime($v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	public function myzc_quxiao(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$myzc=M('Myzc')->where('id='.$id)->find();
		if(empty($myzc)){
			$this->error('参数错误');
		}
		if($myzc['status']!=0){
			$this->error('请勿重复操作');
		}
		$myzc_xg=M('Myzc')->where('id='.$id)->save(array('status'=>2));
		if($myzc_xg){
			$usercoin=M('UserCoin')->where("userid=".$myzc['userid'])->find();
			M('UserCoin')->where("userid=".$myzc['userid'])->setInc($myzc['coinname'],$myzc['num']);
			if($myzc['jyz']>0){
				M('UserCoin')->where("userid=".$myzc['userid'])->setInc('jyzhi',$myzc['jyz']);
				M('Finance')->add(array('userid'=>$myzc['userid'],'type'=>1,'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$myzc['jyz'],'num'=>$usercoin['jyzhi'],'mum'=>($usercoin['jyzhi']+$myzc['jyz']),'name'=>'myzc_quxiao','remark'=>'取消转出','addtime'=>time(),'protype'=>0,'jilu_biao'=>'myzc','jilu_id'=>$myzc['id']));
				$this->level_user_gx($myzc['userid']);
			}
			M('Finance')->add(array('userid'=>$myzc['userid'],'type'=>1,'coin'=>$myzc['coinname'],'coinname'=>$myzc['coinname'],'fee'=>$myzc['num'],'num'=>$usercoin[$myzc['coinname']],'mum'=>($usercoin[$myzc['coinname']]+$myzc['num']),'name'=>'myzc_quxiao','remark'=>'取消转出','addtime'=>time(),'protype'=>0,'jilu_biao'=>'myzc','jilu_id'=>$myzc['id']));
			$this->success('操作成功');
		}
		$this->error('操作失败');
	}
	
	//更新个人等级
	public function level_user_gx($userid){
		//查询会员经验值
		//查询会员实名直推人数
		if(is_numeric($userid)){
			$usercoin=M('UserCoin')->field('jyzhi')->where('userid='.$userid)->find();
			$ztren_num=M('User')->field('id')->where('idstate=2 and zt_ren='.$userid)->count();
			if($ztren_num<=0){
				$ztren_num=0;
			}
			$level_user=M('LevelUser')->field('id')->where('empirical_num<='.$usercoin['jyzhi'].' and zt_ren<='.$ztren_num)->order('id desc')->find();
			if($level_user){
				M('User')->where('id='.$userid)->save(array('level_user'=>$level_user['id'],'time_xg'=>time()));
			}
		}
	}
	public function myzc_chongfa(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$myzc=M('Myzc')->where('id='.$id)->find();
		if(empty($myzc)){
			$this->error('参数错误');
		}
		if($myzc['status']==0){
			$this->error('请勿重复操作');
		}
		if($myzc['txid']!=''){
			//$this->error('操作错误');
		}
		$myzc_xg=M('Myzc')->where('id='.$id)->save(array('status'=>0));
		if($myzc_xg){
			$this->success('操作成功');
		}
		$this->error('操作失败');
	}
	
	public function myzc_shanchu(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$myzc=M('Myzc')->where('id='.$id)->find();
		if(empty($myzc)){
			$this->error('参数错误');
		}
		$myzc_xg=M('Myzc')->where('id='.$id)->delete();
		if($myzc_xg){
			$this->success('操作成功');
		}
		$this->error('操作失败');
	}
	
	  	function send_curl($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
        $result = curl_exec($ch);
        return $result;

    }
	

	public function myzcQueren(){
	    die;
	    if($_GET['id']){
	        
      	    $beginYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'));
            $endYesterday=mktime(0,0,0,date('m'),date('d'),date('Y'))-1;
      	   
	        $where['uid']  = $_GET['id'];
	        
	       
	        $amount = M("EarningsLog")->where(['uid' => $_GET['id'],'type'=>0, 'create_time' => ['between', [$beginYesterday, $endYesterday]]])->sum('amount');
	         
	        
	        echo M("EarningsLog")->getLastSql();
	        $this->assign('str', "今日收益".$amount);
	    }
		$this->display();
	}

	public function myzcQuerena($id = NULL){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		$myzc = M('Myzc')->where(array('id' => trim($id)))->find();
		if (!$myzc) {
			$this->error('转出错误！');
		}
		if ($myzc['status']) {
			$this->error('已经处理过！');
		}
		$username = M('User')->where(array('id' => $myzc['userid']))->getField('username');
		$coin = $myzc['coinname'];
		$dj_username = C('coin')[$coin]['dj_yh'];
		$dj_password = C('coin')[$coin]['dj_mm'];
		$dj_address = C('coin')[$coin]['dj_zj'];
		$dj_port = C('coin')[$coin]['dj_dk'];
		$zcdz = C('coin')[$coin]['zc_user'];
		$coin_config = M('Coin')->where(array('name' => $coin))->find();
		if($coin=='eth' || $coin=='etc' || $coin_config['token_type'] == 1){ //ETH对接,FFF
			$CoinClient = EthCommon($dj_address, $dj_port);
		           if (!$CoinClient) {
				$this->error(L('钱包链接失败！'));
			}
		} else {
			$CoinClient = CoinClient($dj_username, $dj_password, $dj_address, $dj_port, 5, array(), 1);
			$json = $CoinClient->getinfo();

			if (!isset($json['version']) || !$json['version']) {
				$this->error('钱包链接失败！');
			}
		}
		$Coin = M('Coin')->where(array('name' => $myzc['coinname']))->find();
		//$fee_user = M('UserCoin')->where(array($coin . 'b' => $Coin['zc_user']))->find();
		$user_coin = M('UserCoin')->where(array('userid' => $myzc['userid']))->find();
		if($Coin['type']=='qbb' || $Coin['type'] == 'ptb'){
			$mo = M();
			$mo->startTrans();
			$rs = array();
			$rs[] = $mo->table('tw_myzr')->add(array('userid' => $zhannei['userid'], 'username' => $myzc['username'], 'coinname' => $coin, 'txid' => md5($myzc['username'] . $user_coin[$coin . 'b'] . time()), 'num' => $myzc['num'], 'fee' => $myzc['fee'], 'mum' => $myzc['mum'], 'addtime' => time(), 'status' => 1));
			$rs[] = $r = $mo->table('tw_user_coin')->where(array('userid' => $zhannei['userid']))->setInc($coin, $myzc['mum']);
			$rs[] = $mo->table('tw_myzc')->where(array('id' => trim($id)))->save(array('status' => 1,'endtime'=>time()));
			if (check_arr($rs)) {
				$mo->commit();
				$this->success('转账成功！');
			} else {
				$mo->rollback();
				$this->error('转出失败!' );
			}
		}else{
			$mo = M();
			$mo->startTrans();
			$rs = array();
			$rs[] = $mo->table('tw_myzc')->where(array('id' => trim($id)))->save(array('status' => 1,'endtime'=>time()));
			if (check_arr($rs)) {
				if ($coin == 'eth' || $coin == 'ETH' || $coin=='etc' || $coin=='ETC') {
					//转出 ETH、ETC
					$mum = $CoinClient->toWei($myzc['mum']);
					$sendrs = $CoinClient->eth_sendTransaction($dj_username,$myzc['username'],$dj_password,$mum);
				} elseif ($coin_config['token_type'] == 1) { //ETH对接,FFF
					//转出 ERC20代币
					//Token合约设置
					$addr = $coin_config['dj_hydz']; //ERC20合约地址
					$wei = 1e18; //手续费
					if($coin == "usdt"){
	        		  $wei = 1000000;
	    			 }
					$methodid = '0xa9059cbb';
					if($coin=='zil'){
						$addr = '0xd4b6f4c9af70c3287979228c34ec9c880847f608';
						$wei = 1e12;
					}
					if($coin=='trx'){
						$addr = '0xd4b6f4c9af70c3287979228c34ec9c880847f608';
						$wei = 1e6;
					}
	/*				if($coin=='fff'){
						$addr = '0xd4b6f4c9af70c3287979228c34ec9c880847f608';
					}*/
					if(!$addr){
						echo 'ERC20合约地址不存在';
						die();
					}
					$url = 'https://api.etherscan.io/api?module=account&action=tokenbalance&contractaddress='.$addr.'&address='.$dj_username.'&tag=latest&apikey=ERXIYCNF6PP3ZNQAWICHJ6N5W7P212AHZI';
					//contractaddress=合约地址,address=持有代币的地址
					$fanhui = file_get_contents($url);
					$fanhui = json_decode($fanhui,true);
					if ($fanhui['message'] == 'OK') {
						$numb = $fanhui['result']/$wei;//18位小数
					}
					if ($numb < $myzc['mum']) {
						$this->error('钱包余额不足');
					}
					//$sendnum = NumToStr($myzc['mum']*$wei);
					//$mum = bnumber($sendnum,10,16);
					//if($coin == "usdt"){
					//	$url = "http://127.0.0.1:19999/count2?num=" . $myzc['mum'];
				//	}
				//	else{
	               // 	$url = "http://127.0.0.1:19999/count1?num=" . $myzc['mum'];
				//	}
	                //$mum = file_get_contents($url);
					//$amounthex = sprintf("%064s",$mum);
					
									$constadd = $addr;//合约地址
				$rpc_api_address = '103.229.67.224';
				$rpc_api_port = '8088';
				$url = sprintf("http://%s:%s/send_dai?from_address=%s&wallet_password=%s&to_address=%s&money=%s&contract_address=%s&dai_times=%s",$rpc_api_address, $rpc_api_port ,$dj_username, $dj_password, $myzc['username'], $myzc['mum'], $constadd, strval(intval($wei)));
				file_put_contents('/tmp/111.txt', "url: ". $url . PHP_EOL, FILE_APPEND);
			    $result = $this->send_curl($url);
			    $result = json_decode($result, true);
			    $sendrs = $result['result'];
				file_put_contents('/tmp/222.txt', "======================" . PHP_EOL, FILE_APPEND);
				file_put_contents('/tmp/222.txt', "amounthex: ". $amounthex . PHP_EOL, FILE_APPEND);
				//$addr2 = explode('0x',  $myzc['username'])[1];//接受地址
				//$dataraw = $methodid.'000000000000000000000000'.$addr2.$amounthex;//拼接data
			

                file_put_contents('/tmp/222.txt', "sendrs11: ". $mum . " " . $constadd . " form: ". $dj_username . " dj_password: ". $dj_password . PHP_EOL, FILE_APPEND);
				//$sendrs = $CoinClient->eth_sendTransactionraw($dj_username,$constadd,$dj_password,$dataraw);//转出账户,合约地址,转出账户解锁密码,data值
                file_put_contents('/tmp/222.txt', "sendrs: ".$sendrs . PHP_EOL, FILE_APPEND);
                file_put_contents('/tmp/222.txt', "======================" . PHP_EOL, FILE_APPEND);
				} 
				else {
					//转出 BTC
					$json = $CoinClient->getinfo();
					if ($json['balance'] < $myzc['mum']) {
						$this->error('钱包余额不足');
					} else {
						$sendrs = $CoinClient->sendtoaddress($myzc['username'] ,(double) $myzc['mum']);
					}
				}
				if ($sendrs) {
					$mo->table('tw_myzc')->where(array('id'=>trim($id)))->save(array('txid'=>$sendrs));
					$flag = 1;
					$arr = json_decode($sendrs, true);
	
					if (isset($arr['status']) && ($arr['status'] == 0)) {
						$flag = 0;
					}
				} else {
					$flag = 0;
				}
				if (!$flag) {
					$mo->rollback();
					$this->error('钱包服务器转出币失败!');
				} else {
					$mo->commit();
					$this->success('转账成功！');
				}
			} else {
				$mo->rollback();
				$this->error('转出失败!' . implode('|', $rs) . $myzc['fee']);
			}
		}
	}
	
	// 虚拟币转入
	public function myzr($starttime = NULL, $endtime = NULL, $address = NULL,$status = NULL,$field = NULL,$name=NULL,$tongdao=NULL){
		$where = [];
		$where['type'] = 1;
		if($address){
			$where['from'] = $address;
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['create_time'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['create_time'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['create_time'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		if($_GET['status']){
		    if($_GET['status'] == 1){
		        $where['status'] = 0;
		    }
		    if($_GET['status'] == 2){
		        $where['status'] = 1;
		    }
		    if($_GET['status'] == 3){
		        $where['status'] = 2;
		    }
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['uid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if($field == 'username'){
			    $where['uid'] = M('User')->where(array('username' => $name))->getField('id');
			}else if($field == 'hash'){
			    $where['hash'] = $name;
			}else {
				$where['uid'] = $name;
			}
		}
		if($tongdao){
		    $where['memo'] = $tongdao;
		}
		if($_GET['amount']){
		    $where['amount'] = $_GET['amount'];
		}
        
        // $d_count = M("CoinLog")->where('type=1 and status=0')->count();
        // $d_amount = M("CoinLog")->where('type=1 and status=0')->sum('amount');
        
        // $g_count = M("CoinLog")->where('type=1 and status=1')->count();
        // $g_amount = M("CoinLog")->where('type=1 and status=1')->sum('amount');
        
        
        // $t_count =  M("CoinLog")->where('type=1')->count();
        // $t_amount =  M("CoinLog")->where('type=1')->sum('amount');
        
       
        // $t_guanfang = M("CoinLog")->where("type=1 and memo='官方充币'")->sum('amount');
        // $text = "待审核订单数：<span style='font-size:18px'>".$d_count."</span> / USDT :".$d_amount." ";
        // $text .= "已通过订单数：<span style='font-size:18px'>".$g_count."</span> / USDT :".$g_amount." <br>";
       
        // $text .= "总订单：<span style='font-size:18px'>".$t_count."</span> / USDT :".$t_amount. "/官方充币：".$t_guanfang."<br>";
        
         $this->assign('text', $text);
        
		$count = M('CoinLog')->where($where)->count();
		$Page = new \Think\Page($count, 40);
		$show = $Page->show();
		$list = M('CoinLog')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
        foreach ($list as $key=>$val){
            $coin_where['status'] = 1;
            $coin_where['uid'] = $val['uid'];
            $coin_where['type'] = 1;
            $coin_where['memo'] = array('NEQ','官方充币');
            $cz_count = M('CoinLog')->where($coin_where)->count();
            $cz_amount = M('CoinLog')->where($coin_where)->sum('amount');
            if(!$cz_amount){
                $cz_amount = 0;
            }
            $coin_where2['status'] = 1;
            $coin_where2['uid'] = $val['uid'];
            $coin_where2['type'] = 2;
            $tx_count = M('CoinLog')->where($coin_where2)->count();
            $tx_amount =  M('CoinLog')->where($coin_where2)->sum('amount');
            if(!$tx_amount){
                $tx_amount = 0;
            }
            $u = M('User')->where('id='.$val['uid'])->field('reamrk,reamrk2')->find();
            $list[$key]['reamrk'] = $u['reamrk'];
            $list[$key]['reamrk2'] = $u['reamrk2'];
            $list[$key]['text'] = "充值次数：".$cz_count."<br>充值总金额：".$cz_amount."<br>提现次数:".$tx_count."<br>提现金额：".$tx_amount;
        }
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	// 虚拟币转出
	public function myzc($starttime = NULL, $endtime = NULL, $address = NULL,$field = NULL,$name=NULL,$tixian_type=NULL){
		$where = [];
		$where['type'] = 2;
		if($address){
			$where['to'] = $address;
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where['create_time'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['create_time'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['create_time'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		if($_GET['status']){
		    if($_GET['status'] == 1){
		        $where['status'] = 0;
		    }
		    if($_GET['status'] == 2){
		        $where['status'] = 1;
		    }
		    if($_GET['status'] == 3){
		        $where['status'] = 2;
		    }
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['uid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if($field == 'username'){
			    $where['uid'] = M('User')->where(array('username' => $name))->getField('id');
			}else {
				$where['uid'] = $name;
			}
		}
	   if($tixian_type == 4){
	       $where['hash'] = array('neq','');
	   }
	   if($tixian_type == 1){
	       $where['memo'] = "USDT_TRC20提现";
	   }
	   if($tixian_type == 2){
	       $where['memo'] = "USDT_ERC20提现";
	   }
	   if($tixian_type == 3){
	       $where['memo'] = "MXN银行卡提现";
	      
	   }
		$count = M('CoinLog')->where($where)->count();
		$Page = new \Think\Page($count, 25);
		$show = $Page->show();
		$list = M('CoinLog')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $key=>$val){
           
            $coin_where['uid'] = $val['uid'];
            $coin_where['type'] = 2;
            $cz_count = M('CoinLog')->where($coin_where)->count();
            $coin_where['status'] = 1;
            $cz_amount = M('CoinLog')->where($coin_where)->sum('amount');
            if(!$cz_amount){
                $cz_amount = 0;
            }
            $coin = M("UserCoin")->where('userid='.$val['uid'])->find();
            $coin_where2['uid'] = $val['uid'];
            $coin_where2['type'] = 1;
            $coin_where2['memo'] = array('NEQ','官方充币');
            $tx_count = M('CoinLog')->where($coin_where2)->count();
            $coin_where2['status'] = 1;
            $tx_amount = M('CoinLog')->where($coin_where2)->sum('amount');
            if(!$tx_amount){
                $tx_amount = 0;
            }
            $list[$key]['text'] = "提现次数：".$cz_count."<br>提现总金额：".$cz_amount."<br>充值次数：".$tx_count."<br>充值金额：".$tx_amount."<br>当前余额：".$coin['usdt'];
            
            $u = M('User')->where('id='.$val['uid'])->field('reamrk,reamrk2')->find();
            $list[$key]['reamrk'] = $u['reamrk'];
            $list[$key]['reamrk2'] = $u['reamrk2'];
            $list[$key]['to'] = str_replace("<br>","", $list[$key]['to']);
            
            // 格式化通道
            if($val['memo'] == '银行卡提现'){
                $bank = M('UserBank')->where('userid='.$val['uid'])->find();
                if($bank['bank']){
                    $list[$key]['memo'] = "BANK";
                }
            }
        }
        
        //待审核  订单数 USDT
        //已通过  订单数 USDT
        //已拒绝 订单数  USDT
        //总额 订单数  USDT
        $d_count = M("CoinLog")->where('type=2 and status=0')->count();
        $d_amount = M("CoinLog")->where('type=2 and status=0')->sum('amount');
        
        $g_count = M("CoinLog")->where('type=2 and status=1')->count();
        $g_amount = M("CoinLog")->where('type=2 and status=1')->sum('amount');
        
        $j_count = M("CoinLog")->where('type=2 and status=2')->count();
        $j_amount = M("CoinLog")->where('type=2 and status=2')->sum('amount');
        
        $t_count =  M("CoinLog")->where('type=2')->count();
        $t_amount =  M("CoinLog")->where('type=2')->sum('amount');
        
        $text = "待审核订单数：<span style='font-size:18px'>".$d_count."</span> / USDT :".$d_amount." ";
        $text .= "已通过订单数：<span style='font-size:18px'>".$g_count."</span> / USDT :".$g_amount." <br>";
        $text .= "已拒绝订单数：<span style='font-size:18px'>".$j_count." </span> / USDT :".$j_amount." ";
        $text .= "总额：<span style='font-size:18px'>".$t_count."</span> / USDT :".$t_amount." / ";
        
        // // 官方充值
        // $t_guanfang = M("CoinLog")->where("type=1 and memo='官方充币'")->sum('amount');
        // // 已成功的订单
        // $cheng_amount = M("CoinLog")->where('type=1 and status=1')->sum('amount');
        
        // $sheng = $cheng_amount-$t_guanfang;
        
        // $jieyu = $sheng - $g_amount;
        // $text .= "实际充值：<span style='font-size:18px'>".$sheng."</span> / 实际充值减去已提现 :".$jieyu."<br>";
        $this->assign('text', $text);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
  
  	
}
?>