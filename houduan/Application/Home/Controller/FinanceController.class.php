<?php
namespace Home\Controller;

class FinanceController extends HomeController{

	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('get_balance','wallet_mas','level_user_gx','fee_num','upmyzc_tb','zrzc_all','sortByKeyAsc','upmyzc_pass','wallet_erweima_x','address_coin','zc_fasong','wallet_zrmas','wallet_zcmas','wallet_erweima_x','qianbaoaddress_log','wallet_address2','qianbaoaddress_del','qianbaoaddress_add','wallet_erweima','wallet_address',"upmyzc",'chargein','wallet_random','exchange_ajax','exchange_log','ticket_ajax','ticket_log','niumcc_log', 'withdrawal');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error(L("非法操作！"));
		}
	}

    private static $url = "https://wy.xlg.today/";
    private static $appSecret = "zS0zWBBSJQs=";
    
	//转入转出全部
	public function zrzc_all(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$user=M('user')->where('id='.$uid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$page=$_GET['page'] ? $_GET['page'] : 1;
		// $page=1;
		if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$coin=$_GET['coin'];
		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			echo json_encode(array('status'=>0,'info'=>'参数错误'));exit();
		}
		//$pages=($page-1)*10;
//		$list1=M('Myzr')->where("coinname='".$coin."' and userid=".$uid)->select();
//		$list2=M('Myzc')->where("coinname='".$coin."' and userid=".$uid)->select();
//		$all = array_merge($list1,$list2);//合并两个二维数组
//		$list=$this->sortByKeyAsc($all,'addtime');
//		$list = array_slice($list, $pages, 10);

		$arr = [];
		if($coin == 'usdt') {
			$arr = ['USDT_TRC20','USDT','USDR_ERC20'];
		}

		$list = M("CoinLog")->where(['uid' => $uid, 'coinname' => ['in', $arr]])->order('create_time desc')->page($page,10)->select();
		if(empty($list)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		foreach($list as $n=>$var){
			$list[$n]['addtime']=date("Y.m.d H:i:s",$var['create_time']);
			if($var['type']==1){
				$list[$n]['yemian']='transfer_details_r';
				$list[$n]['ye']='r';
				if($var['status']==1){
					$list[$n]['mas']='已到账';
					$list[$n]['color']='';
				}else{
					$list[$n]['mas']='待确认';
					$list[$n]['color']='color: #c2c2c2;';
				}
			}else{
				$list[$n]['yemian']='transfer_details_c';
				$list[$n]['ye']='c';
				if($var['status']==1){
					$list[$n]['mas']='已转出';
					$list[$n]['color']='';
				}else{
					$list[$n]['mas']='待审核';
					$list[$n]['color']='color: #c2c2c2;';
				}
			}
			$list[$n]['coinname']=strtoupper($var['coinname']);
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}
	//二维数组按照键值升序排序
	function sortByKeyAsc($arr, $key) {
		array_multisort(array_column($arr, $key), SORT_DESC, $arr);
		return $arr;
	}

	//切换钱包二维码
	public function wallet_erweima_x() {
		$name=@$_GET['name'];
		if($name!=''){
			require_once 'phpqrcode/phpqrcode.php';
			$value = $name;
			$errorCorrectionLevel = 'L';
			$matrixPointSize = 5;
			$QR = QRcode::png($value, false, $errorCorrectionLevel, $matrixPointSize, 2);
		}
		$this->error('币种错误');
	}

	//转入详情查询
	public function wallet_zrmas(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$dui_xx=M('myzr')->where("userid=".$uid.' and id='.$id)->find();
		if(empty($dui_xx)){
			$this->error('参数错误');
		}
		$coins=$dui_xx['coinname'];
		$usercoin=M('UserCoin')->where(array('userid' => $uid))->find();
		$dui_xx['addtime']=date("Y.m.d H:i:s",$dui_xx['addtime']);
		$coin=M('Coin')->where("name='".$coins."'")->find();
		$dui_xx['img']='/Upload/coin/'.$coin['img'];
		$dui_xx['myadd']=$usercoin[$coins.'b'];
		$dui_xx['coin_name']=strtoupper($coins);
		$dui_xx['coin_title']=$coin['title'];
		if($dui_xx['status']==1){
			$dui_xx['sta_mas']='充值成功';
		}else if($dui_xx['status']==0){
			$dui_xx['sta_mas']='等待审核';
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','user'=>$dui_xx));exit();
	}

	//转出详情查询
	public function wallet_zcmas(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$id=$_GET['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$dui_xx=M('myzc')->where("userid=".$uid.' and id='.$id)->find();
		if(empty($dui_xx)){
			$this->error('参数错误');
		}
		$coins=$dui_xx['coinname'];
		$usercoin=M('UserCoin')->where(array('userid' => $uid))->find();
		$dui_xx['addtime']=date("Y.m.d H:i:s",$dui_xx['addtime']);
		$coin=M('Coin')->where("name='".$coins."'")->find();
		$dui_xx['img']='/Upload/coin/'.$coin['img'];

		$dui_xx['myadd']=$usercoin[$coins.'b'];
		$dui_xx['coin_name']=strtoupper($coins);
		$dui_xx['coin_title']=$coin['title'];
		if($dui_xx['status']==1){
			$dui_xx['sta_mas']='提现成功';
		}else if($dui_xx['status']==0){
			$dui_xx['sta_mas']='等待审核';
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','user'=>$dui_xx));exit();
	}

	//验证安全密码
	public function upmyzc_tb(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		$member=M('User')->field('sta_tibi')->where("id=".$uid)->find();
		if(empty($member)){
			$this->error('请先登录');
		}
		if($member['sta_tibi']==0){
			$this->error(L('你已被禁止操作'));
		}
		$this->success('验证成功');
	}

	//验证安全密码
	public function upmyzc_pass(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		$member=M('User')->field('invit,paypassword,sta_tibi')->where("id=".$uid)->find();
		if(empty($member)){
			$this->error('请先登录');
		}
		if($member['sta_tibi']==0){
			$this->error(L('你已被禁止操作'));
		}
		$paypassword=$_POST['paypassword'];
		if($paypassword==''){
			$this->error('请输入资产密码');
		}
		if(md5($paypassword.$member['invit'])!=$member['paypassword']){
			$this->error('资产密码错误');
		}
		$this->success('验证成功');
	}

	//钱包币列表
	public function address_coin(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$coin_list=M('Coin')->field('name,js_yw,title,img')->where("id>1 and status=1")->select();
		if(empty($coin_list)){
			$this->error('暂无币种');
		}
		$cfg=M('Config')->where('id=1')->find();
		$suiji=rand(1111,9999).'_'.time();
		session('qianbao_suiji',$suiji);
		echo json_encode(array('status'=>1,'info'=>'获取成功','coin'=>$coin_list,'suiji'=>$suiji,'cfg'=>$cfg));exit();
	}

	//用户钱包地址删除
	public function qianbaoaddress_del(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$user=M('user')->where('id='.$uid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		if(cookie('qianbaoaddress_del')=='qianbaoaddress_del'){
			$this->error('请勿频繁操作');
		}
		$qbaddress=M('QianbaoAddress')->field('id')->where('userid='.$uid.' and id='.$id)->find();
		if(empty($qbaddress)){
			$this->error('参数错误');
		}
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_qianbao_address')->where('id='.$id)->delete();
			if(check_arr($rs)) {
				$mo->commit();
				cookie('qianbaoaddress_del','qianbaoaddress_del',4);
				$this->success('删除成功');
			}else {
				$mo->rollback();
				$this->error('删除失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('删除失败');
		}
	}

	//用户钱包地址添加
	public function qianbaoaddress_add(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$cfg=M('Config')->where('id=1')->find();
		$user=M('user')->where('id='.$uid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		if(cookie('qianbaoaddress_add')=='qianbaoaddress_add'){
			$this->error('请勿频繁操作');
		}
		$coin=$_POST['coin'];
		$address=$_POST['address'];
		$name=$_POST['name'];
		if($coin==''){
			$this->error('请选择币种');
		}
		$dizhi=M('QianbaoAddress')->where("coin='".$coin."' and userid=".$uid)->count();
		if($cfg['add_num']>0){
			if($dizhi>=$cfg['add_num']){
				$this->error('只能添加'.$cfg['add_num'].'个地址');
			}
		}
		$dizhi2=M('QianbaoAddress')->where("address='".$address."'")->find();
// 		if($dizhi2){
// 			$this->error('地址已存在');
// 		}
		if($address==''){
			$this->error('请输入钱包地址');
		}
		if($name==''){
			$this->error('请输入备注');
		}
		if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error('请选择币种');
		}
		if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$address)){
			$this->error('钱包地址不能输入特殊字符');
		}
		if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$name)){
			$this->error('备注不能输入特殊字符');
		}
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_qianbao_address')->add(array('userid'=>$uid,'coin'=>$coin,'coinname'=>strtoupper($coin),'name'=>$name,'address'=>$address,'time_add'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('qianbaoaddress_add','qianbaoaddress_add',4);
				$this->success('钱包地址添加成功');
			}else {
				$mo->rollback();
				$this->error('添加失败');
			}
		}catch(\Think\Exception $e){
			$mo->rollback();
			$this->error('添加失败');
		}
	}

	//用户钱包地址
	public function qianbaoaddress_log(){
		$uid=userid();
		if(!is_numeric($uid)){
			$this->error('请先登录');
		}
		if($uid<=0){
			$this->error('请先登录');
		}
		$page=$_GET['page'];
		$coin=$_GET['coin'];
		if($page=='' || !is_numeric($page)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		$pages=($page-1)*10;
		$list = M('QianbaoAddress')->where("userid=".$uid)->order('id desc')->limit($pages,10)->select();
		foreach($list as $k => $v){
			$coin=M('Coin')->field('img')->where("name='".$v['coin']."'")->find();
			$list[$k]['img']=$coin['img'];
			$list[$k]['address2']=$v['address'];
			$list[$k]['address']=substr($v['address'],0,12).'.....'.substr($v['address'],-12);
			$list[$k]['time_add']=date("Y-m-d H:i:s",$v['time_add']);
		}
		if(empty($list)){
			echo json_encode(array('status'=>0,'info'=>'暂无数据'));exit();
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','data'=>$list));exit();
	}

	//切换钱包地址
	public function wallet_address2(){
		$userid=userid();
		if (!is_numeric($userid)) {
			$this->error('请先登录');
		}
		$user=M('user')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$coin=@$_GET['coin'];
		$name=@$_GET['name'];
		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error('币种错误');
		}
		$coin_arr=M('Coin')->field('address,wangluo')->where("name='".$coin."'")->find();
		if(empty($coin_arr)){
			$this->error('币种错误');
		}
		$wangluo=explode('|',$coin_arr['wangluo']);
		$address=explode('|',$coin_arr['address']);
		$count=count($wangluo);
		$address_x='';
		$j=0;
		for($i=0;$i<$count;$i++){
			if($wangluo[$i]==$name){
				$j=1;
				$address_x=$address[$i];
			}
		}
		if($j==0){
			$this->error('参数错误');
		}
		$address2=substr($address_x,0,16).'....'.substr($address_x,-16);
		echo json_encode(array('code'=>1,'msg'=>'获取成功','wangluo'=>$name,'address'=>$address_x,'address2'=>$address2));exit;
	}

	//钱包地址
	public function wallet_address(){
		$userid=userid();
		if (!is_numeric($userid)) {
			$this->error('请先登录');
		}
		$user=M('user')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$coin=@$_GET['coin'];
		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error('币种错误');
		}
		$coin_arr=M('Coin')->field('address,address_ptb,wangluo,type')->where("name='".$coin."'")->find();
		if(empty($coin_arr)){
			$this->error('币种错误');
		}
		if($coin_arr['type']=='ptb'){
			$address=$coin_arr['address_ptb'];
			$address2=substr($address,0,16).'....'.substr($address,-16);
			echo json_encode(array('code'=>1,'msg'=>'获取成功','address'=>$address,'address2'=>$address2));exit;
		}else{
			$wangluo=explode('|',$coin_arr['wangluo']);
			$address=explode('|',$coin_arr['address']);
			$address2=substr($address[0],0,16).'....'.substr($address[0],-16);
			echo json_encode(array('code'=>1,'msg'=>'获取成功','count'=>count($wangluo),'wangluo_arr'=>$wangluo,'address_arr'=>$address,'wangluo'=>$wangluo[0],'address'=>$address[0],'address2'=>$address2));exit;
		}
	}

	//钱包二维码
	public function wallet_erweima() {
		$coin=@$_GET['coin'];
		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error('币种错误');
		}
		if($coin){
			require_once 'phpqrcode/phpqrcode.php';
			$coin_arr=M('Coin')->field('address')->where("name='".$coin."'")->find();
			$value = $coin_arr['address'];
			$errorCorrectionLevel = 'L';
			$matrixPointSize = 5;
			$QR = QRcode::png($value, false, $errorCorrectionLevel, $matrixPointSize, 2);
		}
		$this->error('币种错误');
	}

	//转出发送短信
	public function zc_fasong($coin,$num){
		$coin=strtoupper($coin);
		$config=M('Config')->field('mobile_fs_zc,smsqm,smspass,smsname')->where(array('id' => 1))->find();
		$mobile=$config['mobile_fs_zc'];
		if($mobile){
			$content = "转出". $coin.':'.$num;
			$sign = "【".$config['smsqm']."】";
			$smsapi = "http://api.smsbao.com/";
			$user = $config['smsname']; //短信平台帐号
			$pass = md5($config['smspass']); //短信平台密码
			$content = $sign.$content;
			$sendurl = $smsapi."sms?u=".$user."&p=".$pass."&m=".$mobile."&c=".urlencode($content);
			$result =file_get_contents($sendurl);
		}
	}

	//转出手续费
	public function fee_num(){
		$userid=userid();
		if (!is_numeric($userid)) {
			$this->error('请先登录');
		}
		$user=M('user')->field('level_user')->where('id='.$userid)->find();
		if(empty($user)){
			$this->error('请先登录');
		}
		$coin=$_POST['coin'];
		$num=$_POST['num'];
		if(is_numeric($num)){
			if($num>0){
				if(!preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
					$coinarr=M('Coin')->field('zc_fee,zc_fee_sta,zc_jyz')->where("name='".$coin."'")->find();
					if($coinarr){
						if($coinarr['zc_fee_sta']==1){
							$fee = round(($num / 100) * $coinarr['zc_fee'], 6);
							$shiji = round($num - $fee, 6);
						}else if($coinarr['zc_fee_sta']==2){
							$fee=$coinarr['zc_fee'];
							$shiji=$num-$fee;
							if($shiji<=0){
								$shiji=0;
							}
						}else if($coinarr['zc_fee_sta']==3){
							$userlevel=M('LevelUser')->field('fee_zc,fee_zc_type')->where('id='.$user['level_user'])->find();
							if($userlevel['fee_zc_type']==1){
								$fee = $userlevel['fee_zc'];
								$shiji = round($num - $fee, 6);
							}else{
								$fee = round($num * $userlevel['fee_zc']/100, 6);
								$shiji = round($num - $fee, 6);
							}
						}
						$jyz=round($num*$coinarr['zc_jyz'],6);
						echo json_encode(array('fee' => $fee,'jyz' => $jyz,'shiji' =>$shiji));exit;
					}
				}
			}
		}
		echo json_encode(array('num' => 0,'shiji' =>0));exit;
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

	// USDT提现
	public function withdrawal() {
		$coin=$_POST['coin'] ?: 'USDT';
		$addr=$_POST['addr'];
		$paypassword=$_POST['paypassword'];
		$email=$_POST['email'];
		$num=$_POST['num'];
		$coin_name = strtoupper($_POST['coinname']); // 加上了主网的币种名称

		if (checkstr($coin) || checkstr($num)) {
			$this->error(L('您输入的信息有误！'));
		}

		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error(L('币种错误！'));
		}
		$userid=userid();
		if (!userid()) {
			$this->error(L('您没有登录请先登录！'));
		}
		if(cookie('zhuanchu')=='zhuanchu'){
			$this->error(L('请勿频繁操作！'));
		}
		$user_info = M('user')->where(array('id'=>userid()))->find();
		if($user_info['sta_tibi']==0){
			$this->error(L('你已被禁止操作'));
		}
// 		if($user_info['level_user']==1){
// 			$this->error(L('LV0会员不能转出'));
// 		}
		if($addr==''){
			$this->error(L('请输入转出地址'));
		}
		if($num==''){
			$this->error(L('请输入转出数量'));
		}
		if (!check($addr, 'dw')) {
			$this->error(L('请输入正确的钱包地址'));
		}
		if (strlen($addr)<30) {
			$this->error(L('请输入正确的钱包地址'));
		}
		if (md5($paypassword.$user_info['invit']) != $user_info['paypassword']) {
			$this->error(L('资产密码错误！'));
		}
		$num = abs($num);
		if (!is_numeric($num)) {
			$this->error(L('请输入正确的转出数量'));
		}
		if ($num<=0) {
			$this->error(L('请输入正确的转出数量'));
		}
		$num=intval($num*1000000)/1000000;
		$Coins = M('Coin')->where(array('name' => $coin))->find();
		if (!$Coins) {
			$this->error(L('币种错误！'));
		}

		// 转账地址
// 		switch ($coin_name) {
// 			case 'USDT':
// 				$from_addr = self::$omni;
// 				break;
// 			case 'USDT_TRC20':
// 				$from_addr = self::$trc;
// 				break;
// 			case 'USDT_ERC20':
// 				$from_addr = self::$erc;
// 				break;
// 		}

		// 记录提现手续费
		$fee = $coin_name == 'USDT' ? 18 : 1;

		if($num < $fee) {
			$this->error(L('手续费不足，请确认数量足够后重试'));
		}
		
		// 记录提现日志
			$data = [
				'appid' => self::$appSecret,
				'uid' => $userid,
				'to' => $addr,
				'memo' => '提现转出',
				'amount' => $num,
				'fee_amount' => $fee,
				'create_time' => time(),
				'status' => 0,
				'coinname' => $coin_name,
				'type' => 2,
				'coin' => $coin,
			];
			M('CoinLog')->add($data);

			// 扣除USDT数量
			M('UserCoin')->where(array('userid' => $userid))->setDec($coin, $num);
			M('UserCoin')->where(array('userid' => $userid))->setInc($coin.'d', $num);

			$this->success(L('转出成功,请等待审核!'));

		// 发起提现
// 		$with_data = [
// 			'appid' => self::$appSecret,
// 			'name' => $coin_name,
// 			'to' => $addr,
// 			'amount' => $num - $fee,
// 		];

// // 		$sign = self::getSign($with_data);
// // 		$with_data['sign'] = $sign;
// 		$res = self::request_post(self::$url.'address/withdraw', json_encode($with_data));

// 		file_put_contents(RUNTIME_PATH . "Logs/test2.txt", json_encode($res), FILE_APPEND);
// 		if($res['status'] == 1) {
// 			// 记录提现日志
// 			$data = [
// 				'appid' => self::$appSecret,
// 				'uid' => $userid,
// 				'hash' => $res['data']['hash'],
// 				'from' => $from_addr,
// 				'to' => $addr,
// 				'memo' => '提现转出',
// 				'amount' => $num,
// 				'fee_amount' => $fee,
// 				'create_time' => time(),
// 				'status' => 1,
// 				'coinname' => 'USDT'.$coin_name,
// 				'type' => 2,
// 			];
// 			M('CoinLog')->add($data);

// 			// 扣除USDT数量
// 			M('UserCoin')->where(array('userid' => $userid))->setDec('usdt', $num);
// 			M('QianbaoAddress')->where(['coinname' => $coin_name, 'userid' => $userid, 'address' => $addr])->setDec('amount', $num);

// 			file_put_contents(RUNTIME_PATH . "Logs/test.txt", date('Y-m-d H:i:s').'提现:'.json_encode($res), FILE_APPEND);

// 			$this->success(L('转出成功!'));
// 		} else {
// 			$this->success(L('转出失败!'));
// 		}
	}
	
	public function get_balance() {
		// 发起查询
		$with_data = [
			'appid' => self::$appId,
			'method'=> 'get_balance',
			'name' => "USDT_TRC20",
			'address' => 'TKf4aEj5pJzEJWrCSwkdzSsYmnHzJbtibM', //self::$trc,
		];

		$sign = self::getSign($with_data);
		$with_data['sign'] = $sign;
		$res = self::request_post(self::$url, $with_data);
		print_r($res);die;
	}

	public function request_post($url = '', $param = '') {
		if (empty($url) || empty($param)) {
			return false;
		}

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$url);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_SSLVERSION, 1);
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
		$data = curl_exec($ch);
		curl_close($ch);
		return json_decode($data,true);
	}

	public static function getSign($data)
	{
		$signPars = "";
		ksort($data);
		foreach ($data as $k => $v) {
			if ("sign" != $k && "" != $v && $v != "0") {
				$signPars .= $k . "=" . $v . "&";
			}
		}
		$signPars .= "key=" . self::$appSecret;
		return strtoupper(md5($signPars));
	}

	//钱包转出处理
	public function upmyzc(){
		$coin=$_POST['coin'];
		$addr=$_POST['addr'];
		$paypassword=$_POST['paypassword'];
		$email=$_POST['email'];
		$num=$_POST['num'];
		//file_put_contents('/tmp/111.txt', $coin. " ". $addr. " ". $paypassword. " " .$num . PHP_EOL, FILE_APPEND);
		if (checkstr($coin) || checkstr($num)) {
			$this->error(L('您输入的信息有误！'));
		}

		if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$coin)){
			$this->error(L('币种错误！'));
		}
		$userid=userid();
		if (!userid()) {
			$this->error(L('您没有登录请先登录！'));
		}
		if(cookie('zhuanchu')=='zhuanchu'){
			$this->error(L('请勿频繁操作！'));
		}
		$user_info = M('user')->where(array('id'=>userid()))->find();
		if($user_info['sta_tibi']==0){
			$this->error(L('你已被禁止操作'));
		}
		if($user_info['level_user']==1){
			$this->error(L('LV0会员不能转出'));
		}
		if($addr==''){
			$this->error(L('请输入转出地址'));
		}
		if($num==''){
			$this->error(L('请输入转出数量'));
		}
		if (!check($addr, 'dw')) {
			$this->error(L('请输入正确的钱包地址'));
		}
		if (strlen($addr)<30) {
			$this->error(L('请输入正确的钱包地址'));
		}
		if (md5($paypassword.$user_info['invit']) != $user_info['paypassword']) {
			$this->error(L('资产密码错误！'));
		}
		$num = abs($num);
		if (!is_numeric($num)) {
			$this->error(L('请输入正确的转出数量'));
		}
		if ($num<=0) {
			$this->error(L('请输入正确的转出数量'));
		}
		$num=intval($num*1000000)/1000000;
		$Coins = M('Coin')->where(array('name' => $coin))->find();
		if (!$Coins) {
			$this->error(L('币种错误！'));
		}
		if($coin=='uti'){
			$userlevel=M('LevelUser')->field('fee_zc,fee_zc_type,zc_min,trade_cs,trade_num')->where('id='.$user_info['level_user'])->find();
			if($userlevel['trade_cs']>0){
				$count=M('Myzc')->where('userid='.$userid.' and status<2')->count();
				if($count>=$userlevel['trade_cs']){
					$this->error(L('转出次数达到限制'));
				}
			}
			if($userlevel['trade_num']>0){
				$count_num=M('Myzc')->field('num')->where('userid='.$userid.' and status<2')->sum('num');
				if($count_num>=$userlevel['trade_num']){
					$this->error(L('转出数量达到限制'));
				}
				if(($count_num+$num)>$userlevel['trade_num']){
					$this->error(L('转出数量达到限制'));
				}
			}
		}
		if($Coins['zc_min_status']!=1){
			$myzc_min = ($Coins['zc_min'] ? abs($Coins['zc_min']) : 0.0001);
		}else{
			$userlevel=M('LevelUser')->field('fee_zc,fee_zc_type,zc_min')->where('id='.$user_info['level_user'])->find();
			if(empty($userlevel)){
				$this->error('会员等级错误');
			}
			$myzc_min = ($user_info['zc_min'] ? abs($user_info['zc_min']) : 0.0001);
		}
		$myzc_max = ($Coins['zc_max'] ? abs($Coins['zc_max']) : 10000000);
		if ($num < $myzc_min) {
			$this->error(L('转出数量不能低于').$myzc_min);
		}
		if ($myzc_max < $num) {
			$this->error(L('转出数量最高限制').$myzc_max);
		}

		if($Coins['mention_time'] && $Coins['mention_num']){
			$map['addtime'] = ['BETWEEN',[(time()-60*60*$Coins['mention_time']),time()]];
			$map['userid'] = userid();

			if(M('Myzc')->where($map)->count()+1>$Coins['mention_num']){
				$this->error('你在'.$Coins['mention_time'].'小时提现次数已超过'.$Coins['mention_num']);
			}
		}

		$user_coin = M('UserCoin')->where(array('userid' => userid()))->find();
		if ($user_coin[$coin] < $num) {
			$this->error(L('可用余额不足'));
		}
		$jyz=round($num*$Coins['zc_jyz'],6);
		if($user_coin['jyzhi']<$jyz){
			$this->error('经验值不足');
		}
		$qbdz = $coin . 'b';

		if($Coins['zc_fee_sta']==1){
			if($Coins['zc_fee']>0){
				$fee = round(($num / 100) * $Coins['zc_fee'], 6);
				$mum = round($num - $fee, 6);
			}else{
				$fee = 0;
				$mum = $num;
			}
		}else if($Coins['zc_fee_sta']==2){
			$fee=$Coins['zc_fee'];
			$mum=$num-$fee;
			if($mum<=0){
				$mum=0;
			}
		}else{
			$userlevel=M('LevelUser')->field('fee_zc,fee_zc_type')->where('id='.$user_info['level_user'])->find();
			if(empty($userlevel)){
				$this->error('会员等级错误');
			}
			if($userlevel['fee_zc_type']==1){
				$fee = $userlevel['fee_zc'];
				$mum = round($num - $fee, 6);
			}else{
				if($userlevel['fee_zc']>0){
					$fee = round($num * $userlevel['fee_zc']/100, 6);
					$mum = round($num - $fee, 6);
				}else{
					$fee = 0;
					$mum = $num;
				}
			}
		}


		if ($mum < 0) {
			$this->error(L('转出数量错误！'));
		}

		if ($Coins['type'] == 'rgb' || $Coins['type'] == 'ptb') {
			$peer = M('UserCoin')->where(array($qbdz => $addr))->find();
			if (!$peer) {
				$this->error(L('转出地址不存在！'));
			}
			$auto_status = ($Coins['zc_zd'] && ($num < $Coins['zc_zd']) ? 1 : 0);
			$mo = M();
			$mo->execute('set autocommit=0');
			$mo->execute('lock tables tw_user_coin write ,tw_myzc write ,tw_myzr write ,tw_myzc_fee write,tw_user write');
			$rs = array();
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => userid()))->setDec($coin, $num);
			if($jyz>0){
				$rs[] = $mo->table('tw_user_coin')->where(array('userid' => userid()))->setDec('jyzhi', $jyz);
				$rs[] = $mo->table('tw_finance')->add(array('userid'=>userid(),'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$jyz,'num'=>$user_coin['jyzhi'],'mum'=>($user_coin['jyzhi']-$jyz),'type'=>0,'name'=>'upmyzc','remark'=>'转出币','protypemas'=>'转出币','czfee'=>$num,'addtime'=>time(),'protype'=>17,'status'=>1));;
			}
			$rs[] = $mo->table('tw_myzc')->add(array('userid' => userid(),'jyz'=>$jyz, 'username' => $addr, 'coinname' => $coin, 'txid' => md5($addr . $user_coin[$coin . 'b'] . time()), 'num' => $num, 'fee' => $fee, 'mum' => $mum, 'addtime' => time(), 'status' => $auto_status));
			if($auto_status==1){
				$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $peer['userid']))->setInc($coin, $mum);
				$rs[] = $mo->table('tw_myzr')->add(array('userid' => $peer['userid'], 'username' => $user_coin[$coin . 'b'], 'coinname' => $coin, 'txid' => md5($user_coin[$coin . 'b'] . $addr . time()), 'num' => $num, 'fee' => 0, 'mum' => $mum, 'addtime' => time(), 'status' => 1));
			}
			if (check_arr($rs)) {
				$shengyjyz=$user_coin['jyzhi']-$jyz;
				$this->level_user_gx($userid,$shengyjyz);
				$mo->execute('commit');
				$mo->execute('unlock tables');
				cookie('zhuanchu','zhuanchu',4);
				session('myzc_verify', null);


				$this->zc_fasong($coin,$num);
				$this->success(L('转账成功！'));
			} else {
				$mo->execute('rollback');
				$this->error(L('转账失败!'));
			}
		}
		if ($Coins['type'] == 'qbb') { //钱包币
			$mo = M();
			$dqxz=0;
			if ($dqxz==1) {
			} else {
				debug($Coin, "开始钱包币站外转出");
				$dj_username = $Coins['dj_yh'];
				$dj_password = $Coins['dj_mm'];
				$dj_address = $Coins['dj_zj'];
				$dj_port = $Coins['dj_dk'];
				$coin_config = M('Coin')->where(array('name' => $coin))->find();
				if ($coin_config['api_type'] == 'eth'){  //ETH对接,FFF
					$auto_status = 0;
					$EthClient = EthCommon($dj_address,$dj_port);
					$result = $EthClient->web3_clientVersion();
					if (!$result) {
						$this->error(L('钱包链接失败！'));
						exit;
					}
					$auto_status = ($Coins['zc_zd'] && ($num < $Coins['zc_zd']) ? 1 : 0);
					debug(array("zc_zd" => $Coin["zc_zd"], "mum" => $mum, "auto_status" => $auto_status), "是否需要审核");

					//$numb = $EthClient->eth_getBalance($dj_username);//获取主账号余额
					// 代币
					if($coin_config['name'] != 'eth'){
						$hydz = $coin_config['dj_hydz'];
						$wei = 1e18; //手续费
						if($coin_config['name'] == "usdt"){
							$wei = 1000000; //手续费
						}
						$methodid = '0xa9059cbb';
						$url='https://api.etherscan.io/api?module=account&action=tokenbalance&contractaddress='.$hydz.'&address='.$dj_username.'&tag=latest&apikey=ERXIYCNF6PP3ZNQAWICHJ6N5W7P212AHZI';
						file_put_contents('/tmp/111.txt', 'url:' . $url . PHP_EOL, FILE_APPEND);
						$fanhui = file_get_contents($url);
						$fanhui = json_decode($fanhui,true);
						if ($fanhui['message']=='OK') {
							$numb = $fanhui['result']/$wei;//18位小数
						}else{
							$numb = 0;
						}
					}else{
						$url = "https://api.etherscan.io/api?module=account&action=balance&address='.$dj_username.'&tag=latest&apikey=ERXIYCNF6PP3ZNQAWICHJ6N5W7P212AHZI";
						$fanhui = file_get_contents($url);
						$fanhui = json_decode($fanhui,true);
						$wei = 1e18;
						if ($fanhui['message']=='OK') {
							$numb = $fanhui['result']/$wei;//18位小数
						}else{
							$numb = 0;
						}
						//$numb = $EthClient->fromWei($numb);//获取主账号余额
					}
					file_put_contents('/tmp/111.txt', 'wei:' . $wei .' end ' . $dj_username. " ". $numb . PHP_EOL, FILE_APPEND);
					if ($numb < $num) {
						$this->error(L('系统繁忙,请稍后再试')); //钱包余额不足
					}
				} elseif ($coin_config['api_type'] == 'btc') { //比特系RPC调用
					$auto_status = 0;
					$CoinClient = CoinClient($dj_username, $dj_password, $dj_address, $dj_port, 5, array(), 1);
					$json = $CoinClient->getinfo();
					if (!isset($json['version']) || !$json['version']) {
						$this->error(L('钱包链接失败！'));
					}
					$valid_res = $CoinClient->validateaddress($addr);
					if (!$valid_res['isvalid']) {
						$this->error($addr . L('不是一个有效的钱包地址！'));
					}
					$auto_status = ($Coins['zc_zd'] && ($num < $Coins['zc_zd']) ? 1 : 0);
					debug(array("zc_zd" => $Coin["zc_zd"], "mum" => $mum, "auto_status" => $auto_status), "是否需要审核");
					if ($json['balance'] < $num) {
						$this->error(L('系统繁忙,请稍后再试')); //钱包余额不足
					}
				} else {
					$auto_status = 0;
				}
				try{
					$mo = M();
					$mo->execute('set autocommit=0');
					$mo->execute('lock tables tw_user_coin write ,tw_finance write ,tw_level_user write ,tw_myzc write ,tw_myzr write ,tw_myzc_fee write,tw_user write');
					$rs = array();
					$rs[] = $r = $mo->table('tw_user_coin')->where(array('userid'=>userid()))->setDec($coin,$num);
					if($jyz>0){
						$rs[] = $mo->table('tw_user_coin')->where(array('userid' => userid()))->setDec('jyzhi', $jyz);
						$rs[] = $mo->table('tw_finance')->add(array('userid'=>userid(),'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$jyz,'num'=>$user_coin['jyzhi'],'mum'=>($user_coin['jyzhi']-$jyz),'type'=>0,'name'=>'upmyzc','remark'=>'转出币','protypemas'=>'转出币','czfee'=>$num,'addtime'=>time(),'protype'=>17,'status'=>1));;
					}
					$rs[] = $aid = $mo->table('tw_myzc')->add(array('userid'=>userid() ,'jyz'=>$jyz,'username'=>$addr ,'coinname'=>$coin ,'num'=>$num ,'fee'=>$fee ,'mum'=>$mum ,'addtime'=>time() ,'status'=>$auto_status));
					// 处理资金变更日志-----------------S
					// 转出人记录
					$user_zj_coin = $mo->table('tw_user_coin')->where(array('userid' => userid()))->find();
					// 处理资金变更日志-----------------E
					//$mum是扣除手续费后的金额
					if (check_arr($rs)) {
						if ($auto_status) {
							if ($coin_config['api_type']=='eth' && $coin_config['name']=='eth') { //以太坊20171110
								$i2=1;
								$EthClient = EthCommon($dj_address, $dj_port);
								$mum = $EthClient->toWei($mum);
								$sendrs = $EthClient->eth_sendTransaction($dj_username,$addr,$dj_password,$mum);
								//print_r($sendrs);
							} elseif ($coin_config['api_type']=='eth' && $coin_config['name']!='eth') {
								$i2=2;
								$rpc_api_address = '103.229.67.224';
								$rpc_api_port = '8088';
								$constadd = $coin_config['dj_hydz'];
								$url = sprintf("http://%s:%s/send_dai?from_address=%s&wallet_password=%s&to_address=%s&money=%s&contract_address=%s&dai_times=%s",$rpc_api_address, $rpc_api_port ,$dj_username, $dj_password, $addr, $mum, $constadd, strval(intval($wei)));
								file_put_contents('/tmp/111.txt', date("Y-m-d H:i:s") ." url: ". $url . PHP_EOL, FILE_APPEND);
								$result = $this->send_curl($url);
								$result = json_decode($result, true);
								$sendrs = $result['result'];
								//$EthClient = EthCommon($dj_address, $dj_port);
								//$mum = dechex ($mum*10000);//代币的位数10000
								//$mum = dechex ($mum*pow(10,18));//代币的位数10000
								file_put_contents('/tmp/111.txt', date("Y-m-d H:i:s") ." mum: ". $mum . PHP_EOL, FILE_APPEND);
								//$mum = dechex ($mum*$wei);//代币的位数10000
								//	if($coin == "usdt"){
								// $url = "http://127.0.0.1:19999/count2?num=" . $mum;
								//} else{
								//$url = "http://127.0.0.1:19999/count1?num=" . $mum;
								//	}
								//$mum = file_get_contents($url);
								//$amounthex = sprintf("%064s",$mum);
								//$addr2 = explode('0x',  $addr)[1];//接受地址
								//$dataraw = '0xa9059cbb000000000000000000000000'.$addr2.$amounthex;//拼接data
								//$constadd = $coin_config['dj_hydz'];
								//$constadd = '0xd4b6f4c9af70c3287979228c34ec9c880847f608';//合约地址
								//file_put_contents('/tmp/111.txt', "constadd: ". $dataraw . PHP_EOL, FILE_APPEND);
								//$sendrs = $EthClient->eth_sendTransactionraw($dj_username,$constadd,$dj_password,$dataraw);
								//转出账户,合约地址,转出账户解锁密码,data值
							} else { //其他币20170922
								$i2=3;
								$sendrs = $CoinClient->sendtoaddress($addr, floatval($mum));
							}
							file_put_contents('/tmp/111.txt', "sendrs: ". json_encode($sendrs) . " " . $dj_username . " pass: ". $dj_password . PHP_EOL, FILE_APPEND);
							if ($sendrs) {
								$res = $mo->table('tw_myzc')->where(array('id'=>$aid))->save(array('txid'=>$sendrs));
								$dqjyz=$user_coin['jyzhi']-$jyz;
								$this->level_user_gx($userid,$dqjyz);
								$mo->execute('commit');
								$mo->execute('unlock tables');
								cookie('zhuanchu','zhuanchu',4);
								$this->zc_fasong($coin,$num);
								$this->success(L('转出成功!'));
							} else{
								$mo->execute('rollback');
								$mo->execute('unlock tables');
								$this->error(L('转出失败!3--1'));
								throw new \Think\Exception(L('转出失败!1'));
							}
						} else {
							$dqjyz=$user_coin['jyzhi']-$jyz;
							$this->level_user_gx($userid,$dqjyz);
							$mo->execute('commit');
							$mo->execute('unlock tables');
							cookie('zhuanchu','zhuanchu',4);
							session('myzc_verify', null);
							$this->zc_fasong($coin,$num);
							$this->success(L('转出成功,等待审核'));
						}
					} else {
						$mo->execute('rollback');
						$mo->execute('unlock tables');
						$this->error(L('转出失败!3--2'));
						throw new \Think\Exception(L('转出失败!2'));
					}
				}catch(\Think\Exception $e){
					$mo->execute('rollback');
					$mo->execute('unlock tables');
					$this->error(L('转出失败!3-4-3'));
				}
				if (!$auto_status) {
					$flag = 1;
				} else if ($auto_status && $sendrs) {
					$flag = 1;
					if ($coin=='eth' or $coin=='kpc8') { //以太坊20170922
						if(!$sendrs){
							$flag = 0;
						}
					} else {
						$arr = json_decode($sendrs, true);
						if (isset($arr['status']) && ($arr['status'] == 0)) {
							$flag = 0;
						}
					}
				} else {
					$flag = 0;
				}
				if (!$flag) {
					$this->error(L('钱包服务器转出币种失败,请手动转出'));
				} else {
					cookie('zhuanchu','zhuanchu',4);
					$this->success(L('转出成功!'));
				}
			}
		}
	}

	//更新个人等级
	public function level_user_gx($userid,$dqjyz){
		//查询会员经验值
		//查询会员实名直推人数

		if(is_numeric($userid)){
			$usercoin=M('UserCoin')->field('jyzhi')->where('userid='.$userid)->find();
			$ztren_num=M('User')->field('id')->where('idstate=2 and zt_ren='.$userid)->count();
			if($ztren_num<=0){
				$ztren_num=0;
			}
			$level_user=M('LevelUser')->field('id')->where('empirical_num<='.$dqjyz.' and zt_ren<='.$ztren_num)->order('id desc')->find();
			if($level_user){
				M('User')->where('id='.$userid)->save(array('level_user'=>$level_user['id'],'time_xg'=>time()));
			}
		}

	}

}

?>
