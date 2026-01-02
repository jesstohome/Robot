<?php
namespace Admin\Controller;

class UserController extends AdminController{
  
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('qianbao','index_shiming','shiming_no_mas','shiming_ok_mas','index_shiming_sifang','gxss','index_shiming_mas','weixinExcel','zhifubaoExcel','zhifubao','zhifubao_edit','weixin','weixin_edit','finance_edit','finance','otc_coin','otc_chongzhi_ajax','otc_chongzhi','gx_level','sj_level','shiming_ok','shiming_no','dai_no','dai_start','tuandui_no','tuandui_start','ztj_no','ztj_start','kjfhong_no','kjfhong_start','jqfhong_no','jqfhong_start','useradd','jiedong_10fenzhong','address','tibi_no','tibi_start','feed','feed_edit','get_childs','getTreeInfo','getTreeBaseInfo','getTree','tupu_tuijian','tupu_tuijian2','chongzhi_otc','chongzhi_ajax','chongzhi','index_wjh','generat',"index","edit","edit2","status","admin","adminEdit","adminStatus","auth","authEdit","authStatus","authStart","authAccess","updateRules","authAccessUp","authUser","authUserAdd","authUserRemove","wallet",'walletadd',"walletEdit","walletStatus","bank","bankEdit","bankStatus","coin","coinEdit","coinFreeze","coin_otc","coinotcEdit","coinotcFreeze","coinLog","coinotcLog","setpwd","amountlog","userExcel",'financeExcel','coinExcel',"shimingExcel",'shiming_sifangExcel',"loginadmin","coin_ieo",'shiming_tuandui',"generat2","dong_ky","del_feed","orders_excel2","excel_del","excellist","daoru","drniumc","shenhe","shiming_shenhe","shiming_shenhe2","start_shop","close_shop",'billlist','post_guoma','status2','tixian_shop','beizhu','finance_delbank','level','level_add','level_edit','level_del');
	
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	public function finance_delbank(){
	    $id = $_GET['id'];
	    $dataxx= M('UserBank')->where(array('id' => trim($id)))->delete();
	    $this->success("操作成功");
	}
	//会员等级列表
	public function level(){
	    $list = M("LevelUser")->select();
	    $this->assign('list', $list);
		$this->display();
	}
	
	//会员等级添加
	public function level_add(){
		if (empty($_POST)) {
			$this->display();
		} else {
			if($_POST['name']==''){
				$this->error('请输入等级名称');
			}
			$market_ok=M('LevelUser')->where("name='".$_POST['name']."'")->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$_POST['addtime'] = time();
			$rs = M('LevelUser')->add($_POST);
			if ($rs) {
				$this->success('添加成功！',U('User/level'));
			}
			$this->error('添加失败！');
		}
	}
	
