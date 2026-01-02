<?php
namespace Home\Controller;

class InterfaceController extends HomeController{

    protected function _initialize(){
        parent::_initialize();
    }
    // 定时删除 收益记录
    public function test(){
        $list = M('EarningsLog')->field('id')->order('id')->limit(5000)->select();
        foreach ($list as $key=>$val){
            $where['id'] = $val['id'];
            M('EarningsLog')->where($where)->delete();
            echo "删除id".$val['id'];
            echo "<br>";
        }
    }
    
    //发工资
    public function shouyi1(){
        $where['income'] = array('gt',1);
        $UserCoin = M('UserCoin')->where($where)->select();
        foreach($UserCoin as $k => $v){
            $log = [
    				'uid' => $v['userid'],
    				'create_time' => time() - rand(1, 60),
    				'amount' => $v['income'],
    				'memo' => 'usdt',
    				'type' => 0,
    			];
    			$ret = M('KjRebate')->add($log);
    			M('userCoin')->where('userid='.$v['userid'])->setInc('jyzhi', $v['income']);
    			M('userCoin')->where('userid='.$v['userid'])->setInc('usdt', $v['income']);
        }
    }
     
     public function shouyi2(){
        $this->exe_earnings(10001,20000);
    }
    //机器人收益
     public function shouyi3(){
        $this->exe_earnings(30001,40000);
    }
    public function shouyi4(){
        $this->exe_earnings(40001,50000);
    }
    public function autouser(){
        die;
         echo "开始时间".date('Y-m-d H:i:s');
         echo "<br>";
        for($i=0; $i < 1000; $i++){
            $str = md5(uniqid(mt_rand(), true));
    		$uuid  = substr($str,0,8) . '-';
    		$uuid .= substr($str,8,4) . '-';
    		$uuid .= substr($str,12,4) . '-';
    		$uuid .= substr($str,16,4) . '-';
    		$uuid .= substr($str,20,12);
    	     
    	  
            $data['username'] = "test".rand(100000,900000);
          
            $data['mobile'] = rand(100000,900000);
            $data['addtime'] = strtotime(date('Y-m-d H:i:s'));
            $data['zt_ren'] = 308590;
            $data['invit'] = rand(100000,900000);
            $data['uid'] = $uuid;
            $data['status'] = 1;
            $data['password'] = md5('123456');
            $data['card'] = "+81";
            $userid= "";
            try{  
                $mo = M();
            	$mo->startTrans();
            	$rs[] = $mo->table('tw_user')->add($data);
            	
            	$rs[] = $mo->table('tw_user_coin')->add(array('userid'=>$rs[0]));
            	$userid = $rs[0];
                $mo->commit($rs);
                
                $kj_arr=M('Mining')->where('id=23')->find();
                
               
			    $code = '';
			    $code = $this->random_str(15);
			    $code2 = substr(md5($userid.$code.time()),8,15);
			    $time_dq = time()+365*24*60*60;
			    $time_dq_h = time()+365*24*60*60;
			    $kjdata = array('userid'=>$userid,'coin'=>$kj_arr['coin'],'status'=>2,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>308590,'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'], 'act_time'=>time());
			   
				M('MiningList')->add($kjdata);
				
				
            }catch(\Think\Exception $e){
        	    $mo->rollback();
        	    echo json_encode(array('status' => 0,'info' =>'失败'));exit;
            
            }
            
        }
        
