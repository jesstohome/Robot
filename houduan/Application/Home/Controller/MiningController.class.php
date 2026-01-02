<?php
namespace Home\Controller;

class MiningController extends HomeController{

	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('test','answer','xch_info','tuijian','buy_ajax','mill_sy','mill_mysx','mill_lingqu_rifanyong','mill_start_rifanyong','shiming_tuandui','mill_mysx_fanyong','mill_start','generalize_list','mill_lingqu','mill_earnings','mill_my','mill_my1','mill_my2','level_user_gx','mill_mas','mill_buy_mas','mill_shop');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error(L("非法操作！"));
		}
	}
	
	public function answer()  {
	    $res = M('answer')->select();
	    $this->success($res);
	    
	}

	//单矿机列表
	public function generalize_list(){
    	$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$page=$_GET['page'];
      	if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$type_sql='and id=0';
		}else{
			$type_sql=' and kjis_id='.$id;
		}
		$pages=($page-1)*10;
		$list = M('Finance')->field('fee,addtime')->where('protype=6 and userid='.$userid.$type_sql)->order('id desc')->limit($pages,10)->select();
      	if(empty($list)){
          	echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
        }
        foreach($list as $n=>$var){
        	$list[$n]['addtime']=date("Y.m.d H:i:s",$var['addtime']);
        	$list[$n]['fee']=$var['fee']*1;
        }
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}
	//累计收益
	public function mill_sy(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}

	//	$total = M('EarningsLog')->where(['uid' => $userid])->sum('amount');
		$total = M('Finance')->where(['protype' => ['in', [19,21]], 'userid' => $userid])->sum('fee');

