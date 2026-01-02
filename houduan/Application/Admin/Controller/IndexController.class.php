<?php
namespace Admin\Controller;

class IndexController extends AdminController{

  	//主页
	public function index(){
       // date_default_timezone_set("Africa/Lagos");
		$neicun_zong=memory_get_peak_usage();
		$arr['banben']='1.17.8';
		$arr['neicun_zong']=intval($neicun_zong/1024/1024*100)/100;
		$arr['ip']=$_SERVER['SERVER_ADDR'];
		$arr['xitong']=php_uname();
		$arr['yuyan']=$_SERVER['HTTP_ACCEPT_LANGUAGE'];
		$arr['cpu_num']=$_SERVER['PROCESSOR_IDENTIFIER'];
		$arr['web_dk']=$_SERVER['SERVER_PORT'];
		$arr['yunxing']=php_sapi_name();
	
		$arr['dq_time']=date("Y-m-d H:i:s", time());
		$this->assign('arr',$arr);
		$this->assign('sy_class', 'index');
		$this->display();
	}
  	//主页
	public function tongji(){
// 		$arr = array();
// 		if($_GET['starttime'] && $_GET['endtime']){
		   
// 			    $starttime=str_replace("+"," ",$_GET['starttime']);
// 			    $time_zt = strtotime($starttime);
    	
//     			$endtime=str_replace("+"," ",$_GET['endtime']);
//     			$time_day = strtotime($endtime);
    	    
// 		}else{
// 		    $time_day=time();
//       	    $time_zt=strtotime(date('Ymd',time()));
// 		}
      	
//       	$dayt=$_GET['day'];
// 		if(!is_null($dayt))
// 		{ 
		    
// 		    switch ($dayt)
//             {
//             case "1":
//               //  echo '今天';
// 		        	   $time_zt=mktime(0,0,0,date('m'),date('d'),date('Y'));
//                       $time_day=mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1;
                       
//                 break;
//             case "2":
//               //  echo '昨天';
// 		        	   $time_zt=mktime(0,0,0,date('m'),date('d')-1,date('Y'));
//                       $time_day=mktime(0,0,0,date('m'),date('d'),date('Y'))-1;
//                 break;
//             case "3":
//                   //  echo '7天';
// 		        	   $time_zt=mktime(0,0,0,date('m'),date('d')-7,date('Y'));
//                       $time_day=mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1;
//                 break;
//             case "4":
//                   // echo '本月';
// 		        	   $time_zt=mktime(0,0,0,date('m'),+1,date('Y'));
//                       $time_day=mktime(0,0,0,date('m')+1,0,date('Y'))-1;
//                 break;
//             case "5":
//                   //  echo '上月';
// 		        	   $time_zt=mktime(0,0,0,date('m')-1,1,date('Y'));
//                       $time_day=mktime(0,0,0,date('m'),+1,date('Y'))-1;
//                 break;
  
                
//             }

//                 // echo date("Y-m-d H:i:sa", $time_zt);
//                 // echo "<br>";
//                 // echo date("Y-m-d H:i:sa", $time_day);
	 
		    
// 		}
		
//         // 今日新增用户
// 		$list[0]['jinri_user_1'] = M('User')->field('id')->where('addtime>='.$time_zt.' and addtime<'.$time_day ." and ceng=1")->count();
//         $list[0]['jinri_user_2'] = M('User')->field('id')->where('addtime>='.$time_zt.' and addtime<'.$time_day ." and ceng=2")->count();
//          $list[0]['jinri_user_3'] = M('User')->field('id')->where('addtime>='.$time_zt.' and addtime<'.$time_day ." and ceng=3")->count();
//         $list[0]['jinri_user_all']  = M('User')->field('id')->where('addtime>='.$time_zt.' and addtime<'.$time_day )->count();
        
//          // 总充值人数
//         $list[0]['total_chongzhi'] = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=1 and status=1")->count();
//         $chongzhi = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=1 and status=1")->select();
//         $list[0]['jinri_chongzhi2'] = 0;
//         $list[0]['jinri_chongzhi1'] = 0;
//         foreach ($chongzhi as $key => $val){
//             $map['id'] = $val['userid'];
//             $map['ceng'] = 1;
//             $r1 = M('User')->where($map)->find();
//             if($r1){
//                  // 一级充值人数
//                 $list[0]['jinri_chongzhi1'] = $list[0]['jinri_chongzhi1']+1;
//             }
//             $map['ceng'] = 2;
//             $r2 = M('User')->where($map)->find();
//             if($r1){
//                  // 一级充值人数
//                 $list[0]['jinri_chongzhi2'] = $list[0]['jinri_chongzhi2']+1;
//             }
//         }
//         // 今日充值金额
//          $list[0]['jinri_jine'] = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=1 and status=1")->sum('amount');
//          if(!$list[0]['jinri_jine']){
//              $list[0]['jinri_jine'] = 0;
//          }
        
//          // 今日提现金额
//          $list[0]['jinri_tixian'] = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=2")->sum('amount');
//          if(!$list[0]['jinri_tixian']){
//              $list[0]['jinri_tixian'] = 0;
//          }
         
//         // 今日首充总人数
//         $list[0]['first_rechage_all'] = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=1 and status=1")->count('distinct(uid)');
//         $cz_user = M('CoinLog')->where('create_time>='.$time_zt.' and create_time<'.$time_day." and type=1 and status=1")->distinct('uid')->select();
//         $list[0]['first_1'] = 0;
//         $list[0]['first_2'] = 0;
//         foreach ($cz_user as $key => $val){
//             $map['id'] = $val['userid'];
//             $map['ceng'] = 1;
//             $r1 = M('User')->where($map)->find();
//             if($r1){
//                  // 一级充值人数
//                 $list[0]['first_1'] = $list[0]['first_1']+1;
//             }
//             $map['ceng'] = 2;
//             $r2 = M('User')->where($map)->find();
//             if($r1){
//                  // 一级充值人数
//                 $list[0]['first_2'] = $list[0]['first_2']+1;
//             }
            
//         }
//         $list[0]['huoyue_user'] = M("User")->where('denglu_time>='.$time_zt.' and denglu_time<'.$time_day )->count();
        
//         $list[0]['href_1'] = "/index.php/Index/tongji2?starttime={$time_zt}&endtime={$time_day}&type=1";
//         $list[0]['href_2'] = "/index.php/Index/tongji2?starttime={$time_zt}&endtime={$time_day}&type=2";
//         $list[0]['href_3'] = "/index.php/Index/tongji2?starttime={$time_zt}&endtime={$time_day}&type=3";
        
//         $this->assign('list',$list);
		$this->display();
	}
    public function tongji2(){
        if($_GET['starttime'] && $_GET['endtime']){
		   
			 
			    $time_zt = $_GET['starttime'];
    	
    		
    			$time_day = $_GET['endtime'];
    	    
		}
	
		$ceng = $_GET['type'];
		$list = M("User")->where('addtime>='.$time_zt.' and addtime<'.$time_day ." and ceng=".$ceng)->select();
		foreach ($list as $key => $val){
	            $map['id'] = $val['zt_ren'];
	            $user = M('User')->where($map)->find();
	            $list[$key]['tj_mobile'] = $user['mobile'];
	            $list[$key]['tj_intvit'] = $user['invit'];
	        }
		 $this->assign('data2',$list);
		$this->display();
    }
	//矿机总消耗
	public function kuang_xiaohao(){
		$kuangji_arr=M('Mining')->select();
		foreach($kuangji_arr as $n=>$var){
			$num=M('MiningList')->field('num_usdt')->where("kji_id=".$var['id'])->sum('num_usdt');
			$kuangji_arr[$n]['usdt_num']=$num*1;
		}
		$this->assign('kuangji_arr', $kuangji_arr);
		$this->assign('sy_class', 'index');
		$this->display();
	}