        echo date('Y-m-d H:i:s')."添加300用户成功";
    }
  
    // 获取客服
    public function CustomerService(){
        $info = [];
        $info = M('Config')->where(['id' => 1])->field('czkf1,czkf2,yykf,whatsapp')->find();
        
        echo json_encode(array('status'=>1,'info'=>$info));exit;
    }
    
    // 矿机列表
	public function Quantitative(){
	    
		$page=$_POST['page'] ?: 1;
		$pages=($page-1)*10;
		$mining_list=M('Mining')->where('status=1')->order('gq_day asc')->limit($pages,10)->select();
		
		$list = [];
		
		if($mining_list) {
		    foreach ($mining_list as $n=>$var) {
                $list[$n]['id'] = $var['id']; // ID
                $list[$n]['name'] = $var['name']; // 机器人名称
                $list[$n]['price'] = $var['price']; // 机器人价格
               // $list[$n]['coin'] = $var['coin']; // 购买所需币种
                $list[$n]['gq_day'] = $var['gq_day']; // 有效期
                $list[$n]['dan_price'] = $var['dan_price']; // 做单价格（元）
                $list[$n]['earnings'] = $var['h_cbi']."~".$var['h_cbi2']; // 预计每日收益
                $list[$n]['zs_jyzhi'] = $var['zs_jyzhi'];
    		}
		}
		
		echo json_encode(array('status'=>1,'info'=>$list,'message'=> "获取成功"));exit();
	}
	
	// 赠送矿机
	public function zsrobots(){
		$mining_info=M('Mining')->where('id=28')->find();
		
		$list = [];
		
        $list['id'] = $mining_info['id']; // ID
        $list['name'] = $mining_info['name']; // 机器人名称
        $list['price'] = $mining_info['price']; // 机器人价格
        $list[$n]['coin'] = $var['coin']; // 购买所需币种
        $list['gq_day'] = $mining_info['gq_day']; // 有效期
        $list['dan_price'] = $mining_info['dan_price']; // 做单价格（元）
        $list['earnings'] = $mining_info['h_cbi']; // 预计每日收益
		
		echo json_encode(array('status'=>1,'info'=>$list,'message'=> "获取成功"));exit();
	}
	
	// 购买0号机器人
	public function feerobot() {
	    return;
	    $userid=userid();
	    if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
	    
	    // 赠送机器人
	    $mining_info=M('Mining')->where('id=27')->find();
	    
	    // 是否已购买过赠送机器人
	    $info = M('MiningList')->where(['userid' => $userid, 'kji_id' => $mining_info['id']])->find();
	    if($info) {
	        echo json_encode(array('status'=>0,'info'=>"限购说明"));exit;
	    }
	    
	    // 未购买，进行购买
	    $code = '';
		$code = $this->random_str(15);
		$code2 = substr(md5($userid.$code.time()),8,15);
		
		$time_dq=time()+$mining_info['gq_day']*86400;
		$time_dq_h=time()+$mining_info['h_num']*3600;
			    
		M('MiningList')->add(array('userid'=>$userid,'coin'=>$mining_info['coin'],'status'=>2,'time_add'=>time(),'act_time'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$mining_info['price'],'num_usdt_zong'=>$mining_info['price'],'time_dq'=>$time_dq,'kji_id'=>$mining_info['id'],'kj_day'=>$mining_info['gq_day'],'kj_h'=>$mining_info['h_num'], 'code' => $code2, 'jihuo' => $mining_info['start_price'], 'zengsong' => 1));
		
		M('UserCoin')->where('userid='.$userid)->setDec('usdt', 2);
		
	    echo json_encode(array('status'=>1,'info'=>[],'message'=> "购买成功"));exit;
	}
	
	
	// 购买机器人
	public function buyrobots() {
		$userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui,choujiang')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
        
		//$kj_id=$_POST['kjid'];
		$kj_id=1;
		$num=$_POST['num'];
		
		if(!is_numeric($kj_id)){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}
		if($kj_id<=0){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}

		$kj_arr=M('Mining')->where('status=1 and id='.$kj_id)->find();
		if(empty($kj_arr)){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}
   //     $info = M('MiningList')->where(['userid' => $userid, 'kji_id' =>28])->find();
//	    if($info['kji_id']==28) {
//	        echo json_encode(array('status'=>0,'info'=>"限购说明1"));exit;

        //限购
    //     if($kj_id==28){
		  //  	// 判断0号机器人只能买1次
    // 		$buy_where['userid']=$userid;
    // 		$buy_where['kji_id']=28;
    // 		$buy_count=M('MiningList')->where($buy_where)->find();
    		
    		
    	
    // 		if($buy_count){
    // 		    echo json_encode(array('status'=>0,'info'=>"限购说明1"));die;
    // 		}    
	   // }
		$usdt_coin=$kj_arr['coin'];
		$usdt_coin_name=strtoupper($usdt_coin);

		if($num==''){
			echo json_encode(array('status'=>0,'info'=>"请输入购买数量"));exit;
		}
		if(!preg_match("/^[1-9][0-9]*$/",$num)){
			echo json_encode(array('status'=>0,'info'=>"请输入正确的购买数量"));exit;
		}
		
		$zekou = 0;
		
		// 实际金额
		//$shiji_amount = floor(($kj_arr['price'] * (100 - $zekou)) / 100 * 100) / 100;

 		$user_zong=$kj_arr['price']*$num;
 		
 		if($user_zong < 0){
			echo json_encode(array('status'=>0,'info'=>"总金额错误"));exit;
		}
        
		$usercoin=M('UserCoin')->where('userid='.$userid)->find();
		if($usercoin['kegou']<$user_zong){
			echo json_encode(array('status'=>0,'info'=>"账户usdt不足"));exit;
		}
 		
		$configinfo = M('Config')->where('id=1')->find();
		
			$zhitui=$user['zt_ren'];
			
			 //一级代理
			$usera = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$zhitui)->find();
			if($usera['zt_ren']){
			    
			    $useradata = [
                        'amount' => $user_zong * $configinfo['yiji_fee'] / 100,
                        'bl' => $configinfo['yiji_fee'],
                        'uid' => $usera['id'],
                        'down_uid' => $userid,
                        'kj_id' => '',
                        'kj_price' => $user_zong,
                        'create_time' => time(),
                        'memo' => 'LV1佣金',
                        'level' => 1
                    ];
                    M('TeamRebate')->add($useradata);
                    M('UserCoin')->where('userid='.$usera['id'])->setInc('cnyd', $user_zong * $configinfo['yiji_fee'] / 100);
			    
			    //二级代理
			    $userb = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$usera['zt_ren'])->find();
			    if($userb['zt_ren']){
			        
			        $userbdata = [
                        'amount' => $user_zong * $configinfo['erji_fee'] / 100,
                        'bl' => $configinfo['erji_fee'],
                        'uid' => $userb['id'],
                        'down_uid' => $userid,
                        'kj_id' => '',
                        'kj_price' => $user_zong,
                        'create_time' => time(),
                        'memo' => 'LV2佣金',
                        'level' => 2
                    ];
                    M('TeamRebate')->add($userbdata);
                    M('UserCoin')->where('userid='.$userb['id'])->setInc('cnyd', $user_zong * $configinfo['erji_fee'] / 100);
                    
			        //三级代理
			        $userc = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$userb['zt_ren'])->find();
			        if($userc){
			           $usercdata = [
                            'amount' => $user_zong * $configinfo['sanji_fee'] / 100,
                            'bl' => $configinfo['sanji_fee'],
                            'uid' => $userc['id'],
                            'down_uid' => $userid,
                            'kj_id' => '',
                            'kj_price' => $user_zong,
                            'create_time' => time(),
                            'memo' => 'LV3佣金',
                            'level' => 3
                        ];
                        M('TeamRebate')->add($usercdata);
                        M('UserCoin')->where('userid='.$userc['id'])->setInc('cnyd', $user_zong * $configinfo['sanji_fee'] / 100); 
			        }
			    }
			}

		
		
		// 增加经验值
 		$zs_jyzhi=$kj_arr['zs_jyzhi']*$num;

		$time_dq=time() + 1000*86400;
		$time_dq_h=time()+$kj_arr['h_num']*3600;
		
		$usdt_coin = 'usdt';
		$usdt_coin_name = 'USDT';

		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_ok'=>($user['kj_ok']+$num),'choujiang'=>($user['choujiang']+$num)));
			//扣除余额并增加能量值增加财富值
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array('kegou'=>($usercoin['kegou']-$user_zong),'usdtd'=>$usercoin['usdtd'] + $user_zong,'usdtb'=>$usercoin['usdtb'] + $user_zong * 6));
			//for($k=0;$k<$num;$k++){
			    $code = '';
			    $code = $this->random_str(15);
			    $code2 = substr(md5($userid.$code.time()),8,15);
			    
				$mining_id = $mo->table('tw_mining_list')->add(array('userid'=>$userid,'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>$num,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price']*$num,'time_dq'=>$time_dq,'kji_id'=>$kj_id,'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price']));
				
				$rs[] = $mining_id;
				
			//}
			if(check_arr($rs)) {
				$mo->commit();
				
				M('Finance')->add(array('userid'=>$userid,'coin'=>$usdt_coin,'coinname'=>$usdt_coin_name,'fee'=>$user_zong,'num'=>$usercoin[$usdt_coin],'mum'=>($usercoin[$usdt_coin]-$user_zong),'type'=>0,'name'=>'consumption','remark'=>'Buying a Robot'.$kj_arr['name'],'protypemas'=>'消费记录','kji_id'=>$kj_id,'addtime'=>time(),'protype'=>19,'status'=>1));
				
				M('Finance')->add(array('userid'=>$userid,'coin'=>$usdt_coin,'coinname'=>$usdt_coin_name,'fee'=>$user_zong,'num'=>$usercoin[$usdt_coin],'mum'=>($usercoin[$usdt_coin]-$user_zong),'type'=>0,'name'=>'buy_ajax','remark'=>'购买机器人','protypemas'=>'购买机器人','kji_id'=>$kj_id,'addtime'=>time(),'protype'=>5,'status'=>1));
				echo json_encode(array('status'=>1,'info'=> "购买成功"));exit;
			}else {
				$mo->rollback();
				echo json_encode(array('status'=>0,'info'=>"购买失败"));exit;
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			//$e->getMessage()
			echo json_encode(array('status'=>0,'info'=>"购买失败"));exit;
		}
	}
		// 购买机器人
	public function buyrobots_test() {
		$userid=4005;
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
        
		$kj_id=22;
		$num=1;
		
		if(!is_numeric($kj_id)){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}
		if($kj_id<=0){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}

		$kj_arr=M('Mining')->where('status=1 and id='.$kj_id)->find();
		if(empty($kj_arr)){
			echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
		}

		$usdt_coin=$kj_arr['coin'];
		$usdt_coin_name=strtoupper($usdt_coin);

		if($num==''){
			echo json_encode(array('status'=>0,'info'=>"请输入购买数量"));exit;
		}
		if(!preg_match("/^[1-9][0-9]*$/",$num)){
			echo json_encode(array('status'=>0,'info'=>"请输入正确的购买数量"));exit;
		}
		
		// 根据代理等级计算实际支付金额
		switch ($user['level_tuandui']) {
		  case 2:
		        $zekou = 20;
		        break;
		  case 3:
		        $zekou = 25;
		        break;
		  case 4:
		        $zekou = 30;
		        break;
		  case 5:
		        $zekou = 35;
		        break;
		  case 6:
		        $zekou = 40;
		        break;
		    
		    default:
		        $zekou = 0;
		        break;
		}
		// 实际金额
		$shiji_amount = floor(($kj_arr['price'] * (100 - $zekou)) / 100 * 100) / 100;

 		$user_zong=$shiji_amount*$num;

		if($user_zong < 0){
			echo json_encode(array('status'=>0,'info'=>"总金额错误"));exit;
		}
		$usercoin=M('UserCoin')->where('userid='.$userid)->find();
		if($usercoin['usdt']<$user_zong){
			echo json_encode(array('status'=>0,'info'=>"账户usdt不足"));exit;
		}

		// 增加经验值
 		$zs_jyzhi=$kj_arr['zs_jyzhi']*$num;
		
		$time_dq=time()+$kj_arr['gq_day']*86400;
		$time_dq_h=time()+$kj_arr['h_num']*3600;

		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_ok'=>($user['kj_ok']+$num)));

			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array($usdt_coin=>($usercoin[$usdt_coin]-$user_zong),'jyzhi'=>($usercoin['jyzhi']+$zs_jyzhi)));
			$mining_array=[];
			for($k=0;$k<$num;$k++){
			    $code = '';
			    $code = $this->random_str(15);
			    $code2 = substr(md5($userid.$code.time()),8,15);
			    
				$mining_id = $mo->table('tw_mining_list')->add(array('userid'=>$userid,'coin'=>$kj_arr['coin'],'status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_id,'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price']));
				
				$mining_array[$k]['mining_id'] = $mining_id;
				$mining_array[$k]['userid'] = $userid;
				$mining_array[$k]['kj_id'] = $kj_id;
				
				$rs[] = $mining_id;
			}

			if(check_arr($rs)) {
				$mo->commit();
				
				M('Finance')->add(array('userid'=>$userid,'coin'=>$usdt_coin,'coinname'=>$usdt_coin_name,'fee'=>$user_zong,'num'=>$usercoin[$usdt_coin],'mum'=>($usercoin[$usdt_coin]-$user_zong),'type'=>0,'name'=>'consumption','remark'=>'Buying a Robot'.$kj_arr['name'],'protypemas'=>'消费记录','kji_id'=>$kj_id,'addtime'=>time(),'protype'=>19,'status'=>1));

				
				M('Finance')->add(array('userid'=>$userid,'coin'=>$usdt_coin,'coinname'=>$usdt_coin_name,'fee'=>$user_zong,'num'=>$usercoin[$usdt_coin],'mum'=>($usercoin[$usdt_coin]-$user_zong),'type'=>0,'name'=>'buy_ajax','remark'=>'购买机器人','protypemas'=>'购买机器人','kji_id'=>$kj_id,'addtime'=>time(),'protype'=>5,'status'=>1));

				 if($zs_jyzhi>0){
				 	M('Finance')->add(array('userid'=>$userid,'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$zs_jyzhi,'num'=>$usercoin['jyzhi'],'mum'=>($usercoin['jyzhi']+$zs_jyzhi),'type'=>1,'name'=>'buy_ajax','remark'=>'购买机器人增加经验值','protypemas'=>'购买机器人增加经验值','kji_id'=>$kj_id,'czfee'=>$num,'addtime'=>time(),'protype'=>5,'status'=>1));
				 	$this->level_user_gx($userid);
				 	
				 	$ztusercoin=M('UserCoin')->where('userid='.$user['zt_ren'])->find();
			//	 	M('Finance')->add(array('userid'=>$user['zt_ren'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>($zs_jyzhi / 2),'num'=>$ztusercoin['jyzhi'],'mum'=>($ztusercoin['jyzhi']+($zs_jyzhi / 2)),'type'=>1,'name'=>'buy_ajax','remark'=>'下级购买机器人增加经验值','protypemas'=>'下级购买机器人增加经验值','kji_id'=>$kj_id,'czfee'=>$num,'addtime'=>time(),'protype'=>5,'status'=>1));
			//	 	$this->level_user_gx($user['zt_ren']);
				 	
				 }
				echo json_encode(array('status'=>1,'info'=>[],'message'=> "购买成功"));exit;
			}else {
				$mo->rollback();
				echo json_encode(array('status'=>0,'info'=>"购买失败"));exit;
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			echo json_encode(array('status'=>0,'info'=>"购买失败"));exit;
		}
	}
	

	
	/*
     *  生成随机字符串
     *
     *   $length    字符串长度
     */
    public function random_str($length) {
        // 密码字符集，可任意添加你需要的字符
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for($i = 0; $i < $length; $i++)
        {
            // 这里提供两种字符获取方式
            // 第一种是使用 substr 截取$chars中的任意一位字符；
            // 第二种是取字符数组 $chars 的任意元素
            $str .= substr($chars, mt_rand(0, strlen($chars) - 1), 1);
//            $str .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        return $str;
    }
	
    //更新个人等级
	public function level_user_gx($userid){
		//查询会员经验值
		//查询会员实名直推人数
		if(is_numeric($userid)){
			$usercoin=M('UserCoin')->field('jyzhi')->where('userid='.$userid)->find();
			$level_tuandui=M('LevelTuandui')->field('id')->where('jyz<='.$usercoin['jyzhi'])->order('id desc')->find();
			if($level_tuandui){
				M('User')->where('id='.$userid)->save(array('level_tuandui'=>$level_tuandui['id'],'time_xg'=>time()));
			}
		}
	}
	
	// 我的机器人列表
	public function myQuantitative() {
	    $userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      
        $list = [];
        $robots_list = M('MiningList')->where(['userid' => $userid, 'status' => ['in', [1,2,3,4]]])->order('status=2 desc')->select();
       
        if($robots_list) {
            foreach ($robots_list as $k => $v) {
                // 查询矿机
                $mining_info = M('Mining')->where(['id' => $v['kji_id']])->find();
                
                // 机器人列表ID
                $list[$k]['id'] = $v['id'];
                
                // 机器人名称
                $list[$k]['name'] = $mining_info['name'];
                
                $list[$k]['num'] = $v['num'];
                $list[$k]['num_usdt_zong'] = $v['num_usdt_zong'];
                
                // 冻结本金【激活金额】
                $list[$k]['freeze'] = $mining_info['start_price'];
                
                // 来源
                if($v['zengsong'] == 1){
                    $list[$k]['source'] = "签约购买";
                }else if($v['zengsong'] == 2){
                    $list[$k]['source'] = "会员出售";
                }else if($v['zengsong'] == 3){
                    $list[$k]['source'] = "邀请赠送";
                }else if($v['zengsong'] == 4){
                    $list[$k]['source'] = "系统赠送";
                }
                // 价格
                $list[$k]['price'] = $mining_info['price'];
                
                // 有效期
                $list[$k]['gq_day'] = $mining_info['gq_day'];
                
                // 做单价格
                $list[$k]['dan_price'] = $mining_info['dan_price'];
                
                // 获得时间
                $list[$k]['add_time'] = date('Y-m-d H:i:s', $v['time_add']);
                
                // 最后激活时间
                $act_time = 0;
                $act_time = $v['act_time'] ? $v['act_time'] : $v['time_add'];
                $list[$k]['act_time'] = date('Y-m-d H:i:s', $act_time);
                
                
                // 已运行时间
               // $jiqi_num = M('EarningsLog')->where(['uid' => $userid, 'type' => 0, 'kji_id' => $v['id']])->count();
                
                $ing_time = $v['num_zx'] * 5*60;
                
                // 已运行时间
                if($v['status'] == 1) {
                    $list[$k]['now_time'] = $mining_info['gq_day']. 'Day 0 Time 0 Points';
                } else if($v['status'] == 3){
                    $list[$k]['now_time'] = '0 Day 0 Time 0 Points';
                } else {
                    $day = intval($ing_time / 86400);
                    $tim = intval(($ing_time - ($day * 86400)) / 3600);
                    $min = intval((($ing_time - ($day * 86400) - ($tim * 3600))) / 60);
                    $list[$k]['now_time'] = $day.' Day '.$tim.' Time '.$min.' Points';
                }
                
                // if($v['status'] == 1)
                
                // if($ing_time > 0) {
                //     $day = intval($ing_time / 86400);
                //     $tim = intval(($ing_time - ($day * 86400)) / 3600);
                //     $min = intval((($ing_time - ($day * 86400) - ($tim * 3600))) / 60);
                //     $list[$k]['now_time'] = $day.' Day '.$tim.' Time '.$min.' Points';
                // } else {
                //     $list[$k]['now_time'] = '0 Day 0 Time 0 Points';
                // }
                
                
                
                // 唯一码
                $list[$k]['code'] = $v['code'];
    
                // 机器人状态
                $list[$k]['desc'] = $v['status'] == 2 ? "工作中" : '未激活';
                if($v['status'] == 2){
                    $list[$k]['desc'] = "工作中";
                }else if($v['status'] == 3){
                    $list[$k]['desc'] = "未激活";
                }else if($v['status'] == 1){
                    $list[$k]['desc'] = "已过期";
                }else{
                    $list[$k]['desc'] = "未激活";
                }
                // 机器人状态识别 1-已过期（未激活） 3-未激活  2-工作中
                $list[$k]['status'] = $v['status'];
                
                // 是否赠送机器人
                $list[$k]['sta_zs'] = $mining_info['sta_zs'];
                
                // 状态
                $list[$k]['is_seller'] = $v['is_seller'];
                
                // 矿机ID
                //$list[$k]['kjid'] = $v['kji_id'];
            }
        }
        
        echo json_encode(array('status'=>1,'info'=>$list,'message'=> "获取成功"));exit;
        
	}
	
	
	// 激活机器人
	public function actrobots() {
	    $userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok,level_tuandui')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      
        
        $id = $_POST['kjid'];
        
        // 激活所需金额
        $info = M('MiningList')->where(['id' => $id])->find();
        if($info['is_seller'] == 1) {
            echo json_encode(array('status'=>0,'info'=>[],'message'=> "出售待确认中,请勿重复操作"));exit;
        }
        if($info['status'] == 1){
            echo json_encode(array('status'=>0,'info'=>[],'message'=> "已过期"));exit;
        }
        $mining_info = M('Mining')->where(['id' => $info['kji_id']])->find();
        
    
        // 赠送机器人激活，免费
	    if($mining_info['id'] == 28) {
	        M('MiningList')->where(['id' => $id])->save(['status' => 2, 'act_time' => time()]);
	        // 第一次激活直接 发放收益
	        if($mining_info['act_time'] == ''){
	          //  fafangoneshouyi($userid, 27);
	        }
	        echo json_encode(array('status'=>1,'info'=>[],'message'=> "激活成功"));exit;
	    }

        // 用户拥有的金额
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        if($usercoin['usdt'] < $mining_info['start_price']) {
            echo json_encode(array('status'=>0,'message'=>"钱包余额不足，激活该机器人失败"));exit;
        }
        
        
        // 是否第一次激活【排除0号】
        $is_jihuo = M('MiningList')->where(['zengsong' => 1, 'userid' => $userid, 'status' => ['neq', 3]])->find();
         
        // 第一次激活，给上级返佣，
        if(!$is_jihuo) {
      
            // $bl = 20;
            
            // $fanyo = floor(($mining_info['price'] * $bl / 100) * 10000) / 10000;
            
            // $fanyo_log = [
            //     'amount' => $fanyo,
            //     'bl' => $bl,
            //     'uid' => $user['zt_ren'],
            //     'down_uid' => $userid,
            //     'kj_id' => $mining_info['id'],
            //     'kj_price' => $mining_info['price'],
            //     'create_time' => time(),
            //     'memo' => '机器人返佣',
            //     'level' => 0
            // ];
            
            // // 记录返佣日志
            // M('KjRebate')->add($fanyo_log);
            
            // M('UserCoin')->where('userid='.$user['zt_ren'])->setInc('usdt', $fanyo);
            
            // 根据激活金额，赠送机器人
        //     $p_user = M('User')->where(['id' => $user['zt_ren']])->find();
        //     // zengsong_ai($user['zt_ren'], $mining_info['start_price'],$p_user['zt_ren']);
            
        //     // 激活金额取值范围
        //     if($mining_info['start_price'] >= 30 && $mining_info['start_price'] < 100) {
        //         // 1个NO.1
        //         $code = '';
        //         $code2 = '';
        // 		$code = $this->random_str(15);
        // 		$code2 = substr(md5($userid.$code.time()),8,15);
        		
        // 		$kj_arr = M('Mining')->where(['id' => 22])->find();
        // 		$time_dq=time()+$kj_arr['gq_day']*86400;
		      //  $time_dq_h=time()+$kj_arr['h_num']*3600;
        		
        //         M('MiningList')->add(array('userid'=>$user['zt_ren'],'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$p_user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'],'zengsong' => 3));
        //     } else if($mining_info['start_price'] >= 100 && $mining_info['start_price'] < 500) {
        //         // 1个NO.2
        //         $code = '';
        //         $code2 = '';
        // 		$code = $this->random_str(15);
        // 		$code2 = substr(md5($userid.$code.time()),8,15);
        		
        // 		$kj_arr = M('Mining')->where(['id' => 23])->find();
        // 		$time_dq=time()+$kj_arr['gq_day']*86400;
		      //  $time_dq_h=time()+$kj_arr['h_num']*3600;
        		
        //         M('MiningList')->add(array('userid'=>$user['zt_ren'],'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$p_user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'],'zengsong' => 3));
                
        //     } else if($mining_info['start_price'] >= 500 && $mining_info['start_price'] < 2000) {
        //         // 3个NO.2
        // 		$kj_arr = M('Mining')->where(['id' => 23])->find();
        // 		$time_dq=time()+$kj_arr['gq_day']*86400;
		      //  $time_dq_h=time()+$kj_arr['h_num']*3600;
		        
		      //  for($i=0; $i < 3;$i ++) {
		      //      $code = '';
		      //      $code2 = '';
        //     		$code = $this->random_str(15);
        //     		$code2 = substr(md5($userid.$code.time()),8,15);
		      //      M('MiningList')->add(array('userid'=>$user['zt_ren'],'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$p_user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'],'zengsong' => 3));
		      //  }
        //     } else if($mining_info['start_price'] >= 2000 && $mining_info['start_price'] < 10000) {
        //         // 5个NO.2
        // 		$kj_arr = M('Mining')->where(['id' => 23])->find();
        // 		$time_dq=time()+$kj_arr['gq_day']*86400;
		      //  $time_dq_h=time()+$kj_arr['h_num']*3600;
		        
		      //  for($i=0; $i < 5;$i ++) {
		      //      $code = '';
		      //      $code2 = '';
        //     		$code = $this->random_str(15);
        //     		$code2 = substr(md5($userid.$code.time()),8,15);
		      //      M('MiningList')->add(array('userid'=>$user['zt_ren'],'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$p_user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'],'zengsong' => 3));
		      //  }
        //     } else if($mining_info['start_price'] >= 10000) {
        //         // 2个NO.3
        // 		$kj_arr = M('Mining')->where(['id' => 24])->find();
        // 		$time_dq=time()+$kj_arr['gq_day']*86400;
		      //  $time_dq_h=time()+$kj_arr['h_num']*3600;
		        
		      //  for($i=0; $i < 2;$i ++) {
		      //      $code = '';
		      //      $code2 = '';
        //     		$code = $this->random_str(15);
        //     		$code2 = substr(md5($userid.$code.time()),8,15);
		      //      M('MiningList')->add(array('userid'=>$user['zt_ren'],'coin'=>'usdt','status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$p_user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'], 'code' => $code2, 'jihuo' => $kj_arr['start_price'],'zengsong' => 3));
		      //  }
        //     }
        }
        
      
        // 扣除金额，并激活
        M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
       
        M('MiningList')->where(['id' => $id])->save(['status' => 2,'act_time' => time()]);
        
        // 消费记录
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$id,'addtime'=>time(),'protype'=>19,'status'=>1));
        
	    echo json_encode(array('status'=>1,'info'=>[],'message'=> "激活成功"));exit;
        
	}
	
	// 赠送给会员
	public function giverobots() {
	    
	    $userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"未经授权"));exit;
        }
        
        $mobile = $_POST['mobile'];
        $id = $_POST['kjid'];
        $ml_info = M('MiningList')->where(['id' => $id])->find();
        if($ml_info['kji_id'] == 28){
            echo json_encode(array('status'=>0,'info'=>"Experience robots cannot be given away"));exit;
        }
        // 是否存在该会员
        $user_info = M('User')->where(['username' => $mobile])->find();
        if(!$user_info) {
            echo json_encode(array('status'=>0,'info'=>"账号不存在"));exit;
        }
        
        M('MiningList')->where(['id' => $id])->save(['userid' => $user_info['id']]);
	    
	    echo json_encode(array('status'=>1,'info'=>[],'message'=> "出购/赠送成功"));exit;
	}
	
	// 出售给会员
	public function sellerrobots() {
	  //  echo json_encode(array('status'=>0,'info'=>"Service maintenance"));exit;
	    $userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
        if($user['paypassword'] != $_POST['paypasswd']){
            echo json_encode(array('status'=>0,'message'=>"交易密码不正确"));exit;
        }
        $mobile = $_POST['mobile'];
        $id = $_POST['kjid'];
        $seller_amount = $_POST['amount'];
        
        $ml_info = M('MiningList')->where(['id' => $id])->find();
        
        if($ml_info['is_seller'] == 1) {
            echo json_encode(array('status'=>0,'message'=>[],'message'=> "出售待确认中,请勿重复操作"));exit;
        }
        if($ml_info['kji_id'] == 28){
            echo json_encode(array('status'=>0,'message'=>"Experience robots cannot be given away"));exit;
        }
        $mining_info = M('Mining')->where(['id' => $ml_info['kji_id']])->find();
        if($mining_info['price'] < $seller_amount){
             echo json_encode(array('status'=>0,'message'=>"出售价格不能超过机器人价格"));exit;
        }
        // 是否存在该会员
        $user_info = M('User')->where(['username' => $mobile])->find();
        if(!$user_info) {
            echo json_encode(array('status'=>0,'message'=>"账号不存在"));exit;
        }
        if($user_info['id'] == $userid){
            echo json_encode(array('status'=>0,'message'=>"Cannot sell to oneself"));exit;
        }
        // M('MiningList')->where(['id' => $id])->save(['userid' => $user_info['id']]);
        if($seller_amount == 0){
            $content = "向你赠送一台机器人，待确认";
        }else{
             $content = "向你出售一台机器人，待确认";
        }
        // 生成出售消息列表
        $data = [
            'uid' => $user_info['id'],
            'type' => 1,
            'content' => $content,
            'seller_id' => $userid,
            'create_time' => time(),
            'kjid' => $id,
            'seller_amount' =>$seller_amount,
        ];
        M('Message')->add($data);
        
        M('MiningList')->where(['id' => $id])->save(['is_seller' => 1]);
	    // 出售待确认中 
	    echo json_encode(array('status'=>1,'message'=>[],'message'=> "Sale pending confirmation"));exit;
	}
	
	// 确认购买机器人
	public function confirm() {
	    $userid=userid();
	    if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
        
        $id = $_POST['id'];
        
        $info = M('Message')->where(['id' => $id])->find();
        
        $mining_info = M('Mining')->where(['id' => $info['kjid']])->find();
        
        // 扣除我的余额
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        if($usercoin['usdt'] < $info['seller_amount']) {
            echo json_encode(array('status'=>0,'info'=>"您的账户余额不足"));exit;
        }
        $data = [
            'uid' =>$info['seller_id'],
            'type' => 0,
            'content' => "你出售的机器人对方已接受,出售所得已打款到您账户,请查收。",
            'seller_id' =>  '',
            'create_time' => time(),
            'kjid' => '',
            'seller_amount' =>0,
        ];
        M('Message')->add($data);
        // 扣除金额，并激活
        M('UserCoin')->where('userid='.$info['seller_id'])->setInc('usdt', $info['seller_amount']);
        M('UserCoin')->where('userid='.$userid)->setDec('usdt', $info['seller_amount']);
        M('MiningList')->where(['id' => $info['kjid']])->save(['userid' => $info['uid'], 'sta_zs' => 2,'zengsong' => 3, 'is_seller' => 0]);
        // M('MiningList')->where(['id' => $info['kjid']])->save(['sta_zs' => 2]);
        // M('MiningList')->where(['id' => $info['kjid']])->save(['zengsong' => 2]);
        M('Message')->where(['id' => $id])->save(['status' => 1]);
        
        // 消费记录
        M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$info['seller_amount'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$info['seller_amount']),'type'=>0,'name'=>'userconsumption','remark'=>'Buying a Robot'.$mining_info['name'],'protypemas'=>'消费记录','kji_id'=>$info['kjid'],'addtime'=>time(),'protype'=>19,'status'=>1));

        
        $usercoin2=M('UserCoin')->where('userid='.$info['seller_id'])->find();
        M('Finance')->add(array('userid'=>$info['seller_id'],'coin'=>'usdt','coinname'=>'USDT','fee'=>$info['seller_amount'],'num'=>$usercoin2['usdt'],'mum'=>($usercoin2['usdt']+$info['seller_amount']),'type'=>0,'name'=>'usersellerconsumption','remark'=>'Seller a Robot'.$mining_info['name'],'protypemas'=>'消费记录','kji_id'=>$info['kjid'],'addtime'=>time(),'protype'=>19,'status'=>1));
        
        echo json_encode(array('status'=>1,'info'=>[],'message'=> "操作成功"));exit;
	}
	
	
	// 拒绝购买机器人
	public function refuse() {
	    $userid=userid();
	    if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
        
        $id = $_POST['id'];
        
        //M('Message')->where(['id' => $id])->delete();
        M('Message')->where(['id' => $id])->save(['status' => 2]);
        $msg = M('Message')->where(['id' => $id])->find();
        $data = [
            'uid' =>$msg['seller_id'],
            'type' => 0,
            'content' => "你出售的机器人对方已拒绝接受",
            'seller_id' =>  '',
            'create_time' => time(),
            'kjid' => '',
            'seller_amount' =>0,
        ];
        M('Message')->add($data);
        M('MiningList')->where(['id' => $msg['kjid']])->save(['is_seller' => 0]);
        echo json_encode(array('status'=>1,'info'=>[],'message'=> "操作成功"));exit;
	}
	
	// 暂停 / 继续
	public function stop() {
	    $userid=userid();
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'message'=>"未经授权"));exit;
        }
        
        $id = $_POST['kjid'];
        
        $min_info = M('MiningList')->where(['id' => $id])->find();
        $mining_info = M('Mining')->where(['id' => $min_info['kji_id']])->find();
        
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
      
        // 当前状态
        if($min_info['status'] == 4) {
            // 赠送机器人激活，免费
    	    if($mining_info['sta_zs'] == 1) {
    	        M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 2, 'act_time' => time()]);
    	        
    	        echo json_encode(array('status'=>1,'info'=>[],'message'=> "激活成功"));exit;
    	    }
            
            
            // 继续，扣除所需费用
            
    		 if($usercoin['usdt']<$min_info['num_usdt']){
    			echo json_encode(array('status'=>0,'message'=>"账户余额不足,无法激活"));exit;
    		}
    		
    		// 扣除金额，并激活
            M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
            M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 2, 'act_time' => time()]);
        
            // 消费记录
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$min_info['kji_id'],'addtime'=>time(),'protype'=>19,'status'=>1));
            
        } else if($min_info['status'] == 2) {
            
            // 赠送机器人激活，免费
    	    if($mining_info['sta_zs'] == 1) {
    	        M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 4, 'stop_time' => time()]);
    	        
    	        echo json_encode(array('status'=>1,'info'=>[],'message'=> "操作成功"));exit;
    	    }
            
            M('UserCoin')->where('userid='.$userid)->setInc('usdt', $mining_info['start_price']);
            M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 4, 'stop_time' => time()]);
            
            // 暂停，返还费用
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']+$mining_info['start_price']),'type'=>1,'name'=>'returnconsumption','remark'=>'机器人做单返还','protypemas'=>'消费记录','kji_id'=>$min_info['kji_id'],'addtime'=>time(),'protype'=>19,'status'=>1));
            
        }
        
        echo json_encode(array('status'=>1,'info'=>[],'message'=> "操作成功"));exit;
        
	}
    
    
     // 收益结算[每5分钟结算一次]
    public function my_earnings() {
        
        //$count = M('MiningList')->where(['status' => 2,'userid'=>65480])->count();
        echo '开始时间'.date('Y-m-d H:i:s');
        echo "<br>";
        // 币种行情
        $bi_list = ['BTC','BCH','DOGE','EOS','ETC','ETH','FIL','LTC','XCH','ZEC'];
        
            $index = 0;
      
         //   $map['kji_id'] = array('NEQ','27');
            $map['status'] = 2;
            $list = M('MiningList')->where($map)->field('kji_id,id,userid,zt_ren')->select();
          
            foreach($list as $k => &$v) {
                $min_info = M('Mining')->where(['id' => $v['kji_id']])->field('h_cbi,h_cbi2')->find();
                
                // 是否到期
                // 已运行时间
               // 过期了 按照过期时间来暂停机器
                if($v['time_zx'] >  time()) {
                    //M('MiningList')->where(['id' => $v['id']])->save(['status' => 1]);
                    //echo $v['id']."暂停了机器";
                   // continue;
                }
                $amount = 0;
                $key = 0;
                
                // 波动取值
                if ($min_info['h_cbi'] <= $min_info['h_cbi2']) {
                    $numMax = $min_info['h_cbi2'];
                    $numMin = $min_info['h_cbi'];
                } else {
                    $numMax = $min_info['h_cbi'];
                    $numMin = $min_info['h_cbi2'];
                }
                /**
                 * 生成$numMin和$numMax之间的随机浮点数
                 */
                $rand = $numMin + mt_rand() / mt_getrandmax() * ($numMax - $numMin);
                
                $amount = floor(($rand / (24)) * 1000000) / 1000000;
               
                $key = array_rand($bi_list);
                
                // 增加日志
    			$log = [
    				'uid' => $v['userid'],
    				'mill_id' => $v['kji_id'],
    				'create_time' => time() - rand(1, 60),
    				'amount' => $amount,
    				'memo' => $bi_list[$key],
    				'type' => 0,
    				'kji_id' => $v['id']
    			];
              //  echo "执行次数".$index."机器人id:".$v['id']."用户id".$v['userid']."金额：".$amount;
             //   echo "<br>";
                $index++;
    			$ret = M('EarningsLog')->add($log);
    		
    			
    			// 增加财务记录
    				// $cw_log = [
    				// 	'userid'=>$v['userid'],
    				// 	'type'=>1,
    				// 	'coin'=>'usdt',
    				// 	'coinname'=>'usdt',
    				// 	'name'=>'day_income',
    				// 	'nameid'=>$v['id'],
    				// 	'kji_id'=>$v['kji_id'],
    				// 	'kjis_id'=>$v['id'],
    				// 	'fee'=>$amount,
    				// 	'addtime'=>time(),
    				// 	'protype'=>6,
    				// 	'protypemas'=>'',
    				// 	'remark'=>'机器人收益发放',
    				// 	'zt_ren'=>$v['zt_ren'],
    				// 	'status'=>2
    				// ];
    				// M('Finance')->add($cw_log);
    				M('userCoin')->where('userid='.$v['userid'])->setInc('usdt', $amount);
    			    
    				M('MiningList')->where(['id' => $v['id']])->setInc(['num_zx', 1]);
            }
        
        
        echo "执行了".$index.'成功'. date('Y-m-d H:i:s');
        
       // $list = M('MiningList')->where(['status' => 2])->select();
        
    }
    
    // 收益结算[负数收益]
    public function my_earnings_fu() {
        echo '开始时间'.date('Y-m-d H:i:s');
        exit;
        echo "<br>";
        $list = M('MiningList')->where(['status' => 2])->limit(10000)->order('rand()')->select();
       
        // 币种行情
        $bi_list = ['BTC','BCH','DOGE','EOS','ETC','ETH','FIL','LTC','XCH','ZEC'];
        
        foreach($list as $k => &$v) {
            $min_info = M('Mining')->where(['id' => $v['kji_id']])->find();
              if($v['time_zx'] >  time()) {
                    //M('MiningList')->where(['id' => $v['id']])->save(['status' => 1]);
                    //echo $v['id']."暂停了机器";
                    continue;
                }
            $amount = 0;
            $key = 0;
            $amount = floor(($min_info['h_cbi'] / (24 * 12)) * 1000000) / 1000000;
            $key = array_rand($bi_list);
            
            // 增加日志
			$log = [
				'uid' => $v['userid'],
				'mill_id' => $v['kji_id'],
				'create_time' => time() - rand(1, 60),
				'amount' => '-'.$amount,
				'memo' => $bi_list[$key],
				'type' => 1,
				'kji_id' => $v['id']
			];

			$ret = M('EarningsLog')->add($log);
			if($ret){
			//    M('userCoin')->where('userid='.$v['userid'])->setDec('usdt', $amount);
			}
        }
        echo "执行了".$index.'成功'. date('Y-m-d H:i:s');
        
    }
     // 代理
   public function agent() {
       echo '暂停使用分佣';
       exit;
        $bt=time();
          $beginYesterday=strtotime(date('Y-m-d')." 00:00:00");
       
        
        $endYesterday = $beginYesterday-24*60*60;
        // die;
        // // 获取昨日起始时间
        // $beginYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'))-12*60*60;
        // $endYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'))+12*60*60-1;
     
        
        $list = M('MiningList')->where(['status' => 2, 'zengsong' => 1])->field('id,userid')->select();
        
       
        echo '开始时间'.date('Y-m-d H:i:s');
        echo "<br>";
        // 根据每日收益计算代理等级【3代】
        foreach($list as $k => &$v) {
            
            // 我的今日收益
            $jisuan=M('EarningsLog')->where(['type'=>0,'kji_id' => $v['id'],'uid' => $v['userid'], 'create_time' => ['between', [ $endYesterday,$beginYesterday]]])->sum("amount");
            
           
           
             
            $amount = floor($jisuan * 10000) / 10000;
            
            if($amount <= 0) {
                continue;  
            }
  
            // 我的总激活
            $jihuo = M('MiningList')->where(['userid' => $v['userid'],'status' => 2])->sum('jihuo');
            
            // 我的上级
            $user_info = [];
            $user_info = M('User')->where(['id' => $v['userid']])->field('zt_ren')->find();

            // 我的上上级
            $puser_info = M('User')->where(['id' => $user_info['zt_ren']])->field('zt_ren')->find();
            
            // 我的上上上级
            $ppuser_info = M('User')->where(['id' => $puser_info['zt_ren']])->field('zt_ren')->find();
            
            // 我的上级的激活总额
            $u_jihuo = M('MiningList')->where(['userid' => $user_info['zt_ren'],'status' => 2])->sum('jihuo');
            
            // 我的上上级激活总额
            $p_jihuo = M('MiningList')->where(['userid' => $puser_info['zt_ren'],'status' => 2])->sum('jihuo'); 
            
            // 我的上上上级激活总额
            $pp_jihuo = M('MiningList')->where(['userid' => $ppuser_info['zt_ren'],'status' => 2])->sum('jihuo'); 
            
            // 上级是否可获得代理奖励
            
            $config = M('config')->where('id=1')->find();
           // if($u_jihuo >= 0) {
                echo '我的上级的激活总额'.$u_jihuo;
                $bl = $config['yiji_fee'];
                if($user_info['zt_ren']){
                    // 日志以及返佣
                    $u_amount = floor($amount * $bl / 100 * 10000) / 10000;
                    $data = [
                        'amount' => $u_amount,
                        'bl' => $bl,
                        'uid' => $user_info['zt_ren'],
                        'down_uid' => $v['userid'],
                        'kj_id' => $v['kji_id'],
                        'kj_price' => $amount,
                        'create_time' => time(),
                        'memo' => 'LV1佣金',
                        'level' => 1
                    ];
                    M('TeamRebate')->add($data);
                    M('UserCoin')->where('userid='.$user_info['zt_ren'])->setInc('usdt', $u_amount);
                    
                     echo $u_amount;
                }
                
          //  }
            
            // 上上级是否可获得代理奖励
            //if($p_jihuo > 0) {
                $p_bl = $config['erji_fee'];
                
                if($puser_info['zt_ren']){
                     // 日志以及返佣
                    $p_amount = floor($amount * $p_bl / 100 * 1000000) / 1000000;
                    $data1 = [
                        'amount' => $p_amount,
                        'bl' => $p_bl,
                        'uid' => $puser_info['zt_ren'],
                        'down_uid' => $v['userid'],
                        'kj_id' => $v['kji_id'],
                        'kj_price' => $amount,
                        'create_time' => time(),
                        'memo' => 'LV2佣金',
                        'level' => 2
                    ];
                    M('TeamRebate')->add($data1);
                    M('UserCoin')->where('userid='.$puser_info['zt_ren'])->setInc('usdt', $p_amount);
                }
               
           // }
            
            // 上上上级是否可获得代理奖励
           // if($pp_jihuo > 0) {
                $pp_bl =$config['sanji_fee'];
                if($ppuser_info['zt_ren']){
                    // 日志以及返佣
                $pp_amount = floor($amount * $pp_bl / 100 * 1000000) / 1000000;
                $data2 = [
                    'amount' => $pp_amount,
                    'bl' => $pp_bl,
                    'uid' => $ppuser_info['zt_ren'],
                    'down_uid' => $v['userid'],
                    'kj_id' => $v['kji_id'],
                    'kj_price' => $amount,
                    'create_time' => time(),
                    'memo' => 'LV3佣金',
                    'level' => 3
                ];
                M('TeamRebate')->add($data2);
                M('UserCoin')->where('userid='.$ppuser_info['zt_ren'])->setInc('usdt', $pp_amount);
                }    
                
                
            //}
            
            echo "<br>";
 
        }
        
         echo "执行了".count($list).'成功'. date('Y-m-d H:i:s');
        
        
    }
    // 收益天数变更
    public function earnings_send() {
        die();
        // 获取昨日起始时间
        // $beginYesterday=mktime(0,0,0,date('m'),date('d')-1,date('Y'));
        // $endYesterday=mktime(0,0,0,date('m'),date('d'),date('Y'))-1;
        
        M('MiningList')->where(['status' => 2, 'num' => ['lt', 30]])->setInc('num', 1);
        M('MiningList')->where(['num' => 30])->save(['status' => 1]);

    }
    
    
    // 获取我的收益接口
    public function getearnings() {
      //  var_dump($_GET);die;
        $userid=userid();
        
       // $userid = $_GET['userid'];
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"请先登录[1]"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"请先登录[2]"));exit;
        }
        
        $page = $_POST['page'] ?: 1;
       
       //$page = $_GET['page'] ?: 1;
        
        $list = M('EarningsLog')->where(['uid' => $userid])->order('create_time desc')->page($page.',20')->select();
        
        $data = [];
        $www = $_SERVER['SERVER_NAME'];
        foreach ($list as $k => &$v) {
            $data[$k]['add_time'] = date('Y-m-d H:i:s', $v['create_time']);
            $data[$k]['name'] = $v['memo'];
            $data[$k]['amount'] = $v['amount'];
            $data[$k]['img'] = 'http://'.$www.'/Upload/iconcoin/'.$v['memo'].'.png';
            $data[$k]['mill_id'] = $v['kji_id'];
        }
        
        echo json_encode(array('status'=>1,'info'=>$data,'message'=> "操作成功"));exit;
    }
    
   
    
    // 获取我的代理接口
    public function getagent() {
      //  var_dump($_GET);die;
        $userid=userid();
        
       // $userid = $_GET['userid'];
      	if(!is_numeric($userid)){
          	echo json_encode(array('status'=>0,'info'=>"请先登录[1]"));exit;
        }
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	echo json_encode(array('status'=>0,'info'=>"请先登录[2]"));exit;
        }
        
        $page = $_POST['page'] ?: 1;
       

        $type = $_POST['type'];
       
        $condition = [
           'uid' => $userid
        ];
       
        $condition['level'] = $type;
        
        
        $list = M('TeamRebate')->where($condition)->order('create_time desc')->page($page.',20')->select();
        
        $data = [];
        foreach ($list as $k => &$v) {
            $data[$k]['add_time'] = date('Y-m-d H:i:s', $v['create_time']);
            $data[$k]['memo'] = $v['memo'];
            $data[$k]['amount'] = $v['amount'];
            $data[$k]['level'] = $v['level'];
        }
        
        echo json_encode(array('status'=>1,'info'=>$data,'message'=> "操作成功"));exit;
    }
    
     public function exe_earnings($nums,$nume) {
        
     
        //$count = M('MiningList')->where(['status' => 2,'userid'=>65480])->count();
        echo '开始时间'.date('Y-m-d H:i:s');
        echo "<br>";
        // 币种行情
        $bi_list = ['BTC','BCH','DOGE','EOS','ETC','ETH','FIL','LTC','XCH','ZEC'];
        
            $index = 0;
            $list = M('MiningList')->where('status=2')->field('kji_id,id,userid,zt_ren,time_dq,num_usdt_zong,num_zx')->select();

            foreach($list as $k => &$v) {
                $user = M('User')->where(['id' => $v['userid']])->field('id,level_user')->find();
                $level = M('Level_user')->where(['id' => $user['level_user']])->field('time_xg')->find();
                
                
                $amount = $v['num_usdt_zong'] * $level['time_xg'] / 100;
                
                // 增加日志
    			$log = [
    				'uid' => $v['userid'],
    				'mill_id' => $v['id'],
    				'create_time' => time() - rand(1, 60),
    				'amount' => $amount,
    				'memo' => 'usd',
    				'type' => 0,
    				'kji_id' => $v['id']
    			];

                $index++;
    			$ret = M('EarningsLog')->add($log);

    				M('userCoin')->where('userid='.$v['userid'])->setInc('cny', $amount);
    				M('userCoin')->where('userid='.$v['userid'])->setInc('usdt', $amount);
    				
    				M('MiningList')->where(['id' => $v['id']])->save(['status' => 3,'num_zx' => $v['num_zx'] + 1]);
            }
        
        
        echo "执行了".$index.'成功'. date('Y-m-d H:i:s');
        
       // $list = M('MiningList')->where(['status' => 2])->select();
        
    }
    
    // 测试运行收益时长
     public function exe_earnings_test() {
        
        //$count = M('MiningList')->where(['status' => 2,'userid'=>65480])->count();
        echo '开始时间'.date('Y-m-d H:i:s');
        echo "<br>";
        // 币种行情
        $bi_list = ['BTC','BCH','DOGE','EOS','ETC','ETH','FIL','LTC','XCH','ZEC'];
        
            $index = 0;
      
         //   $map['kji_id'] = array('NEQ','27');
            $map['status'] = 2;
          //  $map['id'] = array(array('ELT',$nume),array('EGT',$nums),'and'); 
            $list = M('MiningList')->where($map)->field('kji_id,id,userid,zt_ren,time_zx')->select();

            foreach($list as $k => &$v) {
                $min_info = M('Mining')->where(['id' => $v['kji_id']])->field('h_cbi,h_cbi2')->find();
                
                // 是否到期
                // 已运行时间
               // 过期了 按照过期时间来暂停机器
                if($v['time_zx'] >  time()) {
                    M('MiningList')->where(['id' => $v['id']])->save(['status' => 1]);
                    echo $v['id']."暂停了机器";
                    continue;
                }
                $amount = 0;
                $key = 0;
                
                // 波动取值
                if ($min_info['h_cbi'] <= $min_info['h_cbi2']) {
                    $numMax = $min_info['h_cbi2'];
                    $numMin = $min_info['h_cbi'];
                } else {
                    $numMax = $min_info['h_cbi'];
                    $numMin = $min_info['h_cbi2'];
                }
                /**
                 * 生成$numMin和$numMax之间的随机浮点数
                 */
                $rand = $numMin + mt_rand() / mt_getrandmax() * ($numMax - $numMin);
                
                $amount = floor(($rand / (24)) * 1000000) / 1000000;
               
                $key = array_rand($bi_list);
                
                // 增加日志
    			$log = [
    				'uid' => $v['userid'],
    				'mill_id' => $v['kji_id'],
    				'create_time' => time() - rand(1, 60),
    				'amount' => $amount,
    				'memo' => $bi_list[$key],
    				'type' => 0,
    				'kji_id' => $v['id']
    			];
              //  echo "执行次数".$index."机器人id:".$v['id']."用户id".$v['userid']."金额：".$amount;
             //   echo "<br>";
                $index++;
    			$ret = M('EarningsLog')->add($log);
    	
            }
        
        
        echo "执行了".$index.'成功'. date('Y-m-d H:i:s');
        
       // $list = M('MiningList')->where(['status' => 2])->select();
        
    }

}
?>