//		$user=M('User')->field('kj_sy')->where('id='.$userid)->find();
//		if(empty($user)){
//			$this->error('请先登录');
//		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','kj_sy'=>($total*1)));exit();
	}

	//收益详情
	public function mill_mas(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$dqtime=strtotime(date("Ymd",time()));
		$user=M('User')->field('yeji_zishen,kuangji_sy,kuangji_sy_time,kuangji_sy_zong')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		if($user['kuangji_sy_time']<$dqtime){
			$user['kuangji_sy']=0;
		}
		$user['yeji_zishen']=$user['yeji_zishen']*1;
		$user['kuangji_sy']=$user['kuangji_sy']*1;
		$user['kuangji_sy_zong']=$user['kuangji_sy_zong']*1;
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$user));exit();
	}

	//矿机详情
	public function mill_buy_mas(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$mining=M('Mining')->where('id='.$id)->find();
		if(empty($mining)){
			$this->error('参数错误');
		}
		$coin_arr=M('Coin')->field('img')->where("name='".$mining['coin']."'")->find();
		$mining['coin_img']='/Upload/coin/'.$coin_arr['img'];
		
		$c_day = $mining['yx_day'];
		if($c_day < 30) {
		    $c_day = 30;
		}
		
		$mining['chanliang']=floor($mining['price']*($mining['monthly_profits'] / 100)*($c_day / 30));
		$mining['price'] = $mining['price'];
		$user=M('UserCoin')->field($mining['coin'])->where('userid='.$userid)->find();
		$user['keyong']=$user[$mining['coin']];
		$mining['coin']=strtoupper($mining['coin']);
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$mining,'user'=>$user));exit();
	}

	// 推荐矿机
	public function tuijian() {
		$mining = M('Mining')->order('id desc')->find();
		return $this->success($mining);
	}
	
	// 设置
	public function xch_info() {
		$arr = M('Config')->where(array('id' => 1))->field('web_num,node_num,addr_num,xchday_num,xchhour_num,xch_total,coin_count')->find();
		return $this->success($arr);
	}

	//矿机列表
	public function mill_shop(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$user=M('User')->field('id,idstate')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
//		if($user['idstate']!=2){
//	        $this->error("请先实名认证");
//	    }
		$page=$_GET['page'];
      	if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$pages=($page-1)*10;
		$mining_list=M('Mining')->where('status=1 and sta_yc=1')->order('id asc')->limit($pages,10)->select();
		foreach ($mining_list as $n=>$var){
			$coin_arr=M('Coin')->field('img')->where("name='".$var['coin']."'")->find();
			$mining_list[$n]['coin_img']='/Upload/coin/'.$coin_arr['img'];
			$mining_list[$n]['coin']=strtoupper($var['coin']);
			$mining_list[$n]['price']=$var['price']*1;
			
			$c_day = $var['yx_day'];
			if($c_day < 30) {
			    $c_day = 30;
			}
			
			$mining_list[$n]['chanliang']= floor($var['price'] * ($var['monthly_profits'] / 100) * ($c_day / 30));
			$mining_list[$n]['idstate']=$user['idstate'];
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$mining_list));exit();
	}

	//购买矿机
	public function buy_ajax(){
      	$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
        //$this->error('系统维护请稍后再试');
      	$user = M('User')->field('id,username,zt_ren,mobile,invit,paypassword,ww_zs,kj_ok')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
		$kj_id=@$_POST['kj_id'];
		if(!is_numeric($kj_id)){
			$this->error("参数错误");
		}
		if($kj_id<=0){
			$this->error("参数错误");
		}
		if(cookie('buy_ajax')=='buy_ajax'){
			$this->error("请勿重复操作");
		}
		$kj_arr=M('Mining')->where('status=1 and id='.$kj_id)->find();
		if(empty($kj_arr)){
			$this->error("参数错误");
		}
		
		$num=$_POST['num'];
		
		if($kj_arr['yx_day'] == 15) {
		   // 是否已购买过15天的
    		$is_buy = M('MiningList')->where(['kji_id' => $kj_id, 'userid' => $userid])->count();
    		
    		if($is_buy || intval($is_buy) > 0 || $num > 1) {
    		    $this->error("限购一次，请不要重复购买！");
    		} 
		}
		

		$usdt_coin=$kj_arr['coin'];
		$usdt_coin_name=strtoupper($usdt_coin);

		$all_price = $_POST['all_price'];
		
		if($all_price < $kj_arr['price']) {
		    $this->error("不能低于起步价");
		}
		if(!preg_match("/^[1-9][0-9]*$/",$all_price)){
			$this->error("请输入正确的投入金额");
		}
		
		if($num==''){
			$this->error("请输入购买数量");
		}
		if(!preg_match("/^[1-9][0-9]*$/",$num)){
			$this->error("请输入正确的购买数量");
		}
		$paypassword=@$_POST['paypassword'];
		if($paypassword==''){
			$this->error("请输入交易密码");
		}
		if(md5($paypassword.$user['invit'])!=$user['paypassword']){
			$this->error("交易密码错误");
		}
// 		$user_zong=$kj_arr['price']*$num;
        $user_zong = $all_price;
		if($user_zong < 0){
			$this->error("总金额错误");
		}
		$usercoin=M('UserCoin')->where('userid='.$userid)->find();
		if($usercoin[$usdt_coin]<$user_zong){
			$this->error("账户".$usdt_coin_name."不足");
		}
// 		$kjshu_num=M('MiningList')->field('id')->where('status=2 and kji_id='.$kj_arr['id'].' and userid='.$userid)->count();
// 		if($kjshu_num>=$kj_arr['num_you']){
// 			$this->error($kj_arr['name']."最多拥有".$kj_arr['num_you'].'台');
// 		}
// 		if(($kjshu_num+$num)>$kj_arr['num_you']){
// 			$this->error($kj_arr['name']."最多拥有".$kj_arr['num_you'].'台');
// 		}
// 		$config=M("Config")->field('jyz_gm,sta_zsong')->where('id=1')->find();
// 		$zs_kli=$kj_arr['zs_kli']*$num;
// 		$zs_jyzhi=$kj_arr['zs_jyzhi']*$num;

		$time_dq=time()+$kj_arr['gq_day']*86400;
		$time_dq_h=time()+$kj_arr['h_num']*3600;

		$fanyong_num=$kj_arr['uti_bili']*$kj_arr['price'];
		$fanyong_day=bcmul($fanyong_num/$kj_arr['yx_day'],1000000)/1000000;
		$dq_dqtime=time()+$kj_arr['yx_day']*86400;

		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_ok'=>($user['kj_ok']+$num)));
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array($usdt_coin=>($usercoin[$usdt_coin]-$user_zong),'jyzhi'=>($usercoin['jyzhi']+$zs_jyzhi)));
			
			$mining_array=[];
			for($k=0;$k<$num;$k++){
				$mining_id = $mo->table('tw_mining_list')->add(array('userid'=>$userid,'coin'=>$kj_arr['coin'],'status'=>2,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_id,'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'],'zszt_kl'=>$zs_kli,'all_price' => $all_price));
				
				$mining_array[$k]['mining_id'] = $mining_id;
				$mining_array[$k]['userid'] = $userid;
				$mining_array[$k]['all_price'] = $all_price;
				$mining_array[$k]['kj_id'] = $kj_id;
				
				$rs[] = $mining_id;
			}
			if(check_arr($rs)) {
				$mo->commit();
				cookie('buy_ajax','buy_ajax',4);
				M('Finance')->add(array('userid'=>$userid,'coin'=>$usdt_coin,'coinname'=>$usdt_coin_name,'fee'=>$user_zong,'num'=>$usercoin[$usdt_coin],'mum'=>($usercoin[$usdt_coin]-$user_zong),'type'=>0,'name'=>'buy_ajax','remark'=>'购买资产包','protypemas'=>'购买资产包','kji_id'=>$kj_id,'addtime'=>time(),'protype'=>5,'status'=>1));

				// if($zs_jyzhi>0){
				// 	M('Finance')->add(array('userid'=>$userid,'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$zs_jyzhi,'num'=>$usercoin['jyzhi'],'mum'=>($usercoin['jyzhi']+$zs_jyzhi),'type'=>1,'name'=>'buy_ajax','remark'=>'购买资产包','protypemas'=>'购买资产包','kji_id'=>$kj_id,'czfee'=>$num,'addtime'=>time(),'protype'=>5,'status'=>1));
				// 	$this->level_user_gx($userid);
				// }
				if($user['zt_ren']>0){
				// 	if($fanyong_num>0){
				// 		for($k1=0;$k1<$num;$k1++){
				// 			M('MiningFanyong')->add(array('userid'=>$user['zt_ren'],'caozid'=>$userid,'status'=>2,'kji_id'=>$kj_id,'num_zong'=>$fanyong_num,'num_day'=>$fanyong_day,'time_add'=>time(),'time_zx'=>time(),'time_dq'=>$dq_dqtime,'num_zx_zong'=>$kj_arr['yx_day']));
				// 		}
				// 	}
				// 	if($zs_kli>0){
				// 		$redis = new \Redis();
				// 		$redis->connect('127.0.0.1', 6379);
				// 		M('User')->where(array('id' => $userid))->setInc('ww_zs',$zs_kli);
				// 		$this->shiming_tuandui($user['zt_ren'],$zs_kli,$userid,$kj_id,$num,$config['sta_zsong'],$redis);
				// 	}

					// 查询上级等级
					$parent_user = M('User')->where(['id' => $user['zt_ren']])->find();
				// 	switch ($parent_user['level_user'] - 1) {
				// 		case 0:
				// 			$bl = 5;
				// 			break;
				// 		case 1:
				// 			$bl = 6;
				// 			break;
				// 		case 2:
				// 			$bl = 7;
				// 			break;
				// 		case 3:
				// 			$bl = 8;
				// 			break;
				// 		case 4:
				// 			$bl = 9;
				// 			break;
				// 		case 5:
				// 			$bl = 10;
				// 			break;
				// 		default:
				// 			$bl = 0;
				// 	}
				
				    $p_count = M('MiningList')->where(['userid' => $parent_user['id'], 'status' => 2])->count();
				    
				    if($kj_arr['yx_day'] == 15) {
				        if($p_count > 0) {
				            // 为上级增加返佣(15天的)
				            $fan = floor($user_zong * ($kj_arr['monthly_profits'] / 100) * 30 / 100 * 10000) / 10000;
        					$data_log = [
        						'amount' => $fan,
        						'bl' => 30,
        						'uid' => $parent_user['id'],
        						'down_uid' => $user['id'],
        						'kj_id' => $kj_id,
        						'kj_price' => $user_zong,
        						'create_time' => time(),
        						'memo' => '冻结直推奖励'
        					];
        
        					M('KjRebate')->add($data_log);
        					M('UserCoin')->where(['userid' => $parent_user['id']])->setInc('usdtd', $fan);
				        }
				        $this->success('购买成功');
				    }
                    
                    if($p_count > 0) {
    					// 当前上级可获得的返佣数量
    					$fan = floor($user_zong * ($kj_arr['monthly_profits'] / 100) * ($kj_arr['yx_day'] / 30) * 30 / 100 * 10000) / 10000;
    					// var_dump($fan);die;
    					//$fan = floor((($user_zong * $bl) / 100)  * 10000 ) / 10000;
    
    					// 为上级增加返佣
    					$data_log = [
    						'amount' => $fan,
    						'bl' => 30,
    						'uid' => $parent_user['id'],
    						'down_uid' => $user['id'],
    						'kj_id' => $kj_id,
    						'kj_price' => $user_zong,
    						'create_time' => time(),
    						'memo' => '冻结直推奖励'
    					];
    
    					M('KjRebate')->add($data_log);
    					M('UserCoin')->where(['userid' => $parent_user['id']])->setInc('usdtd', $fan);
                    }
                    
					// 增加用户入金额
				 	M('User')->where('id='.$user['id'])->setInc('my_total', $user_zong);

				   // 增加团队金额
					//M('User')->where(['xq_ids' => ['like', '%'.$user['id'].',%']])->setInc('team_total', $user_zong);

					$list =M('User')->where(['xq_ids' => ['like', '%'.$user['id'].',%'],'my_total'=>['gt',0]])->order('id desc')->field('my_total,id')->select();
					foreach ($list as $key => $val) {
						$res =  M('User')->where(['id' => $val['id'], 'my_total' => ['gt', 0]])->setInc('team_total', $user_zong);
						// 添加统计日志
						foreach ($mining_array as $v) {
							$data = [
								'uid' => $val['id'],
								'amount' => $v['all_price'],
								'mining_id' => $v['mining_id'],
								'kj_id' => $v['kj_id'],
								'target_user_id' => $user['id'],
								'create_time' => time(),
							];
							M('total_amount_log')->add($data);
						}
					}
					
					// 团队升星
				 	self::_getMyteamLevel($user['id']);
				}
				$this->success('购买成功');
			}else {
				$mo->rollback();
				$this->error('购买失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('购买失败');
		}
	}
	
	public function test() {
	    self::_getMyteamLevel(3370);
	}
	
	// 团队入金
	private function _addTeamMoney($amount,$uid) {
	    $user = M('User')->where(['id' => $uid])->field('zt_ren')->find();
	    if(!$user || !$user['zt_ren']) return false;

	    M('User')->where(['id' => $user['zt_ren']])->setInc('team_total', $amount);
	    
	    self::_addTeamMoney($amount, $user['zt_ren']);
	}
	
	// 团队升星
	private function _getMyteamLevel($uid) {
	    // 我的所有上级
	     $all_up = M('User')->where(['xq_ids' => ['like', '%'.$uid.',%'], 'my_total' => ['gt', 0]])->order('id desc')->getField('id', true);
	     
	     foreach ($all_up as $k => &$v) {
	        $user = [];
	        $level = 0;
	        $user = M('User')->where(['id' => $v])->field('zt_ren,team_total,team_level')->find();
            
    		$level = self::_checkLevel($user['team_total'], $user['team_level'], $v);

    		switch($level) {
    		    case 1:
    		        $field = 'one_time';
    		        break;
    		    case 2:
    		        $field = 'two_time';
    		        break;
    		    case 3:
    		        $field = 'three_time';
    		        break;
    		    case 4:
    		        $field = 'four_time';
    		        break;
    		    case 5:
    		        $field = 'five_time';
    		        break;
    		}
            
            if($level > 0 && $level > $user['team_level']) {
                M('User')->where(['id' => $v])->save(['team_level' => $level, $field => time()]);
            }
	     }
	}
	
	
	private function _checkLevel($team_total, $level, $uid) {
	    // 等级升级条件 1星-团队入金 5万 
	    if($team_total < 50000) return 0;
	    
	    // 获取不同直推线下星级账户数
	    // 先查询直推
	    $down_ids = M('User')->where(['zt_ren' => $uid])->getField('id', true);
	    if(count($down_ids) <= 0) return 0;
	    
	    // 下级购买资产包数量
	    $down_count = M('User')->where(['my_total' => ['gt', 0], 'id' => ['in', $down_ids]])->count();
	    if($team_total < 100000  && $down_count >= 5) return 1;
	    
	    if($down_count < 5) return 0; // 如果直推不足5人有理财包，不升星
	    
	    if(count($down_ids) <= 1) return 0; // 一条线，不升星
	    
	    $les = [];
	    
	    $one = 0;
	    $two = 0;
	    $three = 0;
	    $four = 0;
	    $four_total = 0;
	    $three_total = 0;
	    $two_total = 0;
	    $one_total = 0;
	    
	    foreach($down_ids as $k => &$v) {
	        $user_info = [];
	        $user_info = M('User')->where(['id' => $v])->field('team_level')->find();
	        
	        if($user_info['team_level'] > 0) {
	            $les[$v]['lev'.$user_info['team_level']] += 1; 
	        }

	        $dow_user = M('User')->where(['id' => $v])->field('xq_ids')->find();
            $all_up_ids=explode(",",$dow_user['xq_ids']);
	       // $all_up_ids = self::_downNum([$v], []);
	        
	        foreach ($all_up_ids as $ke => &$va) {
	            $up_info = [];
	            $up_info =  M('User')->where(['id' => $va])->field('team_level')->find();
	            if($up_info['team_level'] > 0) {
	                $les[$v]['lev'.$up_info['team_level']] += 1; 
	            }
	        }
	        
	        // 4星人数
	        if(count($les[$v]['lev4']) > 0) {
	            $four += 1;  
	            $four_total += count($les[$v]['lev4']);
	        }
	        
	        // 3星人数
	        if(count($les[$v]['lev3']) > 0) {
	            $three += 1;  
	            $three_total += count($les[$v]['lev3']);
	        }
	        
	        // 2星人数
	        if(count($les[$v]['lev2']) > 0) {
	            $two += 1; 
	            $two_total += count($les[$v]['lev2']);
	        }
	        
	        // 1星人数
	        if(count($les[$v]['lev1']) > 0) {
	            $one += 1;
	            $one_total += count($les[$v]['lev1']);
	        }
	    }
	    
	    // 是否满足5星条件[不同线上，超过3个4星]
	    if($team_total >= 3000000 && $four > 1 && $four_total >= 3) {
	        return 5;
	    }
	    
	    // 是否满足4星条件[不同线上，超过3个34星]
	    if($team_total >= 800000 && $three > 1 && $three_total >= 2) {
	        return 4;
	    }
	    
	    // 是否满足3星条件[不同线上，超过3个2星]
	    if($team_total >= 400000 && $one > 1 && $one_total >= 3) {
	        return 3;
	    }
	    
	    // 是否满足2星条件[不同线上，超过3个1星]
	    if($team_total >= 100000 && $one > 1 && $one_total >= 2) {
	        return 2;
	    }
	    
	    // 是否满足1星条件[直推5个资产包]
	    if($team_total >= 50000 && $down_count >= 5) {
	        return 1;
	    }
	}
	
	/**
	 * 获取团队分红比例
	 * @param int $my_level 我的团队等级
	 * @param int $down_level 下级团队等级
	 * @param int $en 剩余可分红比例
	 * @return int|void
	 */
	private function _getRatio($my_level, $down_level, $en) {
		if($en <= 0) return 0;
		if($my_level < $down_level) return 0;
		if($my_level == $down_level) return 1;

		$bl = $my_level - $down_level;
		if($bl >= $en) return $en;
		return $bl;
	}


    //增加威望值 更新团队等级