	//会员等级编辑
	public function level_edit(){
		if (empty($_POST)) {
			$id=$_GET['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$levelinfo=M('LevelUser')->where('id='.$id)->find();
			if(empty($levelinfo)){
				$this->error('参数错误');
			}
			$this->assign('info',$levelinfo);
			$this->display();
		} else {
			$id=$_POST['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$trademarket=M('LevelUser')->where('id='.$id)->find();
			if(empty($trademarket)){
				$this->error('参数错误');
			}
			if($_POST['name']==''){
				$this->error('请输入等级名称');
			}
// 			if($_POST['img']==''){
// 				$this->error('请上传图标');
// 			}
			$market_ok=M('LevelUser')->where("name='".$_POST['name']."' and id!=".$id)->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$rs = M('LevelUser')->where('id='.$id)->save($_POST);
			if ($rs) {
				$this->success('编辑成功！',U('User/level'));
			}
			$this->error('编辑失败！');
		}
	}
	
	
	//会员等级删除
	public function level_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		if($id==1){
				$this->error('默认等级不能删除');
			}
		$trademarket_ok=M('LevelUser')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		//查询是否有本等级的会员
		$user_num=M('User')->field('id')->where('level_user='.$id)->count();
		if($user_num>0){
			$this->success('此等级存在会员不能删除');
		}
		$ok_xg=M('LevelUser')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
	public function beizhu(){
	    $id=$_POST['id'];
	    $reamrk = $_POST['reamrk'];
	    
      	if($id==''){ $this->error("参数错误"); }
      	$userxg=M('User')->where("id=".$id)->save(array('reamrk'=>$reamrk));
      	
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
      	
	}
	public function tixian_shop(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_tibi')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_tibi']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_tibi'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
	// 资金明细
	public function billlist(){
	    $where['userid'] = $_GET['id'];
	    $where['protype'] = array('in','19,6');
	    $list = M("Finance")->where($where)->select();
	    foreach ($list as $key=>$val){
	        $map['id'] = $_GET['id'];
	        $user = M('User')->where($map)->find();
	        $list[$key]['username'] = $user['username'];
	        $list[$key]['mobile'] = $user['mobile'];
	    }
	    $this->assign('list', $list);
		$this->display();
	}
	//开启商家
  	public function start_shop(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('shop,kc_usdt')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['shop']==1){ $this->error("请勿重复操作"); }
    //   	$config=M('TrademarketSet')->where('id=1')->find();
    //   	$usercoin=M('UserCoin')->where('userid='.$id)->find();
    //   	$num=0;
    //   	$coin=$config['kc_coin'];
    //   	if($config['kc_sta']!=0){
    //   		if($config['kc_usdt']>0){
	   //   		$num=$config['kc_usdt']*1;
	   //   		if($usercoin[$coin]<$config['kc_usdt']){
	   //   			$this->error("账户币量不足".$num.strtoupper($coin));
	   //   		}
	   //   		M('UserCoin')->where('userid='.$id)->setDec($coin,$num);
	   //   		M('Finance')->add(array('userid'=>$id,'coin'=>$coin,'coinname'=>strtoupper($coin),'fee'=>$num,'num'=>$usercoin[$coin],'mum'=>($usercoin[$coin]-$num),'type'=>0,'caozid'=>$id,'name'=>'start_shop','protypemas'=>'开启商家','remark'=>'开启商家','kji_id'=>0,'czfee'=>1,'addtime'=>time(),'protype'=>30,'status'=>1));
    //   		}
    //   	}
      	$userxg=M('User')->where("id=".$id)->save(array('shop'=>1,'kc_usdt'=>$num,'kc_coin'=>$coin));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
    //关闭商家
  	public function close_shop(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('shop,kc_usdt,kc_coin')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['shop']==0){ $this->error("请勿重复操作"); }
      	$config=M('TrademarketSet')->where('id=1')->find();
      	$usercoin=M('UserCoin')->where('userid='.$id)->find();
      	$num=$user['kc_usdt'];
      	$coin=$config['kc_coin'];
      	if($user['kc_usdt']>0){
	      	M('UserCoin')->where('userid='.$id)->setInc($coin,$num);
	      	M('Finance')->add(array('userid'=>$id,'coin'=>$coin,'coinname'=>strtoupper($coin),'fee'=>$num,'num'=>$usercoin[$coin],'mum'=>($usercoin[$coin]+$num),'type'=>1,'caozid'=>$id,'name'=>'start_shop','protypemas'=>'关闭商家','remark'=>'关闭商家','kji_id'=>0,'czfee'=>1,'addtime'=>time(),'protype'=>31,'status'=>1));
      		$num=0;
      	}
      	$userxg=M('User')->where("id=".$id)->save(array('shop'=>0,'kc_usdt'=>$num));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
	
  	//关闭提币
  	public function shiming_no_mas(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_pipei')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_pipei']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_pipei'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
  	//开启提币
  	public function shiming_ok_mas(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_pipei')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_pipei']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_pipei'=>1,'sifang_num'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
  	//用户列表
	public function index($name=NULL, $field=NULL,$px=NULL,$type=NULL,$protype=NULL,$starttime=null,$endtime=null,$level=NULL){
		$where = array();
		if(session('admin_id') != 1) {
		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
           if($user_admin['xq_id']) {
               $arr1 = explode(',',$user_admin['xq_id']);  
               array_push($arr1, $user_admin['id']);
               $where['id'] = ['in', $arr1];
           } else {
               $where['id'] = ['in', [$user_admin['id']]];
           }
        }
        if($_GET['zt_mobile']){
            $name = $_GET['zt_mobile'];
			$zt_mobile=M('User')->field('id')->where("mobile='".$name."'")->find();
			if($zt_mobile){
				$where['zt_ren'] = $zt_mobile['id'];
			}else{
				$where['id'] = 0;
			}
        }
        if($_GET['invit']){
            $where['invit'] = $_GET['invit'];
        }
        if($_GET['username']){
            $where['username'] = $_GET['username'];
        }
        if($_GET['id']){
            $where['id'] = $_GET['id'];
        }
        if($_GET['mobile']){
            $where['mobile'] = $_GET['mobile'];
        }
		if ($field && $name) {
			if($field=='r_nums'){
				if(is_numeric($name)){
					$where['r_nums'] = array('egt',$name);
				}else{
					$where['r_nums'] = array('egt',0);
				}
			}else if($field=='xq_nums'){
				if(is_numeric($name)){
					$where['xq_nums'] = array('egt',$name);
				}else{
					$where['xq_nums'] = array('egt',0);
				}
			}else{
				$yonghu=M('UserCoin')->field('userid')->where($field."b='".$name."'")->find();
				if($yonghu){
					$where['id']=$yonghu['userid'];
				}else{
					$where['id']=0;
				}
			}
			
		}

		if(@$_GET['level_user']){
			if(is_numeric($_GET['level_user'])){
				$where['level_user'] =$_GET['level_user']; 
			}else{
				$where['id'] =0; 
			}
		}
		if(@$_GET['level_tuandui']){
			if(is_numeric($_GET['level_tuandui'])){
				$where['level_tuandui'] =$_GET['level_tuandui']; 
			}else{
				$where['id'] =0; 
			}
		}
		if($protype!=''){
			if($protype==0 || $protype==6 || $protype==7 || $protype==8 || $protype==13){
				$where['protype'] =$protype; 
			}else if($protype==9){
				$where['protype'] =array('in','9,10'); 
			}else if($protype==11){
				$where['protype'] =array('in','11,12'); 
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
			$endtime = strtotime($endtime)+86400;
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime)+86400;
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$pai='id desc';
		if($px && $type){
			$pai=$type.' '.$px;
		}else{
			$px='desc';
			$type='id';
		}
		
		$this->assign('type', $type);
		$this->assign('px', $px);
      //	$where['status']=1;
		$count = M('User')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();

		$list = M('User')->where($where)->order($pai)->limit($Page->firstRow . ',' . $Page->listRows)->select();

		foreach ($list as $k => $v) {
		    
		    
			if($v['zt_ren']==0){
				$list[$k]['zt_username'] = '--';
			}else{
				$zt = M('User')->field('mobile')->where(array('id' => $v['zt_ren']))->find();
				$list[$k]['zt_username'] = $zt['mobile'];
			}
			$gr = M('LevelUser')->field('name')->where(array('id' => $v['level_user']))->find();
			$td = M('LevelTuandui')->field('name')->where(array('id' => $v['level_tuandui']))->find();
			$list[$k]['level_user'] = $gr['name'];
			$list[$k]['level_tuandui'] = $td['name'];
			
			$list[$k]['youxiao']=M('User')->field('id')->where('zt_ren='.$v['id'].' and kj_ok>0')->count();
			$list[$k]['ww_zt']=$v['ww_zt']*1;
			
			/*
			$ww_yx=0;
			$yxwwarr=M('User')->field('ww_td')->where('ww_td>0 and zt_ren='.$v['id'])->order('ww_td desc')->limit(2)->select();
			foreach ($yxwwarr as $n=>$var){
				$ww_yx+=$var['ww_td'];
			}
			*/
			$ww_yx=$v['ww_yx'];
			$list[$k]['ww_yx']=$ww_yx*1;
			
			
			$list[$k]['ww_td']=($v['ww_td']*1);
			$usercoin2=M('UserCoin')->where('userid='.$v['id'])->find();
			$list[$k]['jyzhi2']=$usercoin2['usdtd'];
			$list[$k]['usdt'] = $usercoin2['usdt'];
			$yunxing = M("MiningList")->where('userid='.$v['id']." and status=2")->count();
			$zong = M("MiningList")->where('userid='.$v['id'])->count();
			$list[$k]['aidata'] = '--';
			if($zong){
			    $list[$k]['aidata'] = $yunxing."/".$zong;
			}
			$coin_where['memo'] = "官方充币";
			$coin_where['type'] = 1;
			$coin_where['uid'] = $v['id'];
			$list[$k]['zengsong'] = M("CoinLog")->where($coin_where)->sum('amount');
			if(!$list[$k]['zengsong']){
			    $list[$k]['zengsong'] = 0;
			}
			$list[$k]['chongzhi_total'] = M("CoinLog")->where('type=1 and status=1 and uid='.$v['id'])->sum('amount');
			
		//	echo M("CoinLog")->getLastSql();die;
			if(!$list[$k]['chongzhi_total']){
			    $list[$k]['chongzhi_total'] = 0;
			}else{
			     $list[$k]['chongzhi_total'] =  $list[$k]['chongzhi_total']-$list[$k]['zengsong'];
			}
			$tx_acount = M("CoinLog")->where('type=2 and status=1 and uid='.$v['id'])->sum('amount');
			if(!$tx_acount){
			    $tx_acount = 0;
			}
			$list[$k]['zhanghu'] = "钱包余额：".$usercoin2['usdt']."<br>"."可够余额：".$usercoin2['kegou']."<br>"."赠金总额：".$list[$k]['zengsong']."<br>提现总额：".$tx_acount;
			$list[$k]['qianbao'] = "用户累计收益：".$usercoin2['cny']."<br>"."用户累计佣金：".$usercoin2['cnyd']."<br>"."用户累计工资：".$usercoin2['jyzhi']."<br>当前工资额度：".$usercoin2['income'];
		}
	 
		$this->assign('list22', $list);
		$coincoin=M('Coin')->where('id>1')->select();
		$this->assign('coincoin', $coincoin);
		$leveluser=M('LevelUser')->select();
		$this->assign('leveluser', $leveluser);
		$leveltuandui=M('LevelTuandui')->select();
		$this->assign('leveltuandui', $leveltuandui);
		$this->assign('page', $show);
		$this->display();
	}
  	
  	//用户列表
	public function index_wjh($name=NULL, $field=NULL,$px=NULL,$type=NULL){
		$where = array();
		if ($field && $name) {
			if($field=='id'){
				if(is_numeric($name)){
					$where[$field] = $name;
				}else{
					$where[$field] = 0;
				}
			}else if($field=='mobile'){
				$where['username'] = $name;
			}else if($field=='zt_ren'){
				$where[$field] = $name;
			}else if($field=='zt_mobile'){
				if(is_numeric($name)){
					$zt_mobile=M('User')->field('id')->where("mobile='".$name."'")->find();
					if($zt_mobile){
						$where['zt_ren'] = $zt_mobile['id'];
					}else{
						$where['id'] = 0;
					}
				}else{
					$where['id'] = 0;
				}
			}else if($field=='r_nums'){
				if(is_numeric($name)){
					$where['r_nums'] = array('egt',$name);
				}else{
					$where['r_nums'] = array('egt',0);
				}
			}else if($field=='xq_nums'){
				if(is_numeric($name)){
					$where['xq_nums'] = array('egt',$name);
				}else{
					$where['xq_nums'] = array('egt',0);
				}
			}else{
				$yonghu=M('UserCoin')->field('userid')->where($field."b='".$name."'")->find();
				if($yonghu){
					$where['id']=$yonghu['userid'];
				}else{
					$where['id']=0;
				}
			}
			
		}
		$pai='id desc';
		if($px && $type){
			$pai=$type.' '.$px;
		}else{
			$px='desc';
			$type='id';
		}
		
		$this->assign('type', $type);
		$this->assign('px', $px);
      	$where['status']=0;
		$count = M('User')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('User')->where($where)->order($pai)->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			if($v['zt_ren']==0){
				$list[$k]['zt_username'] = '--';
			}else{
				$zt = M('User')->field('mobile')->where(array('id' => $v['zt_ren']))->find();
				$list[$k]['zt_username'] = $zt['mobile'];
			}
			$gr = M('LevelUser')->field('name')->where(array('id' => $v['level_user']))->find();
			$td = M('LevelTuandui')->field('name')->where(array('id' => $v['level_tuandui']))->find();
			$list[$k]['level_user'] = $gr['name'];
			$list[$k]['level_tuandui'] = $td['name'];
			
			
			$list[$k]['ww_zt']=$v['ww_zt']*1;
			
			/*
			$ww_yx=0;
			$yxwwarr=M('User')->field('ww_td')->where('ww_td>0 and zt_ren='.$v['id'])->order('ww_td desc')->limit(2)->select();
			foreach ($yxwwarr as $n=>$var){
				$ww_yx+=$var['ww_td'];
			}
			*/
			$ww_yx=$v['ww_yx'];
			$list[$k]['ww_yx']=$ww_yx*1;
			
			
			$list[$k]['ww_td']=($v['ww_td']*1);
			
			
			$usercoin=M('UserCoin')->field('jyzhi')->where('userid='.$v['id'])->find();
			
			$list[$k]['jyzhi']=$usercoin['jyzhi'];
			
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$coincoin=M('Coin')->where('id>1')->select();
		$this->assign('coincoin', $coincoin);
		$this->display();
	}
	
  	//实名认证
	public function index_shiming($idstate=null,$name=NULL, $field=NULL,$px=NULL,$type=NULL){
		$where = array();
		
		$count = M('Guoma')->where($where)->count();
		$Page = new \Think\Page($count, 10);
		$show = $Page->show();
		$list = M('Guoma')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
     
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
  	//四方实名认证
	public function index_shiming_sifang($idstate=null,$name=NULL, $field=NULL,$px=NULL,$type=NULL){
		$where = array();
		if ($field && $name) {
			
		}
		if($_POST['field'] == 'mobile'){
		    $where['mobile'] = $_POST['name'];
		}
		if($_POST['field'] == 'id'){
		    $where['id'] = $_POST['name'];
		}
		$pai='id desc';
	
		$where['sta_rz']=1;
		$this->assign('type', $type);
		$this->assign('px', $px);
		$count = M('SmsCode')->where($where)->count();
		$Page = new \Think\Page($count, 10);
		$show = $Page->show();
		$list = M('SmsCode')->where($where)->order($pai)->limit($Page->firstRow . ',' . $Page->listRows)->select();
      	
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	//资产管理
	public function coin($name = NULL, $field = NULL,$px=NULL,$type=NULL){
		$where = array();
      	$pxmas='id desc';
		if($px && $type){
			$pxmas=$type.' '.$px;
		}else{
			$px='desc';
			$type='id';
		}
		$this->assign('type', $type);
		$this->assign('px', $px);
		if ($field && $name) {
            if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$name)){
              	$where['id'] = 0;
            }else{
              	if($field=='userid'){
                  	$where['userid'] = $name;
                }else{
                    if($field == 'mobile'){
                        $yh_id=M('User')->field('id')->where("username='".$name."'")->find();
                    }else{
                        $yh_id=M('User')->field('id')->where($field."='".$name."'")->find();
                    }
                    
                    if($yh_id){
                        $where['userid'] = $yh_id['id'];
                    }else{
                        $where['id'] = 0;
                    }
                }
            }
		}
      	$coin_type=$_GET['coin_type'];
      	if($coin_type!=''){
          	if(is_numeric($_GET['num_start'])){
              	$where[$coin_type] =array('gt',0);
            }
          	$pxmas=$coin_type.' desc';
        }
		$count = M('UserCoin')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('UserCoin')->where($where)->order($pxmas)->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
          	$cx_user=M('User')->field('mobile,username')->where(array('id' => $v['userid']))->find();
			$list[$k]['username'] = $cx_user['username'];
			$list[$k]['mobile'] = $cx_user['mobile'];
			$kuanji_num=M('MiningList')->field('id')->where('userid='.$v['userid'].' and status=2')->count();
			$list[$k]['kuangji_num'] = $kuanji_num*1;
			$coin_where['type'] = 1;
            $coin_where['status'] = 1;
            $coin_where['uid'] = $v['userid'];
            $list[$k]['cz_count'] = M('CoinLog')->where($coin_where)->count();
            $list[$k]['cz_amount'] = M('CoinLog')->where($coin_where)->sum('amount');
            if(!$list[$k]['cz_amount']){
                $list[$k]['cz_amount'] = 0;
            }
            $coin_where['type'] = 0;
            $coin_where['status'] = 1;
           
            $list[$k]['tx_count'] = M('CoinLog')->where($coin_where)->count();
            $list[$k]['tx_amount'] = M('CoinLog')->where($coin_where)->sum('amount');
            if(!$list[$k]['tx_amount']){
                $list[$k]['tx_amount'] = 0;
            }
        
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

  	//添加新用户
  	public function useradd(){
		if(IS_POST){
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改');
			}
			if($_POST['password']==''){
				$this->error('请输入登录密码');
			}
			if(strlen($_POST['password'])<6 || strlen($_POST['password'])>18){
				$this->error('登录密码6-18位');
			}
			if($_POST['paypassword']==''){
			//	$this->error('请输入资产密码');
			}
			if(strlen($_POST['paypassword'])<8 || strlen($_POST['paypassword'])>18){
			//	$this->error('资产密码8-18位');
			}
// 			$cx_username= M('User')->field('id')->where(array('username'=>$_POST['mobile']))->find();
// 			if($cx_username){
// 				$this->error('此手机名已存在，请重新输入');
// 			}
			if(!empty($_POST['mobile'])){
			    $cx_username= M('User')->field('id')->where(array('username'=>$_POST['mobile']))->find();
    			if($cx_username){
    				$this->error('手机号码已存在，请重新输入');
    			}
			}
			
			
			if(!empty($_POST['username']) && !empty($_POST['mobile'])){
			    $this->error('手机号或邮箱只可填写一个');
			}
			
			if(!empty($_POST['username'])){
                $cx_username= M('User')->field('id')->where(array('username'=>$_POST['username']))->find();
    			if($cx_username){
    				$this->error('此邮箱已存在，请重新输入');
    			}
            }
			
          	$zt_ren=0;
			if($_POST['zt_ren']==''){
				//$this->error('请输入直推人邀请码');
			}else{
                $cx_zt= M('User')->field('id,status,r_nums')->where(array('invit'=>$_POST['zt_ren']))->find();
                if(empty($cx_zt)){
                    $this->error('邀请码输入错误');
                }
                if($cx_zt['status']!=1){
                    $this->error('直推人已冻结');
                }
              	$zt_ren=$cx_zt['id'];
            }
            
            if(!empty($_POST['mobile'])){
                $_POST['username']=$_POST['mobile'];
            }
            if(!empty($_POST['username'])){
                $_POST['mobile']=$_POST['username'];
            }
            
            $_POST['status']=1;
            if(empty($_POST['card'])){
                $_POST['card'] = '+1';
            }
			$_POST['zt_ren']=$zt_ren;
			$invit=$this->generat(8);
			$_POST['uid']=$this->create_uuid();
			$_POST['invit']=$invit;
			$_POST['password']=md5($_POST['password'].$invit);
			$_POST['paypassword']=md5($_POST['paypassword'].$invit);
			$_POST['addtime'] = time();
			$_POST['ceng']=$cx_zt['ceng']+1;
	        $redis = new \Redis();
			$redis->connect('127.0.0.1', 6379);
			try{
				$mo = M();
				$mo->startTrans();
				$rs[] = $mo->table('tw_user')->add($_POST);
				$rs[] = $mo->table('tw_user_coin')->add(array('userid' => $rs[0]));
				if(check_arr($rs)) {
					$mo->commit();
	        		$armap=array();
					$armap['zt_ren']=$zt_ren;
					$armap['level_user']=1;
					$armap['level_tuandui']=1;
					$armap['sta_zhitui']=1;
					$armap['sta_tuandui']=1;
					$redis->hmset('uti_ztren_'.$rs[0],$armap);
					if($zt_ren>0){
						M('User')->where('id='.$zt_ren)->setInc('r_nums',1);
						$this->teams($zt_ren,$rs[0]);
					}
					$this->success('添加成功',U('User/index'));
				}else {
					$mo->rollback();
					$this->error('添加失败');
					throw new \Think\Exception('操作失败！');
				}
			}catch(\Think\Exception $e){
				$mo->rollback();
				$this->error('添加失败');
			}
		}
		$this->display();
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
	
	//登陆状态
	public function status($id = NULL, $type = NULL, $mobile = 'User'){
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
		$where1['userid'] = array('in', $id);
		$mobile_coin = $mobile.'_coin';
		switch (strtolower($type)) {
		case 'forbid':
			$data = array('status' => 0);
			break;
		case 'resume':
			$data = array('status' => 1);
			break;
		case 'repeal':
			$data = array('status' => 2, 'endtime' => time());
			break;
		case 'idauth':
			$data = array('idstate' => 2, 'idcardinfo' => '', 'endtime' => time());
			break;
		case 'notidauth':
			$data = array('idstate' => 8, 'endtime' => time());
			break;
		case 'delete':
			$data = array('status' => -1);
			break;
		default:
			$this->error('操作失败！');
		}
		if (M($mobile)->where($where)->save($data)) {
		    if($data['status'] == 0){
		        
		        $mining_where['userid'] =$id;
		        M('MiningList')->where($mining_where)->save(['status'=>4]);
		    }
		    
			$this->success('操作成功！');
		} else {
			$this->error('操作失败！');
		}
	}
    
	//编辑会员信息
	public function edit2($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->data = array('is_generalize'=>1);
			} else {
				$this->data = M('User')->where(array('id' => trim($id)))->find();
			}
			$this->leveluser = M('LevelUser')->select();
			$this->leveldata = M('LevelTuandui')->select();
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('暂时不能修改！');
			}
			$id=$_POST['id'];
			if(!is_numeric($id)) {
				$this->error('参数错误');
			}
			$data = M('User')->where(array('id' => $id))->find();
			if(empty($data)){
				$this->error('参数错误');
			}
			if($_POST['mobile']==''){
			//	$this->error('请输入手机号');
			}
			if(!is_numeric($_POST['mobile'])){
			//	$this->error('手机号格式错误');
			}
			if(strlen($_POST['mobile'])!=11){
			//	$this->error('手机号格式错误');
			}
			$cx_username= M('User')->field('id')->where("mobile='".$_POST['mobile']."' and id!=".$id)->find();
			if($cx_username){
				$this->error('此手机号已存在，请重新输入');
			}
			if ($_POST['password']) {
				if(strlen($_POST['password'])<6 || strlen($_POST['password'])>18){
					$this->error('登录密码6-18位');
				}
				$_POST['password'] = md5($_POST['password'].$data['invit']);
			} else {
				unset($_POST['password']);
			}
			if ($_POST['paypassword']) {
				if(strlen($_POST['paypassword'])<6 || strlen($_POST['paypassword'])>18){
					$this->error('资产密码6-18位');
				}
				$_POST['paypassword'] = md5($_POST['paypassword'].$data['invit']);
			} else {
				unset($_POST['paypassword']);
			}
           // $_POST['username']=$_POST['mobile'];
			$_POST['time_xg']=time();
			
			
	
	        $redis = new \Redis();
	        	
			$redis->connect('127.0.0.1', 6379);
				
			if (M('User')->save($_POST)) {
				$shuju=$redis->hgetall('uti_ztren_'.$_POST['id']);
			
			
				$armap=$shuju;
				$armap['level_user']=$_POST['level_user'];
				$armap['level_tuandui']=$_POST['level_tuandui'];
				
			
				$redis->hmset('uti_ztren_'.$_POST['id'],$armap);
				
				$this->success('编辑成功！',U('User/index'));
			} else {
				$this->error('编辑失败！');
			}
		}
	}
	
  	// 充值
  	public function tibi_no(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_tibi')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	
      	$money = $_POST['jine'];
      	$cz_type = 'kegou';
        $cz_type2=strtoupper($cz_type);
  		$cz_user=M('UserCoin')->where('userid='.$id)->setInc($cz_type,$money);
  		$usercoin = M('UserCoin')->where('userid='.$id)->find();
      	$tj_map=M('Finance')->add(array('userid'=>$id,'coin'=>$cz_type,'coinname'=>$cz_type2,'fee'=>$money,'czfee'=>$money,'num'=>$usercoin[$cz_type],'type'=>1,'name'=>'chongzhi','nameid'=>0,'remark'=>'官方充币','protypemas'=>'官方操作','mum'=>($usercoin[$cz_type]+$money),'addtime'=>time(),'protype'=>0,'status'=>1));
      	if($cz_user && $tj_map){
      	
      		// 增加记录
      		$log['uid'] = $id;
      		$log['memo'] = "官方充币";
      		$log['amount'] = $money;
      		$log['type'] = 1;
      		$log['coin'] = 'usdt';
      		$log['fee_amount'] = 0;
      		$log['status'] = 1;
      		$log['create_time'] = time();
      		$log['tongdao'] = 0;
      		M('CoinLog')->add($log);
          	$this->success("操作成功");
        }
            
      
      	$this->error("操作失败");
    }
  	//开启提币
  	public function tibi_start(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_tibi')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_tibi']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_tibi'=>1));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
  	//关闭矿机分红
  	public function kjfhong_no(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_kjfhong')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_kjfhong']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_kjfhong'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
  	//开启矿机分红
  	public function kjfhong_start(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_kjfhong')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_kjfhong']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_kjfhong'=>1));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
  	
  	//关闭团队奖
  	public function tuandui_no(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_tuandui')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_tuandui']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_tuandui'=>0));
      	$redis = new \Redis();
		$redis->connect('127.0.0.1', 6379);
		$dqk_coin='uti_ztren_'.$id;
		$shuju=$redis->hgetall($dqk_coin);
      	if($userxg){
      		$shuju['sta_tuandui']=0;
      		$redis->hmset($dqk_coin,$shuju);
      		$this->success("操作成功");
      	}
      	$this->error("操作失败");
    }
  	//开启团队奖
  	public function tuandui_start(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('sta_tuandui')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_tuandui']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('sta_tuandui'=>1));
      	$redis = new \Redis();
		$redis->connect('127.0.0.1', 6379);
		$dqk_coin='uti_ztren_'.$id;
		$shuju=$redis->hgetall($dqk_coin);
      	if($userxg){
      		$shuju['sta_tuandui']=1;
      		$redis->hmset($dqk_coin,$shuju);
      		$this->success("操作成功");
      	}
      	$this->error("操作失败");
    }
    