	//矿机总反币
	public function kuang_fanbi(){
		$kuangji_arr=M('Mining')->select();
		foreach($kuangji_arr as $n=>$var){
			$num=M('MiningList')->field('num_lvlc')->where("kji_id=".$var['id'])->sum('num_lvlc');
			$kuangji_arr[$n]['lvlc_num']=$num*1;
		}
		$this->assign('kuangji_arr', $kuangji_arr);
		$this->assign('sy_class', 'index');
		$this->display();
	}

  	//每日统计
	public function index_day(){
		$arr = array();
      	$time_zt=strtotime(date('Ymd',time()));

      	$arr['addtime']=date("Y-m-d",$time_zt);
		$arr['reg_sum'] = M('User')->field('id')->count();
		$arr['reg_sum_day'] = M('User')->field('id')->where('addtime>='.$time_zt)->count();

		$arr['usdt_ljzr'] = M('Myzr')->field('num')->where("status=1 and coinname='usdt' and addtime>=".$time_zt)->sum('num');
		$arr['usdt_ljzr']=$arr['usdt_ljzr']*1;
		$arr['usdt_ljzc'] = M('Myzc')->field('num')->where("status=1 and coinname='usdt' and addtime>=".$time_zt)->sum('num');
		$arr['usdt_ljzc']=$arr['usdt_ljzc']*1;

		$arr['usdt_xhao'] = M('Finance')->field('fee')->where("protype=5 and coin='usdt' and type=0 and addtime>=".$time_zt)->sum('fee');
		$arr['usdt_xhao']=$arr['usdt_xhao']*1;
		$arr['uti_add'] = M('Finance')->field('fee')->where("protype=6 and coin='chia' and type=1 and addtime>=".$time_zt)->sum('fee');
		$arr['uti_add']=$arr['uti_add']*1;

		$arr['num_mc'] = M('TrademarketEntruyLog')->field('num')->where("sta_zf=3 and market='oce_usdt' and time_add>=".$time_zt)->sum('num');
		$arr['num_mc']=$arr['num_mc']*1;
		$arr['num_fee'] = M('TrademarketEntruyLog')->field('fee')->where("sta_zf=3 and market='oce_usdt' and time_add>=".$time_zt)->sum('fee');
		$arr['num_fee']=$arr['num_fee']*1;

		$count = M('TongjiDay')->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('TongjiDay')->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = date("Y-m-d",$v['addtime']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);

		$this->assign('arr', $arr);
		$this->assign('sy_class', 'index');
		$this->display();
	}