//     public function shiming_tuandui($userid,$zs_kli,$caozid,$kj_id,$num,$sta_zsong,$redis){
//     	if(is_numeric($userid)){
// 			$user=M('User')->field('ww_td,ww_zs,ww_zt,ww_yx,zt_ren,level_tuandui')->where('id='.$userid)->find();
// 			if($user){

// 				M('Finance')->add(array('userid'=>$userid,'coin'=>'ww_td','caozid'=>$caozid,'coinname'=>'矿力','fee'=>$zs_kli,'num'=>$user['ww_td'],'mum'=>($user['ww_td']+$zs_kli),'type'=>1,'name'=>'buy_ajax','remark'=>'购买矿机','protypemas'=>'购买矿机','kji_id'=>$kj_id,'czfee'=>$num,'addtime'=>time(),'protype'=>5,'status'=>1));
// 				//更新一下大神矿力
// 					$idzt_s='0';
// 					$ww_yx=0;
// 					$zongww2=M()->query('SELECT id,ww_td,ww_zs FROM tw_user where zt_ren='.$userid.' ORDER BY ww_td+ww_zs desc limit 2');
// 					foreach($zongww2 as $n2=>$var2){
// 						$ww_yx+=$var2['ww_td']+$var2['ww_zs'];
// 						$idzt_s.=','.$var2['id'];
// 					}

