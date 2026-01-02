<?php
namespace Home\Controller;

class HomeController extends \Think\Controller{
	
	protected function _initialize(){
		$allow_controller=array("Interface","Index",'Property','Chong','Feed',"Entruy",
            'News','Market','Newajax','Mining','API','Home',"Ajax","Article","Finance","Login","Queue","Trade",
            "User", "NewProj",'PaymentAddress','apichongzhiusdt','chongzhirmb','Withdrawal','actionai','billList','xiaofei',
            'Profits','userlist','lerverdata','BindAddress','headimg_img','huoqumsg','msgread','FlowRecord',"payapi",
            'payapi2','paytongdao','getCode','chushou','homeEarnings','kongtou','ky_buy','ExchangeRate','getUserinfo','Dosingle','getTeaminfo',
            'getLevelUser' , 'rechargeUsdt','subActivity','myActivity','Quantitative','shichangzixun','huazhuan');

		if(!in_array(CONTROLLER_NAME,$allow_controller)){
			echo json_encode(array('status'=>0,'info'=>"未经授权1"));exit;
		}
 		$postdata = file_get_contents('php://input');
// 	    $ps = urldecode($postdata);
 	    parse_str($postdata,$parm);
//	    $userid = $_POST['userid'];
	    $userid = $parm['userid'];
		cookie('userid', $userid);
	    session('userid', $userid);
		$config=M('Config')->field('web_close')->where('id=1')->find();
		if($config['web_close']==0){
			cookie('userid', 0);
		}
		defined('APP_DEMO') || define('APP_DEMO', 0);
		if(!cookie('userid')) {
			cookie('userid', 0);
		}else if(CONTROLLER_NAME!='Login'){
			$home_userid=cookie('userid');
          	if(is_numeric($home_userid)){
				$home_cx=M('User')->field('uid,time_denglu,status')->where(array('id' => $home_userid))->find();
				if($home_cx){
					if($home_cx['status']==1){
						if($home_cx['uid']==cookie('uid') && $home_cx['time_denglu']==cookie('time_denglu')){
						}else{
							//cookie('userid', 0);
						}
					}else{
						cookie('userid', 0);
					}
				}else{
					cookie('userid', 0);
				}
            }else{
				cookie('userid', 0);
			}
		}
	}
	// 提交活动
	public function subActivity(){
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $postdata = file_get_contents('php://input');
  	     parse_str($postdata,$parm);
  	    $data['title'] = $_POST['title'];
  	    $data['web_url'] = $parm['web_url'];
  	    $data['uid'] = $userid;
  	    $data['addtime'] = time();
  	    M('huodong')->add($data);
  	    echo json_encode(array('status' => 1,'info' =>'操作成功'));exit;
	}
	// 获取所有活动
	public function getActivity(){
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $list = M('huodong')->where('uid='.$userid)->order('id desc')->select();
  	    foreach ($list as $key=>$val){
  	        $list[$key]['addtime'] = date('Y-m-d',$val['addtime']);
  	    }
  	     echo json_encode(array('status' => 1,'info' =>$list));exit;
	}
	
	//获取中奖概率
	public function gailv(){
	    $config = M('config')->where('id=1')->find();
	    $data = [$config['badeng'],$config['qideng'],$config['liudeng'],$config['wudeng'],$config['sideng'],$config['sandeng'],$config['erdeng'],$config['yideng']];
	    $numberArray = array_map('floatval', $data);
	    echo json_encode(array('status'=>0,'info'=>$numberArray));exit;
	}
	
