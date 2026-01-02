<?php
namespace Admin\Controller;

class MiningController extends AdminController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array("index",'status_yc','status_xs','list_buy','mining_del','zongsong_kuangji','list_song','status_no','status_ok','status_del','status_gx','index_edit','index_add','set','mining_img','random_str',"jihuo",'stop','list_msg','kongtou','kongtou_list','aiDel','pldelai',
		'plaijihuo','sengsongManlai','apiaddress','usdtGuiji','yao_edit','delYao','yao_add','huodong','shenhehuodong','jujuehuodong');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！".ACTION_NAME);
		}
	}
	public function jujuehuodong(){
	    $id = $_POST['id'];
	    $data['status'] = 2;
	    $data['endtime'] = time();
	     M('huodong')->where('id='.$id)->save($data);
	     $this->success('成功');
	}
	public function shenhehuodong(){
	    $id = $_POST['id'];
	    $info = M('huodong')->where('id='.$id)->find();
	    if($info){
	        $data['jiangli'] = $_POST['idcardinfo'];
	        $data['status'] = 1;
	        $data['endtime'] = time();
	        M('huodong')->where('id='.$id)->save($data);
	        M('UserCoin')->where('userid='.$info['uid'])->setInc('usdt', $_POST['idcardinfo']);
	    }
	     $this->success('成功');
	}
	public function huodong(){
	    $where = array();
        if($_GET['name']){
            $where['uid'] = $_GET['name'];
        }
        $count = M('huodong')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('huodong')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
	    foreach ($list as $key=>$val){
            $list[$key]['addtime'] = date('Y-m-d H:i:s',$val['addtime']);
            if($val['endtime']){
                 $list[$key]['endtime'] = date('Y-m-d H:i:s',$val['endtime']);   
            }else{
                $list[$key]['endtime'] = "-";
            }
            if($val['status'] == 0){
                $list[$key]['desc'] = "待审核";
            }else if($val['status'] == 1){
                $list[$key]['desc'] = "已审核";
            }else if($val['status'] == 2){
                $list[$key]['desc'] = "拒绝";
            }
            
        }
		$this->assign('list', $list);
		$this->assign('page', $show);
		
	    $this->display();
	}
	public function yao_edit(){
	    
	    if($_POST){
	        $idrow = $_POST['id'];
	       
	        $data['addtime'] = $_POST['addtime'];
	        $data['endtime'] = $_POST['endtime'];
	        $data['need_count'] = $_POST['need_count'];
	        $data['jiangli'] = $_POST['jiangli'];
	        $data['name'] = $_POST['name'];
	        $data['desc'] = $_POST['desc'];
	        $data['sort'] = $_POST['sort'];
	        
	        M('yaoqing')->where('id='.$idrow)->save($data);
	        $this->success('添加成功',U('Mining/kongtou'));
	    }else{
	         $id = $_GET['id'];
    	    $data = M('yaoqing')->where('id='.$id)->find();
    		$this->assign('data', $data);
    		$this->display();
	    }
	   
	}
	public function delYao(){
	    M('yaoqing')->where('id='.$_POST['id'])->delete();
	    $this->success('删除成功');
	}
	public function yao_add(){
	    if($_POST){
	        $data = $_POST;
	       // $data['addtime'] = strtotime($data['addtime']);
	       // $data['endtime'] = strtotime($data['endtime']);
	      
	        $info_xg = M('yaoqing')->add($data);
	        if($info_xg){
				$this->success('添加成功',U('Mining/kongtou'));
			}
			$this->error('添加失败');
	    }
	    $this->display();
	}
	 // 账户归集
    public function usdtGuiji(){
      
        $apiurl = 'https://pay.okex.gift';
        $appkey = 'G1KP7HWa5b4=';

        $with_data = [
            'appkey' => $appkey ,
        ];
        $res = request_post($apiurl.'/address/collection',  $with_data);
        $this->success($res['message']);
    }
	public function apiaddress(){
	     $list = M('yaoqing')->where(['type'=>2])->select();
	     foreach ($list as $key=>$val){
	         if($val['type'] == 1){
	             $list[$key]['huodong'] = "充值活动"; 
	         }else if($val['type'] == 2){
	             $list[$key]['huodong'] = "邀请活动"; 
	         }
	         
	     }
	    $this->assign('list', $list);
	    $this->display();
	    die;
	    $apiurl = 'https://pay.okex.gift';
        $appkey = 'G1KP7HWa5b4=';
        $with_data = [
            'appkey' => $appkey ,
        ];
        // 获取商户地址
        $shanghu = request_post($apiurl.'/address/getaddress',  $with_data);
        $data['shanghu_add'] = $shanghu['data']['address'];
        // 获取余额
        $with_data2 = [
            'appkey' => $appkey ,
            'address' => $data['shanghu_add']
        ];
        $zhanghu = request_post($apiurl.'/address/getbalance',  $with_data2);
        $data['trx'] = $zhanghu['data']['trx'];
        $data['usdt'] = $zhanghu['data']['usdt'];
        $this->assign('data',$data);
        
        $where = array();
        $where['api_address'] = array('NEQ','');
        $count = M('User')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('User')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
	     foreach ($list as $key=>$val){
                $with_data = [
                    'appkey' => $appkey,
                    'address' => $val['api_address'] ,
                ];
                $res = request_post($apiurl.'/address/getbalance',  $with_data);

                $list[$key]['usdt2'] = $res['data']['usdt'];
            }
		$this->assign('list', $list);
		$this->assign('page', $show);
		
	    $this->display();
	}
	public function plaijihuo(){
	    $ids = $_POST['id'];
	    $ids = str_replace("on,","",$ids);
	    $ids = substr($ids,0,strlen($ids)-1);
	    $where['id'] = array('in',$ids);
	    $info = M('MiningList')->where($where)->field('id,userid,kji_id')->select();
	    foreach ($info as $key=>$val){
	        $userid = $val['userid'];
            if($val['is_seller'] == 1) {
                continue;
            }
            if($val['status'] == 1){
                continue;
            }
            $mining_info = M('Mining')->where(['id' => $val['kji_id']])->find();
            // 用户拥有的金额
            $usercoin=M('UserCoin')->where('userid='.$userid)->find();
            
            if($usercoin['usdt'] < $mining_info['start_price']) {
                continue;
            }
            $id = $val['id'];
            // 扣除金额，并激活
            M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
            M('MiningList')->where(['id' => $id])->save(['status' => 2,'act_time' => time()]);
            // 消费记录
             M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$id,'addtime'=>time(),'protype'=>19,'status'=>1));
	    }
	    $this->success("操作成功");
	}
	public function pldelai(){
	    $ids = $_POST['id'];
	    $ids = str_replace("on,","",$ids);
	    $ids = substr($ids,0,strlen($ids)-1);
	    $where['id'] = array('in',$ids);
	    $info = M('MiningList')->where($where)->delete();
	    $this->success("操作成功");
	}
	public function aiDel(){
	    $id = $_POST['id'];
	    $r = M('MiningList')->where('id='.$id)->delete();
	    $this->success("删除成功");
	}
	// 空投设置
	public function kongtou(){
	    
	     $list = M('yaoqing')->where(['type'=>1])->select();
	     foreach ($list as $key=>$val){
	         if($val['type'] == 1){
	             $list[$key]['huodong'] = "充值活动"; 
	         }else if($val['type'] == 2){
	             $list[$key]['huodong'] = "邀请活动"; 
	         }
	         
	     }
	    $this->assign('list', $list);
	    $this->display();
	}
