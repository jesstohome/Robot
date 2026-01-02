<?php
namespace Admin\Controller;

class TradeController extends AdminController
{
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('trade_set','index_gkuang','level_user_gx','index_tongji','orderlist_mr','orderlist_mc','ok_log','loglist','trade_quxiao','trade_ok','orderinfo','trade_no');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	
	//市场设置
	public function trade_set(){
		if (empty($_POST)) {
			$arr = M('trademarket_set')->where(array('id' => 1))->find();
			$market = M('Trademarket')->field('name')->select();
			foreach ($market as $v=>$vv){
				$market[$v]['name2']=str_replace('_','/',strtoupper($vv['name']));
			}
			$coin=M('Coin')->where('id>1')->select();
			$arr['coin']=strtoupper($arr['kc_coin']);
	    	$this->market=$market;
	    	$this->data=$arr;
	    	$this->coin=$coin;
			$this->display();
		}else{
			$data = I('post.');
			$data['time_xg']=time();
			$falg = M('trademarket_set')->where(array('id' => 1))->save($data);
			if ($falg) {
				$this->success('修改成功！');
			} else {
				$this->error('修改失败');
			}
		}
	}
	
    //市场概况
    public function index_gkuang(){
		$arr = array();
      	$time_day=strtotime(date('Ymd',time()));
      	$time_zt=$time_day-86400;
      	$market_dq='';
      	$market=$_GET['market'];
      	if($market){
      		if(!preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$market)){
      			$market_arr=M('Trademarket')->field('id')->where("name='".$market."'")->find();
      			if($market_arr){
      				$market_dq=$market;
      			}
      		}
      	}
      	if($market_dq==''){
      		$market_arr=M('TrademarketSet')->field('market')->where("id=1")->find();
      		$market_dq=$market_arr['market'];
      	}
      	