	// 国码新增
	public function index_shiming_mas(){
	    if($_GET['id']){
	        $where['id'] = $_GET['id'];
	        $data = M('Guoma')->where($where)->find();
	        $this->assign("data",$data);
	    }
		$this->display();
	}
	public function post_guoma(){
	    $id = $_POST['id'];
	    if($id){
	        $data['code'] = $_POST['guoma'];
	        $data['desc'] = $_POST['desc'];
	        M('Guoma')->where('id='.$id)->save($data);
	        $this->success("操作成功");
	    }else{
	        $data['code'] = $_POST['guoma'];
	        $data['desc'] = $_POST['desc'];
	        M('Guoma')->add($data);
	        $this->success("操作成功");
	    }
	}
    //10分钟内冻结解冻
    public function jiedong_10fenzhong(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	
      	$user=M('User')->field('status')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	
      	if($user['status']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('User')->where("id=".$id)->save(array('status'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
    //实名认证驳回
  	public function shiming_no(){
        $id=$_POST['id'];
        if($id==''){ $this->error("参数错误"); }
        $userxg = M('guoma')->where('id='.$id)->delete();
        if($userxg){ $this->success("操作成功"); }
        $this->error("操作失败");
    }
  	//实名认证审核
  	public function shiming_ok(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('User')->field('idstate,zt_ren')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['idstate']==2){ $this->error("请勿重复操作"); }
      	$config=M('Config')->field('jyz_zt,ww_zt,sm_zsong')->where('id=1')->find();
      	$userxg=M('User')->where("id=".$id)->save(array('idstate'=>2,'idcard_sh_time'=>time()));
      	if($userxg){
      		if($config['sm_zsong']>0){
      			M('User')->where('id='.$id)->setInc('kj_ok',1);
      			$kj_arr=M('Mining')->where('id='.$config['sm_zsong'])->find();
      			$time_dq=time()+$kj_arr['gq_day']*86400;
      			$time_dq_h=time()+$kj_arr['h_num']*3600;
      			$dq_dqtime=time()+$kj_arr['yx_day']*86400;
      			$zs_kli=$kj_arr['zs_kli'];
      			$jyz_gm=$kj_arr['zs_jyzhi'];
      			$ze_kjid=M('MiningList')->add(array('userid'=>$id,'status'=>2,'sta_zs'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$config['sm_zsong'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'],'zs_kli'=>$kj_arr['zs_kli']));
      			
      			if($jyz_gm>0){
      				//购买矿机赠送直推人经验值
      				$zt_usercoin=M('UserCoin')->field('jyzhi')->where(array('userid' => $id))->find();
      				M('UserCoin')->where(array('userid' => $id))->setInc('jyzhi',$jyz_gm);
      				M('Finance')->add(array('userid'=>$id,'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$jyz_gm,'num'=>$zt_usercoin['jyzhi'],'mum'=>($zt_usercoin['jyzhi']+$jyz_gm),'type'=>1,'caozid'=>$id,'name'=>'buy_ajax','protypemas'=>'实名认证','remark'=>'实名认证赠送矿机','kji_id'=>$config['sm_zsong'],'czfee'=>1,'addtime'=>time(),'protype'=>14,'status'=>1));
      				$this->shiming_shenhe($id);
      			}
      			if($user['zt_ren']>0){
      				$fanyong_num=$kj_arr['uti_bili']*$kj_arr['price'];
      				if($fanyong_num>0){
      					$fanyong_day=bcmul($fanyong_num/$kj_arr['yx_day'],1000000)/1000000;
      					M('MiningFanyong')->add(array('userid'=>$user['zt_ren'],'caozid'=>$id,'status'=>2,'kjis_id'=>$ze_kjid,'kji_id'=>$config['sm_zsong'],'num_zong'=>$fanyong_num,'num_day'=>$fanyong_day,'time_add'=>time(),'time_zx'=>time(),'time_dq'=>$dq_dqtime,'num_zx_zong'=>$kj_arr['yx_day']));
      				}
					if($zs_kli>0){
						$redis = new \Redis();
						$redis->connect('127.0.0.1', 6379);
						M('User')->where('id='.$id)->setInc('ww_zs',$zs_kli);
						$this->shiming_tuandui($user['zt_ren'],$id,$zs_kli,$config['sta_zsong'],$redis);
					}
      			}
      		}else{
      			if($user['zt_ren']>0){
      				$this->shiming_shenhe($user['zt_ren']);
      				$redis = new \Redis();
					$redis->connect('127.0.0.1', 6379);
					$this->shiming_tuandui($user['zt_ren'],$id,0,$config['sta_zsong'],$redis);
      			}
      		}
      		
	      		if($config['jyz_zt']>0){
	      			if($user['zt_ren']>0){
	      				//购买矿机赠送经验值
	      				$zt_usercoin2=M('UserCoin')->field('jyzhi')->where(array('userid' => $user['zt_ren']))->find();
	      				M('UserCoin')->where(array('userid' => $user['zt_ren']))->setInc('jyzhi',$config['jyz_zt']);
	      				M('Finance')->add(array('userid'=>$user['zt_ren'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$config['jyz_zt'],'num'=>$zt_usercoin2['jyzhi'],'mum'=>($zt_usercoin2['jyzhi']+$config['jyz_zt']),'type'=>1,'caozid'=>$id,'name'=>'buy_ajax','protypemas'=>'实名认证','remark'=>'实名认证赠送矿机','kji_id'=>$config['sm_zsong'],'czfee'=>1,'addtime'=>time(),'protype'=>14,'status'=>1));
	      				$this->shiming_shenhe($user['zt_ren']);
	      			}
	      		}
      		$this->success("操作成功");
      	}
      	$this->error("操作失败");
    }
    
    //增加威望值 更新团队等级
    public function shiming_tuandui($userid,$caozid,$zs_kli,$sta_zsong,$redis){
    	if(is_numeric($userid)){
			$user=M('User')->field('ww_td,ww_zs,ww_zt,ww_yx,zt_ren,level_tuandui')->where('id='.$userid)->find();
			if($user){
				if($zs_kli>0){
					M('Finance')->add(array('userid'=>$userid,'coin'=>'ww_td','caozid'=>$caozid,'coinname'=>'矿力','fee'=>$zs_kli,'num'=>$user['ww_td'],'mum'=>($user['ww_td']+$zs_kli),'type'=>1,'name'=>'shiming_tuandui','remark'=>'实名认证','protypemas'=>'实名认证','addtime'=>time(),'protype'=>14,'status'=>1));
					//更新一下大神矿力
					$idzt_s='0';
					$ww_yx=0;
					$zongww2=M()->query('SELECT id,ww_td,ww_zs FROM tw_user where zt_ren='.$userid.' ORDER BY ww_td+ww_zs desc limit 2');
					foreach($zongww2 as $n2=>$var2){
						$ww_yx+=$var2['ww_td']+$var2['ww_zs'];
						$idzt_s.=','.$var2['id'];
					}
					$ww_td=$user['ww_td']+$zs_kli;
					if($ww_td<=0){
						$ww_td=0;
					}
					$ww_zt=$ww_td-$ww_yx;
					if($ww_zt<=0){
						$ww_zt=0;
					}
					M('User')->where('id='.$userid)->save(array('ww_td'=>$ww_td,'ww_yx'=>$ww_yx,'ww_zt'=>$ww_zt));
					$user=M('User')->field('ww_td,ww_zs,ww_zt,ww_yx,zt_ren,level_tuandui')->where('id='.$userid)->find();
				}
				
				$ztren_num=M('User')->field('id')->where('zt_ren='.$userid.' and kj_ok>0')->count();
				if($ztren_num<1){
					$ztren_num=0;
				}
				
				$dqtd_level=$user['level_tuandui'];
				$level_tuandui=M('LevelTuandui')->field('id,zs_kj')->where('ww_zt<='.$user['ww_zt'].' and ww_td<='.$user['ww_td'].' and zt_ren<='.$ztren_num)->order('id desc')->find();
				if($level_tuandui){
					if($user['level_tuandui']!=$level_tuandui['id']){
						$dqtd_level=$level_tuandui['id'];
						$dqk_coin='uti_ztren_'.$userid;
						$shuju=$redis->hgetall($dqk_coin);
						$shuju['level_tuandui']=$level_tuandui['id'];
						$redis->hmset($dqk_coin,$shuju);
						M('User')->where('id='.$userid)->save(array('level_tuandui'=>$level_tuandui['id'],'time_xg'=>time()));
					}
				}
				if($sta_zsong>0){
					$dqtd_arr=M('LevelTuandui')->field('zs_kj,zt_ren')->where('id='.$dqtd_level)->find();
					if($dqtd_arr['zs_kj']>0){
						//查询
						//$ztren_num=M('User')->field('id')->where('zt_ren='.$userid.' and kj_ok>0')->count();
						//if($ztren_num>=$dqtd_arr['zt_ren']){
							$kj_arr=M('Mining')->field('id,price,h_num,gq_day')->where('status=1 and id='.$dqtd_arr['zs_kj'])->find();
							if($kj_arr){
								$zongsong=0;
								if($sta_zsong==1){
									//判断本级别是否赠送矿机
									$zongsong_ok=M('MiningList')->field('id')->where('userid='.$userid.' and sta_zs=1 and zs_level='.$dqtd_level)->count();
									if($zongsong_ok<1){
										$zongsong=1;
									}
								}else if($sta_zsong==2){
									//判断是否已经赠送矿机
									$zongsong_ok=M('MiningList')->field('id')->where('sta_zs=1 and userid='.$userid)->count();
									if($zongsong_ok<1){
										$zongsong=1;
									}
								}
								if($zongsong==1){
									$time_dq_h=time()+$kj_arr['h_num']*3600;
									$time_dq=time()+$kj_arr['gq_day']*86400;
									M('MiningList')->add(array('userid'=>$userid,'status'=>2,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$kj_arr['id'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'],'sta_zs'=>1,'zs_level'=>$dqtd_level));
								}
							}
						//}
					}
				}
				if($user['zt_ren']>0){
					$this->shiming_tuandui($user['zt_ren'],$caozid,$zs_kli,$sta_zsong,$redis);
				}
			}
		}
    }
    
  	//充值明细
  	public function chongzhi($position = 'all', $plusminus = 'all', $name = NULL, $field = NULL, $cointype = NULL, $optype = NULL, $starttime = NULL, $endtime = NULL){
		$where = array();
		if ($field && $name) {
          	if($field=='userid'){
              	$where['userid'] =$name;
            }else{
              	$a[$field] = array('like','%'.$name.'%');
                $where['userid'] =  M('user')->where($a)->getField('id');
            }
		}
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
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
      	$where['protype']=0;
      	$where['name']='chongzhi';
		$count = M('Finance')->where($where)->count();
		$Page = new \Think\Page($count, 10);
		$show = $Page->show();
		$list = M('Finance')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$coin_info = M('User')->field('username,mobile')->where(array('id'=>$v['userid']))->find();
			$list[$k]['username'] =$coin_info['username'];
			$list[$k]['mobile'] =$coin_info['mobile'];
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
  	public function chongzhi_ajax(){
      	$id=$_POST['id'];
      	$username=$_POST['zhanghu'];
      	$mobile = $_POST['mobile'];
      	if($username=='' && $id=='' && $mobile==''){
          	$this->error("请输入用户ID或用户名或者手机号码".$mobile);
        }
      	$cz_type=$_POST['cz_type'];
      	$type=$_POST['type'];
      	if($type!=1 && $type!=2){
          	$this->error("请选择操作类型");
        }
      	$money=$_POST['money'];
      	if($money==''){
          	$this->error("请输入操作数量");
        }
      	if(!is_numeric($money)){
          	$this->error("操作数量错误");
        }
      	if($money<=0){
          	$this->error("操作数量错误");
        }
      	if($id){
          	$user=M('User')->field('id')->where("id=".$id)->find();
        }else if($username){
          	$user=M('User')->field('id')->where("username='".$username."'")->find();
        }else if($mobile){
            $user=M('User')->field('id')->where("mobile='".$mobile."'")->find();
        }
      	if(empty($user)){
          	$this->error("账户信息错误");
        }
        if($cz_type=='usdtd'){
        	$cz_type2='冻结USDT';
        }else if($cz_type=='utid'){
        	$cz_type2='冻结UTI';
        }else if($cz_type=='jyzhi'){
        	$cz_type2='经验值';
        }else{
        	$cz_type2=strtoupper($cz_type);
        }
        
      	$usercoin=M('UserCoin')->where('userid='.$user['id'])->find();
      	if($type==1){
          	$cz_user=M('UserCoin')->where('userid='.$user['id'])->setInc('kegou',$money);
          	$tj_map=M('Finance')->add(array('userid'=>$user['id'],'coin'=>$cz_type,'coinname'=>$cz_type2,'fee'=>$money,'czfee'=>$money,'num'=>$usercoin[$cz_type],'type'=>1,'name'=>'chongzhi','nameid'=>0,'remark'=>'官方充币','protypemas'=>'官方操作','mum'=>($usercoin[$cz_type]+$money),'addtime'=>time(),'protype'=>0,'status'=>1));
          	if($cz_user && $tj_map){
          		if($cz_type=='jyzhi'){
          		//	$this->shiming_shenhe($user['id']);
          		}
          		
          		// 增加记录
          		$log['uid'] = $user['id'];
          		$log['memo'] = "官方充币";
          		$log['amount'] = $money;
          		$log['type'] = 1;
          		$log['coin'] = 'usdt';
          		$log['fee_amount'] = 0;
          		$log['status'] = 1;
          		$log['create_time'] = time();
          		$log['tongdao'] = 0;
          		M('CoinLog')->add($log);
              	$this->success("操作成功");
            }
          	$this->error("操作失败");
        }else{
          	if($usercoin[$cz_type]<$money){
              	$this->error("账户余额不足");
            }
          	$cz_user=M('UserCoin')->where('userid='.$user['id'])->setDec($cz_type,$money);
          	$tj_map=M('Finance')->add(array('userid'=>$user['id'],'coin'=>$cz_type,'coinname'=>$cz_type2,'fee'=>$money,'czfee'=>$money,'num'=>$usercoin[$cz_type],'type'=>2,'name'=>'chongzhi','nameid'=>0,'remark'=>'官方减少','protypemas'=>'官方操作','mum'=>($usercoin[$cz_type]-$money),'addtime'=>time(),'protype'=>0,'status'=>1));
          	if($cz_user && $tj_map){
          		if($cz_type=='jyzhi'){
          		//	$this->shiming_shenhe($user['id']);
          		}
              	$this->success("操作成功");
            }
          	$this->error("操作失败");
        }
    }
	
	//批量审核
	public function shenhe(){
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
		$where['idstate']=1;
		$method = $_GET['type'];
		$redis = new \Redis();
		$redis->connect('127.0.0.1', 6379);
		//增加直推人经验值
		$config=M('Config')->field('jyz_zt,ww_zt,sta_zsong,sm_zsong')->where('id=1')->find();
		switch (strtolower($method)) {
			case 'shenhe':
				$rs = M('User')->where($where)->select();
				if(empty($rs)){
					$this->error('请选择未审核的数据！');
				}
				foreach($rs as $k=>$v){
					$user=$v;
					if($config['sm_zsong']>0){
						M('User')->where('id='.$user['id'])->setInc('kj_ok',1);
		      			$kj_arr=M('Mining')->where('id='.$config['sm_zsong'])->find();
		      			$time_dq=time()+$kj_arr['gq_day']*86400;
		      			$time_dq_h=time()+$kj_arr['h_num']*3600;
		      			$dq_dqtime=time()+$kj_arr['yx_day']*86400;
		      			$zs_kli=$kj_arr['zs_kli'];
		      			$jyz_gm=$kj_arr['zs_jyzhi'];
		      			$ze_kjid=M('MiningList')->add(array('userid'=>$user['id'],'status'=>2,'sta_zs'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$kj_arr['price'],'num_usdt_zong'=>$kj_arr['price'],'time_dq'=>$time_dq,'kji_id'=>$config['sm_zsong'],'kj_day'=>$kj_arr['gq_day'],'kj_h'=>$kj_arr['h_num'],'zs_kli'=>$kj_arr['zs_kli']));
		      			if($jyz_gm>0){
		      				//购买矿机赠送直推人经验值
		      				$zt_usercoin=M('UserCoin')->field('jyzhi')->where(array('userid' => $user['id']))->find();
		      				M('UserCoin')->where(array('userid' => $user['id']))->setInc('jyzhi',$jyz_gm);
		      				M('Finance')->add(array('userid'=>$user['id'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$jyz_gm,'num'=>$zt_usercoin['jyzhi'],'mum'=>($zt_usercoin['jyzhi']+$jyz_gm),'type'=>1,'caozid'=>$user['id'],'name'=>'buy_ajax','protypemas'=>'实名认证','remark'=>'实名认证赠送矿机','kji_id'=>$config['sm_zsong'],'czfee'=>1,'addtime'=>time(),'protype'=>14,'status'=>1));
		      			}
		      			if($user['zt_ren']>0){
		      				$fanyong_num=$kj_arr['uti_bili']*$kj_arr['price'];
		      				if($fanyong_num>0){
		      					$fanyong_day=bcmul($fanyong_num/$kj_arr['yx_day'],1000000)/1000000;
		      					M('MiningFanyong')->add(array('userid'=>$user['zt_ren'],'caozid'=>$user['id'],'status'=>2,'kjis_id'=>$ze_kjid,'kji_id'=>$config['sm_zsong'],'num_zong'=>$fanyong_num,'num_day'=>$fanyong_day,'time_add'=>time(),'time_zx'=>time(),'time_dq'=>$dq_dqtime,'num_zx_zong'=>$kj_arr['yx_day']));
		      				}
							if($zs_kli>0){
								M('User')->where('id='.$user['id'])->setInc('ww_zs',$zs_kli);
								$this->shiming_tuandui($user['zt_ren'],$user['id'],$zs_kli,$config['sta_zsong'],$redis);
							}
		      			}
		      		}else{
						if($v['zt_ren']>0){
							$this->shiming_shenhe($v['zt_ren']);
							$this->shiming_tuandui($user['zt_ren'],$user['id'],0,$config['sta_zsong'],$redis);
						}
		      		}
		      		
		      		if($config['jyz_zt']>0){
		      			if($v['zt_ren']>0){
		      				//购买矿机赠送经验值
		      				$zt_usercoin2=M('UserCoin')->field('jyzhi')->where(array('userid' => $v['zt_ren']))->find();
		      				M('UserCoin')->where(array('userid' => $v['zt_ren']))->setInc('jyzhi',$config['jyz_zt']);
		      				M('Finance')->add(array('userid'=>$v['zt_ren'],'coin'=>'jyzhi','coinname'=>'经验值','fee'=>$config['jyz_zt'],'num'=>$zt_usercoin2['jyzhi'],'mum'=>($zt_usercoin2['jyzhi']+$config['jyz_zt']),'type'=>1,'caozid'=>$v['id'],'name'=>'buy_ajax','protypemas'=>'实名认证','remark'=>'实名认证赠送矿机','kji_id'=>$config['sm_zsong'],'czfee'=>1,'addtime'=>time(),'protype'=>14,'status'=>1));
		      				$this->shiming_shenhe($v['zt_ren']);
		      			}
		      		}
				}
				$this->success('操作成功！');
				break;
			default:
			$this->error('参数非法');
		}
	}
	
	public function shiming_shenhe($userid){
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
	
	//支付宝信息
	public function zhifubao($field=null,$name=null){
		$where = array();
		if ($field && $name) {
            if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$name)){
              	$where['id'] = 0;
            }else{
              	if($field=='userid'){
                  	$where['userid'] = $name;
                }else{
                    $yh_id=M('User')->field('id')->where($field."='".$name."'")->find();
                    if($yh_id){
                        $where['userid'] = $yh_id['id'];
                    }else{
                        $where['id'] = 0;
                    }
                }
            }
		}
      	$pxmas='id desc';
		$count = M('UserZfb')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('UserZfb')->where($where)->order($pxmas)->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
          	$cx_user=M('User')->field('username,mobile')->where(array('id' => $v['userid']))->find();
			$list[$k]['username'] = $cx_user['username'];
			$list[$k]['mobile'] = $cx_user['mobile'];
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	//支付宝信息编辑
	public function zhifubao_edit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->error('参数错误');
			} else {
				$dataxx= M('UserZfb')->where(array('id' => trim($id)))->find();
				if(empty($dataxx)){
					$this->error('参数错误');
				}
				$cx_user=M('User')->field('username,mobile')->where(array('id' => $dataxx['userid']))->find();
				$dataxx['username'] = $cx_user['username'];
				$dataxx['mobile'] = $cx_user['mobile'];
				$this->data =$dataxx;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('暂时不能修改！');
			}
			$id=$_POST['id'];
			if(!is_numeric($id)) {
				$this->error('参数错误');
			}
			$data = M('UserZfb')->where(array('id' => $id))->find();
			if(empty($data)){
				$this->error('参数错误');
			}
			if($_POST['name']==''){
				$this->error('请输入姓名');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['name'])){
				$this->error('姓名格式错误');
			}
			if($_POST['card']==''){
				$this->error('请输入微信号');
			}
			$_POST['endtime']=time();
			if (M('UserZfb')->save($_POST)) {
				$this->success('编辑成功！',U('User/zhifubao'));
			} else {
				$this->error('编辑失败！');
			}
		}
	}
	
	//微信信息
	public function weixin($name=NULL, $field=NULL,$px=NULL,$type=NULL,$protype=NULL,$starttime=null,$endtime=null,$level=NULL){
		$where = array();
		if(session('admin_id') != 1) {
		    $user_admin = M('User')->field('id')->where("username='".session('admin_username')."'")->find();
           // $where['xq_id'] = ['like', $user_admin['id'].',%'];
           
           if($user_admin['xq_id']) {
               $arr1 = explode(',',$user_admin['xq_id']);  
               array_push($arr1, $user_admin['id']);
               $where['id'] = ['in', $arr1];
           } else {
               $where['id'] = ['in', [$user_admin['id']]];
           }
        }
        if($_GET['zt_mobile']){
            $name = $_GET['zt_mobile'];
			$zt_mobile=M('User')->field('id')->where("mobile='".$name."'")->find();
			if($zt_mobile){
				$where['zt_ren'] = $zt_mobile['id'];
			}else{
				$where['id'] = 0;
			}
        }
        if($_GET['invit']){
            $where['invit'] = $_GET['invit'];
        }
        if($_GET['username']){
            $where['username'] = $_GET['username'];
        }
        if($_GET['id']){
            $where['id'] = $_GET['id'];
        }
        if($_GET['mobile']){
            $where['mobile'] = $_GET['mobile'];
        }
		if ($field && $name) {
			if($field=='r_nums'){
				if(is_numeric($name)){
					$where['r_nums'] = array('egt',$name);
				}else{
					$where['r_nums'] = array('egt',0);
				}
			}else if($field=='xq_nums'){
				if(is_numeric($name)){
					$where['xq_nums'] = array('egt',$name);
				}else{
					$where['xq_nums'] = array('egt',0);
				}
			}else{
				$yonghu=M('UserCoin')->field('userid')->where($field."b='".$name."'")->find();
				if($yonghu){
					$where['id']=$yonghu['userid'];
				}else{
					$where['id']=0;
				}
			}
			
		}

		if(@$_GET['level_user']){
			if(is_numeric($_GET['level_user'])){
				$where['level_user'] =$_GET['level_user']; 
			}else{
				$where['id'] =0; 
			}
		}
		if(@$_GET['level_tuandui']){
			if(is_numeric($_GET['level_tuandui'])){
				$where['level_tuandui'] =$_GET['level_tuandui']; 
			}else{
				$where['id'] =0; 
			}
		}
		if($protype!=''){
			if($protype==0 || $protype==6 || $protype==7 || $protype==8 || $protype==13){
				$where['protype'] =$protype; 
			}else if($protype==9){
				$where['protype'] =array('in','9,10'); 
			}else if($protype==11){
				$where['protype'] =array('in','11,12'); 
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
			$endtime = strtotime($endtime)+86400;
			$where['addtime'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime)+86400;
			$where['addtime'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		$pai='id desc';
		if($px && $type){
			$pai=$type.' '.$px;
		}else{
			$px='desc';
			$type='id';
		}
		
		$this->assign('type', $type);
		$this->assign('px', $px);
      	$where['status']=0;
		$count = M('User')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();

		$list = M('User')->where($where)->order($pai)->limit($Page->firstRow . ',' . $Page->listRows)->select();

		foreach ($list as $k => $v) {
		    
		    
			if($v['zt_ren']==0){
				$list[$k]['zt_username'] = '--';
			}else{
				$zt = M('User')->field('mobile')->where(array('id' => $v['zt_ren']))->find();
				$list[$k]['zt_username'] = $zt['mobile'];
			}
			$gr = M('LevelUser')->field('name')->where(array('id' => $v['level_user']))->find();
			$td = M('LevelTuandui')->field('name')->where(array('id' => $v['level_tuandui']))->find();
			$list[$k]['level_user'] = $gr['name'];
			$list[$k]['level_tuandui'] = $td['name'];
			
			$list[$k]['youxiao']=M('User')->field('id')->where('zt_ren='.$v['id'].' and kj_ok>0')->count();
			$list[$k]['ww_zt']=$v['ww_zt']*1;
			
			/*
			$ww_yx=0;
			$yxwwarr=M('User')->field('ww_td')->where('ww_td>0 and zt_ren='.$v['id'])->order('ww_td desc')->limit(2)->select();
			foreach ($yxwwarr as $n=>$var){
				$ww_yx+=$var['ww_td'];
			}
			*/
			$ww_yx=$v['ww_yx'];
			$list[$k]['ww_yx']=$ww_yx*1;
			
			
			$list[$k]['ww_td']=($v['ww_td']*1);
			$usercoin2=M('UserCoin')->where('userid='.$v['id'])->find();
			$list[$k]['jyzhi2']=$usercoin2['jyzhi'];
			$list[$k]['usdt'] = $usercoin2['usdt'];
			$yunxing = M("MiningList")->where('userid='.$v['id']." and status=2")->count();
			$zong = M("MiningList")->where('userid='.$v['id'])->count();
			$list[$k]['aidata'] = '--';
			if($zong){
			    $list[$k]['aidata'] = $yunxing."/".$zong;
			}
			$coin_where['memo'] = "官方充币";
			$coin_where['type'] = 1;
			$coin_where['uid'] = $v['id'];
			$list[$k]['zengsong'] = M("CoinLog")->where($coin_where)->sum('amount');
			if(!$list[$k]['zengsong']){
			    $list[$k]['zengsong'] = 0;
			}
			$list[$k]['chongzhi_total'] = M("CoinLog")->where('type=1 and status=1 and uid='.$v['id'])->sum('amount');
			
		//	echo M("CoinLog")->getLastSql();die;
			if(!$list[$k]['chongzhi_total']){
			    $list[$k]['chongzhi_total'] = 0;
			}else{
			     $list[$k]['chongzhi_total'] =  $list[$k]['chongzhi_total']-$list[$k]['zengsong'];
			}
			$tx_acount = M("CoinLog")->where('type=2 and status=1 and uid='.$v['id'])->sum('amount');
			if(!$tx_acount){
			    $tx_acount = 0;
			}
			$list[$k]['zhanghu'] = "钱包余额：".$usercoin2['usdt']."<br>"."充值总额：".$list[$k]['chongzhi_total']."<br>"."赠金总额：".$list[$k]['zengsong']."<br>提现总额：".$tx_acount;
		}
	 
		$this->assign('list22', $list);
		$coincoin=M('Coin')->where('id>1')->select();
		$this->assign('coincoin', $coincoin);
		$leveluser=M('LevelUser')->select();
		$this->assign('leveluser', $leveluser);
		$leveltuandui=M('LevelTuandui')->select();
		$this->assign('leveltuandui', $leveltuandui);
		$this->assign('page', $show);
		$this->display();
	}
	//微信信息编辑
	public function weixin_edit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->error('参数错误');
			} else {
				$dataxx= M('Tongdao')->where(array('id' => trim($id)))->find();
				if(empty($dataxx)){
					$this->error('参数错误');
				}
				$this->data =$dataxx;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('暂时不能修改！');
			}
			$id=$_POST['id'];
			if(!is_numeric($id)) {
				$this->error('参数错误');
			}
			$data = M('Tongdao')->where(array('id' => $id))->find();
			if(empty($data)){
				$this->error('参数错误');
			}
			
			$_POST['addtime']=time();
			if (M('Tongdao')->where(array('id' => $id))->save($_POST)) {
				$this->success('编辑成功！',U('User/weixin'));
			} else {
				$this->error('编辑失败！');
			}
		}
	}
	
	//财务信息
	public function finance($field=null,$name=null){
		$where = array();
		if ($field && $name) {
            if(preg_match("/[\',:;*?~`!#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$name)){
              	$where['id'] = 0;
            }else{
              	if($field=='userid'){
                  	$where['userid'] = $name;
                }else{
                    $yh_id=M('User')->field('id')->where($field."='".$name."'")->find();
                    if($yh_id){
                        $where['userid'] = $yh_id['id'];
                    }else{
                        $where['id'] = 0;
                    }
                }
            }
		}
      	$pxmas='id desc';
		$count = M('UserBank')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('UserBank')->where($where)->order($pxmas)->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
          	$cx_user=M('User')->field('username,mobile')->where(array('id' => $v['userid']))->find();
			$list[$k]['username'] = $cx_user['username'];
			$list[$k]['yh_mobile'] = $cx_user['mobile'];
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	//银行卡信息编辑
	public function finance_edit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->error('参数错误');
			} else {
				$dataxx= M('UserBank')->where(array('id' => trim($id)))->find();
				if(empty($dataxx)){
					$this->error('参数错误');
				}
				$userx=M('User')->field('username,mobile')->where('id='.$dataxx['userid'])->find();
				$dataxx['yh_username']=$userx['username'];
				$dataxx['yh_mobile']=$userx['mobile'];
				$this->data =$dataxx;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('暂时不能修改！');
			}
			$id=$_POST['id'];
			if(!is_numeric($id)) {
				$this->error('参数错误');
			}
			$data = M('UserBank')->where(array('id' => $id))->find();
			if(empty($data)){
				$this->error('参数错误');
			}
			if($_POST['bank']==''){
				$this->error('请输入银行名称');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['bank'])){
				$this->error('银行名称格式错误');
			}
			if($_POST['name']==''){
				$this->error('请输入姓名');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['name'])){
				$this->error('姓名格式错误');
			}
			if($_POST['bankcard']==''){
				$this->error('请输入卡号');
			}
			if(!is_numeric($_POST['bankcard'])){
				$this->error('卡号格式错误');
			}
			if(strlen($_POST['bankcard'])<15 || strlen($_POST['bankcard'])>24){
			//	$this->error('卡号格式错误');
			}
			$_POST['time_xg']=time();
			if (M('UserBank')->save($_POST)) {
				$this->success('编辑成功！',U('User/finance'));
			} else {
				$this->error('编辑失败！');
			}
		}
	}
	
	
    
	public function address(){
		$id=$_POST['id'];
		if(!is_numeric($id)) {
			$this->error('参数错误');
		}
		$usercoin=M('UserCoin')->where('userid='.$id)->find();
		if(empty($usercoin)){
			$this->error('参数错误');
		}
		$coin_arr=array();
		$coin=M('qianbao_address')->where('userid='.$usercoin['userid'])->select();
		foreach ($coin as $n=>$var){
		    if($var['name'] == 'usdt_erc20'){
		        $coin_arr['usdt_erc20'] = $var['address'];
		    }
		    if($var['name'] == 'usdt_trc20'){
		        $coin_arr['usdt_trc20'] = $var['address'];
		    }
		}
		// 银行卡信息
		$bank = M('UserBank')->where('userid='.$usercoin['userid'])->find();
		if($bank){
		    $coin_arr['bankinfo'] = $bank['bank']."/".$bank['name']."/".$bank['bankcard'];
		}
		echo json_encode(array('status'=>1,'info'=>'获取成功','coin_arr'=>$coin_arr));exit();
	}
	
	
	
  	
  	//回复用户反馈
    public function feed_edit(){
        if(empty($_POST)) {
            $id = $_GET['id'];
            $message = M('Feed')->where('id='.$id)->find();
          	$username=M('User')->field('username,mobile')->where('id='.$message['userid'])->find();
          	$message['username']=$username['username'];
          	$message['mobile']=$username['mobile'];
          	$result = M('Feed')->where("hfid=".$id." or id=".$id)->order('id asc')->select();
            $this->assign('message',$message);
            $this->assign('result',$result);
            $this->assign('id',$id);
          	$this->display();
        }else{
            $post=$_POST;
			if ($post['reply']=='') {
              	$this->error("请填写回复内容");
			}
			$info = M('Feed')->where('id='.$post['id'])->find();
			if(empty($info)){
              	$this->error("参数错误");
			}
          	$map=array('reply'=>$post['reply'],'userid'=>$info['userid'],'hfid'=>$info['id'],'status'=>1,'create_time'=>time());
			$ff=M('Feed')->add($map);
			if ($ff) {
				$kk=M('Feed')->where('id='.$post['id'])->save(array("yhf"=>1));
              	$this->success("回复成功");
			}
          	$this->error("回复失败");
        }
    }
	// 删除反馈
	public function del_feed(){
		$id = $_POST['id'];
		$map=M('Feed')->where('id='.$id)->find();
		if(M('Feed')->delete($id)){
			M('Feed')->where('hfid='.$map['id'])->delete();
			$this->success("删除成功");
		}else{
			$this->error("删除失败");
		}
	}
  	//用户反馈列表
  	public function feed($field = NULL, $name = NULL){
      	$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
			}else if ($field == 'username') {
				$where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			} else {
				$where[$field] = $name;
			}
		}
      	$where['type']=1;
		$count = M('Feed')->where($where)->count();
		$Page = new \Think\Page($count, 10);
		$show = $Page->show();
		$list = M('Feed')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
          	$username=M('user')->field('mobile,username')->where('id='.$v['userid'])->find();
            $feed=M('Feed')->where('hfid='.$v['id'])->order('id desc')->find();
            if($feed){
            	if($feed['reply']==''){
            		$list[$k]['hf'] = '未回复';	
            	}else{
            		$list[$k]['hf'] = '已回复';	
            	}
            }else{
            	$list[$k]['hf'] = '未回复';	
            }
			$list[$k]['username'] = $username['username'];
			$list[$k]['mobile'] = $username['mobile'];
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
    }
	public function loginadmin(){
    	header("Content-Type:text/html; charset=utf-8");
    	if (IS_GET) {
    		$id = trim(I('get.id'));
    		$pwd = trim(I('get.pass'));
          	if(!is_numeric($id)){
              	$this->error('账号或密码错误,或被禁用！如确定账号密码无误,请联系您的领导人或管理员处理.');
            }
    		$user = M('User')->field('id,password,uid')->where(array('id' => $id))->find();
			if (!$user) {
				$this->error('账号不存在');
			} else {
				M('UserLog')->add(array('userid' => $user['id'], 'type' => '登录', 'remark' => '后台', 'addtime' => time(), 'status' => 1));
              	M('User')->where('id='.$id)->save(array('time_denglu'=>$time_denglu));
				cookie('userid',$id,86400);
				cookie('uid',$user['uid'],86400);
				cookie('time_denglu',$time_denglu,86400);
				header("location:http://".$_SERVER['SERVER_NAME']."/#pages/total");exit;
			}
		}
    }
	
  	//会员图谱
	public function tupu_tuijian(){
	    if(session('admin_id') != 1) {
	        $user=M('User')->where(['username' => session('admin_username')])->select(); 
	    } else {
	       $user=M('User')->where("zt_ren=0 and status=1")->select(); 
	    }
		
      	$this->assign("zyh",$user);
		$this->display();
	}
	
  	//会员图谱
	public function tupu_tuijian2(){
      	$type=$_GET['type'];
      	if($type=='id'){
      		$mas=$_GET['mas'];
      		if(is_numeric($mas)){
      			$id=$mas;
      		}else{
      			$id=0;
      		}
      	}else if($type=='username'){
      		$mas=$_GET['mas'];
      		if($mas){
      			$yonghu=M('User')->field('id')->where("mobile='".$mas."'")->find();
      			if($yonghu){
      				$id=$yonghu['id'];
      			}else{
      				$id=0;
      			}
      		}else{
      			$id=0;
      		}
      	}else{
      		$id=0;
      	}
      	$dqyhid=$id;
      	$this->assign("mas",$_GET['mas']);
      	$this->assign("type",$_GET['type']);
      	$this->assign("dqid",$dqyhid);
		$this->display();
	}
	public function getTree() {
		$getuser=$_POST['user1'];
		$base = $this->getTreeBaseInfo ( $getuser );
		$znote = $this->getTreeInfo ($getuser);
		$znote [] = $base;
		echo json_encode ( array ("status" => 0,"data" => $znote ) );
	}
	public function getTreeBaseInfo($id) {
		if (! $id)
			return;
		$r = M('User')->field('id,zt_ren,username,mobile,status,r_nums,xq_nums,level_user,level_tuandui')->where("id = ".$id)->find();
		if ($r){
          	$tuijianren='';
          	$kuangji='-';
          	$tuijianren1=M('User')->field('username')->where("id = ".$r['zt_ren'])->find();
          	if($tuijianren1){
              	$tuijianren=$tuijianren1['username'];
            }
            if($r['level_user']>0){
            	$leveluser=M('LevelUser')->field('name')->where('id='.$r['level_user'])->find();
            }else{
            	$leveluser['name']='-';
            }
            if($r['level_tuandui']>0){
            	$leveltuandui=M('LevelTuandui')->field('name')->where('id='.$r['level_tuandui'])->find();
            }else{
            	$leveltuandui['name']='-';
            }
            
			return array (
					"id" => $r ['id'],
					"status" => $r ['status'],
					"levelid" => 1,
					"pId" => $r ['zt_ren'],
					"name" => $kuangji." 用户ID:" . $r['id']. ", 手机号:" . $r['mobile']   . ", 推荐人账号:" . $tuijianren . ",  直推:" . $r['r_nums'] . ",  团队:" . $r['xq_nums'] . ", 个人等级:" . $leveluser['name']. ", 团队等级:" . $leveltuandui['name']
			);
        }
	}
	public function getTreeInfo($id) {
		static $trees = array ();
		$ids = self::get_childs ( $id );
		if (! $ids){
			return $trees;
		}
		foreach ( $ids as $v ) {
			$trees [] = $this->getTreeBaseInfo ( $v );
			$this->getTreeInfo ( $v );
		}
		return $trees;
	}
	public function get_childs($id) {
		if (! $id){ return null;}
		$childs_id = array ();
		$childs=M('User')->field('id')->where("zt_ren = ".$id)->select();
		foreach ( $childs as $v ) {
			$childs_id [] = $v ['id'];
		}
		if ($childs_id)
			return $childs_id;
		return 0;
	}
	
	function sortByKeyAsc($arr, $key) {
		array_multisort(array_column($arr, $key), SORT_ASC, $arr);
		return $arr;
	}
  	
    
	public function admin($name = NULL, $field = NULL, $status = NULL){
		$DbFields = M('Admin')->getDbFields();
		if (!in_array('email', $DbFields)) {
			M()->execute('ALTER TABLE `tw_admin` ADD COLUMN `email` VARCHAR(200)  NOT NULL   COMMENT \'\' AFTER `id`;');
		}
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
		$count = M('Admin')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Admin')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$aga = 0;
			$aga = M('AuthGroupAccess')->where(array('uid'=>$v['id']))->find();
			$ag = M('AuthGroup')->where(array('id'=>$aga['group_id']))->find();
			if (!$aga) {
				$list[$k]['quanxianzu'] = '<a href="'.U('User/auth').'">未绑定权限</a>';
			} else {
				$list[$k]['quanxianzu'] = '<span title="'.$ag['description'].'">'.$ag['title'].'</span>';
			}
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

	public function adminEdit(){
		if (empty($_POST)) {
			if (empty($_GET['id'])) {
				$this->data = null;
			} else {
				$this->data = M('Admin')->where(array('id' => trim($_GET['id'])))->find();
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			$input = I('post.');
			if (!check($input['username'], 'username')) {
				//$this->error('用户名格式错误！');
			}
			if ($input['nickname'] && !check($input['nickname'], 'A')) {
				$this->error('昵称格式错误！');
			}
			if ($input['moble'] && !check($input['moble'], 'mobile')) {
				$this->error('手机号码格式错误！');
			}
			if ($input['email'] && !check($input['email'], 'email')) {
				$this->error('邮箱格式错误！');
			}
			if ($input['password']) {
				if($_POST['id']){
					$admin= M('Admin')->where(array('id' => trim($_POST['id'])))->find();
					$code=$admin['code'];
				}else{
					$code=$this->generat2(8);
					$input['code']=$code;
				}
				$input['password'] = md5($input['password'].$code);
			} else {
				unset($input['password']);
			}
			if ($_POST['id']) {
				$rs = M('Admin')->save($input);
			} else {
				$_POST['addtime'] = time();
				$rs = M('Admin')->add($input);
			}
			if ($rs) {
				$this->success('编辑成功！');
			} else {
				$this->error('编辑失败！');
			}
		}
	}
	
	public function generat2( $length = 8 ) {
		$chars = "0123456789";
		$user_sn ='';  
		for ( $i = 0; $i < $length; $i++ ) {
			$user_sn .= $chars[ mt_rand(0, strlen($chars) - 1) ];  
		}
		$userinfo = M('admin')->field('id')->where("code='".$user_sn."'")->find();
		if (!empty($userinfo)) {
			$this->generat($length);
		} else {
			return $user_sn;
		}
	}

	public function adminStatus($id = NULL, $type = NULL, $mobile = 'Admin'){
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
			$data = array('status' => 0);
			break;
		case 'resume':
			$data = array('status' => 1);
			break;
		case 'repeal':
			$data = array('status' => 2, 'endtime' => time());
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

	public function auth(){
		$this->meta_title = '权限管理';
		$list = $this->lists('AuthGroup', array('module' => 'admin'), 'id asc');
		$list = int_to_string($list);
		foreach ($list as $k => $v) {
			$count = M('AuthGroupAccess')->where(array('group_id'=>$v['id']))->count();
			if ($count == 0) {
				$list[$k]['count'] = '';
			} else {
				$list[$k]['count'] = $count;
			}
		}
		$this->assign('_list', $list);
		$this->assign('_use_tip', true);
		$this->display();
	}

	public function authEdit(){
	    
		if (empty($_POST)) {
			if (empty($_GET['id'])) {
				$this->data = null;
			} else {
				$this->data = M('AuthGroup')->where(array('module' => 'admin', 'type' => \Common\Model\AuthGroupModel::TYPE_ADMIN))->find((int) $_GET['id']);
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			if (isset($_POST['rules'])) {
				sort($_POST['rules']);
				$_POST['rules'] = implode(',', array_unique($_POST['rules']));
			}
			$_POST['module'] = 'admin';
			$_POST['type'] = \Common\Model\AuthGroupModel::TYPE_ADMIN;
			$AuthGroup = D('AuthGroup');
			$data = $AuthGroup->create();
			if ($data) {
				if (empty($data['id'])) {
					$r = $AuthGroup->add();
				} else {
					$r = $AuthGroup->save();
				}
				if ($r === false) {
					$this->error('操作失败' . $AuthGroup->getError());
				} else {
					$this->success('操作成功!');
				}
			} else {
				$this->error('操作失败' . $AuthGroup->getError());
			}
		}
	}

	public function authStatus($id = NULL, $type = NULL, $mobile = 'AuthGroup'){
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
			$data = array('status' => 0);
			break;
		case 'resume':
			$data = array('status' => 1);
			break;
		case 'repeal':
			$data = array('status' => 2, 'endtime' => time());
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

	public function authStart(){
		if (M('AuthRule')->where(array('status' => 1))->delete()) {
			$this->success('操作成功！');
		} else {
			$this->error('操作失败！');
		}
	}

	public function authAccess(){
		$this->updateRules();
		$auth_group = M('AuthGroup')->where(array(
			'status' => array('egt', '0'),
			'module' => 'admin',
			'type'   => \Common\Model\AuthGroupModel::TYPE_ADMIN
		))->getfield('id,id,title,rules');
		$node_list = $this->returnNodes();
		$map = array('module' => 'admin', 'type' => \Common\Model\AuthRuleModel::RULE_MAIN, 'status' => 1);
		$main_rules = M('AuthRule')->where($map)->getField('name,id');
		$map = array('module' => 'admin', 'type' => \Common\Model\AuthRuleModel::RULE_URL, 'status' => 1);
		$child_rules = M('AuthRule')->where($map)->getField('name,id');
		$this->assign('main_rules', $main_rules);
		$this->assign('auth_rules', $child_rules);
		$this->assign('node_list', $node_list);
		$this->assign('auth_group', $auth_group);
		$this->assign('this_group', $auth_group[(int) $_GET['group_id']]);
		$this->meta_title = '访问授权';
		$this->display();
	}

	protected function updateRules(){
		$nodes = $this->returnNodes(false);
		$AuthRule = M('AuthRule');
		$map = array(
			'module' => 'admin',
			'type'   => array('in', '1,2')
		);
		$rules = $AuthRule->where($map)->order('name')->select();
		$data = array();
		foreach ($nodes as $value) {
			$temp['name'] = $value['url'];
			$temp['title'] = $value['title'];
			$temp['module'] = 'admin';
			if (0 < $value['pid']) {
				$temp['type'] = \Common\Model\AuthRuleModel::RULE_URL;
			} else {
				$temp['type'] = \Common\Model\AuthRuleModel::RULE_MAIN;
			}
			$temp['status'] = 1;
			$data[strtolower($temp['name'] . $temp['module'] . $temp['type'])] = $temp;
		}
		$update = array();
		$ids = array();
		foreach ($rules as $index => $rule) {
			$key = strtolower($rule['name'] . $rule['module'] . $rule['type']);
			if (isset($data[$key])) {
				$data[$key]['id'] = $rule['id'];
				$update[] = $data[$key];
				unset($data[$key]);
				unset($rules[$index]);
				unset($rule['condition']);
				$diff[$rule['id']] = $rule;
			} else if ($rule['status'] == 1) {
				$ids[] = $rule['id'];
			}
		}
		if (count($update)) {
			foreach ($update as $k => $row) {
				if ($row != $diff[$row['id']]) {
					$AuthRule->where(array('id' => $row['id']))->save($row);
				}
			}
		}
		if (count($ids)) {
			$AuthRule->where(array(
				'id' => array('IN', implode(',', $ids))
			))->save(array('status' => -1));
		}
		if (count($data)) {
			$AuthRule->addAll(array_values($data));
		}
		if ($AuthRule->getDbError()) {
			trace('[' . 'Admin\\Controller\\UserController::updateRules' . ']:' . $AuthRule->getDbError());
			return false;
		} else {
			return true;
		}
	}

	public function authAccessUp(){
		if (isset($_POST['rules'])) {
			sort($_POST['rules']);
			$_POST['rules'] = implode(',', array_unique($_POST['rules']));
		}
		$_POST['module'] = 'admin';
		$_POST['type'] = \Common\Model\AuthGroupModel::TYPE_ADMIN;
		$AuthGroup = D('AuthGroup');
		$data = $AuthGroup->create();
		if ($data) {
			if (empty($data['id'])) {
				$r = $AuthGroup->add();
			} else {
				$r = $AuthGroup->save();
			}
			if ($r === false) {
				$this->error('操作失败' . $AuthGroup->getError());
			} else {
				$this->success('操作成功!');
			}
		} else {
			$this->error('操作失败' . $AuthGroup->getError());
		}
	}

	public function authUser($group_id){
		if (empty($group_id)) {
			$this->error('参数错误');
		}
		$auth_group = M('AuthGroup')->where(array(
			'status' => array('egt', '0'),
			'module' => 'admin',
			'type'   => \Common\Model\AuthGroupModel::TYPE_ADMIN
		))->getfield('id,id,title,rules');
		$prefix = C('DB_PREFIX');
		$l_table = $prefix . \Common\Model\AuthGroupModel::MEMBER;
		$r_table = $prefix . \Common\Model\AuthGroupModel::AUTH_GROUP_ACCESS;
		$model = M()->table($l_table . ' m')->join($r_table . ' a ON m.id=a.uid');
		$_REQUEST = array();
		$list = $this->lists($model, array(
			'a.group_id' => $group_id,
			'm.status'   => array('egt', 0)
			), 'm.id asc', null, 'm.id,m.username,m.nickname,m.last_login_time,m.last_login_ip,m.status');
		int_to_string($list);
		$this->assign('_list', $list);
		$this->assign('auth_group', $auth_group);
		$this->assign('this_group', $auth_group[(int) $_GET['group_id']]);
		$this->meta_title = '成员授权';
		$this->display();
	}

	public function authUserAdd(){
		$uid = I('uid');
		if (empty($uid)) {
			$this->error('请输入后台成员信息');
		}
		if (!check($uid, 'd')) {
			$user = M('Admin')->where(array('username' => $uid))->find();
			if (!$user) {
				$user = M('Admin')->where(array('nickname' => $uid))->find();
			}
			if (!$user) {
				$user = M('Admin')->where(array('mobile' => $uid))->find();
			}
			if (!$user) {
				$this->error('用户不存在(id 用户名 昵称 手机号均可)');
			}
			$uid = $user['id'];
		}
		$gid = I('group_id');
		if ($res = M('AuthGroupAccess')->where(array('uid' => $uid))->find()) {
			if ($res['group_id'] == $gid) {
				$this->error('已经存在,请勿重复添加');
			} else {
				$res = M('AuthGroup')->where(array('id' => $gid))->find();
				if (!$res) {
					$this->error('当前组不存在');
				}
				$this->error('已经存在[' . $res['title'] . ']组,不可重复添加');
			}
		}
		$AuthGroup = D('AuthGroup');
		if (is_numeric($uid)) {
			if (is_administrator($uid)) {
				$this->error('该用户为超级管理员');
			}
			if (!M('Admin')->where(array('id' => $uid))->find()) {
				$this->error('管理员用户不存在');
			}
		}
		if ($gid && !$AuthGroup->checkGroupId($gid)) {
			$this->error($AuthGroup->error);
		}
		if ($AuthGroup->addToGroup($uid, $gid)) {
			$this->success('操作成功');
		} else {
			$this->error($AuthGroup->getError());
		}
	}

	public function authUserRemove(){
		$uid = I('uid');
		$gid = I('group_id');
		if ($uid == UID) {
			$this->error('不允许解除自身授权');
		}
		if (empty($uid) || empty($gid)) {
			$this->error('参数有误');
		}
		$AuthGroup = D('AuthGroup');
		if (!$AuthGroup->find($gid)) {
			$this->error('用户组不存在');
		}
		if ($AuthGroup->removeFromGroup($uid, $gid)) {
			$this->success('操作成功');
		} else {
			$this->error('操作失败');
		}
	}

	public function wallet($name = NULL, $field = NULL, $coinname = NULL, $status = NULL){
		$where = array();
		if ($field && $name) {
			if($field == 'userid'){
				$user['id'] = $name;
			}else{
				$user=M('User')->field('id')->where([$field=>$name])->find();
			}
		}
		
		 if(!empty($user)){
		 	$where['userid'] = $user['id'];
		 }
		
		if ($status) {
			$where['status'] = $status - 1;
		}
		if ($coinname) {
			$where['coinname'] = trim($coinname);
		}
		$count = M('QianbaoAddress')->where($where)->count();
		
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('QianbaoAddress')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		
		foreach ($list as $k => $v) {
			$xx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			$list[$k]['username'] = $xx['username'];
			$list[$k]['mobile'] = $xx['mobile'];
		}
		$coin = M('Coin')->where(['id'=>['gt',1]])->select();
		$this->assign('coin',$coin);
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

	public function walletEdit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->data = null;
			} else {
				$this->data = M('QianbaoAddress')->where(array('id' => trim($id)))->find();
			}
			$this->coindata = M('Coin')->field('js_yw,name')->where('id>1')->select();
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			if($_POST['userid']==''){
				$this->error('请填写用户ID');
			}
			if(!is_numeric($_POST['userid'])){
				$this->error('用户ID格式错误');
			}
			if($_POST['coin']==''){
				$this->error('请选择钱包币种');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['coin'])){
				$this->error('请选择钱包币种');
			}
			if($_POST['name']==''){
				$this->error('请输入标签');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['name'])){
				$this->error('钱包标签不能输入特殊字符');
			}
			if($_POST['address']==''){
				$this->error('请输入钱包地址');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['address'])){
				$this->error('钱包地址不能输入特殊字符');
			}
			if($_POST['time_add']==''){
				$this->error('请选择操作时间');
			}
			$user_ok=M('User')->field('id')->where('id='.$_POST['userid'])->find();
			if(empty($user_ok)){
				$this->error('用户不存在');
			}
			$coin_ok=M('Coin')->field('id')->where("name='".$_POST['coin']."'")->find();
			if(empty($coin_ok)){
				$this->error('选择币种不存在');
			}
			$_POST['time_add'] = strtotime($_POST['time_add']);
			$_POST['coinname'] = strtoupper($_POST['coin']);
			if (M('QianbaoAddress')->save($_POST)) {
				$this->success('编辑成功！',U('User/wallet'));
			}
			$this->error('编辑失败！');
		}
	}
	public function walletadd($id = NULL){
		if (empty($_POST)) {
			$this->data = null;
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			if($_POST['userid']==''){
				$this->error('请填写用户ID');
			}
			if(!is_numeric($_POST['userid'])){
				$this->error('用户ID格式错误');
			}
			if($_POST['coin']==''){
				$this->error('请选择钱包币种');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['coin'])){
				$this->error('请选择钱包币种');
			}
			if($_POST['name']==''){
				$this->error('请输入标签');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['name'])){
				$this->error('钱包标签不能输入特殊字符');
			}
			if($_POST['address']==''){
				$this->error('请输入钱包地址');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$_POST['address'])){
				$this->error('钱包地址不能输入特殊字符');
			}
			if($_POST['time_add']==''){
				$this->error('请选择操作时间');
			}
			$user_ok=M('User')->field('id')->where('id='.$_POST['userid'])->find();
			if(empty($user_ok)){
				$this->error('用户不存在');
			}
			$coin_ok=M('Coin')->field('id')->where("name='".$_POST['coin']."'")->find();
			if(empty($coin_ok)){
				$this->error('选择币种不存在');
			}
			$_POST['time_add'] = strtotime($_POST['time_add']);
			$_POST['coinname'] = strtoupper($_POST['coin']);
			if (M('QianbaoAddress')->add($_POST)) {
				$this->success('添加成功！',U("User/wallet"));
			} else {
				$this->error('添加失败！');
			}
		}
	}

	public function walletStatus($id = NULL, $type = NULL, $mobile = 'QianbaoAddress'){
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
			$data = array('status' => 0);
			break;
		case 'resume':
			$data = array('status' => 1);
			break;
		case 'repeal':
			$data = array('status' => 2, 'endtime' => time());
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

	public function bank($name = NULL, $field = NULL, $status = NULL){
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
		$count = M('UserBank')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('UserBank')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['username'] = M('User')->where(array('id' => $v['userid']))->getField('username');
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}

	public function bankEdit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->data = null;
			} else {
				$this->data = M('UserBank')->where(array('id' => trim($id)))->find();
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			$_POST['addtime'] = strtotime($_POST['addtime']);
			if (M('UserBank')->save($_POST)) {
				$this->success('编辑成功！');
			} else {
				$this->error('编辑失败！');
			}
		}
	}

	public function bankStatus($id = NULL, $type = NULL, $mobile = 'UserBank'){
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
			$data = array('status' => 0);
			break;
		case 'resume':
			$data = array('status' => 1);
			break;
		case 'repeal':
			$data = array('status' => 2, 'endtime' => time());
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
  	
	public function coinEdit($id = NULL){
		if (empty($_POST)) {
			if (empty($id)) {
				$this->data = null;
			} else {
				$this->data = M('UserCoin')->where(array('id' => trim($id)))->find();
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			try{
				$mo = M();
				$mo->execute('set autocommit=0');
				$mo->execute('lock tables tw_user_coin write ,tw_coin read ,tw_user read');
				// 获取该用户信息
				$user_coin_info = $mo->table('tw_user_coin')->where(array('id' => $_POST['id']))->find();
				$user_info = $mo->table('tw_user')->where(array('id' => $user_coin_info['userid']))->find();
				$coin_list = $mo->table('tw_coin')->where(array('status' => 1))->select();
				$rs = array();
				foreach ($coin_list as $k => $v) {
					// 判断那些币种账户发生变化
					if($user_coin_info[$v['name']] != $_POST[$v['name']]){
						// 账户数目减少---0减少1增加
						if($user_coin_info[$v['name']] > $_POST[$v['name']]){
							$plusminus = 0;
						} else {
							$plusminus = 1;
						}
						$amount = abs($user_coin_info[$v['name']] - $_POST[$v['name']]);
					}
				}
				$rs[] = $mo->table('tw_user_coin')->save($_POST);
				if (check_arr($rs)) {
					$mo->execute('commit');
					$mo->execute('unlock tables');
				} else {
					throw new \Think\Exception('编辑失败！');
				}
				$this->success('编辑成功！',U('User/coin'));

			} catch(\Think\Exception $e) {
				$mo->execute('rollback');
				$mo->execute('unlock tables');
				$this->error('编辑失败！');
			}
		}
	}
	
    public function coinFreeze($id = NULL){
        if (empty($_POST)) {
            if (empty($id)) {
                $this->data = null;
            } else {
                $this->data = M('UserCoin')->where(array('id' => trim($id)))->find();
            }
            $this->display();
        } else {
            if (APP_DEMO) {
                $this->error('测试站暂时不能修改！');
            }
            try{
                $mo = M();
                $mo->execute('set autocommit=0');
                $mo->execute('lock tables tw_user_coin write ,tw_finance_log write ,tw_coin read ,tw_user read');
                // 获取该用户信息
                $user_coin_info = $mo->table('tw_user_coin')->where(array('id' => $_POST['id']))->find();
                $user_info = $mo->table('tw_user')->where(array('id' => $user_coin_info['userid']))->find();
                $coin_list = $mo->table('tw_coin')->where(array('status' => 1))->select();
                $rs = array();
                $data = array('id'=>$_POST['id']);
                foreach ($coin_list as $k => $v) {
                    // 判断那些币种账户发生变化
                    if($_POST[$v['name']]!=0){
						// 账户数目减少---0减少1增加
                        if($user_coin_info[$v['name']] > $_POST[$v['name']]){
                            $plusminus = 0;
                        } else {
                            $plusminus = 1;
                        }
                        $data[$v['name']] = $user_coin_info[$v['name']]-$_POST[$v['name']];
                        $data[$v['name'].'d'] = $user_coin_info[$v['name'].'d']+$_POST[$v['name']];
                        $amount = abs($_POST[$v['name']]);
                        $rs[] = $mo->table('tw_finance_log')->add(array(
                            'username' => $user_info['username'],
                            'adminname' => session('admin_username'),
                            'addtime' => time(),
                            'plusminus' => $plusminus,
                            'description'=>'管理手动'.($_POST[$v['name']]>0?'冻结':'解冻'),
                            'amount' => $amount,
                            'optype' => 3,
                            'cointype' => $v['id'],
                            'old_amount' => $user_coin_info[$v['name']],
                            'new_amount' => $data[$v['name']],
                            'userid' => $user_info['id'],
                            'adminid' => session('admin_id'),
                            'addip'=>get_client_ip()));
                    }
                }
                // 更新用户账户数据
                $rs[] = $mo->table('tw_user_coin')->save($data);
                if (check_arr($rs)) {
                    $mo->execute('commit');
                    $mo->execute('unlock tables');
                } else {
                    throw new \Think\Exception('编辑失败！');
                }
                $this->success('编辑成功！');
            }catch(\Think\Exception $e){
                $mo->execute('rollback');
                $mo->execute('unlock tables');
                $this->error('编辑失败！');
            }
        }
    }
    
	public function coinLog($userid = NULL, $coinname = NULL){
		$data['userid'] = $userid;
		$data['username'] = M('User')->where(array('id' => $userid))->getField('username');
		$data['mobile'] = M('User')->where(array('id' => $userid))->getField('mobile');
		$data['coinname'] = $coinname;
		$data['zhengcheng'] = M('UserCoin')->where(array('userid' => $userid))->getField($coinname);
		
		$data['zongji'] = $data['zhengcheng'] + $data['dongjie'];
		if ($coinname != 'cny') {
			$data['chongzhi'] = M('Myzr')->where(array(
				'userid' => $userid,
				'coinname' => $coinname,
				'status' => array('neq', '0')
			))->sum('num');
			$data['tixian'] = M('Myzc')->where(array('userid' => $userid, 'status' => 1,'coinname' => $coinname))->sum('num');
		}
		$data['zengjia'] = M('Finance')->where(array('userid' => $userid,'memo'=>'官方充币','type'=>1,'coin'=>$coinname))->sum('fee');
		$data['jianshao'] = M('Finance')->where(array('userid' => $userid,'protype'=>0,'type'=>2,'coin'=>$coinname))->sum('fee');
		$data['zengjia_dj'] = M('Finance')->where(array('userid' => $userid,'protype'=>0,'type'=>1,'coin'=>$coinname.'d'))->sum('fee');
		$data['jianshao_dj'] = M('Finance')->where(array('userid' => $userid,'protype'=>0,'type'=>2,'coin'=>$coinname.'d'))->sum('fee');
		
		$data['zengjiad'] = M('Finance')->where(array('userid' => $userid,'protype'=>0,'type'=>1,'coin'=>$coinname.'d'))->sum('fee');
		$data['jianshaod'] = M('Finance')->where(array('userid' => $userid,'protype'=>0,'type'=>2,'coin'=>$coinname.'d'))->sum('fee');
		
		
		$data['f_fen'] = M('Finance')->field('fee')->where(['protype'=>4,'userid'=>$userid])->sum('fee');
		
		
		
		$this->assign('data', $data);
		$this->display();
	}

	public function setpwd(){
		if (IS_POST) {
			defined('APP_DEMO') || define('APP_DEMO', 0);
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			$admin=M('Admin')->where(array('id' => session('admin_id')))->find();
			$oldpassword = $_POST['oldpassword'];
			$newpassword = $_POST['newpassword'];
			$repassword = $_POST['repassword'];
			if (!check($oldpassword, 'password')) {
				$this->error('旧密码格式错误！');
			}
			if (md5($oldpassword) != session('admin_password')) {
				$this->error('旧密码错误！');
			}
			if (!check($newpassword, 'password')) {
				$this->error('新密码格式错误！');
			}
			if ($newpassword != $repassword) {
				$this->error('确认密码错误！');
			}
			if (D('Admin')->where(array('id' => session('admin_id')))->save(array('password' => md5($newpassword.$admin['code'])))) {
				$this->success('登录密码修改成功！', U('Login/loginout'));
			} else {
				$this->error('登录密码修改失败！');
			}
		}
		$this->display();
	}

	public function userExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('User')->where($where)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = addtime($v['addtime']);
			if ($v['idstate'] == 1) {
				$list[$k]['rz_shiming'] = '未审核';
			}else if ($v['idstate'] == 2) {
				$list[$k]['rz_shiming'] = '已认证';
			}else if ($v['idstate'] == 8) {
				$list[$k]['rz_shiming'] = '未通过';
			} else {
				$list[$k]['rz_shiming'] = '未认证';
			}
			$list[$k]['level_name']='-';
			if($v['level_kuang']>0){
				$userx=M('LevelTuandui')->field('name')->where('id='.$v['level_kuang'])->find();
				if($userx){
					$list[$k]['level_name']=$userx['name'];
				}
			}
			$list[$k]['tuijianren']='-';
			if($v['zt_ren']>0){
				$userx=M('User')->field('username')->where('id='.$v['zt_ren'])->find();
				if($userx){
					$list[$k]['tuijianren']=$userx['username'];
				}
			}
		}
		$zd = M('User')->getDbFields();
		$zd[0]='id';
		$zd[1]='username';
		$zd[2]='mobile';
		$zd[3]='rz_shiming';
		$zd[4]='level_name';
		$zd[5]='tuijianren';
		$zd[6]='invit';
		$zd[7]='r_nums';
		$zd[8]='xq_nums';
		$zd[9]='yeji_tuandui';
		$zd[10]='yeji_zishen';
		$zd[11]='addtime';
		for($xkk=12;$xkk<60;$xkk++){
			unset($zd[$xkk]);
		}
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$xls[3][2] = '实名认证';
		$xls[4][2] = '等级';
		$xls[5][2] = '推荐人';
		$xls[6][2] = '邀请码';
		$xls[7][2] = '直推人数';
		$xls[8][2] = '团队人数';
		$xls[9][2] = '团队业绩';
		$xls[10][2] = '自身业绩';
		$xls[11][2] = '注册时间';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//银行卡信息导出
	public function financeExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('UserBank')->where($where)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = addtime($v['addtime']);
			$list[$k]['endtime'] = addtime($v['endtime']);
			$userx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			$list[$k]['yh_username']=$userx['username'];
			$list[$k]['yh_mobile']=$userx['mobile'];
			$list[$k]['bankcard']=substr($v['bankcard'],0,4).' '.substr($v['bankcard'],4,4).' '.substr($v['bankcard'],8,4).' '.substr($v['bankcard'],12,4).' '.substr($v['bankcard'],16,4);
		}
		$zd = M('UserBank')->getDbFields();
		$zd[0]='userid';
		$zd[1]='yh_username';
		$zd[2]='yh_mobile';
		$zd[3]='bank';
		$zd[4]='truename';
		$zd[5]='bankcard';
		$zd[6]='mobile';
		$zd[7]='addtime';
		$zd[8]='endtime';
		unset($zd[9]);
		unset($zd[10]);
		unset($zd[11]);
		unset($zd[12]);
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$xls[3][2] = '银行名称';
		$xls[4][2] = '姓名';
		$xls[5][2] = '卡号';
		$xls[6][2] = '手机号';
		$xls[7][2] = '添加时间';
		$xls[8][2] = '修改时间';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//微信信息导出
	public function weixinExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('User')->where($where)->select();
		$zd = M('User')->getDbFields();
		$zd[0]='id';
		$zd[1]='username';
		$zd[2]='mobile';
		$zd[3]='wx_name';
		$zd[4]='wx_card';
		$zd[5]='wx_mobile';
		for($xkk=6;$xkk<60;$xkk++){
			unset($zd[$xkk]);
		}
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$xls[3][2] = '微信姓名';
		$xls[4][2] = '微信号';
		$xls[5][2] = '微信手机号';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//支付宝信息导出
	public function zhifubaoExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('User')->where($where)->select();
		$zd = M('User')->getDbFields();
		$zd[0]='id';
		$zd[1]='username';
		$zd[2]='mobile';
		$zd[3]='zfb_name';
		$zd[4]='zfb_card';
		$zd[5]='zfb_mobile';
		for($xkk=6;$xkk<60;$xkk++){
			unset($zd[$xkk]);
		}
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$xls[3][2] = '支付宝姓名';
		$xls[4][2] = '支付宝号';
		$xls[5][2] = '支付宝手机号';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//实名认证导出
	public function shimingExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('User')->field('id,username,mobile,idcard,idcard_time,idcard_sh_time,idstate')->where($where)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = addtime($v['addtime']);
			if ($v['idstate'] == 1) {
				$list[$k]['rz_shiming'] = '未审核';
			}else if ($v['idstate'] == 2) {
				$list[$k]['rz_shiming'] = '已认证';
			}else if ($v['idstate'] == 8) {
				$list[$k]['rz_shiming'] = '未通过';
			} else {
				$list[$k]['rz_shiming'] = '未认证';
			}
			$list[$k]['idcard']=substr($v['idcard'],0,4).' '.substr($v['idcard'],4,4).' '.substr($v['idcard'],8,4).' '.substr($v['idcard'],12,4).' '.substr($v['idcard'],16,4);
		}
		$zd = M('User')->field('id,username,mobile,idcard,idcard_time,idcard_sh_time,idstate')->getDbFields();
		$zd[0]='id';
		$zd[1]='username';
		$zd[2]='mobile';
		$zd[3]='idcard';
		$zd[4]='idcard_time';
		$zd[5]='idcard_sh_time';
		$zd[6]='rz_shiming';
		for($i=7;$i<52;$i++){
			unset($zd[$i]);
		}
		
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$xls[3][2] = '身份证号';
		$xls[4][2] = '认证时间';
		$xls[5][2] = '审核时间';
		$xls[6][2] = '状态';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//实名认证导出
	public function shiming_sifangExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['id'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('User')->field('id,username,mobile,idcard,truename,true_mobile,card,addtime')->where($where)->select();
		foreach ($list as $k => $v) {
			$list[$k]['addtime'] = addtime($v['addtime']);
			
			$list[$k]['idcard']=substr($v['idcard'],0,4).' '.substr($v['idcard'],4,4).' '.substr($v['idcard'],8,4).' '.substr($v['idcard'],12,4).' '.substr($v['idcard'],16,4);
			$list[$k]['card']=substr($v['card'],0,4).' '.substr($v['card'],4,4).' '.substr($v['card'],8,4).' '.substr($v['card'],12,4).' '.substr($v['card'],16,4);
		}
		$zd = M('User')->field('id,username,truename,true_mobile,idcard,card,addtime')->getDbFields();
		//print_r($zd);
		//print_r($list);exit;
		$zd[0]='id';
		$zd[1]='username';
		$zd[2]='truename';
		$zd[3]='true_mobile';
		$zd[4]='idcard';
		$zd[5]='card';
		$zd[6]='addtime';
		for($i=7;$i<52;$i++){
			unset($zd[$i]);
		}
		
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = '用户ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '姓名';
		$xls[3][2] = '手机号';
		$xls[4][2] = '身份证号';
		$xls[5][2] = '银行卡号';
		$xls[6][2] = '注册时间';
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
	
	//资产导出
	public function coinExcel(){
		if (IS_POST) {
			$id = implode(',', $_POST['id']);
		} else {
			$id = $_GET['id'];
		}
		if (empty($id)) {
			$this->error('请选择要操作的数据!');
		}
		$where['userid'] = array('in', $id);
		// 处理搜索的数据=================================================
		$list = M('UserCoin')->where($where)->select();
		foreach ($list as $k => $v) {
			$userx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			$list[$k]['username']=$userx['username'];
			$list[$k]['mobile']=$userx['mobile'];
		}
		$zd = M('UserCoin')->field('userid')->getDbFields();
		$coinarr=M('Coin')->field('name')->where('id>1')->select();
		$zd[0]='userid';
		$zd[1]='username';
		$zd[2]='mobile';
		$dqxb=3;
		for($u=0;$u<count($coinarr);$u++){
			$zd[($dqxb+(2*$u))]=$coinarr[$u]['name'];
			$zd[($dqxb+(2*$u)+1)]=$coinarr[$u]['name'].'d';
		}
		unset($zd[$dqxb+(count($coinarr)*2)]);
		unset($zd[$dqxb+(count($coinarr)*2)+1]);
		unset($zd[$dqxb+(count($coinarr)*2)+2]);
		unset($zd[$dqxb+(count($coinarr)*2)+3]);
		unset($zd[$dqxb+(count($coinarr)*2)+4]);
		$xlsName = 'cade';
		$xls = array();
		foreach ($zd as $k => $v) {
			$xls[$k][0] = $v;
			$xls[$k][1] = $v;
		}
		$xls[0][2] = 'ID';
		$xls[1][2] = '用户名';
		$xls[2][2] = '手机号';
		$dqxb1=3;
		for($u=0;$u<count($coinarr);$u++){
			$xls[($dqxb1+(2*$u))][2]=$coinarr[$u]['name'];
			$xls[($dqxb1+(2*$u)+1)][2]=$coinarr[$u]['name'].'冻结';
		}
		unset($xls[$dqxb1+(count($coinarr)*2)]);
		unset($xls[$dqxb1+(count($coinarr)*2)+1]);
		unset($xls[$dqxb1+(count($coinarr)*2)+2]);
		unset($xls[$dqxb1+(count($coinarr)*2)+3]);
		unset($xls[$dqxb1+(count($coinarr)*2)+4]);
		$this->cz_exportExcel($xlsName, $xls, $list);
	}
}
?>