public function kongtou_list(){
	    $where=array();
	    if($_GET['id']){
	        $where['uid'] = $_GET['id'];
	    }
	    if($_GET['mobile']){
	        $m['mobile'] = $_GET['mobile'];
	        $tmp = M('User')->where($m)->find();
	        $where['uid'] = $tmp['id'];
	    }
	    if($_GET['username']){
	        $m['username'] = $_GET['username'];
	        $tmp = M('User')->where($m)->find();
	        $where['uid'] = $tmp['id'];
	    }
		$count = M('KongtouList')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('KongtouList')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $n=>$var){
		    $map['id'] = $var['uid'];
		    $user = M('User')->where($map)->find();
		   
		    $list[$n]['mobile'] = $user['mobile'];
		    $list[$n]['username'] = $user['username'];
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	   
	}
	public function stop(){
	    $id = $_POST['id'];
        
        $min_info = M('MiningList')->where(['id' => $id])->find();
        $mining_info = M('Mining')->where(['id' => $min_info['kji_id']])->find();
        
        $userid = $min_info['userid'];
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        if($min_info['status'] == 2){
            
            M('UserCoin')->where('userid='.$userid)->setInc('usdt', $mining_info['start_price']);
           
            M('MiningList')->where(['id' => $min_info['id']])->save(['status' => 4, 'stop_time' => time()]);
               
                // 暂停，返还费用
            M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']+$mining_info['start_price']),'type'=>1,'name'=>'returnconsumption','remark'=>'机器人做单返还','protypemas'=>'消费记录','kji_id'=>$min_info['kji_id'],'addtime'=>time(),'protype'=>19,'status'=>1));
         }
        $this->success("操作成功");    
	}
	public function jihuo(){
	    $id = $_POST['id'];
        
        // 激活所需金额
        $info = M('MiningList')->where(['id' => $id])->find();
        
        $userid = $info['userid'];
        if($info['is_seller'] == 1) {
            $this->error("出售待确认中,请勿重复操作！");
            
        }
        if($info['status'] == 1){
            $this->error("已过期！");
        }
        $mining_info = M('Mining')->where(['id' => $info['kji_id']])->find();
        // 用户拥有的金额
        $usercoin=M('UserCoin')->where('userid='.$userid)->find();
        
        if($usercoin['usdt'] < $mining_info['start_price']) {
            $this->error("钱包余额不足，激活该机器人失败！");
        }
        // 扣除金额，并激活
        M('UserCoin')->where('userid='.$userid)->setDec('usdt', $mining_info['start_price']);
       
        M('MiningList')->where(['id' => $id])->save(['status' => 2,'act_time' => time()]);
        
        // 消费记录
        M('Finance')->add(array('userid'=>$userid,'coin'=>'usdt','coinname'=>'USDT','fee'=>$mining_info['start_price'],'num'=>$usercoin['usdt'],'mum'=>($usercoin['usdt']-$mining_info['start_price']),'type'=>0,'name'=>'consumption','remark'=>'冻结机器人做单本金','protypemas'=>'消费记录','kji_id'=>$id,'addtime'=>time(),'protype'=>19,'status'=>1));
        $this->success("激活成功");
	}
  	//开启
  	public function status_yc(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('Mining')->field('sta_yc')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_yc']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('Mining')->where("id=".$id)->save(array('sta_yc'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
  	//开启
  	public function status_xs(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('Mining')->field('sta_yc')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['sta_yc']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('Mining')->where("id=".$id)->save(array('sta_yc'=>1));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
	
	public function mining_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('MiningList')->field('id')->where('sta_zs>0 and id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		//查询是否有返佣记录
		$fanyong_ok=M('MiningFanyong')->field('id')->where('kjis_id='.$trademarket_ok['id'])->find();
		$ok_xg=M('MiningList')->where('id='.$id)->delete();
		if($ok_xg){
			if($fanyong_ok){
				M('MiningFanyong')->where('kjis_id='.$trademarket_ok['id'])->delete();
			}
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	// 赠送多台矿机
	public function sengsongManlai(){
	    $id=$_POST['kjid'];
      	if($id==''){
      		$this->error("参数错误");
      	}
      	$mining=M('Mining')->where("id=".$id)->find();
      	if(empty($mining)){
      		$this->error("参数错误");
      	}
      	$user=M('User')->field('id,zt_ren')->where('id='.$_POST['id'])->find();
      	if(empty($user)){
      		$this->error("用户不存在");
      	}
      	$time_dq_h=time()+$mining['h_num']*3600;
      	$time_dq=time()+$mining['gq_day']*86400;
      	$num = $_POST['num'];
      	for($i=0; $i < $num; $i++){
      	    $mo = M();
      		$mo->startTrans();
      		$code = $this->random_str(15);
      		$code2 = substr(md5($user['id'].$code.time()),8,15);
      		$rs[] = $mo->table('tw_mining_list')->add(array('userid'=>$user['id'],'status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$mining['price'],'num_usdt_zong'=>$mining['price'],'coin'=>$mining['coin'],'time_dq'=>$time_dq,'kji_id'=>$mining['id'],'kj_day'=>$mining['gq_day'],'kj_h'=>$mining['h_num'],'sta_zs'=>1,'sta_ht'=>1,'zengsong'=>4,'code'=>$code2));
      		if(check_arr($rs)) {
      			$mo->commit();
      			send_system_msg($user['id'],"收到一台系统赠送的机器人");
      			
      		}else {
      			$mo->rollback();
      		}
      	}
      	$this->success('操作成功');
	}
	//赠送矿机
	public function zongsong_kuangji(){
		$id=$_POST['id'];
      	if($id==''){
      		$this->error("参数错误");
      	}
      	if(!is_numeric($id)){
      		$this->error("参数错误");
      	}
      	if(cookie('zongsong_kuangji')=='zongsong_kuangji'){
      		$this->error("请勿重复操作");
      	}
      	$mining=M('Mining')->where("id=".$id)->find();
      	if(empty($mining)){
      		$this->error("参数错误");
      	}
      	$mobile=$_POST['idcardinfo'];
      	if($mobile==''){
      		$this->error("请输入会员手机号");
      	}
      	if(!is_numeric($mobile)){
      		$this->error("手机号格式错误");
      	}
      	$user=M('User')->field('id,zt_ren')->where("mobile='".$mobile."'")->find();
      	if(empty($user)){
      		$this->error("用户不存在");
      	}
      	$time_dq_h=time()+$mining['h_num']*3600;
      	$time_dq=time()+$mining['gq_day']*86400;
      	
      	try{
      		$mo = M();
      		$mo->startTrans();
      		$code = $this->random_str(15);
      		$code2 = substr(md5($user['id'].$code.time()),8,15);
      		$rs[] = $mo->table('tw_mining_list')->add(array('userid'=>$user['id'],'status'=>3,'time_add'=>time(),'time_zx'=>time(),'time_zx_h'=>$time_dq_h,'num'=>1,'zt_ren'=>$user['zt_ren'],'num_usdt'=>$mining['price'],'num_usdt_zong'=>$mining['price'],'coin'=>$mining['coin'],'time_dq'=>$time_dq,'kji_id'=>$mining['id'],'kj_day'=>$mining['gq_day'],'kj_h'=>$mining['h_num'],'sta_zs'=>1,'sta_ht'=>1,'zengsong'=>4,'code'=>$code2));
      		if(check_arr($rs)) {
      			$mo->commit();
      			send_system_msg($user['id'],"收到一台系统赠送的机器人");
      			$this->success('操作成功');
      		}else {
      			$mo->rollback();
      			$this->error('操作失败');
      		}
      	}catch(\Think\Exception $e){
      		$mo->rollback();
      		$this->error('操作失败');
      	}
	}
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
	// 机器人买卖记录
	public function list_msg(){
		$map['type'] = 1;
  	 //   $map['status'] = 1;
  	    $count = M('Message')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$starttime = $_GET['starttime'];
		if($starttime){
			$starttime=str_replace("+"," ",$starttime);
		}
		$endtime = $_GET['endtime'];
		if($endtime){
			$endtime=str_replace("+"," ",$endtime);
		}
		// 时间--条件
		if (!empty($starttime) && empty($endtime)) {
			$starttime = strtotime($starttime);
			$map['create_time'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$map['create_time'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$map['create_time'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		if($_GET['zhuangtai']){
		    if($_GET['zhuangtai'] == -1){
		        $map['status'] = 0;
		    }else{
		        $map['status'] = $_GET['zhuangtai'];
		    }
		}
		if($_GET['field']){
		    if($_GET['field'] == 'seller_id'){
		        $map['seller_id'] = $_GET['name'];
		    }
		    if($_GET['field'] == 'uid'){
		        $map['uid'] = $_GET['name'];
		    }
		}
  	    $msg = M("Message")->where($map)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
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
            $msg[$key]['name'] = $mining_info['name'];
            $where2['id'] = $val['uid'];
            
            $user = M("User")->where($where2)->find();
  	        $msg[$key]['s_username'] = $user['username'];
  	        $msg[$key]['code'] = $list['code'];
  	        if($val['status'] == 0){
  	            $msg[$key]['remark'] = "待对方确认";
  	        }else if($val['status'] == 1){
  	            $msg[$key]['remark'] = "已完成";
  	        }else if($val['status'] == 2){
  	            $msg[$key]['remark'] = "已拒绝";
  	        }
  	    }
  	    $this->assign('list', $msg);
	
	
		$this->assign('page', $show);
		$this->display();
	}
	
	//赠送矿机
	public function list_song($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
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
			$where['time_add'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['time_add'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['time_add'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
		
		if(@$_GET['level_x']){
			if($_GET['level_x']=='shiming'){
				$where['sta_zs']=3;
			}else{
				$where['sta_zs']=1;
				$where['zs_level']=$_GET['level_x'];
			}
		}else{
			$where['sta_zs']=array('in','1,3');
		}
		 if($_GET['zhuangtai']){
	        $where['status'] = $_GET['zhuangtai'];
	    }
		$count = M('MiningList')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$mn_zt=array('1'=>'已过期','2'=>'释放中');
		$list = M('MiningList')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		$mn_zt=array('1'=>'签约购买','2'=>'邀请赠送','3'=>"出售/赠送",'4'=>'系统赠送');
			
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['name'] = '-';
			$list[$k]['h_num'] = '';
			$list[$k]['h_cbi'] = '';
			$userxx2=M('Mining')->field('name,h_num,h_cbi')->where('id='.$v['kji_id'])->find();
			if($userxx2){
				$list[$k]['name'] = $userxx2['name'];
				$list[$k]['h_num'] = $userxx2['h_num'];
				$list[$k]['h_cbi'] = $userxx2['h_cbi']*1;
			}
			
			$list[$k]['num_uti'] = $list[$k]['h_cbi']*$v['num_zx']*$list[$k]['h_num'];
			$list[$k]['level_name'] = '-';
			if($var['level_tuandui']>0){
				$tuandui=M('LevelTuandui')->field('name')->where('id='.$var['level_tuandui'])->find();
				if($tuandui){
					$list[$k]['level_name'] = $tuandui['name'];
				}
			}
			$list[$k]['mn_zt'] = $mn_zt[$v['status']];
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
			$list[$k]['coin'] = strtoupper($v['coin']);
			$list[$k]['remark'] =  $mn_zt[$v['zengsong']];
		}
		$this->assign('list', $list);
	
	
		$this->assign('page', $show);
		$this->display();
	}
	
	//购买矿机
	public function list_buy($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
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
			$where['time_add'] = array('EGT',$starttime);
		} else if (empty($starttime) && !empty($endtime)) {
			$endtime = strtotime($endtime);
			$where['time_add'] = array('ELT',$endtime);
		} else if (!empty($starttime) && !empty($endtime)) {
			$starttime = strtotime($starttime);
			$endtime = strtotime($endtime);
			$where['time_add'] =  array(array('EGT',$starttime),array('ELT',$endtime));
		}
	    if( $_GET['kjix']){
	        $where['kji_id'] = $_GET['kjix'];
	    }
	    if($_GET['zhuangtai']){
	        $where['status'] = $_GET['zhuangtai'];
	    }
	    if($_GET['zengsong']){
	        $where['zengsong'] = $_GET['zengsong'];
	    }
		//$where['sta_zs']=0;
		$count = M('MiningList')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$mn_zt=array('1'=>'签约购买','2'=>'邀请赠送','3'=>"出售/赠送",'4'=>'系统赠送');
		$list = M('MiningList')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'-','1'=>'+');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['mobile'] = $userxx['mobile'];
			}
			$list[$k]['name'] = '-';
			$list[$k]['h_num'] = '';
			$list[$k]['h_cbi'] = '';
			$userxx2=M('Mining')->field('name,h_num,h_cbi')->where('id='.$v['kji_id'])->find();
			if($userxx2){
				$list[$k]['name'] = $userxx2['name'];
				$list[$k]['h_num'] = $userxx2['h_num'];
				$list[$k]['h_cbi'] = $userxx2['h_cbi']*1;
			}
			
			$list[$k]['num_uti'] = $list[$k]['h_cbi']*$v['num_zx']*$list[$k]['h_num'];
			$list[$k]['level_name'] = '-';
			if($var['level_tuandui']>0){
				$tuandui=M('LevelTuandui')->field('name')->where('id='.$var['level_tuandui'])->find();
				if($tuandui){
					$list[$k]['level_name'] = $tuandui['name'];
				}
			}
			$list[$k]['mn_zt'] = $mn_zt[$v['status']];
			$list[$k]['fee'] = $typearr[$v['type']].($v['fee']*1);
			$list[$k]['addtime'] = addtime($v['addtime']);
			$list[$k]['coin'] = strtoupper($v['coin']);
			$list[$k]['remark'] =  $mn_zt[$v['zengsong']];
		}
		$this->assign('list', $list);
		$kji = M('Mining')->select();
		
		$this->assign('kji', $kji);
		$this->assign('page', $show);
		$this->display();
	}
	
	//上传图片
	public function mining_img(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/mining/';
		$upload->autoSub = false;
		
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
  	//暂停
  	public function status_no(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('Mining')->field('status')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['status']==0){ $this->error("请勿重复操作"); }
      	$userxg=M('Mining')->where("id=".$id)->save(array('status'=>0));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
  	//开启
  	public function status_ok(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('Mining')->field('status')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	if($user['status']==1){ $this->error("请勿重复操作"); }
      	$userxg=M('Mining')->where("id=".$id)->save(array('status'=>1));
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
  	//删除
  	public function status_del(){
    	$id=$_POST['id'];
      	if($id==''){ $this->error("参数错误"); }
      	if(!is_numeric($id)){ $this->error("参数错误"); }
      	$user=M('Mining')->field('status')->where("id=".$id)->find();
      	if(empty($user)){ $this->error("参数错误"); }
      	$userxg=M('Mining')->where("id=".$id)->delete();
      	if($userxg){ $this->success("操作成功"); }
      	$this->error("操作失败");
    }
    
	//矿机设置
	public function set(){
		if ($_POST) {
			$_POST['tk_bili']=$_POST['tk_bili']/100;
			$_POST['time_xg']=time();
			$info_xg = M('MiningSet')->where('id=1')->save($_POST);
			if($info_xg){
				$this->success('修改成功');
			}
			$this->error('修改失败');
		} else {
			$info = M('MiningSet')->where('id=1')->find();
			$mining = M('Mining')->where('sta_zs=1')->select();
			$this->assign('info',$info);
			$this->assign('mining',$mining);
			$this->display();
		}
	}
	
	//矿机设置
	public function index(){
		$list = M('Mining')->order('id asc')->select();
		foreach ($list as $n=>$var){
			$list[$n]['coin']=strtoupper($var['coin']);
		}
      	$this->assign('list', $list);
		$this->display();
	}
	
	//矿机添加
	public function index_add(){
		if ($_POST) {
			if($_POST['name']==''){
				$this->error('请输入名称');
			}
// 			if($_POST['price']==''){
// 				$this->error('请输入价格');
// 			}
// 			if($_POST['gq_day']==''){
// 				$this->error('请输入过期天数');
// 			}
			$info_name = M('Mining')->where("name='".$_POST['name']."'")->find();
			if($info_name){
				$this->error('名称已存在');
			}
// 			$info_price = M('Mining')->where("price=".$_POST['price'])->find();
// 			if($info_price){
// 				$this->error('价格已存在');
// 			}
			
			$_POST['gq_day'] = $_POST['yx_day'];
			$_POST['status']=1;
			$_POST['uti_bili']=$_POST['uti_bili']/100;
			$_POST['time_xg']=time();
			$info_xg = M('Mining')->add($_POST);
			if($info_xg){
				$this->success('添加成功',U('Mining/index'));
			}
			$this->error('添加失败');
		} else {
			$coin_arr = M('Coin')->field('id,name,js_yw')->where('id>1')->select();
	      	$this->assign('coin_arr', $coin_arr);
			$this->display();
		}
	}
	
	//矿机编辑
	public function index_edit(){
		if ($_POST) {
			$id=$_POST['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$info = M('Mining')->where('id='.$id)->find();
			if(empty($info)){
				$this->error('参数错误');
			}
			if($_POST['name']==''){
				$this->error('请输入名称');
			}
// 			if($_POST['price']==''){
// 				$this->error('请输入价格');
// 			}
// 			if($_POST['gq_day']==''){
// 				$this->error('请输入过期天数');
// 			}
			$info_name = M('Mining')->where("name='".$_POST['name']."' and id!=".$id)->find();
			if($info_name){
				$this->error('名称已存在');
			}
// 			$info_price = M('Mining')->where("price=".$_POST['price']." and id!=".$id)->find();
// 			if($info_price){
// 				$this->error('价格已存在');
// 			}
			$_POST['gq_day'] = $_POST['yx_day'];
			$_POST['uti_bili']=$_POST['uti_bili']/100;
			$_POST['time_xg']=time();
			$info_xg = M('Mining')->where('id='.$id)->save($_POST);
			if($info_xg){
				$this->success('修改成功',U('Mining/index'));
			}
			$this->error('修改失败');
		} else {
			$id=$_GET['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$info = M('Mining')->where('id='.$id)->find();
			if(empty($info)){
				$this->error('参数错误');
			}
			$coin_arr = M('Coin')->field('id,name,js_yw')->where('id>1')->select();
	      	$this->assign('coin_arr', $coin_arr);
			$this->assign('info',$info);
			$this->display();
		}
	}
	
}
?>