      	//当前挂买单笔数
      	$arr['day_mr'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status=2 and type=1 and time_add>=".$time_day)->count();
      	$day_mr_num1 = M('TrademarketEntruy')->field('num_zong')->where("market='".$market_dq."' and status=2 and type=1 and time_add>=".$time_day)->sum('num_zong');
      	$day_mr_num2 = M('TrademarketEntruy')->field('num_deal')->where("market='".$market_dq."' and status=2 and type=1 and time_add>=".$time_day)->sum('num_deal');
      	$arr['day_mr_num'] =$day_mr_num1-$day_mr_num2;
      	
      	//当前挂卖单笔数
      	$arr['day_mc'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status=2 and type=2 and time_add>=".$time_day)->count();
      	$day_mc_num1 = M('TrademarketEntruy')->field('num_zong')->where("market='".$market_dq."' and status=2 and type=2 and time_add>=".$time_day)->sum('num_zong');
      	$day_mc_num2 = M('TrademarketEntruy')->field('num_deal')->where("market='".$market_dq."' and status=2 and type=2 and time_add>=".$time_day)->sum('num_deal');
      	$arr['day_mc_num'] =$day_mc_num1-$day_mc_num2;
      	
      	//当前撤销挂买单笔数
      	$arr['day_mr_cx'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status=0 and type=1 and time_add>=".$time_day)->count();
      	$day_mr_cx_num1 = M('TrademarketEntruy')->field('num_zong')->where("market='".$market_dq."' and status=0 and type=1 and time_add>=".$time_day)->sum('num_zong');
      	$day_mr_cx_num2 = M('TrademarketEntruy')->field('num_deal')->where("market='".$market_dq."' and status=0 and type=1 and time_add>=".$time_day)->sum('num_deal');
      	$arr['day_mr_cx_num']=$day_mr_cx_num1-$day_mr_cx_num2;
      	
      	//当前撤销挂卖单笔数
      	$arr['day_mc_cx'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status=0 and type=2 and time_add>=".$time_day)->count();
      	$day_mc_cx_num1 = M('TrademarketEntruy')->field('num_zong')->where("market='".$market_dq."' and status=0 and type=2 and time_add>=".$time_day)->sum('num_zong');
      	$day_mc_cx_num2 = M('TrademarketEntruy')->field('num_deal')->where("market='".$market_dq."' and status=0 and type=2 and time_add>=".$time_day)->sum('num_deal');
      	$arr['day_mc_cx_num']=$day_mc_cx_num1-$day_mc_cx_num2;
      	
      	//当前完成单笔数
      	$arr['day_cj'] = M('TrademarketEntruyLog')->field('id')->where("market='".$market_dq."' and sta_zf=3 and time_add>=".$time_day)->count();
      	$arr['day_cj_num'] = M('TrademarketEntruyLog')->field('num')->where("market='".$market_dq."' and sta_zf=3 and time_add>=".$time_day)->sum('num');
      
      	//累计买入笔数
      	$arr['day_mr_lj'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status>0 and type=1")->count();
      	//当前卖出笔数
      	$arr['day_mc_lj'] = M('TrademarketEntruy')->field('id')->where("market='".$market_dq."' and status>0 and type=2")->count();
      	$arr['market']=str_replace("_",'/',strtoupper($market_dq));
		$this->assign('arr', $arr);
		
		$shichang=M('Trademarket')->field('name')->select();
		foreach ($shichang as $n=>$var){
			$shichang[$n]['name2']=str_replace("_",'/',strtoupper($var['name']));
		}
		$this->assign('shichang', $shichang);
		$this->display();
    }
    
    //市场统计
    public function index_tongji(){
		$arr = array();
      	$time_day=strtotime(date('Ymd',time()));
      	$time_zt=$time_day-86400;
      	$market_dq='';
      	$market=$_GET['market'];
      	if($market){
      		if(!preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$market)){
      			$market_arr=M('Trademarket')->field('id')->where("name='".$market."'")->find();
      			if($market_arr){
      				$market_dq=$market;
      			}
      		}
      	}
      	if($market_dq==''){
      		$market_arr=M('TrademarketSet')->field('market')->where("id=1")->find();
      		$market_dq=$market_arr['market'];
      	}
      	$arr['market']=str_replace("_",'/',strtoupper($market_dq));
      	$arr['addtime']=date("Y-m-d",$time_day);
      	
      	
      	$arr['price_day']=0;
      	$arr['price_jun']=0;
      	$arr['price_max']=0;
      	$arr['num']=0;
      	$arr['zhangdie']=0;
      	$price_day=M('TrademarketEntruy')->field('price')->where("market='".$market_dq."' and time_add>=".$time_day)->find();
      	if($price_day){
      		$arr['price_day'] = $price_day['price'];
      		$price_min=M('TrademarketEntruy')->field('price')->where("market='".$market_dq."' and time_add>=".$time_day)->order('price asc')->find();
      		$price_max=M('TrademarketEntruy')->field('price')->where("market='".$market_dq."' and time_add>=".$time_day)->order('price desc')->find();
      		$arr['price_jun'] = ($price_min['price']+$price_max['price'])/2;
      		$arr['price_max']=$price_max['price'];
      		$arr['num']=M('TrademarketEntruyLog')->field('num')->where("market='".$market_dq."' and sta_zf=3 and time_add>=".$time_day)->sum('num');
      		//查询昨天价格
      		
      	}
      	$var=M('Trademarket')->where("name='".$market."'")->find();
      	$zhangdie=bcmul(($var['price']-$var['price_zt'])/$var['price_zt'],10000)/100;
      	$arr['zhangdie']=$zhangdie.'%';
      	$arr['num_ls']=M('TrademarketEntruyLog')->field('num')->where("market='".$market_dq."' and sta_zf=3")->sum('num');
      	
      	
      	
		$count = M('TongjiTrade')->where("market='".$market_dq."'")->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('TongjiTrade')->where("market='".$market_dq."'")->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = date("Y-m-d",$v['addtime']);
			$list[$k]['market']=str_replace("_",'/',strtoupper($v['market']));
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		
		$this->assign('arr', $arr);

		$shichang=M('Trademarket')->field('name')->select();
		foreach ($shichang as $n=>$var){
			$shichang[$n]['name2']=str_replace("_",'/',strtoupper($var['name']));
		}
		$this->assign('shichang', $shichang);
		$this->display();
    }
    
    //买入委托
    public function orderlist_mr($field = NULL, $name = NULL, $market = NULL, $status = NULL, $starttime = NULL, $endtime = NULL){
		if ($market) {
			$where['market'] = $market;
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$sss=M('User')->where(array('mobile' => $name))->find();
				if($sss){
					$where['userid'] = $sss['id'];
				}else{
					$where['userid'] = 0;
				}
			}
			else {
				$where[$field] = $name;
			}
		}
		if($status==1 || $status==2){
			$where['status'] = $status;
		}
		if($status==3){
			$where['status'] = 0;
		}
		// 时间--条件
		$time_type = 'time_add';
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where[$time_type] = array('EGT',$starttime);
		}else if(empty($starttime) && !empty($endtime)){
			$endtime = strtotime($endtime);
			$where[$time_type] = array('ELT',$endtime);
		}else if(!empty($starttime) && !empty($endtime)){
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where[$time_type] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		
      	$table='TrademarketEntruy';
      	$where['type']=1;
      	
		$count = M($table)->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M($table)->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		
		$pay_type=array('0'=>'-','1'=>'开启');
		foreach ($list as $n => $v) {
			$list[$n]['market']=str_replace('_','/',strtoupper($v['market']));
			$userxx = M('User')->field('mobile')->where(array('id' => $v['userid']))->find();
			$list[$n]['mobile']=$userxx['mobile'];
			$coin=explode('_',$v['market']);
			$list[$n]['coin_1']=strtoupper($coin[0]);
			$list[$n]['coin_2']=strtoupper($coin[1]);
		}
		
		$marketlist=M('Trademarket')->select();
		foreach ($marketlist as $v=>$vv){
			$marketlist[$v]['name2']=str_replace('_','/',strtoupper($vv['name']));
		}
		$this->assign('marketlist', $marketlist);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
    }
    
    //卖出委托
    public function orderlist_mc($field = NULL, $name = NULL, $market = NULL, $status = NULL, $starttime = NULL, $endtime = NULL){
		if ($market) {
			$where['market'] = $market;
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$sss=M('User')->where(array('mobile' => $name))->find();
				if($sss){
					$where['userid'] = $sss['id'];
				}else{
					$where['userid'] = 0;
				}
			}
			else {
				$where[$field] = $name;
			}
		}
		if($status==1 || $status==2){
			$where['status'] = $status;
		}
		if($status==3){
			$where['status'] = 0;
		}
		// 时间--条件
		$time_type = 'time_add';
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where[$time_type] = array('EGT',$starttime);
		}else if(empty($starttime) && !empty($endtime)){
			$endtime = strtotime($endtime);
			$where[$time_type] = array('ELT',$endtime);
		}else if(!empty($starttime) && !empty($endtime)){
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where[$time_type] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		
      	$table='TrademarketEntruy';
      	$where['type']=2;
		$count = M($table)->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M($table)->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$pay_type=array('0'=>'-','1'=>'开启');
		foreach ($list as $n => $v) {
			$list[$n]['market']=str_replace('_','/',strtoupper($v['market']));
			$userxx = M('User')->field('mobile')->where(array('id' => $v['userid']))->find();
			$list[$n]['mobile']=$userxx['mobile'];
			$coin=explode('_',$v['market']);
			$list[$n]['coin_1']=strtoupper($coin[0]);
			$list[$n]['coin_2']=strtoupper($coin[1]);
		}
		$marketlist=M('Trademarket')->select();
		foreach ($marketlist as $v=>$vv){
			$marketlist[$v]['name2']=str_replace('_','/',strtoupper($vv['name']));
		}
		$this->assign('marketlist', $marketlist);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
    }
    
    //非RMB成交记录
    public function ok_log($field = NULL, $name = NULL,$user_type=null, $market = NULL, $starttime = NULL, $endtime = NULL){
    	$where['state']=1;
		if ($market) {
			$where['market'] = $market;
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$sss=M('User')->where(array('mobile' => $name))->find();
				if($sss){
					if($user_type==1){
						$where['userid'] = $sss['id'];
					}else{
						$where['peerid'] = $sss['id'];
					}
				}else{
					$where['id'] = 0;
				}
			}
			else {
				if($user_type==1){
						$where[$field] = $name;
					}else{
						$where['peerid'] = $name;
					}
			}
		}
		// 时间--条件
		$time_type = 'time_add';
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where[$time_type] = array('EGT',$starttime);
		}else if(empty($starttime) && !empty($endtime)){
			$endtime = strtotime($endtime);
			$where[$time_type] = array('ELT',$endtime);
		}else if(!empty($starttime) && !empty($endtime)){
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where[$time_type] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}else{
			// 无时间查询，显示申请时间类型十天以内数据
			$now_time = time() - 10*24*60*60;
			$where['addtime'] =  array('EGT',$now_time);
		}
      	$where['fenqu']=array('neq','cny');
      	$table='TrademarketEntruyLog';
		$count = M($table)->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M($table)->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['market']=str_replace('_','/',strtoupper($v['market']));
			$userxx = M('User')->field('mobile')->where(array('id' => $v['userid']))->find();
			$list[$k]['mobile']=$userxx['mobile'];
			$userxx2 = M('User')->field('mobile')->where(array('id' => $v['peerid']))->find();
			$list[$k]['mc_mobile']=$userxx2['mobile'];
			$coin=explode('_',$v['market']);
			$list[$k]['coin_1']=strtoupper($coin[0]);
			$list[$k]['coin_2']=strtoupper($coin[1]);
		}
		$marketlist=M('Trademarket')->where("fenqu!='cny'")->select();
		foreach ($marketlist as $v=>$vv){
			$marketlist[$v]['name2']=str_replace('_','/',strtoupper($vv['name']));
		}
		$this->assign('marketlist', $marketlist);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
    }
    
    //RMB成交记录
    public function loglist($field = NULL, $name = NULL,$user_type=null, $market = NULL, $status = NULL, $starttime = NULL, $endtime = NULL){
    	$where['state']=1;
		if ($market) {
			$where['market'] = $market;
		}
		if ($field && $name) {
			if ($field == 'mobile') {
				$sss=M('User')->where(array('mobile' => $name))->find();
				if($sss){
					if($user_type==1){
						$where['userid'] = $sss['id'];
					}else if($user_type==2){
						$where['peerid'] = $sss['id'];
					}else{
						$where['userid'] = 0;
					}
				}else{
					$where['userid'] = 0;
				}
			}else {
				if($user_type==1){
					$where[$field] = $name;
				}else{
					$where['peerid'] = $name;
				}
			}
		}
		if($status==1 || $status==2 || $status==3 || $status==4){
			$where['sta_zf'] = $status;
		}
		// 时间--条件
		$time_type = 'time_wc';
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$where[$time_type] = array('EGT',$starttime);
		}else if(empty($starttime) && !empty($endtime)){
			$endtime = strtotime($endtime);
			$where[$time_type] = array('ELT',$endtime);
		}else if(!empty($starttime) && !empty($endtime)){
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where[$time_type] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}else{
			// 无时间查询，显示申请时间类型十天以内数据
			$now_time = time() - 10*24*60*60;
			$where['addtime'] =  array('EGT',$now_time);
		}
      	$table='TrademarketEntruyLog';
      	$where['fenqu']='cny';
		$count = M($table)->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$sta_mas=array('1'=>'待付款','2'=>'待收款','3'=>'已完成','4'=>'已取消');
		$list = M($table)->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['market']=str_replace('_','/',strtoupper($v['market']));
			$userxx = M('User')->field('mobile')->where(array('id' => $v['userid']))->find();
			$list[$k]['mobile']=$userxx['mobile'];
			$userxx2 = M('User')->field('mobile')->where(array('id' => $v['peerid']))->find();
			$list[$k]['mc_mobile']=$userxx2['mobile'];
			$coin=explode('_',$v['market']);
			$list[$k]['coin_1']=strtoupper($coin[0]);
			$list[$k]['coin_2']=strtoupper($coin[1]);
			$list[$k]['sta_mas']=$sta_mas[$v['sta_zf']];
		}
		$marketlist=M('Trademarket')->where("fenqu='cny'")->select();
		foreach ($marketlist as $v=>$vv){
			$marketlist[$v]['name2']=str_replace('_','/',strtoupper($vv['name']));
		}
		$this->assign('marketlist', $marketlist);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
    }
    
  	//取消委托订单
	public function trade_quxiao(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('订单不存在');
		}
		if(cookie('trade_quxiao')=='trade_quxiao'){
			$this->error('请勿频繁操作');
		}
		$orderinfo=M('TrademarketEntruy')->where(array('id'=>$id))->find();
		if(empty($orderinfo)){
			$this->error('订单不存在');
		}
		$bizhong=explode('_',$orderinfo['market']);
		$coin_mr=$bizhong[1];
		$coin_mc=$bizhong[0];
		$coin_mr_d=strtoupper($coin_mr);
		$coin_mc_d=strtoupper($coin_mc);
		if($orderinfo['type']==1){
			$usercoin_mr=M('UserCoin')->where('userid='.$orderinfo['userid'])->find();
			//人民币支付 直接修改状态
			if($orderinfo['fenqu']=='cny'){
				try{
	                $mo = M();
	                $mo->startTrans();
	        	    $rs[]=$mo->table('tw_trademarket_entruy')->where(array('id'=>$id))->save(array('status'=>0,'sta_web'=>1,'time_cx'=>time()));
	        	    if(check_arr($rs)) {
	                    $mo->commit();
	                    $this->success('撤销成功');
	                }else {
	                	$mo->rollback();
	                    $this->error('撤销失败');
	                }
	            }catch(\Think\Exception $e){
	                $mo->rollback();
	                $this->error('撤销失败');
	            }
			}else{
				//撤销反币
				if($orderinfo['num_deal']<=0){
					$num_fan=$orderinfo['money'];
				}else{
					$num_fan=bcmul(($orderinfo['num_zong']-$orderinfo['num_deal'])*$orderinfo['price'],10000)/10000;
				}
				if($usercoin_mr[$coin_mr.'d']<$num_fan){
					$this->error('会员账户冻结币量不足');
				}
				try{
	                $mo = M();
	                $mo->startTrans();
	                $rs[]=$mo->table('tw_user_coin')->where(array('userid'=>$orderinfo['userid']))->save(array($coin_mr=>($usercoin_mr[$coin_mr]+$num_fan),$coin_mr.'d'=>($usercoin_mr[$coin_mr.'d']-$num_fan)));
	        	    $rs[]=$mo->table('tw_trademarket_entruy')->where(array('id'=>$id))->save(array('status'=>0,'sta_web'=>1,'time_cx'=>time()));
	        	    if(check_arr($rs)) {
	                    $mo->commit();
	                    M('Finance')->add(array('userid'=>$orderinfo['userid'],'coin'=>$coin_mr,'coinname'=>$coin_mr_d,'fee'=>$num_fan,'num'=>$usercoin[$coin_mr],'mum'=>($usercoin[$coin_mr]+$num_fan),'type'=>1,'name'=>'trade_quxiao','remark'=>'买币撤回','protypemas'=>'买币撤回','addtime'=>time(),'protype'=>1,'status'=>1));
	                    $this->success('撤销成功');
	                }else {
	                	$mo->rollback();
	                    $this->error('撤销失败');
	                }
	            }catch(\Think\Exception $e){
	                $mo->rollback();
	                $this->error('撤销失败');
	            }
			}
		}else{
			$usercoin_mc=M('UserCoin')->where('userid='.$orderinfo['userid'])->find();
			//卖出撤回反币+手续费+经验值
			//撤销反币 反经验值
			if($orderinfo['num_deal']<=0){
				$num_sy=$orderinfo['num_zong'];
				$num_shengyu=$orderinfo['num_zong']+$orderinfo['fee'];
				$fee=$orderinfo['fee'];
				$shengyu_jyz=$orderinfo['jyz'];
			}else{
				$num_sy=$orderinfo['num_zong']-$orderinfo['num_deal'];
				$fee=bcmul($orderinfo['fee_bl']*$num_sy,10000)/10000;
				$num_shengyu=$num_sy+$fee;
				$shengyu_jyz=bcmul($num_sy*$orderinfo['jyz_bl'],10000)/10000;
			}
			if($usercoin_mc[$coin_mc.'d']<$num_shengyu){
				$this->error('会员账户冻结币量不足');
			}
			try{
				$mo = M();
				$mo->startTrans();
				$rs[]=$mo->table('tw_user_coin')->where(array('userid'=>$orderinfo['userid']))->save(array($coin_mc=>($usercoin_mc[$coin_mc]+$num_shengyu),$coin_mc.'d'=>($usercoin_mc[$coin_mc.'d']-$num_shengyu),'jyzhi'=>($usercoin_mc['jyzhi']+$shengyu_jyz)));
				$rs[]=$mo->table('tw_trademarket_entruy')->where(array('id'=>$id))->save(array('status'=>0,'sta_web'=>1,'time_cx'=>time()));
				if(check_arr($rs)) {
					$mo->commit();
					M('Finance')->add(array('userid'=>$orderinfo['userid'],'coin'=>$coin_mc,'coinname'=>$coin_mc_d,'fee'=>$num_sy,'num'=>$usercoin_mc[$coin_mc],'mum'=>($usercoin_mc[$coin_mc]+$num_sy),'type'=>1,'name'=>'trade_quxiao','remark'=>'卖币撤回','protypemas'=>'卖币撤回','addtime'=>time(),'protype'=>1,'status'=>1));
					if($fee>0){
						M('Finance')->add(array('userid'=>$orderinfo['userid'],'coin'=>$coin_mc,'coinname'=>$coin_mc_d,'fee'=>$fee,'num'=>($usercoin_mc[$coin_mc]+$num_sy),'mum'=>($usercoin_mc[$coin_mc]+$num_sy+$fee),'type'=>1,'name'=>'trade_quxiao','remark'=>'卖币撤回手续费','protypemas'=>'卖币撤回手续费','addtime'=>time(),'protype'=>1,'status'=>1));
					}
					if($shengyu_jyz>0){
						M('Finance')->add(array('userid'=>$orderinfo['userid'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$shengyu_jyz,'num'=>$usercoin_mc['jyzhi'],'mum'=>($usercoin_mc['jyzhi']+$shengyu_jyz),'type'=>1,'name'=>'trade_quxiao','remark'=>'卖币撤回','protypemas'=>'卖币撤回','addtime'=>time(),'protype'=>1,'status'=>1));
					}
					$this->level_user_gx($orderinfo['userid']);
					$this->success('撤销成功');
				}else {
					$mo->rollback();
					$this->error('撤销失败');
				}
			}catch(\Think\Exception $e){
				$mo->rollback();
				$this->error('撤销失败');
			}
		}
	}
	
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
	
	//成交订单
  	public function trade_ok(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('订单不存在');
		}
		if($id<=0){
			$this->error('订单不存在');
		}
		$order=M('TrademarketEntruyLog')->where('id='.$id)->find();
		if(empty($order)){
			$this->error('订单不存在');
		}
		if($order['fenqu']!='cny'){
			$this->error('非可释放订单');
		}
		if($order['sta_zf']==3){
			$this->error('订单已完成');
		}
		if($order['sta_zf']==4){
			$this->error('订单已取消');
		}
		$user_mairu=M('User')->field('id,mobile')->where('id='.$order['userid'])->find();
		$user_maichu=M('User')->field('id,mobile')->where('id='.$order['peerid'])->find();
		
		$market_arr=explode("_",$order['market']);
		$coin_mc=$market_arr[0];
		$coin_mr=$market_arr[1];
		$coin_mrd=$coin_mr.'d';
		$coin_mcd=$coin_mc.'d';
		$coin_mrdx=strtoupper($coin_mr);
		$coin_mcdx=strtoupper($coin_mc);
		$usercoin=M('UserCoin')->where('userid='.$order['userid'])->find();
		$usercoin_maichu=M('UserCoin')->where('userid='.$order['peerid'])->find();
		try{
			$mo = M();
			$mo->startTrans();
			$rs[]=$mo->table('tw_user_coin')->where(array('userid' => $order['userid']))->save(array($coin_mc=>($usercoin[$coin_mc]+$order['num']),'jyzhi'=>($usercoin['jyzhi']+$order['jyzhi_s'])));
			$rs[]=$mo->table('tw_user_coin')->where(array('userid' => $order['peerid']))->save(array($coin_mcd=>($usercoin_maichu[$coin_mcd]-$order['num']-$order['fee'])));
			$rs[]=$mo->table('tw_trademarket_entruy_log')->where(array('id' => $id))->save(array('sta_zf'=>3,'time_sf'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('trade_chexiao','trade_chexiao',4);
				M('Finance')->add(array('userid'=>$order['userid'],'coin'=>$coin_mc,'coinname'=>$coin_mcdx,'fee'=>$order['num'],'num'=>$usercoin[$coin_mc],'mum'=>($usercoin[$coin_mc]+$order['num']),'type'=>1,'name'=>'trade_yz','remark'=>'买币','protypemas'=>'买币','addtime'=>time(),'protype'=>1,'status'=>1));
				if($order['jyzhi_s']>0){
					M('Finance')->add(array('userid'=>$order['userid'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$order['jyzhi_s'],'num'=>$usercoin['jyzhi'],'mum'=>($usercoin['jyzhi']+$order['jyzhi_s']),'type'=>1,'name'=>'trade_yz','remark'=>'买币赠送','protypemas'=>'买币赠送','addtime'=>time(),'protype'=>1,'status'=>1));
					$this->level_user_gx($order['userid']);
				}
				$this->success('释放成功');
			}else {
				$mo->rollback();
				$this->error('释放失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('撤销失败');
		}
  	}
   
  	//订单详情
  	public function orderinfo($id = NULL){
  		if(!is_numeric($id)){
  			$this->error('订单错误');
  		}
  		$orderinfo=M('TrademarketEntruyLog')->where(array('id'=>$id))->find();
		if(empty($orderinfo)){
			$this->error('订单错误');
		}
		if($orderinfo['type']==0){
			$dingdan_mr=M('TrademarketEntruy')->field('order_id')->where('id='.$orderinfo['buy_id'])->find();
			$orderinfo['mr_orderid']=$dingdan_mr['order_id'];
		}else{
			$dingdan_mr=M('TrademarketEntruy')->field('order_id')->where('id='.$orderinfo['sell_id'])->find();
			$orderinfo['mc_orderid']=$dingdan_mr['order_id'];
		}
		
		$usdd=explode("_",strtoupper($orderinfo['market']));
		
		$orderinfo['coin_1']=$usdd[0];
		$orderinfo['coin_2']=$usdd[1];
		$usermairu=M('User')->field('username,mobile')->where('id='.$orderinfo['userid'])->find();
		$usermaichu=M('User')->field('username,mobile')->where('id='.$orderinfo['peerid'])->find();
		$orderinfo['mr_username']=$usermairu['username'];
		$orderinfo['mr_mobile']=$usermairu['mobile'];
		$orderinfo['mc_username']=$usermaichu['username'];
		$orderinfo['mc_mobile']=$usermaichu['mobile'];
		$this->assign('order', $orderinfo);
		$this->display();
	}

  	//订单取消
	public function trade_no(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('订单不存在');
		}
		if($id<=0){
			$this->error('订单不存在');
		}
		if(cookie('trade_no')=='trade_no'){
			$this->error('请勿频繁操作');
		}
		$order=M('TrademarketEntruyLog')->where('id='.$id)->find();
		if(empty($order)){
			$this->error('订单不存在');
		}
		if($order['fenqu']!='cny'){
			$this->error('订单不存在');
		}
		if($order['sta_zf']==3){
			$this->error('订单已完成');
		}
		if($order['sta_zf']==4){
			$this->error('订单已取消');
		}
		$user_maichu=M('User')->field('id,mobile')->where('id='.$order['peerid'])->find();
		//卖家订单加回 查询卖出订单是否完成
		if($order['sell_id']>0){
			$order_maichu=M('TrademarketEntruy')->field('num_deal,num_zong,status')->where('id='.$order['sell_id'])->find();
			if($order_maichu['status']==2){
				$shuliang=$order_maichu['num_deal']-$order['num'];
			}else{
				$shuliang=$order_maichu['num_zong']-$order['num'];
			}
			try{
				$mo = M();
				$mo->startTrans();
				$rs[]=$mo->table('tw_trademarket_entruy')->where(array('id' => $order['sell_id']))->save(array('status'=>2,'num_deal'=>$shuliang));
				$rs[]=$mo->table('tw_trademarket_entruy_log')->where(array('id' => $id))->delete();
				if(check_arr($rs)) {
					$mo->commit();
					cookie('trade_no','trade_no',4);
					$this->success('取消成功');
				}else {
					$mo->rollback();
					$this->error('取消失败');
				}
			}catch(\Think\Exception $e){
				$mo->rollback();
				$this->error('取消失败');
			}
		}else{
			$market_arr=explode("_",$order['market']);
			$coin_mc=$market_arr[0];
			$coin_mr=$market_arr[1];
			$coin_mrd=$coin_mr.'d';
			$coin_mcd=$coin_mc.'d';
			$coin_mrdx=strtoupper($coin_mr);
			$coin_mcdx=strtoupper($coin_mc);
			$user_maichu=M('UserCoin')->where('userid='.$order['peerid'])->find();
			try{
				$mo = M();
				$mo->startTrans();
				$rs[]=$mo->table('tw_trademarket_entruy_log')->where(array('id' => $id))->save(array('sta_zf'=>4,'time_qx'=>time()));
				$rs[]=$mo->table('tw_user_coin')->where(array('userid' => $order['peerid']))->save(array($coin_mc=>($user_maichu[$coin_mc]+$order['num']+$order['fee']),$coin_mcd=>($user_maichu[$coin_mcd]-$order['num']-$order['fee']),'jyzhi'=>($user_maichu['jyzhi']+$order['jyzhi'])));
				if(check_arr($rs)) {
					$mo->commit();
					cookie('trade_no','trade_no',4);
					
					M('Finance')->add(array('userid'=>$order['peerid'],'coin'=>$coin_mc,'coinname'=>$coin_mcdx,'fee'=>$order['num'],'num'=>$user_maichu[$coin_mc],'mum'=>($user_maichu[$coin_mc]+$order['num']),'type'=>1,'name'=>'trade_ajax','remark'=>'卖币撤回','protypemas'=>'卖币撤回','addtime'=>time(),'protype'=>4,'status'=>1));
                    if($order['fee']>0){
                    	M('Finance')->add(array('userid'=>$order['peerid'],'coin'=>$coin_mc,'coinname'=>$coin_mcdx,'fee'=>$order['fee'],'num'=>($user_maichu[$coin_mc]+$order['num']),'mum'=>($user_maichu[$coin_mc]+$order['num']+$order['fee']),'type'=>1,'name'=>'trade_ajax','remark'=>'卖币撤回手续费','protypemas'=>'卖币撤回手续费','addtime'=>time(),'protype'=>4,'status'=>1));
                    }
                    if($order['jyzhi']>0){
                    	M('Finance')->add(array('userid'=>$order['peerid'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$order['jyzhi'],'num'=>$user_maichu['jyzhi'],'mum'=>($user_maichu['jyzhi']+$order['jyzhi']),'type'=>1,'name'=>'trade_ajax','remark'=>'卖币撤回手续费','protypemas'=>'卖币撤回手续费','addtime'=>time(),'protype'=>4,'status'=>1));
                    }
                    $this->level_user_gx($orderinfo['peerid']);
					$this->success('取消成功');
				}else {
					$mo->rollback();
					$this->error('取消失败');
				}
			}catch(\Think\Exception $e){
				$mo->rollback();
				$this->error('取消失败');
			}
		}
	}
	
}

?>