	//提交抽奖数据
	public function subzhongjiang(){
	    
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $user = M('User')->field('id,choujiang')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
        if($user['choujiang'] <= 0){
            echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
        $prizeindex=$_POST['prizeid'];
        // $prizearray = ['badeng','qideng','liudeng','wudeng','sideng','sandeng','erdeng','yideng'];
        $prizearray = [0,1,5,10,100,1000,0,0];
        
  	    //$config = M('config')->where('id=1')->find();
  	    
  	    if($prizearray[$prizeindex] > 0){
  	        // 增加到机器人收益日志
    			$log = [
    				'uid' => $userid,
    				'create_time' => time() - rand(1, 60),
    				'amount' => $prizearray[$prizeindex],
    				'memo' => 'usd',
    				'type' => 0
    			];
    			$ret = M('EarningsLog')->add($log);
    			M('userCoin')->where('userid='.$userid)->setInc('cny', $prizearray[$prizeindex]);
    			M('userCoin')->where('userid='.$userid)->setInc('usdt', $prizearray[$prizeindex]);
    			
  	    }
  	     M('User')->where('id='.$userid)->setDec('choujiang', 1);
    	echo json_encode(array('status' => 1,'info' =>'','amount' => $prizearray[$prizeindex]));exit;
	}
		//  邀请奖励
	public function kongtou(){
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
	    $kt = M('yaoqing')->select();
	  
	    foreach($kt as $key=>$val){
	         // 倒计时
    	    $end_time = strtotime($val['endtime']);
    	    $cr_time = ($end_time - time()) * 1000;
    	    $kt[$key]['ct_time'] = $cr_time;
    	    
    	    // 判断是否可以领取
    	    $is_where['kt_id'] = $val['id'];
    	    $is_where['uid'] = $userid;
    	    $check_lingqu = M('KongtouList')->where($is_where)->find();
    	    if($check_lingqu){
    	        $kt[$key]['lq_st'] = 1;
    	    }else{
    	        $kt[$key]['lq_st'] = 0;
    	    }
    	    // 获取当前充值领取进度
    	    $map['uid'] = $userid;
    	    $map['type'] = 1;
    	    $map['status'] = 1;
    	    $map['memo'] = array('neq','官方充币');
    	    $total_amount = M('CoinLog')->where($map)->sum('amount');
	        $total_amount = floor($total_amount);    
    	    if($val['type'] == 1 && $val['sort'] == 1){
    	        
	            if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	     if($val['type'] == 1 && $val['sort'] == 2){
    	        
	            if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	     if($val['type'] == 1 && $val['sort'] == 3){
    	        if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	    if($val['type'] == 1 && $val['sort'] == 4){
    	        if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	    if($val['type'] == 1 && $val['sort'] == 5){
    	        if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	    if($val['type'] == 1 && $val['sort'] == 6){
    	        if($total_amount >= $val['need_count']){
	                $kt[$key]['yi'] = $val['need_count'];
	            }else{
	                $kt[$key]['yi'] = $total_amount;
	            }
    	    }
    	    // 获取当前任务进度
    	    
    	    $userlist = M('User')->where('zt_ren='.$userid)->field('id')->select();
    	    $c = 0; 
    	    foreach($userlist as $k=>$v){
    	       // $where6['type'] = 1;
    	       // $where6['status'] = 1;
    	       // $where6['uid'] = $v['id'];
    	       // $where6['amount'] = array('egt',18);
    	       // $is = M('CoinLog')->where($where6)->find();
    	        //根据能量值
    	        $where6['userid'] = $v['id'];
    	        $where6['usdtd'] = array('egt',1);
    	        $is = M('UserCoin')->where($where6)->find();
    	      // echo M('CoinLog')->getLastSql();die;
    	        if($is){
    	            $c++;
    	        }
    	    }
    	    if($val['sort']==1 && $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	    if($val['sort']==2&& $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	    if($val['sort']==3&& $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	    if($val['sort']==4&& $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	    if($val['sort']==5&& $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	    if($val['sort']==6&& $val['type'] == 2){
    	        if($c - $val['need_count'] < 0){
    	             $kt[$key]['yi'] = $c;
    	        }else{
    	            $kt[$key]['yi'] = $val['need_count'];
    	        }
    	    }
    	   
	    }
	   
	   
	    echo json_encode(array('status' => 1,'info' =>$kt));exit;
	}
	//  领取收益
	public function ky_buy(){
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $isW['kt_id'] = $id;
  	    $isW['uid'] = $userid;
  	    $is = M('KongtouList')->where($isW)->find();
  	    if($is){
  	        echo json_encode(array('status' => 0,'info' =>'未满足条件'));exit;
  	    }
  	    $id = $_POST['id'];
		$kt = M("yaoqing")->where('id='.$id)->find();
  	    $where['uid'] = $userid;
	    $where['type'] = 1;
	    $where['status'] =1 ;
        $userlist = M('User')->where('zt_ren='.$userid)->field('id')->select();
	    $c = 0; 
	    foreach($userlist as $k=>$v){
	        $where6['type'] = 1;
	        $where6['status'] = 1;
	        $where6['uid'] = $v['id'];
	        $where6['amount'] = array('egt',18);
	        $is = M('CoinLog')->where($where6)->find();
	        if($is){
	            $c++;
	        }
	    }
    	   // $c = 0;
    	   // foreach ($chongzhiList as $key => $val){
    	   //     // 获取当前任务进度
        // 	    $where['uid'] = $val['id'];
        // 	    $where['type'] = 1;
        // 	    $where['status'] =1 ;
        // 	    $where['create_time'] = array(array('ELT',strtotime($kt['endtime'])),array('EGT',strtotime($kt['addtime'])),'and');  
        // 	    $i = M('CoinLog')->where($where)->find();
        // 	    if($i){
        // 	        $c = $c+1;
        // 	    }
    	   // }
	    if($kt['type'] == 1){
	        $map['uid'] = $userid;
	       
	        $map['type'] = 1;
	        $map['status'] = 1;
	        $map['memo'] = array('neq','官方充币');
	        
            $total_amount = M('CoinLog')->where($map)->sum('amount');
            
            if($total_amount < $kt['need_count']){
                 echo json_encode(array('status' => 0,'info' =>'未满足条件'));exit;
            }
	    }
  	    // 判断是否可以领取
  	    if($kt['type'] == 2 && $kt['need_count'] > $c){
  	        
  	        echo json_encode(array('status' => 0,'info' =>'未满足条件'));exit;
  	    }
  	    // 活动是否到期
  	    if(time() > strtotime($kt['endtime'])){
  	         echo json_encode(array('status' => 0,'info' =>'活动已过期'));exit;
  	    }
  	    
		M('UserCoin')->where('userid='.$userid)->setInc('usdt', $kt['jiangli']);	
		$addlog['uid'] =$userid;
		$addlog['kt_id'] = $id;
		$addlog['num'] = $kt['jiangli'];
		$addlog['addtime'] = time();
		$addlog['status'] = 1;
		M('KongtouList')->add($addlog);
		echo json_encode(array('status' => 1,'info' =>'操作成功'));exit;
  	   
	}
	
	
	public function getgameurl(){
	    $userid = userid();
		// var_dump($userid);die;
	    $UserCoin = M('UserCoin')->where('userid='.$userid)->find();
        // var_dump($UserCoin);die;
        $score = sprintf("%.4f",$UserCoin['usdt']);
    //    if($score<10){
     //       echo json_encode(array('status' => 0,'info' =>'游戏说明'));exit;
// }
        // var_dump($score);die;
        $data=[
            'username'=>$userid,
            'gamename'=>"bsdts",
            'score'=>0,
        ];
        $data['sign'] =  $this->makesign($data);
	    $url = "/index/login";
	    $res = $this->curl_post($url,$data);

	    $re = json_decode($res,true);
		// var_dump($re);die;
	    if($re['code']==1){
	       // 扣除用户usdt
		//    $UserCoin = M('UserCoin')->where('userid='.$userid)->save(["usdt"=>0]);
		//    if($UserCoin){
				echo json_encode(array('status'=>1,'data'=>$re['data']));exit;
		//    }
	    }
	    
	    
	}

	public function gamebalce($uid){
		// $uid = "";
		// var_dump($uid);die;
		$data=[
            'username'=>$userid,
        ];
        $data['sign'] =  $this->makesign($data,$sign);
	    $url = "/index/quhui";
	    $res = $this->curl_post($url,$data);

	    $re = json_decode($res,true);
		var_dump($re);die;
	}


	
	public function checksign($data,$sign){

        $sign2 = makesign($data);
        // var_dump($sign2,$sign);die;
        if($sign2 == $sign){
            return true;
        }else{
            return false;
        }
    }
	
	
	public function curl_post($url,$array){  

	    $url = "https://gameapi.plus500ai.com/index.php/index".$url;
	   		$curl = curl_init();  
		//设置提交的url
		curl_setopt($curl, CURLOPT_URL, $url);  
		//设置头文件的信息作为数据流输出  
		curl_setopt($curl, CURLOPT_HEADER, 0);  
		//设置获取的信息以文件流的形式返回，而不是直接输出  
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);  
		//设置post方式提交  
		curl_setopt($curl, CURLOPT_POST, 1);
		// 最大执行时间超时时间（单位:s）
		curl_setopt($curl, CURLOPT_TIMEOUT, 120);			
		//设置post数据
		curl_setopt($curl, CURLOPT_POSTFIELDS, $array);  
		//执行命令
		$data = curl_exec($curl);
		//获得数据并返回
		return $data;
		//关闭URL请求
		curl_close($curl);
    }
	
	public function makesign($data){
	      $key = "oemiE4NK4g4FGE2d4Gg2G457ge1DG";
            $p =ksort($data);
            if($p){
                $str = '';
                foreach ($data as $k=>$val){
                    $str  .=  $k  .'='  .  $val  .  '&';
                }
                 $strs = rtrim($str, '&');
            }
            
            $sign2 = md5($strs.'&key='.$key);
        // var_dump($sign2);die;
            return  $sign2;
	}
	
	
	public function getUserinfo(){

        $userid=userid();
        if(!is_numeric($userid)){
            echo json_encode(array('status'=>0,'info'=>'未经授权'));exit;
            $this->error('请先登录');
        }
        $user = M('User')->where('id='.$userid)->field('mobile,id,username,invit,paypassword,level_user,team_level,choujiang')->find();
        
        
        if(empty($user)){
            echo json_encode(array('status'=>0,'info'=>'未经授权'));exit;
            $this->error('请先登录');
        }
        $Level_user = M('Level_user')->where('id='.$user['level_user'])->find();
        $UserCoin = M('UserCoin')->where('userid='.$userid)->find();
        //升级用户会员等级
        $nextlevel = M('Level_user')->where('id='.($user['level_user'] + 1))->find();
        if($nextlevel){
            if($user['level_user'] == 1){
                $xulevel = 1;
            }else{
                $xulevel = $user['level_user'] - 1;
            }
            $zhishuuser = M('User')->where(['zt_ren'=>$userid,'level_user'=>$xulevel])->count();
            if($zhishuuser >= $nextlevel['chong_num_yue'] && $UserCoin['usdtd'] >= $nextlevel['zt_ren']){
                M('User')->where('id='.$userid)->save(['level_user'=>$nextlevel['id']]);
                //重新读取用户信息
                $user = M('User')->where('id='.$userid)->field('mobile,id,username,invit,paypassword,level_user,team_level,choujiang')->find();
            }
        }
        
        //匹配工资等级
        $userlist = M('User')->where('zt_ren='.$userid)->field('id')->select();
        
    	    $ztrenc = 0; 
    	    foreach($userlist as $k=>$v){
    	        //根据能量值
    	        $where6['userid'] = $v['id'];
    	        $where6['usdtd'] = array('egt',1);
    	        $is = M('UserCoin')->where($where6)->find();
    	      // echo M('CoinLog')->getLastSql();die;
    	        if($is){
    	            $ztrenc++;
    	        }
    	    }
    	    $where7['type'] = 2;
    	    $where7['need_count'] = array('elt',$ztrenc);
    	    $kt = M('yaoqing')->where($where7)->order('sort desc')->find();
    	    if($kt){
    	       if($user['team_level'] != $kt['id']){
        	        M('User')->where('id='.$userid)->save(['team_level'=>$kt['id']]);
        	        M('UserCoin')->where('userid='.$userid)->save(['income'=>$kt['jiangli']]);
        	    } 
    	    }
    	    
    	    

		// 取出游戏中的金币
		// $this->gamebalce($userid);
// 		$data=[
//             'username'=>$userid,
//         ];
//         $data['sign'] =  $this->makesign($data,$sign);
// 	    $url = "/index/quhui";
// 	    $res = $this->curl_post($url,$data);

// 	    $re = json_decode($res,true);
// 		if($re['data']['score']>0){
// 			M('UserCoin')->where('userid='.$userid)->setInc(["usdt"=>$re['data']['score']]);
// 		}

        $user['idcard2']=$user['idcard'];
        $shiming=0;
        if($user['idstate']>0){
            if($user['truename']){
                $shiming=1;
                $user['idcard']=substr($user['idcard'],0,2).'********'.substr($user['idcard'],-2);
            }
        }
        
        // var_dump($UserCoin);die;
        $user['usdt'] = sprintf("%.4f",$UserCoin['usdt']);
        $leng = strlen($UserCoin['usdt']);
        //$user['usdt_cny'] = substr($UserCoin['usdt'],$leng-4,2 );
        // 获取未读消息
        $user['msgcount'] = M("Message")->where('uid='.$userid." and flag=0")->count();


        $text = M('Article')->where('id=122')->find();
        $user['text'] = $text['content'];

        $config= M("Config")->where('id=1')->find();
        $user['rate'] = $config['usdt'];
        $user['is_aupay'] = $config['is_aupay'];
        $user['tip1'] = $config['tip1'];
        $user['tip2'] = $config['tip2'];
        $user['tip3'] = $config['tip3'];
        $user['tip4'] = $config['tip4'];
        $user['tip5'] = $config['tip5'];
        $user['moneylist'] = explode("|",$config['moneylist']) ;
        $user['min_chongzhi'] = $config['min_chongzhi'];
        $user['min_tixian'] = $config['min_tixian'];
        $user['cz_tip1'] = $config['cz_tip1'];
        $user['cz_tip2'] = str_replace("amp;lt;bramp;gt;","<br>",$config['cz_tip2']);
        $user['auto_bank_pay'] = $config['auto_bank_pay'];
        $user['is_xx_bank'] = $config['is_xx_bank'];
        $user['auto_usdt'] = $config['auto_usdt'];
        $user['is_erc'] = $config['is_erc'];
        $user['is_trc'] = $config['is_trc'];
        $user['bank_tx_off'] = $config['bank_tx_off'];
        $www ="https://".$_SERVER['SERVER_NAME']."/";
        $user['huodong_img'] = $www."Upload/logo/".$config['huodong_img'];
        $user['team_img'] = $www."Upload/logo/".$config['team_img'];
        
        //计算可购余额
        //$zongchongzhi = M("CoinLog")->where('uid='.$userid." and status=1 and type=1")->sum('amount');
        //$botmoney = M("MiningList")->where('userid='.$userid)->sum('num_usdt_zong');
        //$user['kegounum'] = $zongchongzhi - $botmoney;
        $user['kegounum'] = $UserCoin['kegou'];
        //计算余额可以购买多少机器人
        $robot = M('Mining')->where('id=1')->find();
        $user['robotnum'] = floor($user['kegounum'] / $robot['price']);
        if($user['robotnum'] < 0){
            $user['robotnum'] = 0;
        }
        //计算预计收益
        
        $user['yujishouyi'] = $user['robotnum']*$robot['price']*$Level_user['time_xg'] / 100;
        //获取当前汇率
        $user['huilv'] = M('Huilv')->where('id=1')->find();
        
        //当前工资：
        $user['gongzi'] = $UserCoin['income'];
        
        //计算可提现余额
        $user['ketixian'] = $user['usdt'];
        
        echo json_encode(array('status'=>1,'type'=>1,'user'=>$user,'mobile'=>$user['mobile']));exit;
    }

	public function chushou(){
	    $userid=userid();
	    if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $map['seller_id'] = $userid;
  	    $map['type'] = 1;
  	    $map['status'] = 1;
  	    $msg = M("Message")->where($map)->select();
  	    foreach ($msg as $key=>$val){
  	        $where['id'] = $val['kjid'];
  	        $list = M("MiningList")->where($where)->find();
  	        $mining_info = M('Mining')->where(['id' => $list['kji_id']])->find();
  	        if($list['sta_zs'] == 0){
                $msg[$key]['source'] = "签约购买";
            }else if($list['sta_zs'] == 1){
                $msg[$key]['source'] = "系统赠送";
            }else if($list['sta_zs'] == 2){
                $msg[$key]['source'] = "会员出售";
            }
            $msg[$key]['price'] = $mining_info['price'];   
            $msg[$key]['gq_day'] = $mining_info['gq_day'];  
            $msg[$key]['dan_price'] = $mining_info['dan_price'];
            $where2['id'] = $val['uid'];
            $user = M("User")->where($where2)->find();
  	        $msg[$key]['s_username'] = $user['username'];
  	        $msg[$key]['code'] = $list['code'];
  	        $msg[$key]['add_time'] = date('Y-m-d H:i:s',$val['create_time']);
  	    }
  	    echo json_encode(array('status' => 1,'info' =>$msg));exit;
	}
	// 获取支付通道
	public function paytongdao(){
	    $info = M('Tongdao')->where()->select();
	    echo json_encode(array('status' => 1,'info' =>$info));exit;
	}
		// 获取支付订单2
	public function payapi2(){
	    $userid=userid();
        if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $orderid = date('Ymd').time();
  	    $data['memo'] = "在线充值";
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 1;
  	    $data['status'] = 0;
  	    $data['uid'] = $userid;
  	    $data['amount'] = $_POST['money'];
  	    $data['hash'] = $orderid;
  	    
  	    $r = M('CoinLog')->add($data);
  	    
  	    $sj_money = $_POST['sj_money'];
  	    $url = "http://".$_SERVER['HTTP_HOST']."/pay2.php?order_no=".$orderid;
  	    echo json_encode(array('status' => 1,'url' =>$url));exit;
	}
	// 获取支付订单
	public function payapi(){
	  
	   $userid=userid();
        if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $orderid = date('Ymd').time();
  	    $data['memo'] = "在线充值";
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 1;
  	    $data['status'] = 0;
  	    $data['uid'] = $userid;
  	    $data['amount'] = $_POST['money'];
  	    $data['hash'] = $orderid;
  	    $data['tongdao'] = $_POST['tongdao'];
  	    if($_POST['tongdao'] == 3){
  	        $url = "https://".$_SERVER['HTTP_HOST']."/pay3.php?order_no=".$orderid;
  	    }
  	    if($_POST['tongdao'] == 4){
  	        $url = "https://".$_SERVER['HTTP_HOST']."/pay2.php?order_no=".$orderid;
  	    }
  	    if($_POST['tongdao'] == 5){
  	        //$url = "https://".$_SERVER['HTTP_HOST']."/pay3.php?order_no=".$orderid."&type=IDR";
  	        $url = "https://".$_SERVER['HTTP_HOST']."/pay6.php?order_no=".$orderid;
  	    }
  	    if($_POST['tongdao'] == 6){
  	        $url = "https://".$_SERVER['HTTP_HOST']."/usdtpay.php?order_no=".$orderid;
  	    }
  	    $r = M('CoinLog')->add($data);
  	    
  	    $sj_money = $_POST['sj_money'];
  	    
  	    echo json_encode(array('status' => 1,'url' =>$url));exit;
	}
	// 获取收入记录
    public function FlowRecord(){
        $userid=userid();
        if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $page=$_POST['page'] ?: 1;
		$pages=($page-1)*10;
        if($_POST['type'] == 1){
            // 做单
            $where['uid'] = $userid;
            $info = M('EarningsLog')->where($where)->limit($pages,10)->order('id desc')->select();
            
        }else if($_POST['type'] == 2){
            // 团队返佣
            $where['uid'] = $userid;
            $info = M('TeamRebate')->where($where)->limit($pages,10)->order('id desc')->select();
        }else if($_POST['type'] == 3){
            // 机器人返佣
            $where['uid'] = $userid;
            $info = M("KjRebate")->where($where)->limit($pages,10)->order('id desc')->select();
        }else if($_POST['type'] == 4){
            // 本金返还
            $where['userid'] = $userid;
      	    $where['protype'] = 19;
      	    $where['name'] = 'returnconsumption';
      	    $info = M("Finance")->where($where)->limit($pages,10)->order('id desc')->select();
      	    for($i=0; $i < count($info); $i++){
      	        $info[$i]['memo'] = $info[$i]['remark'];
      	        $info[$i]['amount'] = "+".$info[$i]['fee'];
      	        $info[$i]['create_time'] = $info[$i]['addtime'];
      	    }
        }else if($_POST['type'] == 5){
            // 出售
            $where['userid'] = $userid;
      	    $where['protype'] = 19;
      	    $where['remark'] = "Seller a Robot";
      	    $info = M("Finance")->where($where)->limit($pages,10)->order('id desc')->select();
      	   
      	    for($i=0; $i < count($info); $i++){
      	        $info[$i]['memo'] = $info[$i]['remark'];
      	        $info[$i]['amount'] = "+".$info[$i]['fee'];
      	        $info[$i]['create_time'] = $info[$i]['addtime'];
      	    }
        }
        for($i = 0; $i < count($info); $i++){
  	        $info[$i]['create_time'] = date("Y-m-d H:i:s",$info[$i]['create_time']);
  	    }
        echo json_encode(array('status' => 1,'info' =>$info));exit;
    }
    //划转记录
    public function huazhuanlist(){
        $userid=userid();
        if(!$userid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $page=$_POST['page'] ?: 1;
		$pages=($page-1)*10;
        $where['uid'] = $userid;
        $where['type'] = 3;
        $info = M('CoinLog')->where($where)->limit($pages,10)->order('id desc')->select();
        
        for($i = 0; $i < count($info); $i++){
  	        $info[$i]['create_time'] = date("Y-m-d H:i:s",$info[$i]['create_time']);
  	    }
        echo json_encode(array('status' => 1,'info' =>$info));exit;
    }
    public function getCode(){
        $where['id'] = intval($_POST['kjid']);
        $mining2 = M("MiningList")->where($where)->find();
        $where2['id'] = $mining2['kji_id'];
        $mining = M('Mining')->where($where2)->find();
        $info['code'] = $mining2['code'];
        $info['name'] = $mining['name'];
         echo json_encode(array('status' => 1,'info' =>$info));exit;  
    }
	// 消息已读
	public function msgread(){
	    $where['id'] = intval($_POST['id']);
	    M('Message')->where($where)->save(['flag'=>1]);
	    $msg = M('Message')->where($where)->find();
	    // 获取机器人信息
	    $where2['id'] = $msg['kjid'];
	    $mining = M("MiningList")->where($where2)->find();
	    $msg['create_time'] = date("Y-m-d H:i:s",$msg['create_time']);
	    $where3['id'] = $mining['kji_id'];
	    $mining2 = M("Mining")->where($where3)->find();
	    $msg['name'] = $mining2['name'];    // 机器人名称
	    $msg['gq_day'] = $mining2['gq_day']; // 有效期
	    $msg['price'] = $msg['seller_amount']; // 价格
	    $msg['dan_price'] = $mining2['dan_price']; // 做单价格
	    $msg['code'] = $mining['code'];
	    $user = M("User")->where('id='.$msg['seller_id'])->find();
	    $msg['username'] = $user['username'];
	    echo json_encode(array('status' => 1,'info' =>$msg));exit;
	}
	// 获取消息列表
    public function huoqumsg(){
        $page=$_POST['page'] ?: 1;
		$pages=($page-1)*50;
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $where['uid'] = $uid;
  	    $info = M('Message')->where($where)->limit($pages,50)->order('id desc')->select();
  	    for($i = 0; $i < count($info); $i++){
  	        $info[$i]['create_time'] = date("Y-m-d H:i:s",$info[$i]['create_time']);
  	    }
  	    echo json_encode(array('status' => 1,'info' =>$info));exit;
    }
	// 上传图片
	public function headimg_img(){
       
        $upload = new \Think\Upload();
        $upload->maxSize = 15242880;
        $upload->exts = array('jpg', 'gif', 'png', 'jpeg');
        $v = date('Ymd');
        $upload->rootPath = './Upload/headimg/';
       
        $upload->autoSub = false;
        $info = $upload->upload();
        $upload_dir = 'Upload/headimg/';
        if(!$info){
            echo json_encode(array('status'=>0,'info'=>'File error'));exit;
        }else{
            $image = new \Think\Image();
            foreach ($info as $k => $v) {
                $path = $v['savepath'] . $v['savename'];

                $file_url = $upload_dir . $v['savename'];
                $image->open($file_url);
                $width = $image->width(); // 返回图片的宽度
                $height = $image->height(); // 返回图片的高度
                if($width > 1000 || $height > 1000){
                    $image->thumb(1000, 1000)->save($file_url);
                }
                $www = 'http://'.$_SERVER['SERVER_NAME']."/";
                echo json_encode(array('status'=>1,'info'=>$www.$file_url , 'info2'=> $file_url));exit;
                echo $path;
                exit();
            }
        }
    }
	// 获取我得钱包地址
	public function getaddres(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $where['userid'] = $uid;
  	    
  	    if($_POST['type'] == 1){
  	        $where['name'] = 'usdt_erc20';
  	        $info = M("QianbaoAddress")->where($where)->find();
  	        echo json_encode(array('status' => 1,'info' =>$info['address'] ));exit;
  	    }else if($_POST['type'] == 2){
  	        $where['name'] = 'usdt_trc20';
  	        $info = M("QianbaoAddress")->where($where)->find();
  	        echo json_encode(array('status' => 1,'info' =>$info['address'] ));exit;
  	    }
  	   
	}
	// 绑定我得钱包地址
	public function BindAddress(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $where['userid'] = $uid;
  	    
  	    if($_POST['type'] == 1){
  	        $data['address'] = $_POST['qianbao'];
  	        $data['userid'] = $uid;
  	        $data['coin'] = "usdt";
  	        $data['coinname'] = 'usdt_erc20';
  	        $data['name'] = 'usdt_erc20';
  	        $where['coinname'] = 'usdt_erc20';
  	    }else if($_POST['type'] == 2){
  	        $data['address'] = $_POST['qianbao'];
  	        $data['userid'] = $uid;
  	        $data['coin'] = "usdt";
  	        $data['coinname'] = 'usdt_trc20';
  	        $data['name'] = 'usdt_trc20';
  	        $where['coinname'] = 'usdt_trc20';
  	    }
  	    // 检测是否注册
  	    $qianbao = M('QianbaoAddress')->where($where)->find();
  	    if($qianbao){
  	       
  	        echo json_encode(array('status' => 0,'info' =>'修改钱包地址提示'));exit;
          //  M('QianbaoAddress')->where('userid='.$uid)->save($data);
  	    }else{
            M('QianbaoAddress')->add($data);
        }
        // $user_data['qianbao_address'] = $_POST['qianbao'];
        // M('User')->where('id='.$uid)->save($user_data);
  	    echo json_encode(array('status' => 1,'info' =>'操作成功'));exit;
	}
	// 我得会员等级
	public function getLevelUser(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $coin = M('UserCoin')->where('userid='.$uid)->find();
  	    $user = M('User')->where('id='.$uid)->find();
  	    $data['jyzhi'] = sprintf("%d",$coin['jyzhi']);  
        $level = M('Level_user')->where(['id' => $user['level_user']])->field('time_xg,name')->find();
  	    
  	    $data['level_tuandui'] = $level['name'];
  	    $data['time_xg'] = $level['time_xg'];
  	    //能量值
  	    $data['nengliangzhi'] = $coin['usdtd'];
  	    //财富值
  	    $data['caifuzhi'] = $coin['usdtb'];
  	    //财富值已用
  	    $data['caifuzhiy'] = $coin['cny'];
  	    
  	    $leverinfo = M("LevelTuandui")->where('id='.$user['level_tuandui'])->find();
  	    $l = $user['level_tuandui']+1;
  	    $xijiinfo = M("LevelTuandui")->where('id='. $l)->find();
  	   
  	    $data['name'] = $leverinfo['name'];
  	    $data['xj_jyzhi'] = sprintf("%d",$xijiinfo['jyz']); 
  	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	// 我得下级列表
	public function userlist(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $type = $_POST['type'];
  	    if($type == 1){
  	        $where['zt_ren'] = $uid;
	        $data = M("User")->where($where)->limit(100)->select();
  	    }else if($type == 2){
  	         $where['zt_ren'] = $uid;
	         $yiji = M("User")->where($where)->select();
  	         foreach ($yiji as $key => $val){
  	             $uid_arr .= $val['id'] . ",";
  	         }
  	         $uid_arr = substr($uid_arr,0,strlen($uid_arr)-1);
  	        
  	         $yiji_uid['zt_ren'] = array('in', $uid_arr);
  	         $data = M('User')->where($yiji_uid)->select();
  	         
  	    }else if($type == 3){
  	         $where['zt_ren'] = $uid;
	         $yiji = M("User")->where($where)->select();
  	         foreach ($yiji as $key => $val){
  	             $uid_arr .= $val['id'] . ",";
  	         }
  	         $uid_arr = substr($uid_arr,0,strlen($uid_arr)-1);
  	         $yiji_uid['zt_ren'] = array('in', $uid_arr);
  	         $erji = M('User')->where($yiji_uid)->select();
  	         foreach ($erji as $key => $val){
  	             $uid_arr2 .= $val['id'] . ",";
  	         }
  	         
  	         $uid_arr = substr($uid_arr2,0,strlen($uid_arr2)-1);
  	         $erji_uid['zt_ren'] = array('in', $uid_arr);
  	         $data = M('User')->where($erji_uid)->select();
  	    }
  	    for($i = 0; $i < count($data); $i++){
  	        $data[$i]['addtime'] = date('Y-m-d H:i:s', $data[$i]['addtime']);
  	    }
  	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	// home 个人收益
	public function homeEarnings(){
	   // $data['geren_amount'] = '';
	   // $data['roobtCount'] = '';
	   // echo json_encode(array('status' => 1,'info' =>$data));exit;
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    //$today=mktime(0,0,0,date('m'),date('d'),date('Y'));
        $today=strtotime(date('Y-m-d')."00:00:00");
  	    // 获取昨日起始时间
        $beginYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'));
        $endYesterday=mktime(0,0,0,date('m'),date('d'),date('Y'))-1;
  	    
  	    // 1.主页今日个人收益[只记录机器人的]
  	    $am = M('EarningsLog')->where(['uid' => $uid, 'type'=>0,'create_time' => ['egt', $today]])->sum('amount');
  	    $data['geren_amount'] = sprintf("%.4f",$am);
  	    
  	    $data['roobtCount'] = M('MiningList')->where(['userid' => $uid, 'status' => ['in', [1,2,3,4]]])->count();;
  	    
  	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	// 我得收益
	public function Profits(){
	   // $data['geren_shouyi'] = '';
	   // $data['today_daili'] = '';
	   // $data['daili_leiji'] = '';
	   // $data['roobtfanyong'] = '';
	   // echo json_encode(array('status' => 1,'info' =>$data));exit;
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    // 今日起始时间
  	    // 获取昨日起始时间
        $today=strtotime(date('Y-m-d')."00:00:00");
      
  	    // 获取昨日起始时间
        $beginYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'));
        $endYesterday=mktime(0,0,0,date('m'),date('d'),date('Y'))-1;
  	    
  	    // 1.主页今日个人收益[只记录机器人的]

  	    $data['geren_amount'] = 0.0;
  	    
  	    $usercoin = M('User_coin')->where(['userid' => $uid])->find();
  	    
  	    // 2.收益页4大收益【累计个人收益、今日代理收入、累计代理收入、机器人返现】
  	    // (1) 累计个人收益[激活代理 + 机器人返佣 + 机器人每日]
  	    $act_amount = M('KjRebate')->where(['uid' => $uid, 'type' => 0])->sum('amount');
  	    $team_amount = M('TeamRebate')->where(['uid' => $uid])->sum('amount');
  	    //$earn_amount = M("EarningsLog")->where(['uid' => $uid,'type'=>0, 'create_time' => ['egt', $today]])->sum('amount');

        $data['geren_amount'] = $earn_amount>0?$earn_amount:"0.0";
  	   //  echo M("EarningsLog")->getLastSql();die;
  	    //$data['geren_shouyi'] = format4bit($act_amount+$team_amount+$earn_amount) > 0 ? format4bit($act_amount+$team_amount+$earn_amount) : '00.0000';
  	    

        // (2) 今日代理收入(激活收益)
        $agent_amount = M('TeamRebate')->where(['uid' => $uid, 'create_time' => ['egt', $today]])->sum('amount');
        //$data['today_daili'] = $agent_amount > 0 ? $agent_amount : '00.0000';
        
        //（3）代理累计收益
        $tagent_amount = M('TeamRebate')->where(['uid' => $uid])->sum('amount');
        //$data['daili_leiji'] = $tagent_amount > 0 ? $tagent_amount : '00.0000';
        
        //用户累计收益
        $data['geren_shouyi'] = $usercoin['cny'];
        //用户累计佣金
        $data['daili_leiji'] = $usercoin['cnyd'];
        //用户累计工资
        $data['roobtfanyong'] = $usercoin['jyzhi'];
        //用户预计收益
        $yujishouyi = M('Mining_list')->where(['userid' => $uid, 'status' => 2])->sum('num_usdt_zong');
        $userlevel = M('User')->where(['id' => $uid])->field('id,level_user')->find();
        $level = M('Level_user')->where(['id' => $userlevel['level_user']])->field('time_xg')->find();

        $data['today_daili'] = $yujishouyi * $level['time_xg'] / 100;
        
        //（4）机器人返佣
        $rebot_amount = M('KjRebate')->where(['uid' => $uid, 'type' => 0])->sum('amount');
        //$data['roobtfanyong'] = $rebot_amount > 0 ? $rebot_amount : '00.0000';
        
      
       
  	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	
	
	// 我得收益
	public function myshouyi_old(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    
  	    // 个人收益累计[激活代理 + 机器人返佣 + 机器人每日]
  	    $where['uid'] = $uid;
  	    $am1 = M('TeamRebate')->where($where)->sum('amount');
  	    $am2 = M("KjRebate")->where($where)->sum('amount');
  	    $where['type'] = 0;
  	    $am3 = M("EarningsLog")->where($where)->sum('amount');
  	    $data['geren_shouyi'] = format4bit($am1+$am2+$am3);
  	    if($data['geren_shouyi'] ==0){
  	        $data['geren_shouyi'] = '00.0000';
  	    }
  	    
  	    // 今日代理收益
  	    $date_from = date('Y-m-d');
  	  
  	    $where2['create_time'] = ['egt', strtotime($date_from)];
  	    $where2['uid'] = $uid;
  	    $daili_a1 = M('TeamRebate')->where($where2)->sum('amount');
  	   
  	    $data['today_daili'] = $daili_a1;
  	    
  	    if($data['today_daili'] ==0){
  	        $data['today_daili'] = '00.0000';
  	    }
  	    // 代理累计收益
  	    $where3['uid'] = $uid;
  	    $data['daili_leiji'] = M('TeamRebate')->where($where3)->sum('amount');
  	    if($data['daili_leiji'] ==0){
  	        $data['daili_leiji'] = '00.0000';
  	    }
  	    // 机器人返佣
  	    $where4['uid'] = $uid;
  	    $data['roobtfanyong'] = M("KjRebate")->where($where4)->sum('amount');
  	    if($data['roobtfanyong'] == 0){
  	        $data['roobtfanyong'] = '00.0000';
  	    }
  	    // 今日个人收益
  	    $where5['uid'] = $uid;
  	    $date_from = strtotime(date('Y-m-d', time()-24*60*60));
  	    $date_to = strtotime(date('Y-m-d'));
  	    $where5['create_time'] = array(array('egt', strtotime($date_from)), array('elt', $date_to));
  	    $am11 = M('TeamRebate')->where($where5)->sum('amount');
  	    $am22 = M("KjRebate")->where($where5)->sum('amount');
  	    $where5['type'] = 0;
  	    $am33 = M("EarningsLog")->where($where5)->sum('amount');
  	    $am = $am11+$am22+$am33;
  	    $data['geren_amount'] = sprintf("%.2f",$am);
  	   
  	    $leng = strlen($am);
  	    $data['geren_amount_rmb'] = substr($am,$leng-4,2 );
  	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	// 团队数据
	public function getTeaminfo(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $date_from = date('Y-m-d');
  	    $date_to = time();
  	    $where['create_time'] = array(array('egt', strtotime($date_from)), array('elt', $date_to));
  	    $where['uid'] = $uid;
	    $data['today'] =  M('TeamRebate')->where($where)->sum('amount');
	    if(!$data['today']){
	        $data['today'] = 0;
	    }  
	    $date_from = date('Y-m-d', time()-(7*24*60*60));
	    $where['create_time'] = array(array('egt', strtotime($date_from)), array('elt', $date_to));
	    $data['month'] = M('TeamRebate')->where($where)->sum('amount');
	    if(!$data['month']){
	        $data['month'] = 0;
	    }  
	    $where2['uid'] =  $uid;
	    $data['total'] =  M('TeamRebate')->where($where2)->sum('amount');
	    if(!$data['total']){
	        $data['total'] = 0;
	    }  
	    $where3['zt_ren'] = $uid;
	    $data['yiji_count'] = M("User")->where($where3)->count();
	    $yijiinfo = M('User')->where($where3)->field('id')->select();
	 
	    if($yijiinfo){
	        foreach ($yijiinfo as $key => $val){
	            $uid_arr .= $val['id'] . ",";
	        }
	       
	        $uid_arr = substr($uid_arr,0,strlen($uid_arr)-1);
	        $where4['zt_ren'] = array('in', $uid_arr);
	        $data['erji_count'] = M('User')->where($where4)->count();
	       
	        $sanjiinfo = M('User')->where($where4)->field('id')->select();
	        
    	    if($sanjiinfo){
    	        foreach ($sanjiinfo as $key => $val){
    	            $uid_arr2 .= $val['id'] . ",";
	            }
	            
	            $uid_arr2 = substr($uid_arr2,0,strlen($uid_arr2)-1);
	            
    	        $where5['zt_ren'] = array('in',$uid_arr2);
    	        $data['sanji_count'] =  M("User")->where($where5)->field('id')->count();
    	        
    	    }else{
    	        $data['sanji_count'] = 0;
    	    }
	    
	    }else{
	        $data['erji_count'] = 0;
	        $data['sanji_count'] = 0;
	    }
	     echo json_encode(array('status' => 1,'info' =>$data));exit;
	   
	}
	// 消费记录
	public function xiaofei(){
	    $page=$_POST['page'] ?: 1;
		$pages=($page-1)*10;
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $where['userid'] = $uid;
  	    $where['protype'] = 19;
  	    $data = [];
  	    $mining = M("Finance")->where($where)->limit($pages,10)->order('id desc')->select();
  	   
  	    for($i=0; $i < count($mining); $i++){
  	        
  	        $where2['id'] = $mining[$i]['kji_id'];
  	        $data[$i]['memo'] = $mining[$i]['remark'];
  	        if($mining[$i]['remark'] == 'Seller a Robot' || $mining[$i]['remark'] == '机器人做单返还'){
  	             
  	             $data[$i]['amount'] = "+". floatval($mining[$i]['fee']); 
  	        }else{
  	             $data[$i]['amount'] = "-". floatval($mining[$i]['fee']);
  	        }
  	       
  	        $data[$i]['create_time'] = date("Y-m-d H:i:s" ,$mining[$i]['addtime'] );
  	    }
  	    
  	   echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	// 收入
	public function billList(){
	    $page=$_POST['page'] ?: 1;
		$pages=($page-1)*10;
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $where['uid'] = $uid;
  	    $where['type'] = $_POST['type'];
  	    $info = M('CoinLog')->where($where)->limit($pages,10)->order('id desc')->select();
  	    
  	    for($i = 0; $i < count($info); $i++){
  	        $info[$i]['create_time'] = date("Y-m-d H:i:s",$info[$i]['create_time']);
  	    }
  	 //   if($info){
  	       
  	 //        $u = M('User')->where('id='.$uid)->field('reamrk')->find();
  	 //        $info[0]['reamrk'] = $u['reamrk'];
  	 //   }
  	    echo json_encode(array('status' => 1,'info' =>$info));exit;
	}
	// 获取做单的机器人
	public function actionai(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $new = time();
  	    $aidata = M('MiningList')->where('userid='.$uid." and status=2 and time_dq > $new")->order('kji_id desc')->select();
  	    // 剩余天数
  	    if($aidata){
  	        // 已运行时间
            $jiqi_num = M('EarningsLog')->where(['uid' => $uid, 'type' => 0, 'kji_id' => $aidata[0]['id']])->count();
            $ing_time = $jiqi_num * 5 * 60;
            
      	    $data['day1'] = floor($ing_time / 86400);
      	    $data['day2'] = $aidata[0]['kj_day'];
      	    $map['id'] =  $aidata[0]['kji_id'];
      	    $info = M('Mining')->where($map)->find();
      	    $data['name'] = $info['name'];
      	    $data['danprice'] = $info['dan_price'];
      	    echo json_encode(array('status' => 1,'info' =>$data));exit;
      	    
  	    }
  	   
	}
	public function Withdrawal(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $info2 = M("Config")->where('id=1')->find();
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 2;
  	    $data['status'] = 0;
  	    $data['uid'] = $uid;
  	    //计算总充值
  	    //$zongchongzhi = M("CoinLog")->where('uid='.$uid." and status=1 and type=1")->sum('amount');
  	    $usdt = M('UserCoin')->where('userid='.$uid)->find();
        $ke_tixian = $usdt['usdt'];
       
        if($ke_tixian < $_POST['money']){
          echo json_encode(array('status' => 0,'info' =>'可提现金额不足'));exit;
        }
        $user = M("User")->where('id='.$uid)->find();
        if($user['sta_tibi'] == 0){
             echo json_encode(array('status' => 0,'info' =>'Disable the withdrawal'));exit;
        }
        // 验证交易密码
        $paypasswd = $_POST['paypasswd'];
        if($user['paypassword'] != $paypasswd){
            echo json_encode(array('status' => 0,'info' =>'交易密码不正确'));exit;
        }
       $config = M('Config')->where('id=1')->find();
          $tixian_map['uid'] = $uid;
          $date_from = strtotime(date('Y-m-d'));
          
          $str = "select id from tw_coin_log where create_time > ".($date_from)." and type=2 and uid=".$uid;
          //echo $str;
          $m = M('CoinLog');
          $res = $m->query($str);
          if(count($res) > $config['tixian_count']){
             //  print_r($tixian_map);
              echo json_encode(array('status' => 0,'info' =>'提现次数不足'));exit;
          }
  	        
  	    if($_POST['type'] == 1){
  	        if($_POST['money'] < 100){
  	            
  	            echo json_encode(array('status' => 0,'info' =>'请输入正确的提现金额'));exit;
  	        }
  	        
  	        $map['userid'] = $uid;
  	        $map['name'] = 'usdt_erc20';
  	        $info = M("QianbaoAddress")->where($map)->find();
  	        if($config['tx_fee3']){
  	            $data['fee_amount'] = $config['tx_fee3'];
  	        }else{
  	            $data['fee_amount'] = format4bit($_POST['money']/100);  
  	        }
  	         
  	        $data['amount'] = $_POST['money']-$data['fee_amount']; 
  	        $data['tongdao'] = 0;
  	        $data['memo'] = "USDT_ERC20提现";
  	        $data['to'] = $info['address'];
  	        
  	        if(!$info){
  	             echo json_encode(array('status' => 0,'info' =>'请先绑定钱包地址'));exit;
  	        }
  	    }else if($_POST['type'] == 2){
  	         if($_POST['money'] < 10){
  	            
  	            echo json_encode(array('status' => 0,'info' =>'请输入正确的提现金额'));exit;
  	        }
  	        $map['userid'] = $uid;
  	        $map['name'] = 'usdt_trc20';
  	        $info = M("QianbaoAddress")->where($map)->find();
  	        $data['fee_amount'] = $config['tx_fee2'];
  	        $data['amount'] = $_POST['money']-$data['fee_amount'];
  	        $data['tongdao'] = 0;
  	        $data['memo'] = "USDT_TRC20提现";
  	        $data['to'] = $info['address'];
  	         if(!$info){
  	             echo json_encode(array('status' => 0,'info' =>'请先绑定钱包地址'));exit;
  	        }
  	    }else if($_POST['type'] == 3){
  	       if($_POST['money'] < 5){
  	            
  	            echo json_encode(array('status' => 0,'info' =>'请输入正确的提现金额'));exit;
  	        }
  	        $data['fee_amount'] = format4bit($_POST['money']* $config['tx_fee']/100);
  	        $data['amount'] = $_POST['money']-$data['fee_amount'];
  	        $data['memo'] = "银行卡提现";
  	        $map['userid'] = $uid;
  	        $data['tongdao'] = 1;
  	        $bank = M('UserBank')->where($map)->find();
  	        if(!$bank){
  	             echo json_encode(array('status' => 0,'info' =>'需要更新的银行卡不存在'));exit;
  	        }
  	        $data['to'] = "卡号：".$bank['bankcard']. "姓名：".$bank['name']. " 开户行：".$bank['bank'];
  	    }
  	    
  	    // 冻结usdt 
  	    //M('UserCoin')->where('userid='.$uid)->setInc('usdtd', $_POST['money']);
  	    // 减少usdt
  	    M('UserCoin')->where('userid='.$uid)->setDec('usdt', $_POST['money']);
  	   
  	    $r = M('CoinLog')->add($data);
  	    if($r){
  	        echo json_encode(array('status' => 1,'info' =>'待审核'));exit;
  	    }else{
  	        echo json_encode(array('status' => 0,'info' =>'失败'));exit;
  	    }
	}
	
	//划转资金
	public function huazhuan(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $info2 = M("Config")->where('id=1')->find();
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 3;
  	    $data['status'] = 1;
  	    $data['uid'] = $uid;
  	    //计算总充值
  	    $usdt = M('UserCoin')->where('userid='.$uid)->find();
        $ke_tixian = $usdt['usdt'];
       
        if($ke_tixian < $_POST['money']){
          echo json_encode(array('status' => 0,'info' =>'余额不足'));exit;
        }
        $user = M("User")->where('id='.$uid)->find();
        
        if($_POST['money'] < 100){
  	         echo json_encode(array('status' => 0,'info' =>'小于最低划转金额'));exit;
  	    }
  	    
  	    $data['amount'] = $_POST['money']; 
          $data['tongdao'] = 0;
          $data['memo'] = "划转余额";
          
          M('UserCoin')->where('userid='.$uid)->setDec('usdt', $_POST['money']);
          M('UserCoin')->where('userid='.$uid)->setInc('kegou', $_POST['money']);
  	   
  	    $r = M('CoinLog')->add($data);
  	    if($r){
  	        echo json_encode(array('status' => 1,'info' =>'成功'));exit;
  	    }else{
  	        echo json_encode(array('status' => 0,'info' =>'失败'));exit;
  	    }
	}
	// 充值申请单
/*	public function PaymentAddress(){
	    $info = M("Config")->where('id=1')->find();
	    if($_POST['type'] == 1){
	        echo json_encode(array('status' => 1,'info' =>$info['qb_address']));exit;
	    }else if($_POST['type'] == 2){
	        echo json_encode(array('status' => 1,'info' => $info['trc20_address']));exit;
	    }
	   
	}*/
	
	// 充值申请单-最新
	public function PaymentAddress(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
	    $user = M('User')->where(array('id' => $uid))->find();
	    $info = M("Config")->where('id=1')->find();
	    if($_POST['type'] == 1){
	        echo json_encode(array('status' => 1,'info' =>$info['qb_address']));exit;
	    }else if($_POST['type'] == 2){
	        if(!$user['api_address']) {
	            // 从钱包申请
	            $address = getAddress();
	            
	            // 添加进数据库
	            $res = M('User')->where(array('id' => $user['id']))->save(['api_address' => $address]);

	            $user['api_address'] = $address;
	        }
	        
	        echo json_encode(array('status' => 1,'info' => $user['api_address']));exit;
	    }
	   
	}
	public function rechargeUsdt(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    //1 ERC  2 TRC
  	    $info = M("Config")->where('id=1')->find();
  	    if($_POST['type'] == 1){
  	        echo json_encode(array('status' => 1,'info' =>$info['qb_address']));exit;
  	    }else{
  	        echo json_encode(array('status' => 1,'info' =>$info['trc20_address']));exit;
  	    }
	}
	
	// usdt充值
	public function apichongzhiusdt(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	   
  	    $info = M("Config")->where('id=1')->find();
  	    if($_POST['zhuwang'] == "ERC20"){
  	         $data['to'] = $info['qb_address'];
  	    }else{
  	        $data['to'] = $info['trc20_address'];
  	    }
  	    
  	    $data['memo'] = $_POST['zhuwang'];
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 1;
  	    $data['status'] = 0;
  	    $data['uid'] = $uid;
  	    $data['amount'] = $_POST['money'];
  	    $data['hash'] = $_POST['hash'];
  	    $data['img'] = $_POST['img'];
  	    $data['tongdao'] = 0;
  	  
  	    if(!$_POST['money']){
  	         echo json_encode(array('status' => 0,'info' =>'请输入正确的提现金额'));exit;
  	    }
  	    if(!$_POST['img']){
  	       //  echo json_encode(array('status' => 0,'info' =>'请上传付款截图'));exit;
  	    }
  	  
  	    $r = M('CoinLog')->add($data);
  	    if($r){
  	        echo json_encode(array('status' => 1,'info' =>'待审核'));exit;
  	    }else{
  	        echo json_encode(array('status' => 0,'info' =>'失败'));exit;
  	    }
	}
	// rmb充值
	public function chongzhirmb(){
	    $uid=userid();
	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	   // print_r($_POST);die;
  	    $data['memo'] = "银行卡充值";
  	    $data['coinname'] = "USDT";
  	    $data['coin'] = 'usdt';
  	    $data['create_time'] = time();
  	    $data['type'] = 1;
  	    $data['status'] = 0;
  	    $data['uid'] = $uid;
  	    $data['amount'] = $_POST['money'];
  	     if(!$_POST['money']){
  	         echo json_encode(array('status' => 0,'info' =>'请输入正确的提现金额'));exit;
  	    }
  	    $data['hash'] = $_POST['remark'];
  	    $data['img'] = $_POST['img'];
  	    $data['banknum'] = $_POST['banknum'];
  	    if($_POST['img'] == ""){
  	         echo json_encode(array('status' => 0,'info' =>'请上传付款截图'));exit;
  	    }
  	    $r = M('CoinLog')->add($data);
  	    if($r){
  	        echo json_encode(array('status' => 1,'info' =>'待审核'));exit;
  	    }else{
  	        echo json_encode(array('status' => 0,'info' =>'失败'));exit;
  	    }
	}
	// 获取汇率
	public function ExchangeRate(){
	    $info = M("Config")->where('id=1')->find();
	    echo json_encode(array('status' => 1,'info' =>$info['usdt']));exit;
	}
  	// 获取做单的机器人
  	public function Dosingle(){
  	    $uid=userid();
  	    if(!$uid){
  	        echo json_encode(array('status' => 0,'info' =>'未经授权'));exit;
  	    }
  	    $new = time();
  	    $count = M('MiningList')->where('userid='.$uid." and status=2 and time_dq > $new")->count();
  	    echo json_encode(array('status' => 0,'info' =>$count));exit;
  	}
	public function sfdl(){
		$uid=userid();
		if(!is_numeric($uid)){
			
			echo json_encode(array('status'=>0,'info'=>"请先登录"));exit;
		}
      	$home_cx=M('User')->field('id')->where(array('id' => $uid))->find();
      	if(empty($home_cx)){
          	echo json_encode(array('status'=>0,'info'=>"请先登录"));exit;
        }
        $data=M('user')->field('time_denglu,status')->where('id='.$uid)->find();
		$lasttime = cookie('time_denglu');
      	if($data['time_denglu']!=$lasttime){
          	cookie('userid',0);
        	echo json_encode(array('status'=>0,'info'=>"请先登录"));exit;
          	return;
        }
        if($data['status']!=1){
          	cookie('userid',0);
        	echo json_encode(array('status'=>0,'info'=>"请先登录"));exit;
          	return;
        }
		echo json_encode(array('status'=>1,'info'=>"登录成功"));exit;
	}
	
	public function shichangzixun(){
	    $lang = $_POST['lang'];
	    $data = M('ShichangArticle')->where(array('status' => 1))->order('sort asc')->select();
	    $www ="https://".$_SERVER['SERVER_NAME']."/";
	    foreach($data as $k => $v){
	        if($lang == 'zh'){
	            //$data[$k]['mas'] = $v['mas'];
	        }elseif($lang == 'es'){
	            $data[$k]['mas'] = $v['mas_es'];
	        }elseif($lang == 'th'){
	            $data[$k]['mas'] = $v['mas_th'];
	        }elseif($lang == 'vi'){
	            $data[$k]['mas'] = $v['mas_vi'];
	        }elseif($lang == 'pt'){
	            $data[$k]['mas'] = $v['mas_pt'];
	        }elseif($lang == 'id'){
	            $data[$k]['mas'] = $v['mas_id'];
	        }else{
	            $data[$k]['mas'] = $v['mas_en'];
	        }
	        $data[$k]['img'] = $www."Upload/news/".$v['img'];
	    }
	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	public function zixundetail(){
	    $id = $_POST['id'];
	    $lang = $_POST['lang'];
	    $data = M('ShichangArticle')->where(array('id' => $id))->find();
	    
	    if($lang == 'zh'){
	            //$data[$k]['mas'] = $v['mas'];
	        }elseif($lang == 'es'){
	            $data['title'] = $data['title_es'];
	            $data['content'] = $data['content_es'];
	        }elseif($lang == 'th'){
	            $data['title'] = $data['title_th'];
	            $data['content'] = $data['content_th'];
	        }elseif($lang == 'vi'){
	            $data['title'] = $data['title_vi'];
	            $data['content'] = $data['content_vi'];
	        }elseif($lang == 'pt'){
	            $data['title'] = $data['title_pt'];
	            $data['content'] = $data['content_pt'];
	        }elseif($lang == 'id'){
	            $data['title'] = $data['title_id'];
	            $data['content'] = $data['content_id'];
	        }else{
	            $data['title'] = $data['title_en'];
	            $data['content'] = $data['content_en'];
	        }

// 设置新的图片域名或路径  
$domain = "https://".$_SERVER['SERVER_NAME'];

// 使用正则表达式替换 <img> 标签中的 src 属性  
$updatedHtmlContent = preg_replace_callback(  
    '/<img\s+[^>]*src=["\']([^"\']+)["\'][^>]*>/i',  
    function($matches) use ($domain) {  
        // 获取旧的 src 属性  
        $oldSrc = $matches[1];  
        // 构造新的 src  
        $newSrc = $domain . $oldSrc; // 直接拼接域名和旧的路径  
        // 返回替换后的 <img> 标签  
        return str_replace($oldSrc, $newSrc, $matches[0]);  
    },  
    $data['content']  
); 
	    $data['content'] = $updatedHtmlContent;
	    echo json_encode(array('status' => 1,'info' =>$data));exit;
	}
	
	
  	
}
?>