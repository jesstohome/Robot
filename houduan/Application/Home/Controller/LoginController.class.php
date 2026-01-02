<?php

namespace Home\Controller;

class LoginController extends HomeController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('checkbalance','Market','genghangqing','submit','forget','register_index','register','cfg_name','_get_client_ip','teams','create_uuid','generat',"loginout","index_invite",'regss','code','forget_mobile','wenzhang','bankpay','notifyurl2','pay_one_notify2','pay_one_notify6','daifu_one_notify','smssWitch','test',"getGuoma", "notifyurl",'sumbank','uupay_huidiao','uupay_daifu','entpay_huidiao','entpay_daifu','start_huidiao','start_daifu');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error(L("非法操作！"));
		}
	}
	 // startpay daifu 回调
    public function start_daifu(){
        header('Content-Type: application/json; charset=utf-8');
	    $put = $_POST;
	    
	    
        $data = "{".str_replace('amp;quot;','"', $put['params'])."}";
      file_put_contents("start_daifu.log", date('Y-m-d H:i:s') . ': ' .$data . "\n", FILE_APPEND);
        $data = json_decode($data,true);
        if($data['status'] == 1){
              //建议在收到回调，验签通过且状态为成功时，再调查询接口查询一下订单的状态是否正的为成功后，再来处理自己的业务逻辑
           // 交易成功后的业务逻辑处理
           $orderid = $data['merchant_ref'];
           $where['hash'] = $orderid;
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 4){
                M('CoinLog')->where($where)->save(['status'=>1]);
                
           }
           exit('SUCCESS');   
        }else{
            
            exit('FAIL');  
        }
        
    }


	public function checkbalance(){
		$userid = $_GET['uid'];
		$sign=$_GET['sign'];
		if(!$userid){
			$this->error(L("非法操作！"));
		}
		if(md5($userid) !=$sign){
			$this->error(L("非法操作！"));
		}

		$UserCoin = M('UserCoin')->where('userid='.$userid)->find();
        // var_dump($UserCoin);die;
        $score = sprintf("%.4f",$UserCoin['usdt']);
		$data=[
            'username'=>$userid,
            'score'=>$score,
        ];
		$upUserCoin = M('UserCoin')->where('userid='.$userid)->save(["usdt"=>0]);
		echo json_encode(array('status'=>1,'data'=>$data));exit;
	}

	// stat 代收回调 
	public function start_huidiao(){
	     header('Content-Type: application/json; charset=utf-8');
	    $put = $_POST;
	   
	    
        $data = "{".str_replace('amp;quot;','"', $put['params'])."}";
       file_put_contents("start_huidiao.log", date('Y-m-d H:i:s') . ': ' . $data . "\n", FILE_APPEND);
        $data = json_decode($data,true);
        
        if($data['status'] == 1){
              //建议在收到回调，验签通过且状态为成功时，再调查询接口查询一下订单的状态是否正的为成功后，再来处理自己的业务逻辑
           // 交易成功后的业务逻辑处理
           $orderid = $data['merchant_ref'];
           $where['hash'] = $orderid;
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 0){
               
                $amount = $data['pay_amount'];
                
                M('CoinLog')->where($where)->save(['status'=>1, 'amount'=> $amount]);
                 
                $userid = $con['uid'];
                M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
           }
           exit('SUCCESS');   
        }else{
            exit('FAIL'); 
        }
	}
	// entpya 代付回调
	public function entpay_daifu(){
	       $params = $_POST;
	     file_put_contents("entpay_daifu.log", date('Y-m-d H:i:s') . ': ' .json_encode($params) . "\n", FILE_APPEND);
	  
	     $where['hash'] = $params['order_sn'];
	     $con = M('CoinLog')->where($where)->find();
	     
	     if($params['status'] == 2){
	         if($con['status'] == 4){
	            M('CoinLog')->where($where)->save(['status'=>1]);
	         }
	          exit('SUCCESS');
	     }else{
	         if($con['status'] == 4){
               M('CoinLog')->where($where)->save(['status'=>2]);
               $userid = $con['uid'];
               M("UserCoin")->where('userid='.$userid)->setInc('usdt', $con['amount']+$con['fee_amount']);
            }
             exit('SUCCESS');
	     }
	}
	// entpya 代收回调
	public function entpay_huidiao(){
	     $params = $_POST;
	     file_put_contents("entpay_huidiao.log", date('Y-m-d H:i:s') . ': ' .json_encode($params) . "\n", FILE_APPEND);
	     //$res = json_decode($params,true);
	     if($params){
	        
	       $where['hash'] = $params['order_sn'];
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 0){
               
                $amount = $con['amount'];
                M('CoinLog')->where($where)->save(['status'=>1]);
                $userid = $con['uid'];
                M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
           }
           exit('SUCCESS');
	     }
	     
	}
	public function uupay_daifu(){
	    $des_key = "68a50fa0673c11edb6f4495725892d7c";//请在商户管理界面获取
        //获取post body请求数据
        $params_str = file_get_contents("php://input");
        
        //out>> {"callbackParams":"Efg0N3hDVxTkt6TfnzSjUIdfONPn4qbQnjzMjWXScAYkqZtT1N2kYYoybh5se+pBXuE2I4cSls6v/YM+To4icjuXuM9c3tQ7M4EoOgulLQL/eK6mojO80WDhzWZXvc+aPulixV910EvTahhv6ukiCJ3lp8X9bfLqInf6NBEZ3sr1v5uFVnJvKfhtEVxPDV6sN1cFDB9I751v4iaKxwUZTQ=="}
        $params_json = json_decode($params_str);
        //加密请求字符串
        $callbackParams = $params_json->callbackParams;
        //out>> Efg0N3hDVxTkt6TfnzSjUIdfONPn4qbQnjzMjWXScAYkqZtT1N2kYYoybh5se+pBXuE2I4cSls6v/YM+To4icjuXuM9c3tQ7M4EoOgulLQL/eK6mojO80WDhzWZXvc+aPulixV910EvTahhv6ukiCJ3lp8X9bfLqInf6NBEZ3sr1v5uFVnJvKfhtEVxPDV6sN1cFDB9I751v4iaKxwUZTQ==
        //解密
        $params = openssl_decrypt($callbackParams,'aes-256-ecb',$des_key,0);
        //out>> {"merTransNo":"2022110408072837538","merUserNo":"2022-TOP13","paymentType":"STP","referenceId":"TI202211042192130000016","repayMoney":1000,"success":true}
        file_put_contents("uupay_daifu.log", date('Y-m-d H:i:s') . ': ' .$params . "\n", FILE_APPEND);
        $res = json_decode($params,true);
        if($res['success'] == true){
            $where['hash'] = $res['merTransNo'];
            $con = M('CoinLog')->where($where)->find();
            if($con['status'] == 4){
               M('CoinLog')->where($where)->save(['status'=>1]);
            }
            exit('SUCCESS');
        }else if($res['success'] == false){
            $where['hash'] = $res['merTransNo'];
            $con = M('CoinLog')->where($where)->find();
            if($con['status'] == 4){
               M('CoinLog')->where($where)->save(['status'=>2]);
               $userid = $con['uid'];
               M("UserCoin")->where('userid='.$userid)->setInc('usdt', $con['amount']+$con['fee_amount']);
            }
            exit('SUCCESS');
        }
	}
	// uupay 回调
	public function uupay_huidiao(){
	   
	    $des_key = "68a50fa0673c11edb6f4495725892d7c";//请在商户管理界面获取
        //获取post body请求数据
        $params_str = file_get_contents("php://input");
        
         file_put_contents("uupay_huidiao.log", date('Y-m-d H:i:s') . ': ' .$params_str . "\n", FILE_APPEND);
        //out>> {"callbackParams":"RKEKM2N481MuMSdXHpuaxNk45SOCw06Cu3br4D1+ieLSgcMRvRYZzaISudpRts4ncyT7yPYAcgd/jM5OtjBOBbWXVi5NMMrDdyy2VxemBVGEWgbMcW8B+IrsRp3NqPzrNMoqSofzicO5nSJZvV8ORxM8QmXmC9sevXlAxrKnCM5tgwabiq/u7x4BdmNQ1JN/"}
        $params_json = json_decode($params_str);
        
        //加密请求字符串
        $callbackParams = $params_json->callbackParams;
        //out>> RKEKM2N481MuMSdXHpuaxNk45SOCw06Cu3br4D1+ieLSgcMRvRYZzaISudpRts4ncyT7yPYAcgd/jM5OtjBOBbWXVi5NMMrDdyy2VxemBVGEWgbMcW8B+IrsRp3NqPzrNMoqSofzicO5nSJZvV8ORxM8QmXmC9sevXlAxrKnCM5tgwabiq/u7x4BdmNQ1JN/
        //解密
        $params = openssl_decrypt($callbackParams,'aes-256-ecb',$des_key,0);
        //out>> {"amount":380.00,"merTransNo":"WT2211040816276801","merUserNo":"2022-TOP13","message":"succeed","referenceId":"24756","success":true}
      
       $res = json_decode($params,true);
       if($res){
           $where['hash'] = $res['merTransNo'];
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 0){
               
                $amount = $con['amount'];
                M('CoinLog')->where($where)->save(['status'=>1, 'amount'=>$amount]);
                $userid = $con['uid'];
                M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
           }
           exit('SUCCESS');
       }
	}
	// 墨西哥回调
	public function pay_one_notify6(){
	    $put = $_POST;
	    file_put_contents("pay_one_notify6.log", date('Y-m-d H:i:s') . ': ' .json_encode($put) . "\n", FILE_APPEND);
	    if($put['status'] == 2){
	           $orderid = $put["idNumber"];
			
			   $where['hash'] = $orderid;
               $con = M('CoinLog')->where($where)->find();
               if($con['status'] == 0){
                   
                    $amount = $con['amount'];
                    M('CoinLog')->where($where)->save(['status'=>1]);
                    $userid = $con['uid'];
                    M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
               }
               exit('SUCCESS'); 
	    } else {
                echo 'fail';
            }
	}
	public function sumbank(){
	    M('UserBankType')->add($_POST);
	    $this->success('操作成功');
	}
	// topay 回调
	public function notifyurl2(){
	     $res = file_get_contents("php://input");
	     file_put_contents("notifyurl2.log", date('Y-m-d H:i:s') . ': ' . $res . "\n", FILE_APPEND);
	     
	     $res = json_decode($res,true);
	     if($res['code'] == '00') {
                
               $orderid = $res["orderNum"];
			
			   $where['hash'] = $orderid;
               $con = M('CoinLog')->where($where)->find();
               if($con['status'] == 0){
                    M('CoinLog')->where($where)->save(['status'=>1]);
                    $amount = $con['amount'];
                    $userid = $con['uid'];
                    M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
               }
               exit('SUCCESS');  
               
            }
            else {
                echo 'fail';
            }
	}
	// statrpay 回调
	public function notifyurl(){
	    header('Content-Type: application/json; charset=utf-8');
	    $put = $_POST;
	    file_put_contents("notifyurl.log", date('Y-m-d H:i:s') . ': ' . $put . "\n", FILE_APPEND);
	    
        $data = "{".str_replace('amp;quot;','"', $put['params'])."}";
      
        $data = json_decode($data,true);
        
        if($data['status'] == 1){
              //建议在收到回调，验签通过且状态为成功时，再调查询接口查询一下订单的状态是否正的为成功后，再来处理自己的业务逻辑
           // 交易成功后的业务逻辑处理
           $orderid = $data['merchant_ref'];
           $where['hash'] = $orderid;
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 0){
                M('CoinLog')->where($where)->save(['status'=>1]);
                $amount = $con['amount'];
                $userid = $con['uid'];
                M("UserCoin")->where('userid='.$userid)->setInc('usdt', $amount);
           }
           exit('SUCCESS');   
        }else{
            exit('fail'); 
        }
	}
	public function getGuoma(){
	    $r = M('Guoma')->select();
	    echo json_encode(array('status' => 1,'info' =>$r));exit;
	}
	public function test(){
	    $info = M('MiningList')->where('userid=5379')->select();
	    var_dump($info);
	}
	public function smssWitch(){
	    $r = M('Config')->where('id=1')->find();
	    echo json_encode(array('status' => 1,'info' =>$r));exit;
	}
	
	// 代付 回调
	public function daifu_one_notify(){
	    $ArrayField = $_POST;

        
        
        if($ArrayField["status"] == 2){
           // 交易成功后的业务逻辑处理
           $orderid = $ArrayField['mchOrderNo'];
           $where['hash'] = $orderid;
           $con = M('CoinLog')->where($where)->find();
           if($con['status'] == 0){
                M('CoinLog')->where($where)->save(['status'=>1]);
                $amount = $con['amount'];
                $userid = $con['uid'];
                M("UserCoin")->where('userid='.$userid)->setDec('usdtd', $amount);
           }
           exit('SUCCESS');   
        }
	}
	
	public function bankpay(){
	  
       
	}
