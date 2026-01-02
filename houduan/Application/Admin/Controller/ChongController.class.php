<?php
namespace Admin\Controller;

class ChongController extends AdminController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('index','index_list','index_no','index_ok','tuisong');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	public function tuisong(){
	    $this->display();
	}
	//话费充值
	public function index(){
		if (empty($_POST)) {
			$info=M('ChongHuafeiSet')->where('id=1')->find();
			$this->assign('info',$info);
			$this->display();
		} else {
			$_POST['time_xg'] = time();
			$rs = M('ChongHuafeiSet')->where('id=1')->save($_POST);
			if ($rs) {
				$this->success('修改成功');
			}
			$this->error('修改失败');
		}
	}
	
	//话费充值记录
	public function index_list($field = NULL, $name = NULL,$coin=null,$starttime=null,$endtime=null,$num_min=null,$num_max=null){
		$where = array();
		if ($field && $name) {
			if ($field == 'mobile') {
				$where['userid'] = M('User')->where(array('mobile' => $name))->getField('id');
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
		$count = M('ChongHuafeiList')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('ChongHuafeiList')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$typearr=array('0'=>'已取消','1'=>'成功到账','2'=>'等待处理');
		foreach ($list as $k => $v) {
			$userxx=M('User')->field('username,mobile')->where('id='.$v['userid'])->find();
			if($userxx){
				$list[$k]['username'] = $userxx['username'];
				$list[$k]['yh_mobile'] = $userxx['mobile'];
			}
			$list[$k]['sta_mas'] = $typearr[$v['status']];
			$list[$k]['time_add'] = addtime($v['time_add']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//完成充值
	public function index_ok(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		if(cookie('index_ok')=='index_ok'){
			$this->error('请勿重复操作');
		}
		$log_ok=M('ChongHuafeiList')->field('id,status')->where('id='.$id)->find();
		if(empty($log_ok)){
			$this->error('参数错误');
		}
		if($log_ok['status']!=2){
			$this->error('订单已处理');
		}
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_chong_huafei_list')->where('id='.$id)->save(array('status'=>1,'time_ok'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('index_ok','index_ok',4);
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
	
	//取消充值
	public function index_no(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		if(cookie('index_no')=='index_no'){
			$this->error('请勿重复操作');
		}
		$log_ok=M('ChongHuafeiList')->where('id='.$id)->find();
		if(empty($log_ok)){
			$this->error('参数错误');
		}
		if($log_ok['status']!=2){
			$this->error('订单已处理');
		}
		$usercoin=M('UserCoin')->field('uti')->where('userid='.$log_ok['userid'])->find();
		try{
			$mo = M();
			$mo->startTrans();
			$rs[] = $mo->table('tw_user_coin')->where(array('userid' => $log_ok['userid']))->save(array('uti'=>($usercoin['uti']+$log_ok['mum'])));
			$rs[] = $mo->table('tw_chong_huafei_list')->where('id='.$id)->save(array('status'=>0,'time_ok'=>time()));
			if(check_arr($rs)) {
				$mo->commit();
				cookie('index_no','index_no',4);
				M('Finance')->add(array('userid'=>$log_ok['userid'],'coin'=>'uti','coinname'=>'UTI','fee'=>$log_ok['num'],'num'=>$usercoin['uti'],'mum'=>($usercoin['uti']+$log_ok['num']),'type'=>1,'name'=>'index_no','remark'=>'话费充值【取消】','protypemas'=>'话费充值','addtime'=>time(),'protype'=>13,'status'=>1));
				if($log_ok['fee']>0){
					M('Finance')->add(array('userid'=>$log_ok['userid'],'coin'=>'uti','coinname'=>'UTI','fee'=>$log_ok['fee'],'num'=>($usercoin['uti']+$log_ok['num']),'mum'=>($usercoin['uti']+$log_ok['mum']),'type'=>1,'name'=>'index_no','remark'=>'话费充值手续费【取消】','protypemas'=>'话费充值','addtime'=>time(),'protype'=>13,'status'=>1));
				}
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
	
	
}

?>