	function sctonum($num, $double = 18){
    if(false !== stripos($num, "e"))
    {
        $a = explode("e",strtolower($num));
        return bcmul($a[0], bcpow(10, $a[1], $double), $double);
    }
}

	public function coin(){
		$coinname = NULL;
		if($_GET['coin']!=''){
			$coinname=$_GET['coin'];
		}
		if (!$coinname) {
			$coinname = C('xnb_mr');
		}
		if (empty($coinname)) {
			echo '请去设置--其他设置里面设置默认币种';
			exit();
		}
		if (!M('Coin')->where(array('name' => $coinname))->find()) {
			echo '币种不存在,请去设置里面添加币种，并清理缓存';
			exit();
		}
		$this->assign('dqyming', $_SERVER['SERVER_NAME']);
		$coinssss=M('Coin')->where(array('name' => $coinname))->find();
		$coinname_type=$coinssss['api_type'];
		$this->assign('coinname', $coinname);
		$data = array();
		$data['trance_b'] = M('UserCoin')->sum($coinname);
		$data['trance_s'] = M('UserCoin')->sum($coinname . 'd');
		$data['trance_num'] = $data['trance_b'] + $data['trance_s'];
		$data['trance_song'] = M('Myzr')->where(array('coinname' => $coinname))->sum('fee');
		$data['trance_fee'] = M('Myzc')->where(array('coinname' => $coinname))->sum('fee');
		if (C('coin')[$coinname]['type'] == 'qbb') {
			$dj_username = C('coin')[$coinname]['dj_yh'];
			$dj_password = C('coin')[$coinname]['dj_mm'];
			$dj_address = C('coin')[$coinname]['dj_zj'];
			$dj_port = C('coin')[$coinname]['dj_dk'];
			$dj_hydz = C('coin')[$coinname]['dj_hydz'];
			if($coinname_type=='eth'){
				$CoinClient = EthCommon($dj_address,$dj_port);
				if(!$CoinClient){
					$this->error('钱包对接失败！');
				}
				//$numb = $CoinClient->eth_getBalance($dj_username,"latest");//获取主账号余额
				$url='https://api.etherscan.io/api?module=account&action=balance&address='.$dj_username.'&tag=latest&apikey=ERXIYCNF6PP3ZNQAWICHJ6N5W7P212AHZI';
				$fanhui = file_get_contents($url);
        		$fanhui = json_decode($fanhui,true);
        		if ($fanhui['message']=='OK') {
        			 $numb = $fanhui['result'];
            		$money = $numb/1000000000000000000;
    				 }
    			 else{
        			 $money = 0;
        		}

                                if(strpos(strval($data['trance_mum']), 'E')) {
                                  $data['trance_mum'] =  $this->sctonum($data['trance_mum']);
                                 }else{
        		$data['trance_mum'] = $money;}
				//$data['trance_mum'] =  (hexdec($numb))/1000000000000000000;//转换成ether单位显示;

				$c_name = C('coin')[$coinname]['name'];
				if($c_name=="usdt"){
					$wei = 1000000;
				}else{
					$wei = 1e18;
				}
				$methodid = '0xa9059cbb';
				$url='https://api.etherscan.io/api?module=account&action=tokenbalance&contractaddress='.$dj_hydz.'&address='.$dj_username.'&tag=latest&apikey=ERXIYCNF6PP3ZNQAWICHJ6N5W7P212AHZI';
				$fanhui = file_get_contents($url);
        		$fanhui = json_decode($fanhui,true);
        		if ($fanhui['message']=='OK') {
        			 $numb = $fanhui['result'];
            		$money = $numb/$wei;
    				 }
    			 else{
        			 $money = 0;
        		}

        		$data['coi_money'] = $money;
			}elseif ($coinname=='kpc8'){
                $numb  = M('coin_count')->where("coin_name='kpc8'" )->order('id desc')->limit(1)->select();
                $data['trance_mum'] = $data['trance_mum'] + $numb[0]['coin_count'];
            }else{
				$CoinClient = CoinClient($dj_username, $dj_password, $dj_address, $dj_port, 5, array(), 1);
				$json = $CoinClient->getinfo();
				if (!isset($json['version']) || !$json['version']) {
					$this->error('钱包链接失败！');
				}
				$data['trance_mum'] = $json['balance'];
			}
		}else {
			$data['trance_mum'] = 0;
		}


		$shangyue=time()-2592000;
      	$coinday=M('UserCoinDay')->field('num_zong,time_add')->where("coin='".$coinname."' and time_add>".$shangyue)->order('id asc')->select();
		$news=array();
		foreach ($coinday as $n=>$var){
			$news['shijian'][$n]=date("Y-m-d",$var['time_add']);
			$news['shuliang'][$n]=$var['num_zong']*1;
		}

		$this->assign('news', json_encode($news['shijian']));
		$this->assign('news2', json_encode($news['shuliang']));

		$coin_xx=M('Coin')->where('id>1')->select();

		$this->assign('coin_xx', $coin_xx);
		$this->assign('coinname', $coinname);
		$this->assign('data', $data);
		$this->display();
	}
	public function coinSet($coinname = NULL)
	{
		if (!$coinname) {
			$this->error('参数错误！');
		}

		if (M('CoinJson')->where(array('name' => $coinname))->delete()) {
			$this->success('操作成功！');
		}
		else {
			$this->error('操作失败！');
		}
	}