// 					$ww_td=$user['ww_td']+$zs_kli;
// 					if($ww_td<=0){
// 						$ww_td=0;
// 					}
// 					$ww_zt=$ww_td-$ww_yx;
// 					if($ww_zt<=0){
// 						$ww_zt=0;
// 					}
// 					M('User')->where('id='.$userid)->save(array('ww_td'=>$ww_td,'ww_yx'=>$ww_yx,'time_xg'=>time()));
// 					$user=M('User')->field('ww_td,ww_zs,ww_zt,ww_yx,zt_ren,level_tuandui')->where('id='.$userid)->find();


// 				$ztren_num=M('User')->field('id')->where('zt_ren='.$userid.' and kj_ok>0')->count();
// 				if($ztren_num<1){
// 					$ztren_num=0;
// 				}

// 				$dqtd_level=$user['level_tuandui'];
// 				$level_tuandui=M('LevelTuandui')->field('id,zs_kj')->where('ww_zt<='.$user['ww_zt'].' and ww_td<='.$user['ww_td'].' and zt_ren<='.$ztren_num)->order('id desc')->find();
// 				if($level_tuandui){
// 					if($user['level_tuandui']!=$level_tuandui['id']){
// 						$dqtd_level=$level_tuandui['id'];
// 						$dqk_coin='uti_ztren_'.$userid;
// 						$shuju=$redis->hgetall($dqk_coin);
// 						$shuju['level_tuandui']=$level_tuandui['id'];
// 						$redis->hmset($dqk_coin,$shuju);
// 						M('User')->where('id='.$userid)->save(array('level_tuandui'=>$level_tuandui['id'],'time_xg'=>time()));
// 					}
// 				}
// 				if($sta_zsong>0){
// 					$dqtd_arr=M('LevelTuandui')->field('zs_kj,zt_ren')->where('id='.$dqtd_level)->find();
// 					if($dqtd_arr['zs_kj']>0){
// 						//查询
// 						//$ztren_num=M('User')->field('id')->where('zt_ren='.$userid.' and kj_ok>0')->count();
// 						//if($ztren_num>=$dqtd_arr['zt_ren']){
// 							$kj_arr=M('Mining')->field('id,price,h_num,gq_day')->where('status=1 and id='.$dqtd_arr['zs_kj'])->find();
// 							if($kj_arr){
// 								$zongsong=0;
// 								if($sta_zsong==1){
// 									//判断本级别是否赠送矿机
// 									$zongsong_ok=M('MiningList')->field('id')->where('userid='.$userid.' and sta_zs=1 and zs_level='.$dqtd_level)->count();
// 									if($zongsong_ok<1){
// 										$zongsong=1;
// 									}
// 								}else if($sta_zsong==2){
// 									//判断是否已经赠送矿机
// 									$zongsong_ok=M('MiningList')->field('id')->where('sta_zs=1 and userid='.$userid)->count();
// 									if($zongsong_ok<1){
// 										$zongsong=1;
// 									}
// 								}
// 								if($zongsong==1){
// 									$time_dq_h=time()+$kj_arr['h_num']*3600;
// 									$time_dq=time()+$kj_arr['gq_day']*86400;
// 									M('MiningList')->add(array('userid'=>$userid,'status'=>2,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'],'sta_zs'=>1,'zs_level'=>$dqtd_level));
// 								}
// 							}
// 						//}
// 					}
// 				}
// 				if($user['zt_ren']>0){
// 					$this->shiming_tuandui($user['zt_ren'],$zs_kli,$caozid,$kj_id,$num,$sta_zsong,$redis);
// 				}
// 			}
// 		}
//     }

	//更新个人等级