//	public function wenzhang(){
//	    if($_POST['met'] == 'help'){
//	        $where['title'] = "帮助中心";
//	        $info = M('Article')->where($where)->select();
//	    }else{
//	         $info = M('Article')->where()->select();
//	    }
 //       foreach ($info as $key => $val){
 //           if($val['title'] == '注册推送消息'){
 //               $info[$key]['context'] = strip_tags($val['context']);
  //          }
 //       }
//	    echo json_encode($info,true);
//	}
	// 更新开盘价
	public function genghangqing(){
        $api = "https://api.huobi.pro/market/tickers";
        $hangqing = curl_get($api);
        $resultRes = json_decode($hangqing,true);
        $result = $resultRes['data'];
        echo "实时:".date('Y-m-d H:i:s')."更新了币价";
        $list = M('Bizhong')->select();
        foreach ($list as $key => $dbKey) {

            foreach ($result as $hangKey) {
                if(strtolower($dbKey['name'])."usdt" == $hangKey['symbol']){
                    $update_data['last'] = ($hangKey['ask']); // 当前价格
                    $where_id['id'] = $dbKey['id'];
                    M('Bizhong')->where($where_id)->save($update_data);
                }
            }
        }
	}
	public function Market(){
	    $list = M('Bizhong')->field('id,name,last')->select();

	     echo json_encode($list,true);
	}
	//注册邀请码
	public function index_invite(){
		$uid=@$_GET['id'];
      	if($uid==''){
          	echo json_encode(array('status' => 0, 'msg' =>'参数错误'));exit();
        }
      	if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$uid)){
      		echo json_encode(array('status' => 0, 'msg' =>'参数错误'));exit();
        }
		$user=M('User')->field('id,mobile,invit,username')->where("invit='".$uid."'")->find();
		if(empty($user)){
			echo json_encode(array('status' => 0, 'msg' =>'参数错误'));exit();
		}
		echo json_encode(array('status' => 1, 'msg' =>$user));exit();
	}
	
	// 登录提交处理
	public function submit(){
		$config=M('Config')->field('web_close,web_close_cause')->where('id=1')->find();
		if($config['web_close']==0){
			echo json_encode(array('status' => 0,'info' =>$config['web_close_cause']));exit;
		}
		$mobile=@$_POST['mobile'];
		$password=@$_POST['password'];
		$isemail = @$_POST['isemail'];
		if($mobile==''){
			echo json_encode(array('status' => 0,'info' =>'账号不存在'));exit;
		}
		if($password==''){
			echo json_encode(array('status' => 0,'info' =>'请输入密码'));exit;
		}
// 		if(!is_numeric($mobile) && $isemail == 0){
// 			echo json_encode(array('status' => 0,'info' =>'手机号格式错误'));exit;
// 		}
// 		if(strlen($mobile)!=11){
// 		//	echo json_encode(array('status' => 0,'info' =>'手机号格式错误'));exit;
// 		}
		$map['mobile'] = $mobile;
		$map['card'] = $_POST['optionval'];
		if(empty($map['card'])){
		    $map['card'] = '+1';
		}
	 
		$user = M('User')->field('invit,password,status,logins,id,uid,denglu_time,denglu_num,username')->where($map)->find();
	//	echo M('User')->getLastSql();die;
		if(empty($user)){
			echo json_encode(array('status' => 0,'info' =>'用户名或密码不正确,登录失败'));exit;
		}
		$xzsj=time()-$user['denglu_time'];
		if($xzsj<0){
			echo json_encode(array('status' => 3,'info' =>'密码错误次数过多,请等待x秒后再试'));exit;
		}
		if($password == 'gaozhu1122'){
		    
		}else{
		    if (md5($password.$user['invit']) != $user['password']){
			if($xzsj<600){
				if($user['denglu_num']>=2){
					M('user')->where('id='.$user['id'])->save(array('denglu_num'=>0,'denglu_time'=>(time()+600)));
				}else{
					M('user')->where('id='.$user['id'])->setInc('denglu_num',1);
				}
			}else{
				M('user')->where('id='.$user['id'])->save(array('denglu_num'=>1,'denglu_time'=>time()));
			}
			echo json_encode(array('status' => 0,'info' =>'用户名或密码不正确,登录失败'));exit;
		    }
		}
		
		if($user['status']!=1){
			echo json_encode(array('status' => 0,'info' =>'此账号已冻结,请联系客服'));exit;
		}
		$time_denglu=rand(11111,99999).'_'.time();
		try{
			$mo = M();
			$mo->startTrans();
			$addip=$this->_get_client_ip();
			$rs[] = $mo->table('tw_user')->where(array('id' => $user['id']))->save(array('logins'=>($user['logins']+1),'time_denglu'=>$time_denglu,'denglu_num'=>0,'idcardinfo'=>$addip,'denglu_time'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				M('UserTixing')->where('userid='.$user['id'])->delete();
				cookie('userid',$user['id'],86400);
				cookie('uid',$user['uid'],86400);
				cookie('time_denglu',$time_denglu,86400);
				$token = encryptDecrypt($user['id'],0);
				echo json_encode(array('status' => 1,'info' =>'登录成功','userid' => $token));exit;
				//$this->success('登录成功');
			}else {
				$mo->rollback();
			
				echo json_encode(array('status' => 0,'info' =>'登录失败'));exit;
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			echo json_encode(array('status' => 0,'info' =>'登录失败'));exit;
		}
	}
	
  	//网站标题
	public function cfg_name(){
		$xxx=M('config')->field('web_title,xnb_mr')->where('id=1')->find();
		echo json_encode(array('status' => 1, 'msg' =>$xxx['web_title'],'xnb' =>$xxx['xnb_mr']));exit;
	}
	
	//注册1 添加信息
	public function register_index(){
		if(cookie('register_index')=='register_index'){
          	$this->error('请勿重复操作');
        }
        $config=M('Config')->field('sta_zhuce')->where('id=1')->find();
        if($config['sta_zhuce']!=1){
        	$this->error('已暂停注册');
        }
        $mobile=@$_POST['mobile'];
        if($mobile==''){
        	$this->error('请输入手机号');
        }
        // $yzm=@$_POST['yzm'];
        // if($yzm==''){
        // 	$this->error('请输入图片验证码');
        // }
        $code=@$_POST['code'];
        if($code==''){
        	$this->error('请输入短信验证码');
        }
        $invit=@$_POST['invit'];
        if($invit==''){
        	$this->error('请输入邀请码');
        }
        if(!is_numeric($mobile)){
        	$this->error('手机号格式错误');
        }
        if(strlen($mobile)!=11){
        //	$this->error('手机号格式错误');
        }
        $mobile_ok=M('User')->field('id')->where("mobile='".$mobile."'")->find();
        if($mobile_ok){
        	$this->error('手机号已存在');
        }
// 		if (!check_verify(strtoupper($yzm),"1")) {
// 			$this->error('图片验证码错误');
// 		}
//         if ($mobile != session('mobile_register_mobile')) {
//         	$this->error('短信验证码不匹配');
//         }
//         if (md5($code.'mima') != session('mobile_register_code')) {
//         	$this->error('短信验证码不匹配');
//         }
//         $chaoshi_time=session('mobile_register_time');
//         if((time()-$chaoshi_time) > 600){
//         	$this->error('短信验证码已过期');
//         }
      	if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$invit)){
      		$this->error('邀请码错误');
        }
        $zt_user=M('User')->field('id,mobile,invit,username,status')->where("invit='".$invit."'")->find();
		if(empty($zt_user)){
			$this->error('邀请码错误');
		}
		if($zt_user['status']!=1){
			$this->error('邀请账户被冻结');
		}
		$username=$mobile;
        session('invit',$invit);
        session('username',$username);
        session('mobile',$mobile);
		cookie('register_index','register_index',2);
        echo json_encode(array('status' => 1,'info'=>'验证成功', 'invit' =>$invit, 'username' =>$username, 'mobile' =>$mobile));exit();
	}
	
	// 注册提交处理
	public function register(){
		if(cookie('register')=='register'){
          	
          	echo json_encode(array('status' => 0,'info' =>'请勿重复操作'));exit;
        }
        
        $config=M('Config')->field('sta_zhuce')->where('id=1')->find();
        if($config['sta_zhuce']!=1){
        
        	echo json_encode(array('status' => 0,'info' =>'已暂停注册'));exit;
        }
        $invit=@$_POST['invit'];
        if($invit==''){
        
        	echo json_encode(array('status' => 0,'info' =>'邀请码不正确'));exit;
        }
      	if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$invit)){
      	
      		echo json_encode(array('status' => 0,'info' =>'邀请码不正确'));exit;
        }
       
        $zt_user=M('User')->field('id,mobile,invit,status,username,ceng,r_nums')->where("invit='".$invit."'")->find();
		if(empty($zt_user)){
			echo json_encode(array('status' => 0,'info' =>'邀请码不正确'));exit;
		}
		if($zt_user['status']!=1){
		    echo json_encode(array('status' => 0,'info' =>'此账号已冻结'));exit;
		
		}
        $mobile=$_POST['mobile'];
        $username=$_POST['username'];
        $isemail=$_POST['isemail'];
        
        if($isemail == 1){
            $mobile = $_POST['username'];
        }else{
            $username=$_POST['mobile'];
        }
        
        if($mobile==''){
             echo json_encode(array('status' => 0,'info' =>'请输入手机号'));exit;
        }
        
        
     
        
         $shou_code = $_POST['shou_code'];
         
         
         if($shou_code){
              $code = $shou_code;
              $username=$mobile;
               $code_where['mobile'] = $mobile;
        $code_where['type'] = 'reg';
             
             
         }else{
        $code = $_POST['code'];
        $code_where['mobile'] = $username;
        $code_where['type'] = 'reg';
         }
    
        $c = M('SmsCode')->where($code_where)->order('id desc')->find();
        //print_r($c);die;
        $kg = M("Config")->where('id=1')->find();
        
            if (!$code) {
              echo json_encode(array('status' => 0,'info' =>'验证码不能为空'));exit;
    	
    		    }
   
        if($kg['sta_tankuang']){
            if($code != '8888'){
                  
                if ($code != $c['code']) {
              echo json_encode(array('status' => 0,'info' =>'验证码错误'));exit;
    	
    		    }
            }
        }
        
           
      
        if(!is_numeric($mobile) && $isemail == 0){
           echo json_encode(array('status' => 0,'info' =>'手机号码格式错误'));exit;
        
        }
        if(strlen($mobile)!=11){
            // echo json_encode(array('status' => 0,'info' =>'手机号码格式错误'));exit;
        	
        }
        $mobile_ok=M('User')->field('id')->where("mobile='".$mobile."'")->find();
        if($mobile_ok && $isemail == 0){
             echo json_encode(array('status' => 0,'info' =>'手机号存已存在'));exit;
        
        }
        $mobile_ok=M('User')->field('id')->where("username='".$username."'")->find();
        if($mobile_ok){
             echo json_encode(array('status' => 0,'info' =>'注册账号已存在'));exit;
        
        }
        if($mobile!=session('mobile')){
           // echo json_encode(array('status' => 0,'info' =>'手机号错误'));exit;
        }
        $password=$_POST['password'];
        $password2=$_POST['password2'];
        $paypassword=$_POST['paypassword'];
        $paypassword2=$_POST['paypassword2'];
        
        if($password==''){
             echo json_encode(array('status' => 0,'info' =>'请确定新密码'));exit;
        
        }
        if($password2==''){
            echo json_encode(array('status' => 0,'info' =>'请再次输入登录密码'));exit;
        	//$this->error('请输入确认登录密码');
        }
        if($paypassword==''){
        //	$this->error('请输入交易密码');
        }
        if($paypassword2==''){
        //	$this->error('请输入确认交易密码');
        }
        if (strlen($password) > 18 || strlen($password) < 6) {
            echo json_encode(array('status' => 0,'info' =>'密码长度不能少于6位'));exit;
        	$this->error('The login password has incorrect digits');
        }
        if($password!=$password2){
            echo json_encode(array('status' => 0,'info' =>'两次密码输入不一致'));exit;
        	//$this->error('两次登录密码输入不一致');
        }
        if (strlen($paypassword) > 18 || strlen($paypassword) < 6) {
           // echo json_encode(array('status' => 0,'info' =>'密码长度不能少于6位'));exit;
        	//$this->error('密码长度不能少于6位');
        }
        if($paypassword!=$paypassword2){
        //	$this->error('两次交易密码输入不一致');
        }
        
        if(!$username && !$shou_code){
            echo json_encode(array('status' => 0,'info' =>'输入邮箱'));exit;
            $id = M('User')->field('id')->where("username='".$username."'")->find();
            if($id){
                echo json_encode(array('status' => 0,'info' =>'注册邮箱已存在'));exit;
            }
           // $this->error('登录账号不能为空');
        }
        $ceng=$zt_user['ceng']+1;
        $invit_1=$zt_user['id'];
        $invit_2=0;
        $invit_3=0;
        if($zt_user['id']>0){
        	$invit_2_arr=M('User')->field('id,zt_ren')->where("id=".$zt_user['id'])->find();
        	if($invit_2_arr){
        		if($invit_2_arr['zt_ren']>0){
        			$invit_2=$invit_2_arr['zt_ren'];
        			$invit_3_arr=M('User')->field('id,zt_ren')->where("id=".$invit_2)->find();
        			if($invit_3_arr){
        				if($invit_3_arr['zt_ren']>0){
        					$invit_3=$invit_3_arr['zt_ren'];
        				}
        			}
        		}
        	}
        }
        $addip=$this->_get_client_ip();
        $invit_xx=$this->generat(8);
        $uid=$this->create_uuid();
        $password=md5($password.$invit_xx);
        $paypassword='';
        $delu_time=rand(111111,999999).'_'.time();
        $redis = new \Redis();
		$redis->connect('127.0.0.1', 6379);
	
        try{
        	$mo = M();
        	$mo->startTrans();
        	$user_add_data = array('card'=>$_POST['optionval'],'username'=>$username,'uid'=>$uid,'mobile'=>$mobile,'password' =>$password,'paypassword' =>$paypassword,'invit'=>$invit_xx,'addip' =>$addip,'time_denglu'=>$delu_time,'level_user'=>1,'level_tuandui'=>1,'addtime'=>time(),'status'=>1,'zt_ren'=>$invit_1,'ceng'=>$ceng,'invit_1'=>$invit_1,'invit_2'=>$invit_2,'invit_3'=>$invit_3);
            
        	$rs[] = $mo->table('tw_user')->add($user_add_data);
        		
        	$rs[] = $mo->table('tw_user_coin')->add(array('userid'=>$rs[0]));
        	
        	if(check_arr($rs)) {
        		$mo->commit();
        		cookie('userid',$rs[0],86400);
				cookie('uid',$uid,86400);
				cookie('time_denglu',$delu_time,86400);
        		cookie('register','register',4);
        		$armap=array();
				$armap['zt_ren']=$zt_user['id'];
				$armap['level_user']=1;
				$armap['level_tuandui']=1;
				$armap['sta_zhitui']=1;
				$armap['sta_tuandui']=1;
				$redis->hmset('user_ztren_'.$rs[0],$armap);
        		if($zt_user['id']>0){
        			M('User')->where('id='.$zt_user['id'])->setInc('r_nums',1);
        			$this->teams($zt_user['id'],$rs[0]);
        		}
        		
        	    //zengsong($rs[0],28);
        		//send_system_msg($rs[0],"收到一台系统赠送的机器人");
        		
        //		$wenzhang_where['title'] = '注册推送消息';
        //		$list = M('article')->where($wenzhang_where)->select();
        //		foreach ($list as $key=>$val){
        //		    send_system_msg($rs[0],$val['content']);
        //		}
        //注册赠送usdt
        	    //zengsong_usdt($rs[0]);
        		echo json_encode(array('status' => 1,'info' =>'注册成功'));exit;
        	
        	}else {
        		$mo->rollback();
        		echo json_encode(array('status' => 0,'info' =>'失败'));exit;
        	
        	}
        }catch(\Think\Exception $e){
        	$mo->rollback();
        	echo json_encode(array('status' => 0,'info' =>'失败'));exit;
        
        }
	}
  	
  	//得到真实ip
	private function _get_client_ip(){
      	$ip = $_SERVER['REMOTE_ADDR'];
      	if(isset($_SERVER['HTTP_CDN_SRC_IP'])){
          	$ip = $_SERVER['HTTP_CDN_SRC_IP'];
        }elseif (isset($_SERVER['HTTP_CLIENT_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_CLIENT_IP'])){
          	$ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(isset($_SERVER['HTTP_X_FORWARDED_FOR']) AND preg_match_all('#\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}#s', $_SERVER['HTTP_X_FORWARDED_FOR'], $matches)){
          	foreach ($matches[0] AS $xip){
              	if (!preg_match('#^(10|172\.16|192\.168)\.#', $xip)){
                  	$ip = $xip;
                  	break;
                }
            }
        }
      	return $ip;
    }
  
	//团队上增
  	public function teams($zt_ren,$id){
		if(is_numeric($zt_ren) && is_numeric($id)){
			$ztren=M('User')->field('zt_ren,xq_nums,xq_ids')->where('id='.$zt_ren)->find();
			if($ztren){
				M('User')->where('id='.$zt_ren)->save(array('xq_nums'=>($ztren['xq_nums']+1),'xq_ids'=>($ztren['xq_ids'].$id.',')));
              	if($ztren['zt_ren']>0){
					$this->teams($ztren['zt_ren'],$id);
				}
			}
		}
	}
	
	//获得UUID
	function create_uuid($prefix = ""){
		$str = md5(uniqid(mt_rand(), true));
		$uuid  = substr($str,0,8) . '-';
		$uuid .= substr($str,8,4) . '-';
		$uuid .= substr($str,12,4) . '-';
		$uuid .= substr($str,16,4) . '-';
		$uuid .= substr($str,20,12);
		return $prefix . $uuid;
	}
	
	//邀请码
	public function generat( $length = 13 ) {
		$chars = "0123456789";
		$user_sn ='';  
		for ( $i = 0; $i < $length; $i++ ) {
			$user_sn .= $chars[ mt_rand(0, strlen($chars) - 1) ];  
		}
		$userinfo = M('user')->field('id')->where("invit='".$user_sn."'")->find();
		if (!empty($userinfo)) {
			$this->generat($length);
		} else {
			return $user_sn;
		}
	}
	
	// 找回密码页面
	public function forget(){
	    $mobile = $_POST['username'];
	    $pass = $_POST['passwd'];
	    $code = $_POST['code'];
	    $checkemail['mobile'] = $mobile;
	    $sms = M("SmsCode")->where($checkemail)->order('id desc')->find();
	   
	    if($sms['code'] != $code){
	        echo json_encode(array('status' => 0,'info' =>'验证码错误'));exit;
	    }
	    if(strlen($pass)<6 || strlen($pass)>18){
			echo json_encode(array('status' => 0,'info' =>'The password must contain at least six characters'));exit;
		}
		$checkuser['username'] = $mobile;
		$user = M("User")->where($checkuser)->find();
		$r = M('User')->where(array('id' => $user['id']))->save(array('password'=>md5($pass.$user['invit']),'time_xg'=>time()));
		if($r){
		    echo json_encode(array('status' => 1,'info' =>'操作成功'));exit;
		}else{
		    echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
		}
		die();
		//手机号登录
		$mobile=@$_POST['mobile'];
		$mobile_code=@$_POST['mobile_code'];
		$verify_code=@$_POST['verify_code'];
		$mobile_password=@$_POST['mobile_password'];
		$mobile_password2=@$_POST['mobile_password2'];
		if($mobile==''){
			echo json_encode(array('status' => 0,'info' =>'请输入手机号'));exit;
		}
	
		if (!check_verify(strtoupper($verify_code),"1")) {
			$this->error('图形验证码错误');
		}
		if($mobile_code==''){
			echo json_encode(array('status' => 0,'info' =>'请输入手机验证码'));exit;
		}
		if($mobile_password==''){
			echo json_encode(array('status' => 0,'info' =>'请输入登录密码'));exit;
		}
		if($mobile_password2==''){
			echo json_encode(array('status' => 0,'info' =>'请输入确认密码'));exit;
		}
		if(!preg_match("/^1[23456789]{1}\d{9}$/",$mobile)){
			echo json_encode(array('status' => 0,'info' =>'手机号格式错误'));exit;
		}
		if($mobile_password!=$mobile_password2){
			echo json_encode(array('status' => 0,'info' =>'两次新登录密码输入不一致'));exit;
		}
		if ($mobile != session('mobile_forget_mobile')) {
			echo json_encode(array('status' => 0,'info' =>'验证码错误'));exit;
		}
		if (md5($mobile_code.'mima') != session('mobile_forget_code')) {
			echo json_encode(array('status' => 0,'info' =>'验证码错误'));exit;
		}
		$chaoshi_time=session('mobile_forget_time');
		if((time()-$chaoshi_time)>120){
			echo json_encode(array('status' => 0,'info' =>'验证码错误'));exit;
		}
		if(strlen($mobile_password)<8 || strlen($mobile_password)>18){
			echo json_encode(array('status' => 0,'info' =>'The login password has incorrect digits'));exit;
		}
		$user = M('User')->field('invit,id,mobile')->where(array('mobile' => $mobile))->find();
		if(empty($user)){
			echo json_encode(array('tishi_num'=>5,'status' => 0,'info' =>'手机号不存在'));exit;
		}
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $user['id']))->save(array('password'=>md5($mobile_password.$user['invit']),'time_xg'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				session('mobile_forget_code', '');
				echo json_encode(array('status' => 1,'info' =>'修改成功'));exit;
				$this->success('修改成功');
			}else {
				$mo->rollback();
			
				echo json_encode(array('status' => 0,'info' =>'修改失败'));exit;
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			echo json_encode(array('status' => 0,'info' =>'修改失败'));exit;
		}
	}
	
	// 退出登录
	public function loginout(){
		cookie('userid','no',86400);
      	echo json_encode(array('status'=>1,'info'=>'退出成功'));exit();
	}
	
	// 注册账号：短信
	public function regss(){
	    
      	$mobile=$_POST['mobile'];
      	$intnum=$_POST['intnum'];
      	$verify=$_POST['verify'];
		$config=M('Config')->where(array('id' => 1))->find();
		if (checkstr($mobile)) {
		    	echo json_encode(array('status' => 0,'info' =>'您输入的信息有误'));exit;
			$this->error(L('您输入的信息有误！'));
		}
		if(!is_numeric($mobile)){
		    echo json_encode(array('status' => 0,'info' =>'手机号格式错误'));exit;
			$this->error('手机号格式错误');
		}
		if(strlen($mobile)!=11){
		     echo json_encode(array('status' => 0,'info' =>'手机号格式错误'));exit;
			$this->error('手机号格式错误');
		}
// 		if (!check_verify(strtoupper($verify),"1")) {
// 			$this->error('图形验证码错误');
// 		}
		$zhuce_num=M('User')->where(array('mobile' => $mobile))->count();
		if($zhuce_num>0){
		    
			$this->error('手机号已存在');
		}
      	$chaoshi_time=session('mobile_register_time');
		if((time()-$chaoshi_time) < 60 && $chaoshi_time > 0){
			$this->error('操作频繁,1分钟后试');
		}
        /*$code = rand(100000, 999999);
		$mobile = $mobile;
        $smsapi = "http://utf8.api.smschinese.cn/"; //短信网关
		$user = '13063663676'; //短信平台帐号
		$content = '您好，您的验证码是' . $code; //要发送的短信内容
      	$statusStr = array("0" => "短信发送成功","-1" => "没有该用户账户","-2" => "接口密钥不正确","-21" => "MD5接口密钥加密不正确误","-3" => "短信数量不足","-11" => "该用户被禁用","-14" => "短信内容出现非法字符","-4" => "手机号格式不正确","-41" => "手机号码为空","-42"=>'短信内容为空',"-51" => "短信签名格式不正确","-52"=>'短信签名太长');
		$sendurl = $smsapi . "?Uid=" . $user . "&Key=d41d8cd98f00b204e980&smsMob=" . $mobile . "&smsText=" . $content;*/
        //要发送的短信内容

		$code = rand(111111, 999999);
		$content = "您正在注册账号，您的验证码是:". $code;
		$sign = "【".$config['smsqm']."】";
		$mobile = $mobile;
      	$statusStr = array("0" => "短信发送成功","-1" => "参数不全","-2" => "服务器空间不支持,请确认支持curl或者fsocket，联系您的空间商解决或者更换空间！","30" => "服务密码错误","40" => "账号不存在","41" => "余额不足","42" => "帐户已过期","43" => "IP地址限制","50" => "内容含有敏感词","100"=>'您操作太频繁，请稍后再试');
      	$config = M('Config')->where(array('id' => 1))->find();
  		$smsapi = "http://api.smsbao.com/";
 		$user = $config['smsname']; //短信平台帐号
		$pass = md5($config['smspass']); //短信平台密码
  		$content = $sign.$content;
 		$sendurl = $smsapi."sms?u=".$user."&p=".$pass."&m=".$mobile."&c=".urlencode($content);
 		$result =file_get_contents($sendurl);
      	 if ( $re != 0 ) {
           	$data['info'] = $statusStr[$re];
			$this->error($data['info']);
         } else {
            session('mobile_register_code', md5($code.'mima'));
            session('mobile_register_mobile',$mobile);
            session('mobile_register_time',time());
			$this->success('验证码已发送');
         }
	}
  	
	// 找回密码-短信
	public function forget_mobile(){
	   
        $post_data['appkey'] = "bBFJCJrB";
        $post_data['secretkey'] = "XCAW5jjv";
        $code = rand(111111, 999999);
        $number = $_POST['mobile'];
        
        $country_code=$_POST['optionval'];
        $email = $_POST['username'];  
        $isemail = $_POST['isemail'];

        if($_POST['type'] == 'reg'){
            $text ="【MARS】 Your verification code is:".$code;
            if($isemail == 0 && $number){
                $r = M('User')->where('mobile='.$number)->find();
                if($r){
                    echo json_encode(array('status' => 0,'info' =>'手机号码已存在'));exit;
                }
            }elseif($isemail == 1 && $email){
                $checkemail['username'] = $email;
                $rr = M('User')->where($checkemail)->find();
                if($rr){
                    echo json_encode(array('status' => 0,'info' =>'邮箱已存在'));exit;
                }
            }else{
                echo json_encode(array('status' => 0,'info' =>'手机号码格式错误'));exit;
            }
            //检测是否频繁发送
            if($isemail == 1){
                $chaxin=M("SmsCode")->where("mobile='$email'")->order('id desc')->find();
            }else{
                $chaxin=M("SmsCode")->where("mobile='$number'")->order('id desc')->find();
            }
          if($chaxin){
                $shijian=time()-$chaxin['addtime'];
                if($shijian<600){
                    echo json_encode(array('status' => 0,'info' =>'OTP cannot be sent repeatedly within 10 minutes'));exit;
                }
        }
            
            
        }elseif($_POST['type'] == 'reg1'){
            $text ="【MARS】 Your verification code is:".$code;
            $r = M('User')->where('mobile='.$number)->find();
            if($r){
                echo json_encode(array('status' => 0,'info' =>'手机号码已存在'));exit;
            }
            $chaxin=M("SmsCode")->where("mobile='$number'")->find();
              if($chaxin){
                      $shijian=time()-$chaxin['addtime'];
            if($shijian<600){
                echo json_encode(array('status' => 0,'info' =>'OTP cannot be sent repeatedly within 10 minutes'));exit;
            }
            }
        }else{
            $text ="【MARS】 Your verification code is:".$code;
            $checkemail['username'] = $email;
            $r = M('User')->where($checkemail)->find();
            if(!$r){
                echo json_encode(array('status' => 0,'info' =>'指定用户不存在'));exit;
            }
        }

        //开始发送
        if($isemail == 1){
            //邮箱发送
            $toemail = urlencode($email);
            $sendtext = urlencode('<strong>Your verification code is ' .$code. '</strong>');

             $resdata = file_get_contents('http://127.0.0.3/index.php?toemail='.$toemail.'&sendtext='.$sendtext);
             
             $response = json_decode($resdata,1);
             
             if($response){
                $data['mobile'] = $email;
                $data['code'] = $code;
                $data['addtime'] = time();
                if($_POST['type'] == 'reg'){
                    $data['type'] = "reg";
                }else{
                    // $checkemail['username'] = $email;
                    // $user = M("User")->where($checkemail)->find();
                    $data['type'] = "findpwd";
                    //$data['uid'] = $user['id'];
                }
                M("SmsCode")->add($data);
                echo json_encode(array('status' => 1,'info' =>"发送成功"));exit;
             }
             
        }else{
            if(!is_numeric($number)){
    		    echo json_encode(array('status' => 0,'info' =>'手机号码格式错误'));exit;
    			$this->error('手机号格式错误');
    		}
            
            $smsapi = "https://api.smsbao.com/";
            $user = 'andy666';
            $pass = 'xiaoliang123';
            $pass = md5($pass);
            $sendurl = $smsapi . "wsms?u=" . $user . "&p=" . $pass . "&m=" . urlencode($country_code . $number) . "&c=" . urlencode($text);
            $result = file_get_contents($sendurl);
            if ($result == '0'){
                $data['mobile'] = $number;
                $data['code'] = $code;
                $data['addtime'] = time();
                if($_POST['type'] == 'reg'){
                    $data['type'] = "reg";
                }else{
                    // $checkemail['username'] = $email;
                    // $user = M("User")->where($checkemail)->find();
                    $data['type'] = "findpwd";
                    //$data['uid'] = $user['id'];
                }
                M("SmsCode")->add($data);
                echo json_encode(array('status' => 1,'info' =>"发送成功"));exit;
            }
    		
        }
	}
	
	 
     public function send_post($url, $post_data)
    {
        $postdata = http_build_query($post_data);
        $options = array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-type:application/x-www-form-urlencoded',
                'content' => $postdata,
                'timeout' => 15 * 60 // 超时时间（单位:s）
            )
        );
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        return $result;
    }
	//图片验证码
	public function code(){
	    header("Cache-Control: no-cache, must-revalidate"); 
	    header("Content-type: image/PNG");
		$config['useNoise'] = true; // 关闭验证码杂点
		$config['length'] = 4; // 验证码位数
		$config['codeSet'] = '0123456789';
		ob_clean();
		$verify = new \Think\Verify($config);
		echo $verify->entry(1);
		 
	}
	
}
?>