<?php
namespace Admin\Controller;

class ConfigController extends AdminController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('delAsk','editAsk','answer',"index",'app','coinImage2','canshu',"edit","image","coin","coinEdit","coinStatus","coinInfo","coinUser","coinQing","coinImage","qitaEdit","hq","dhadmin","dhadminEdit","dhadminStatus","joggle","joggleEdit","ethsenior","canshu",'dailiexe','agent','tuisong','bankman','bankmanEdit','delbankman','huilv');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！".ACTION_NAME);
		}
	}
	//新闻列表
	public function dhadmin($name = NULL, $field = NULL, $status = NULL){
      	$where['type']=1;
		$count = M('menu')->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('menu')->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
// 		foreach ($list as $k => $v) {
// 			$list[$k]['adminid'] = M('Admin')->where(array('id' => $v['adminid']))->getField('username');
// 		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	public function delbankman(){
	    $id = $_POST['id'];
	    $r = M('bankman')->where('id='.$id)->delete();
	    if($r){
	            $this->success('操作成功！');
	    }else{
	        $this->error('操作失败');
	    }
	}
	public function bankmanEdit(){
	    $id = $_GET['id'];
	    if($id){
	        $data = M('bankman')->where('id='.$id)->find();
	        $this->assign('data', $data);
	    }
	    if($_POST){
	        $data['bankname'] = $_POST['bankname'];
	        $data['banknum'] = $_POST['banknum'];
	        $data['pass'] = $_POST['pass'];
	        $data['banktype'] = $_POST['banktype'];
    	        
	        if($_POST['id']){
	            $ids = $_POST['id'];
	            $r = M('bankman')->where('id='.$ids)->save($data);
	            if($r){
    	            $this->success('操作成功！');
    	        }
	        }else{
	           
    	        $r = M('bankman')->add($data);
    	        if($r){
    	            $this->success('操作成功！');
    	        }
	        }
	        
	    }
	    $this->display();
	}
	public function bankman(){
	    $list = M('bankman')->where()->select();
	    $this->assign('list', $list);
	    $this->display();
	}
	public function tuisong(){
	    $text = $_POST['text'];
	    if($text){
	       
	        $list = M("User")->where('status=1')->field('id')->select();
            foreach ($list as $key => $val){
               
                send_system_msg($val['id'], $text);
                $str .= $key."条".$val['id']."已发送"."\n";
                
            }
	    }
	    $this->assign('str', $str);
	    $this->display();
	}
	 // 代理
   public function agent($uid) {
       
        if($uid){
            $bt=time();
        // 获取昨日起始时间
            $beginYesterday=strtotime(date('Y-m-d')."00:00:00") - 24*60*60 - 3600;
            $endYesterday=strtotime(date('Y-m-d')."00:00:00") - 3600;
            
           
            
            $xjUser = M("User")->where(['zt_ren' => $uid])->select();
            
            foreach ($xjUser as $key=>$val){
                $str .= $val['id'].",";
            }
           
            $str = substr($str, 0,strlen($str)-1);
            $user_where['userid'] = array('in', $str);
            $user_where['status'] = 2;
            $user_where['zengsong'] = 1;
            
            $list = M('MiningList')->where($user_where)->select();
            
            // 根据每日收益计算代理等级【3代】
            foreach($list as $k => &$v) {
                
                // 我的今日收益
                $hcbi = M('EarningsLog')->where(['kji_id' => $v['id'],'uid' => $v['userid'],'type'=>0, 'create_time' => ['between', [$beginYesterday, $endYesterday]]])->sum('amount');
             
                $amount = floor($hcbi * 10000) / 10000;
             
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
                if($u_jihuo > 0) {
                    $bl = 16;
                    if($u_jihuo >= ($jihuo * 20 / 100)) {
                      //  $bl = 8.4;
                    } 
                    if($u_jihuo > ($jihuo * 30 / 100)) {
                     //   $bl = 12;
                    }
                    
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
                        'memo' => 'Under Level one Subordinate order',
                        'level' => 1
                    ];
                    M('TeamRebate')->add($data);
                    M('UserCoin')->where('userid='.$user_info['zt_ren'])->setInc('usdt', $u_amount);
                    $str.= "代理级别【1】执行了id:".$user_info['zt_ren']."代理写入收入[".$u_amount."]";
                    $str.= "<br>";
                }
              
                // 上上级是否可获得代理奖励
                if($p_jihuo > 0) {
                    $p_bl = 6; 
                    if($p_jihuo >= ($u_jihuo * 20 / 100)) {
                       // $p_bl = 4.2;
                    }
                    
                    if($p_jihuo > ($u_jihuo * 30 / 100)) {
                     //   $p_bl = 6;
                    }
                    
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
                        'memo' => 'Under Level two Subordinate order',
                        'level' => 2
                    ];
                    M('TeamRebate')->add($data1);
                    M('UserCoin')->where('userid='.$puser_info['zt_ren'])->setInc('usdt', $p_amount);
                    $str.= "代理级别【2】执行了id:".$puser_info['zt_ren']."代理写入收入[".$p_amount."]";
                    $str.= "<br>";
                }
                
                // 上上上级是否可获得代理奖励
                if($pp_jihuo > 0) {
                    $pp_bl = 3;
                    if($pp_jihuo >= ($p_jihuo * 20 / 100)) {
                      //  $pp_bl = 2.1;
                    }
                    if($pp_jihuo > ($p_jihuo * 30 / 100)) {
                      //  $pp_bl = 3;
                    }
                    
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
                        'memo' => 'Under Level three Subordinate order',
                        'level' => 3
                    ];
                    M('TeamRebate')->add($data2);
                    M('UserCoin')->where('userid='.$ppuser_info['zt_ren'])->setInc('usdt', $pp_amount);
                    $str .= "代理级别【3】执行了id:".$ppuser_info['zt_ren']."代理写入收入[".$pp_amount."]";
                    $str .= "<br>";
                }
     
            }
            
            $str .=  "执行完毕";
        }else{
            $str = "id不能为空";
        }
        return $str;
    }
	public function dailiexe(){
	    if($_GET['id']){
	        $uid = $_GET['id'];
	        $str = $this->agent($uid);
	        $this->assign('str', $str);
	    }
	    $this->display();
	}
	public function answer() {
	    $usrl = self::$url.'address/getaddress';
	    $usrl2 = self::$url.'address/getbalance';
	    $config = M('Config')->where(['id' => 1])->find();
	    
	    if(!$config['qb_address']) {
    		$response = request_post($usrl, ['appkey' => self::$appSecret]);
            M('Config')->where(['id' => 1])->save(['qb_address' => $response['data']['address']]);
            $config['qb_address'] = $response['data']['address'];
	    }
	    
	    // 查询链上余额
	    $response2 = request_post($usrl2, ['appkey' => self::$appSecret, 'address' => $config['qb_address']]);
	    
	    $count = M('QianbaoAddress')->where(['coinname' => 'USDT_TRC20','name' => 'USDT_TRC20'])->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		
		$list = M('QianbaoAddress')->where(['coinname' => 'USDT_TRC20','name' => 'USDT_TRC20'])->select();
		foreach ($list as $k => $v){
		    // 查询链上余额
	        $response3 = request_post($usrl2, ['appkey' => self::$appSecret, 'address' => $v['address']]);
	        $list[$k]['amount'] = $response3['data']['usdt'];
		}
		
	    $this->assign('list', $list);
	    $this->assign('agent_address', $config['qb_address']);
	    $this->assign('agent_amount', $response2['data']['usdt']);
	    $this->assign('agent_amount_trx', $response2['data']['trx']);
		$this->assign('page', $show);
		$this->display();
	}
	
	public function editAsk() {
	    $address = $_POST['address'];
	    $usrl = self::$url.'address/getkey';
	    $response = request_post($usrl, ['appkey' => self::$appSecret, 'address' => $address]);
	    
	    $this->success(['pkey' =>$response['data']['pkey']]);
	}
	
	public function delAsk() {
	    $usrl = self::$url.'address/collection';
	    $response = request_post($usrl, ['appkey' => self::$appSecret]);

	    if($response['status'] == 1) {
	         $this->success($response['message']);
	    } else {
	        $this->error($response['message']);
	    }
	}
	
	//APP设置
	public function app(){
		if (empty($_POST)) {
			$arr = M('Config')->where(array('id' => 1))->find();
	    	$this->data=$arr;
			$this->display();
		}else{
			$data = I('post.');
			$data['time_xg']=time();
			$falg = M('Config')->where(array('id' => 1))->save($data);
			if ($falg) {
				$this->success('修改成功！');
			} else {
				$this->error('修改失败');
			}
		}
	}
	public function coinImage2(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/logo/';
		$upload->autoSub = false;
		
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	
	//奖励参数设置
	public function canshu(){
		if ($_POST) {
			$map=array();
			$_POST['time_xg']=time();
		
			$info_xg = M('Config')->where('id=1')->save($_POST);
			if($info_xg){
				$this->success('修改成功');
			}
			$this->error('修改失败');
		} else {
			$info = M('Config')->where('id=1')->find();
			$this->assign('info',$info);
	
			$this->display();
		}
	}
	
	//汇率设置
	public function huilv(){
		if ($_POST) {
			$map=array();
			
		try{
			$mo = M();
			$mo->startTrans();
			$res = $mo->table('tw_huilv')->where('id=1')->save($_POST);
			$mo->commit();
			if($res){
			    $this->success('修改成功');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			dump($e->getMessage());
			exit;
		}
// 			$info_xg = M('Huilv')->where('id=1')->save($_POST);
// 			if($info_xg){
// 				$this->success('修改成功');
// 			}
			$this->error('修改失败');
		} else {
			$info = M('Huilv')->where('id=1')->find();
			$this->assign('info',$info);
	
			$this->display();
		}
	}
	
	//系统设置
	public function hq(){
		if ($_POST) {
			$data = I('post.');
			$data['time_xg']=time();
			$data['usdtlast']=time();
			$data['ocelast']=time();
			if (M('Config')->where(array('id' => 1))->save($data)) {
				$this->success('修改成功！');
			}
			$this->error('修改失败');
		}
		$this->data = M('Config')->where(array('id' => 1))->find();
		$this->coinlist = M('Coin')->where('id>1')->order('hq_px desc')->select();
		$this->display();
	}
	
	//基础设置
	public function index(){
	    header("Content-Type: text/html;charset=utf-8");
		$data = I('post.');
		if($data){
		    $data['tip3'] = htmlspecialchars($data['tip3']);
			$falg = M('Config')->where(array('id' => 1))->save($data);
			if ($falg) {
				$this->success('修改成功！');
			} else {
				$this->error('修改失败');
			}
		}
		$arr = M('Config')->where(array('id' => 1))->find();
		$this->coinlist = M('Coin')->where('id>1')->order('hq_px desc')->select();
    	$this->data=$arr;
		$this->display();
	}
	
	public function sctonum($num, $double = 5){
		if(false !== stripos($num, "e")){
			$a = explode("e",strtolower($num));
			return bcmul($a[0], bcpow(10, $a[1], $double), $double);
		}
		return $num;
	}
	
	public function edit(){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		$data = I('post.');
		$falg = M('Config')->where(array('id' => 1))->save($data);
		if ($falg) {
			$this->success('修改成功！');
		} else {
			$this->error('修改失败');
		}
	}

	public function image(){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/public/';
		$upload->autoSub = false;
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	

	public function coin($name = NULL, $field = NULL, $status = NULL){
		$where = array();
		if ($field && $name) {
			if ($field == 'username') {
				$where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			} else {
				$where[$field] = $name;
			}
		}
		if ($status) {
			$where['status'] = $status - 1;
		}
      	$where['id']=array('not in','1,28');
		$count = M('Coin')->where($where)->count();
		$Page = new \Think\Page($count, 100);
		$show = $Page->show();
		$list = M('Coin')->where($where)->order('sort asc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $n=>$var){
			$list[$n]['wangluo']=explode('|',$var['wangluo']);
			$list[$n]['address']=explode('|',$var['address']);
			$list[$n]['changdu']=count($list[$n]['wangluo']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

	public function coinEdit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->data = array();
			} else {
				$this->data = M('Coin')->where(array('id' => trim($_GET['id'])))->find();
			}
			$this->display();
		} else {
			$_POST['fee_bili'] = floatval($_POST['fee_bili']);
			if ($_POST['fee_bili'] && (($_POST['fee_bili'] < 0.01) || (100 < $_POST['fee_bili']))) {
				$this->error('挂单比例只能是0.01--100之间(不用填写%)！');
			}
			$_POST['zr_zs'] = floatval($_POST['zr_zs']);
			if ($_POST['zr_zs'] && (($_POST['zr_zs'] < 0.01) || (100 < $_POST['zr_zs']))) {
				$this->error('转入赠送只能是0.01--100之间(不用填写%)！');
			}
			$_POST['zr_dz'] = intval($_POST['zr_dz']);
			$_POST['zc_fee'] = floatval($_POST['zc_fee']);
			if($_POST['zc_fee']<0){
				$this->error('转出手续费最小0.0001');
			}
			if($_POST['zc_fee']>0){
				if($_POST['zc_fee']<0.0001){
					$this->error('转出手续费最小0.0001');
				}
			}
			if ($_POST['zc_user']) {
				$ZcUser = M('UserCoin')->where(array($_POST['name'] . 'b' => $_POST['zc_user']))->find();
				if (!$ZcUser) {
					$this->error('在系统中查询不到[官方手续费地址],请务必填写正确！');
				}
			}
			$_POST['zc_min'] = $_POST['zc_min'];
			$_POST['zc_max'] = $_POST['zc_max'];
			if ($_POST['id']) {
				$rs = M('Coin')->save($_POST);
			} else {
				if (!check($_POST['name'], 'n')) {
					$this->error('币种简称只能是小写字母！');
				}
				$_POST['name'] = strtolower($_POST['name']);
				if (check($_POST['name'], 'username')) {
					$this->error('币种名称格式不正确！');
				}
				if (M('Coin')->where(array('name' => $_POST['name']))->find()) {
					$this->error('币种存在！');
				}
				$rea = M()->execute('ALTER TABLE  `tw_user_coin` ADD  `' . $_POST['name'] . '` DECIMAL(20,8) UNSIGNED NOT NULL DEFAULT 0.00000000');
				$reb = M()->execute('ALTER TABLE  `tw_user_coin` ADD  `' . $_POST['name'] . 'd` DECIMAL(20,8) UNSIGNED NOT NULL DEFAULT 0.00000000');
				$rec = M()->execute('ALTER TABLE  `tw_user_coin` ADD  `' . $_POST['name'] . 'b` VARCHAR(200) NOT NULL DEFAULT 0');
				$rec = M()->execute('ALTER TABLE  `tw_config` ADD  `' . $_POST['name'] . '` DECIMAL(20,6) NOT NULL DEFAULT 0');
				$rec = M()->execute('ALTER TABLE  `tw_config` ADD  `' . $_POST['name'] . 'last` INT(10) NOT NULL DEFAULT 0');
				$rec = M()->execute('ALTER TABLE  `tw_config` ADD  `' . $_POST['name'] . '_sta` INT(1) NOT NULL DEFAULT 1');
				$rs = M('Coin')->add($_POST);
			}
			if ($rs) {
				$this->success('操作成功！',U('Config/coin'));
			}
			$this->error('数据未修改！');
		}
	}

	public function coinStatus(){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		if (IS_POST) {
			$id = array();
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		$method = $_GET['type'];
		switch (strtolower($method)) {
			case 'forbid':
				$data = array('status' => 0);
				break;
			case 'resume':
				$data = array('status' => 1);
				break;
			case 'delt':
				$rs = M('Coin')->where($where)->select();
				foreach ($rs as $k => $v) {
					$rs[] = M()->execute('ALTER TABLE  `tw_user_coin` DROP COLUMN ' . $v['name']);
					$rs[] = M()->execute('ALTER TABLE  `tw_user_coin` DROP COLUMN ' . $v['name'] . 'd');
					$rs[] = M()->execute('ALTER TABLE  `tw_user_coin` DROP COLUMN ' . $v['name'] . 'b');
					$rs[] = M()->execute('ALTER TABLE  `tw_config` DROP COLUMN ' . $v['name']);
					$rs[] = M()->execute('ALTER TABLE  `tw_config` DROP COLUMN ' . $v['name'] . 'last');
					$rs[] = M()->execute('ALTER TABLE  `tw_config` DROP COLUMN ' . $v['name'] . '_sta');
				}
				if (M('Coin')->where($where)->delete()) {
					$this->success('操作成功！');
				} else {
					$this->error('操作失败！');
				}
				break;
			default:
			$this->error('参数非法');
		}
		if (M('Coin')->where($where)->save($data)) {
			$this->success('操作成功！');
		} else {
			$this->error('操作失败！');
		}
	}
	
	public function coinInfo($coin){
		$dj_username = C('coin')[$coin]['dj_yh'];
		$dj_password = C('coin')[$coin]['dj_mm'];
		$dj_address = C('coin')[$coin]['dj_zj'];
		$dj_port = C('coin')[$coin]['dj_dk'];
		$coin_config = M('Coin')->where(array('name' => $coin))->find();
		if ($coin=='eth' || $coin=='etc' || $coin_config['token_type'] == 1) { //ETH对接,FFF
			$CoinClient = EthCommon($dj_address,$dj_port);
			if(!$CoinClient){
				$this->error('钱包对接失败！');
			}
			$info['coin'] = $coin;
			$info['ver'] = $CoinClient->web3_clientVersion();
			$info['coinbase'] = $CoinClient->eth_coinbase();
			$numb = $CoinClient->eth_getBalance($dj_username,"latest");//获取主账号余额
			$payfee = $CoinClient->eth_gasPrice();//获取gasprice
			$blocks = $CoinClient->eth_blockNumber();//获取区块数量
			$info['balance'] = (hexdec($numb))/1000000000000000000;//转换成ether单位显示;
			$info['payfee'] = hexdec($payfee);//wei单位显示;
			$info['blocks'] = hexdec($blocks);//wei单位显示;
			$info['num'] = M('UserCoin')->sum($coin) + M('UserCoin')->sum($coin . 'd');
		} else {
			$CoinClient = CoinClient($dj_username, $dj_password, $dj_address, $dj_port);
			if (!$CoinClient) {
				$this->error('钱包对接失败！');
			}
			$info['coin'] = $coin;
			$info['b'] = $CoinClient->getinfo();
			$info['num'] = M('UserCoin')->sum($coin) + M('UserCoin')->sum($coin . 'd');
		}
				
		$this->assign('data', $info);
		$this->display();
	}

	public function coinUser($coin){
		$dj_username = C('coin')[$coin]['dj_yh'];
		$dj_password = C('coin')[$coin]['dj_mm'];
		$dj_address = C('coin')[$coin]['dj_zj'];
		$dj_port = C('coin')[$coin]['dj_dk'];
		$CoinClient = CoinClient($dj_username, $dj_password, $dj_address, $dj_port);
		if (!$CoinClient) {
			$this->error('钱包对接失败！');
		}
		$coin_config = M('Coin')->where(array('name' => $coin))->find();
		if ($coin=='eth' || $coin=='etc' || $coin_config['token_type'] == 1) {//ETH对接20170920,FFF
			$arr = $CoinClient->eth_accounts();
		} else {
			$arr = $CoinClient->listaccounts();
		}
		if ($coin=='eth' || $coin=='etc' || $coin_config['token_type'] == 1) {//ETH对接20170920,FFF
			foreach ($arr as $k => $v) {
				if ($v < 1.0000000000000001E-5) {
					$v = 0;
				}
				$str = '';
				$numb = $CoinClient->eth_getBalance($v,"latest");
				$list[$k]['num'] = (hexdec($numb))/1000000000000000000;//转换成ether单位显示
				$str .= $v . '<br>';
				$userid = M('UserCoin')->where(array($coin.'b' => $v))->getField('userid');
				$list[$k]['addr'] = $str;
				$user_coin = M('UserCoin')->where(array('userid' => $userid))->find();
				$list[$k]['xnb'] = $user_coin[$coin];
				$list[$k]['xnbd'] = $user_coin[$coin . 'd'];
				$list[$k]['zj'] = $list[$k]['xnb'] + $list[$k]['xnbd'];
				$list[$k]['xnbb'] = $user_coin[$coin . 'b'];
				$list[$k]['coin'] = $coin;
				$list[$k]['name'] = M('User')->where(array('id' => $userid))->getField('username');
				unset($str);
			}
		} else {
			foreach ($arr as $k => $v) {
				if ($k) {
					if ($v < 1.0000000000000001E-5) {
						$v = 0;
					}
					$str = '';
					$k = $k.'';
					$addr = $CoinClient->getaddressesbyaccount($k);
					$list[$k]['num'] = $v;
					foreach ($addr as $kk => $vv) {
						$str .= $vv . '<br>';
					}
					$list[$k]['addr'] = $str;
					$userid = M('User')->where(array('username' => $k))->getField('id');
					$user_coin = M('UserCoin')->where(array('userid' => $userid))->find();
					$list[$k]['xnb'] = $user_coin[$coin];
					$list[$k]['xnbd'] = $user_coin[$coin . 'd'];
					$list[$k]['zj'] = $list[$k]['xnb'] + $list[$k]['xnbd'];
					$list[$k]['xnbb'] = $user_coin[$coin . 'b'];
					$list[$k]['coin'] = $coin;
					unset($str);
				}
			}
		}
		$this->assign('list', $list);
		$this->display();
	}

	public function coinQing($coin){
		if (!C('coin')[$coin]) {
			$this->error('参数错误！');
		}
		$info = M()->execute('UPDATE `tw_user_coin` SET `' . trim($coin) . 'b`=\'\' ;');
		if ($info) {
			$this->success('操作成功！');
		} else {
			$this->error('操作失败！');
		}
	}

	public function coinImage(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/coin/';
		$upload->autoSub = false;
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	
	public function joggle(){
		
		$data = I('post.');
		if($data){
			if (M('Config')->where(array('id' => 1))->save($data)) {
				$this->success('修改成功！');
			} else {
				$this->error('修改失败');
			}
		}
		$this->data = M('Config')->where(array('id' => 1))->find();
		$this->display();
	}

	public function joggleEdit(){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		$data = I('post.');
		if (M('Config')->where(array('id' => 1))->save($data)) {
			$this->success('修改成功！');
		} else {
			$this->error('修改失败');
		}
	}
	
	public function dhadminStatus($id = NULL, $type = NULL, $mobile = 'menu'){
		if (APP_DEMO) {
			$this->error('测试站暂时不能修改！');
		}
		if (empty($id)) {
			$this->error('参数错误！');
		}
		if (empty($type)) {
			$this->error('参数错误1！');
		}
		if (strpos(',', $id)) {
			$id = implode(',', $id);
		}
		$where['id'] = array('in', $id);
		switch (strtolower($type)) {
			case 'forbid':
				$data = array('hide' => 1);
				break;
			case 'resume':
				$data = array('hide' => 0);
				break;
			case 'repeal':
				$data = array('hide' => 2);
				break;
			case 'delete':
				$data = array('status' => -1);
				break;
			case 'del':
				if (M($mobile)->where($where)->delete()) {
					$this->success('操作成功！');
				} else {
					$this->error('操作失败！');
				}
				break;
			default:
			$this->error('操作失败！');
		}
		if (M($mobile)->where($where)->save($data)) {
			$this->success('操作成功！');
		} else {
			$this->error('操作失败！');
		}
	}

	
	/** ETH钱包高级管理 **/
	public function ethsenior($coins=NULL,$number=NULL){
		if (empty($_POST)) {
			$coin_list = M('Coin')->where(array('api_type' => 'eth','status' => 1))->select();
			$this->assign('coin_list', $coin_list);
			$coin_info = M('Coin')->where(array('name' => 'eth'))->find();
			$this->assign('coin_info', $coin_info);
			if (!$coin_info['dj_yh'] && !$coin_info['dj_mm']) {
				$this->error('请设置总钱包地址！');
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			if ($coins && $number) {
				if ($coins == 'eth') {
					$rs_url = 'Home/Queue/ethcovera99b88c77d66e55';
				} else if ($coins == 'eth') {
					$rs_url = 'Home/Queue/ethcovera99b88c77d66e55';
				} else {
					$rs_url = '/home/Queue/tokensonlinea88b77c11d0a9d/coin/'.$coins.'/block/'.$number;
				}
			} else {
				$rs_url = '';
			}
			if ($rs_url) {
				redirect($rs_url);
			} else {
				$this->error('操作失败！');
			}
		}
	}
}
?>