// 	public function level_user_gx($userid){
// 		//查询会员经验值
// 		//查询会员实名直推人数
// 		if(is_numeric($userid)){
// 			$usercoin=M('UserCoin')->field('jyzhi')->where('userid='.$userid)->find();
// 			$ztren_num=M('User')->field('id')->where('idstate=2 and zt_ren='.$userid)->count();
// 			if($ztren_num<=0){
// 				$ztren_num=0;
// 			}
// 			$level_user=M('LevelUser')->field('id')->where('empirical_num<='.$usercoin['jyzhi'].' and zt_ren<='.$ztren_num)->order('id desc')->find();
// 			if($level_user){
// 				M('User')->where('id='.$userid)->save(array('level_user'=>$level_user['id'],'time_xg'=>time()));
// 			}
// 		}
// 	}

	//去重的我的矿机列表
	public function mill_mysx(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
      	$user = M('User')->field('id,kj_sy')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
		$dqtime=strtotime(date("Ymd",time()));
		$dqtime_mt=$dqtime+86400;
		//查询未领取的记录
		$user['wlqu']=M('Finance')->field('fee')->where('status=2 and protype=6 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->sum('fee');
		echo json_encode(array('status'=>1,'info'=>'获取成功','user'=>$user));exit();
	}

	//去重的我的矿机列表
	public function mill_mysx_fanyong(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
      	$user = M('User')->field('id,kj_sy')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
		$dqtime=strtotime(date("Ymd",time()));
		$dqtime_mt=$dqtime+86400;
		//查询未领取的记录
		$user['wlqu']=M('KjRebate')->where(['uid' => $userid])->sum('amount');
		echo json_encode(array('status'=>1,'info'=>'获取成功','user'=>$user));exit();
	}

	//去重的我的矿机列表
	public function mill_my(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
      	$user = M('User')->field('id,kj_sy')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
        $total = M('EarningsLog')->where(['uid' => $userid])->sum('amount');
		$user['kj_sy'] = $total;
		$mining_list=M('MiningList')->distinct(true)->field('kji_id,all_price')->where('status=2 and userid='.$userid)->order('kji_id asc')->select();

		if(empty($mining_list)){
			echo json_encode(array('status'=>2,'info'=>'获取成功'));exit();
		}
		foreach($mining_list as $n=>$var){
			$mining=M('Mining')->field('id,name,h_cbi,h_num,img')->where('id='.$var['kji_id'])->find();
			$mining_list[$n]=$mining;
			$mining_list[$n]['num']=1;
			$mining_list[$n]['all_price']=$var['all_price'];
		}
		$dqtime=strtotime(date("Ymd",time()));
		$dqtime_mt=$dqtime+86400;
		//查询未领取的记录
		$user['wlqu']=M('Finance')->field('fee')->where('status=2 and protype=6 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->sum('fee');

		//$zjl=M('MiningList')->field('num_uti_zong')->where('status=2 and userid='.$userid)->sum('num_uti_zong');
		//$zjl2=M('MiningList')->field('num_uti')->where('status=2 and userid='.$userid)->sum('num_uti');
		//$user['wsf']=$zjl-$zjl2;

		echo json_encode(array('status'=>1,'info'=>'获取成功','mining_list'=>$mining_list,'user'=>$user));exit();
	}

	//我的当前矿机
	public function mill_my1(){
    	$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$page=$_GET['page'];
      	if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$type_sql='';
		}else{
			$type_sql=' and kji_id='.$id;
		}
		$dqtime=time();
		$pages=($page-1)*10;
		$list = M('MiningList')->where('time_dq>'.$dqtime.' and userid='.$userid.$type_sql)->order('id desc')->limit($pages,10)->select();
      	if(empty($list)){
          	echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
        }
        $yxzt=array('0'=>'暂停中','1'=>'运行中');
        foreach($list as $n=>$var){
        	$miningmas=M('Mining')->field('name,h_cbi,h_num,yx_day,monthly_profits')->where('id='.$var['kji_id'])->find();
        	$list[$n]['name']=$miningmas['name'];
        	$list[$n]['img']='/Upload/mining/'.$miningmas['img'];
        	$list[$n]['time_add']=date("Y.m.d H:i:s",$var['time_add']);
        	$list[$n]['time_dq']=date("Y.m.d H:i:s",$var['time_dq']);
        	
        	$tianshu = $miningmas['yx_day'];
        	if($tianshu < 30) {
        	    $tianshu = 30;
        	}
        	$list[$n]['chanliang']=(floor($var['all_price'] * $miningmas['monthly_profits'] / 100 * 10000) / 10000 * ($tianshu / 30)) + $var['all_price'];
   
        	if($var['num_zx']>=$miningmas['yx_day']){
        		$list[$n]['yz_zt']='运行天数过期';
        	}else{
        		$list[$n]['yz_zt']=$yxzt[$var['sta_syzx']];
        	}
        	$list[$n]['num_uti']=$var['all_price'];
        }
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}

	//我的到期矿机
	public function mill_my2(){
    	$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$page=$_GET['page'];
      	if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$type_sql='';
		}else{
			$type_sql=' and kji_id='.$id;
		}
		$dqtime=time();
		$pages=($page-1)*10;
		$list = M('MiningList')->where('time_dq<'.$dqtime.' and userid='.$userid.$type_sql)->order('id desc')->limit($pages,10)->select();
      	if(empty($list)){
          	echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
        }
        foreach($list as $n=>$var){
        	$miningmas=M('Mining')->field('name,h_cbi,h_num,yx_day')->where('id='.$var['kji_id'])->find();
        	$list[$n]['name']=$miningmas['name'];
        	$list[$n]['img']='/Upload/mining/'.$miningmas['img'];
        	$list[$n]['time_add']=date("Y.m.d H:i:s",$var['time_add']);
        	$list[$n]['time_dq']=date("Y.m.d H:i:s",$var['time_dq']);
        	$list[$n]['chanliang']=$miningmas['h_cbi']*$miningmas['h_num']*$miningmas['yx_day'];
        	$list[$n]['num_uti']=$var['all_price'];
        }
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}

	//我的收益记录
	public function mill_earnings(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$page=$_GET['page'];
      	if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$pages=($page-1)*10;
		$list = M('Finance')->field('fee,addtime,remark')->where(['protype' => ['in', [19,21]], 'userid' => $userid])->order('id desc')->limit($pages,10)->select();
      	if(empty($list)){
          	echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
        }
        foreach($list as $n=>$var){
        	$list[$n]['fee']=$var['fee']*1;
        	$list[$n]['addtime']=date("Y.m.d H:i:s",$var['addtime']);
        }
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}


	//矿机一键开启功能
	public function mill_start(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$user=M('User')->field('id')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$xztime=time();
		$dqtime=strtotime(date("Ymd",time()));
		$mining_list=M('MiningList')->where('status=2 and sta_sy=1 and time_lq<'.$dqtime.' and time_zx_day<'.$dqtime.' and time_dq>'.$xztime.' and sta_syzx=0 and userid='.$userid)->select();
		if(count($mining_list)<1){
			$this->error('暂无可开启矿机');
		}
        foreach ($mining_list as $n=>$var){
        	$zx_time=time()+($var['kj_h']*3600);
        	M('MiningList')->where('id='.$var['id'].' and userid='.$userid)->save(array('sta_syzx'=>1,'time_zx'=>$zx_time));
        }
        $this->error('开启成功');
	}

	//领取矿机 查询最高矿机是否今天已经产币
	public function mill_lingqu(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
        if(cookie('mill_lingqu')=='mill_lingqu'){
        	$this->error("请勿重复操作");
        }
      	$user = M('User')->field('id,kj_sy,zt_ren')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
        $dqtime=strtotime(date("Ymd",time()));
        $dqtime_mt=$dqtime+86400;
        $wlqu=M('Finance')->field('fee')->where('status=2 and protype=6 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->sum('fee');
        if($wlqu<=0){
        	$this->error("暂无收益");
        }
        $mining_list_ok=M('MiningList')->field('kji_id')->where('userid='.$userid)->order('num_usdt_zong desc')->find();
        if(empty($mining_list_ok)){
        	$this->error("暂无收益");
        }
        $mining_list=M('MiningList')->field('kji_id')->where('status=2 and userid='.$userid)->order('num_usdt_zong desc')->find();
        if(empty($mining_list)){
        	$mining_max=M('Finance')->field('id')->where('protype=6 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->count();
        }else{
        	$mining_max=M('Finance')->field('id')->where('protype=6 and kji_id='.$mining_list['kji_id'].' and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->count();
        }
        if($mining_max<1){
        	$this->error("最高矿机未收益");
        }
        $usercoin=M('UserCoin')->field('chia')->where('userid='.$userid)->find();
        $config=M('Config')->field('sta_zhitui,sta_tuandui,bili_zt')->where('id=1')->find();
        $tuandui_arr=array();
        $tuandui_aray=M('LevelTuandui')->field('id,td_jiang')->select();
        foreach ($tuandui_aray as $n=>$var){
        	$tuandui_arr[$var['id']]=$var['td_jiang'];
        }

        $wlqu_guanbi=M('Finance')->field('kjis_id')->where('protype=6 and status=2 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->select();

        $redis = new \Redis();
        $redis->connect('127.0.0.1', 6379);
        $shuju=$redis->hgetall('uti_ztren_'.$userid);
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_sy'=>($user['kj_sy']+$wlqu)));
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array('chia'=>($usercoin['chia']+$wlqu)));
			$rs[] = $mo->table('tw_finance')->where('status=2 and protype=6 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->save(array('status'=>1,'time_lq'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('mill_lingqu','mill_lingqu',4);
				M('Finance')->add(array('userid'=>$userid,'coin'=>'chia','coinname'=>'chia','fee'=>$wlqu,'num'=>$usercoin['chia'],'mum'=>($usercoin['chia']+$wlqu),'type'=>1,'name'=>'mill_lingqu','remark'=>'领取收益','protypemas'=>'领取收益','addtime'=>time(),'protype'=>7,'status'=>1));
				if($wlqu_guanbi){
					foreach ($wlqu_guanbi as $m=>$mkj){
						M('MiningList')->where('id='.$mkj['kjis_id'])->save(array('time_lq'=>time()));
					}
				}
				$this->success('领取成功');
			}else {
				$mo->rollback();
				$this->error('领取失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('领取失败');
		}
	}

	//领取矿机 查询最高矿机是否今天已经产币
	public function mill_lingqu_old(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
        if(cookie('mill_lingqu')=='mill_lingqu'){
        	$this->error("请勿重复操作");
        }
      	$user = M('User')->field('id,kj_sy,zt_ren')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
        $dqtime=strtotime(date("Ymd",time()));
        $dqtime_mt=$dqtime+86400;
        $wlqu=M('Finance')->field('fee')->where('status=2 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->sum('fee');
        if($wlqu<=0){
        	$this->error("暂无收益");
        }
        $mining_list_ok=M('MiningList')->field('kji_id')->where('userid='.$userid)->order('num_usdt_zong desc')->find();
        if(empty($mining_list_ok)){
        	$this->error("暂无收益");
        }
        $mining_list=M('MiningList')->field('kji_id')->where('status=2 and userid='.$userid)->order('num_usdt_zong desc')->find();
        if(empty($mining_list)){
        	$mining_max=M('Finance')->field('id')->where('status=2 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->count();
        }else{
        	$mining_max=M('Finance')->field('id')->where('status=2 and kji_id='.$mining_list['kji_id'].' and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->count();
        }
        if($mining_max<1){
        	$this->error("最高矿机未收益");
        }
        $usercoin=M('UserCoin')->field('chia')->where('userid='.$userid)->find();
        $config=M('Config')->field('sta_zhitui,sta_tuandui,bili_zt')->where('id=1')->find();
        $tuandui_arr=array();
        $tuandui_aray=M('LevelTuandui')->field('id,td_jiang')->select();
        foreach ($tuandui_aray as $n=>$var){
        	$tuandui_arr[$var['id']]=$var['td_jiang'];
        }
        $redis = new \Redis();
        $redis->connect('127.0.0.1', 6379);
        $shuju=$redis->hgetall('uti_ztren_'.$userid);
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_sy'=>($user['kj_sy']+$wlqu)));
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array('chia'=>($usercoin['chia']+$wlqu)));
			$rs[] = $mo->table('tw_finance')->where('status=2 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->save(array('status'=>1,'time_lq'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('mill_lingqu','mill_lingqu',4);
				M('Finance')->add(array('userid'=>$userid,'coin'=>'chia','coinname'=>'chia','fee'=>$wlqu,'num'=>$usercoin['chia'],'mum'=>($usercoin['chia']+$wlqu),'type'=>1,'name'=>'mill_lingqu','remark'=>'领取收益','protypemas'=>'领取收益','addtime'=>time(),'protype'=>7,'status'=>1));
				$this->success('领取成功');
			}else {
				$mo->rollback();
				$this->error('领取失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('领取失败');
		}
	}



	//矿机一键开启日返佣
	public function mill_start_rifanyong(){
		$userid=userid();
		if(!is_numeric($userid)){
			$this->error('请先登录');
		}
		$user=M('User')->field('id')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$dqtime=strtotime(date("Ymd",time()));
		if(time()<($dqtime+7200)){
			$this->error('请0晨2点后再操作开启');
		}
		$mining_list=M('MiningFanyong')->where('status=2 and sta_zxfy=0 and userid='.$userid)->select();
		if(count($mining_list)<1){
			$this->error('次日0晨2点后可开启');
		}
        foreach ($mining_list as $n=>$var){
        	M('MiningFanyong')->where('id='.$var['id'].' and userid='.$userid)->save(array('sta_zxfy'=>1));
        }
        $this->success('开启成功');
	}


	//领取返佣奖励
	public function mill_lingqu_rifanyong(){
		$userid=userid();
      	if(!is_numeric($userid)){
          	$this->error("请先登录");
        }
        if(cookie('mill_lingqu_rifanyong')=='mill_lingqu_rifanyong'){
        	$this->error("请勿重复操作");
        }
      	$user = M('User')->field('id,kj_sy,zt_ren')->where('id='.$userid)->find();
      	if(empty($user)){
          	$this->error("请先登录");
        }
        $dqtime=strtotime(date("Ymd",time()));
        $dqtime_mt=$dqtime+86400;
        $wlqu=M('Finance')->field('fee')->where('status=2 and protype=16 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->sum('fee');
        if($wlqu<=0){
        	$this->error("暂无收益");
        }
        $usercoin=M('UserCoin')->field('chia')->where('userid='.$userid)->find();
        $wlqu_guanbi=M('Finance')->field('nameid')->where('protype=16 and status=2 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->select();
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user')->where(array('id' => $userid))->save(array('kj_sy'=>($user['kj_sy']+$wlqu)));
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $userid))->save(array('chia'=>($usercoin['chia']+$wlqu)));
			$rs[] = $mo->table('tw_finance')->where('status=2 and protype=16 and userid='.$userid.' and addtime>='.$dqtime.' and addtime<'.$dqtime_mt)->save(array('status'=>1,'time_lq'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('mill_lingqu_rifanyong','mill_lingqu_rifanyong',4);
				M('Finance')->add(array('userid'=>$userid,'coin'=>'chia','coinname'=>'chia','fee'=>$wlqu,'num'=>$usercoin['chia'],'mum'=>($usercoin['chia']+$wlqu),'type'=>1,'name'=>'mill_lingqu_rifanyong','remark'=>'领取返佣收益','protypemas'=>'领取返佣收益','addtime'=>time(),'protype'=>7,'status'=>1));
				if($wlqu_guanbi){
					foreach ($wlqu_guanbi as $m=>$mkj){
						M('MiningFanyong')->where('id='.$mkj['nameid'])->save(array('sta_zxfy'=>0));
					}
				}
				$this->success('领取成功');
			}else {
				$mo->rollback();
				$this->error('领取失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('领取失败');
		}
	}


}
?>