	public function market($market = NULL)
	{
		if (!$market) {
			$market = C('market_mr');
		}

		if (!$market) {
			echo '请去设置--其他设置里面设置默认市场';
			exit();
		}

		$this->assign('sy_class', 'shichang');
		$market = trim($market);
		$xnb = explode('_', $market)[0];
		$rmb = explode('_', $market)[1];
		$this->assign('xnb', $xnb);
		$this->assign('rmb', $rmb);
		$this->assign('market', $market);
		$data = array();
		$data['trance_num'] = M('TradeLog')->where(array('market' => $market))->sum('num');
		$data['trance_buyfee'] = M('TradeLog')->where(array('market' => $market))->sum('fee_buy');
		$data['trance_sellfee'] = M('TradeLog')->where(array('market' => $market))->sum('fee_sell');
		$data['trance_fee'] = $data['trance_buyfee'] + $data['trance_sellfee'];
		$data['trance_mum'] = M('TradeLog')->where(array('market' => $market))->sum('mum');
		$data['trance_ci'] = M('TradeLog')->where(array('market' => $market))->count();
		$market_json = M('MarketJson')->where(array('name' => $market))->order('id desc')->find();

		if ($market_json) {
			$addtime = $market_json['addtime'] + 60;
		}
		else {
			$addtime = M('TradeLog')->where(array('market' => $market))->order('addtime asc')->find()['addtime'];
		}

		if (!$addtime) {
			$addtime = time();
		}

		if ($addtime) {
			if ($addtime < (time() + (60 * 60 * 24))) {
				$t = $addtime;
				$start = mktime(0, 0, 0, date('m', $t), date('d', $t), date('Y', $t));
				$end = mktime(23, 59, 59, date('m', $t), date('d', $t), date('Y', $t));
				$trade_num = M('TradeLog')->where(array(
					'market'  => $market,
					'addtime' => array(
						array('egt', $start),
						array('elt', $end)
						)
					))->sum('num');

				if ($trade_num) {
					$trade_mum = M('TradeLog')->where(array(
						'market'  => $market,
						'addtime' => array(
							array('egt', $start),
							array('elt', $end)
							)
						))->sum('mum');
					$trade_fee_buy = M('TradeLog')->where(array(
						'market'  => $market,
						'addtime' => array(
							array('egt', $start),
							array('elt', $end)
							)
						))->sum('fee_buy');
					$trade_fee_sell = M('TradeLog')->where(array(
						'market'  => $market,
						'addtime' => array(
							array('egt', $start),
							array('elt', $end)
							)
						))->sum('fee_sell');
					$d = array($trade_num, $trade_mum, $trade_fee_buy, $trade_fee_sell);

					if (M('MarketJson')->where(array('name' => $market, 'addtime' => $end))->find()) {
						M('MarketJson')->where(array('name' => $market, 'addtime' => $end))->save(array('data' => json_encode($d)));
					}
					else {
						M('MarketJson')->add(array('name' => $market, 'data' => json_encode($d), 'addtime' => $end));
					}
				}
				else {
					$d = null;

					if (M('MarketJson')->where(array('name' => $market, 'data' => ''))->find()) {
						M('MarketJson')->where(array('name' => $market, 'data' => ''))->save(array('addtime' => $end));
					}
					else {
						M('MarketJson')->add(array('name' => $market, 'data' => '', 'addtime' => $end));
					}
				}
			}
		}

		$tradeJson = M('MarketJson')->where(array('name' => $market))->order('id asc')->limit(100)->select();

		foreach ($tradeJson as $k => $v) {
			if ((addtime($v['addtime']) != '---') && (14634049 < $v['addtime'])) {
				$date = addtime($v['addtime'] - (60 * 60 * 24), 'Y-m-d H:i:s');
				$json_data = json_decode($v['data'], true);
				$cztx[] = array('date' => $date, 'num' => $json_data[0], 'mum' => $json_data[1], 'fee_buy' => $json_data[2], 'fee_sell' => $json_data[3]);
			}
		}

		$this->assign('cztx', json_encode($cztx));
		$this->assign('data', $data);
		$this->display();
	}

	public function marketSet($market = NULL)
	{
		if (!$market) {
			$this->error('参数错误！');
		}

		if (M('MarketJson')->where(array('name' => $market))->delete()) {
			$this->success('操作成功！');
		}
		else {
			$this->error('操作失败！');
		}
	}
}

?>
