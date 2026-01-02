<?php
namespace Admin\Controller;

class LevelController extends AdminController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('user','user_del','user_add','user_edit','tuandui','tuandui_add','tuandui_edit','tuandui_del');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	
	//会员等级
	public function user(){
		$where=array();
		$count = M('User')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('User')->where($where)->order('id asc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
// 		foreach ($list as $key => $val){
// 		    $where1['zr_ren'] = $val['id'];
// 		    $yiji_user = M('User')->where($where1)->select();
// 		    $list[$key]['total_cz'] = 0;
// 		    foreach ($yiji_user as $k1 => $v1){
// 		        $coin_where['uid'] = $v1['id'];
// 		        $coin_where['type'] = 1;
// 		        $coin_where['status'] = 1;
// 		        $tmp = M('CoinLog')->where($coin_where)->sum('amount');
// 		        $list[$key]['total_cz'] = $list[$key]['total_cz']+$tmp;
// 		    }
// 		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//会员等级添加
	public function user_add(){
		if (empty($_POST)) {
			$this->display();
		} else {
			if($_POST['name']==''){
				$this->error('请输入等级名称');
			}
			if($_POST['img']==''){
				$this->error('请上传图标');
			}
			$_POST['chong_zhe']=$_POST['chong_zhe']/10;
			$_POST['fee_mc']=$_POST['fee_mc']/100;
			$_POST['fee_cz']=$_POST['fee_cz']/100;
			$market_ok=M('LevelUser')->where("name='".$_POST['name']."'")->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$_POST['addtime'] = time();
			$rs = M('LevelUser')->add($_POST);
			if ($rs) {
				$this->success('添加成功！',U('Level/user'));
			}
			$this->error('添加失败！');
		}
	}
	//会员等级编辑
	public function user_edit(){
		if (empty($_POST)) {
			$id=$_GET['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			if($id==1){
				$this->error('默认等级不能修改');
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
			if($_POST['img']==''){
				$this->error('请上传图标');
			}
			$_POST['chong_zhe']=$_POST['chong_zhe']/10;
			$_POST['fee_mc']=$_POST['fee_mc']/100;
			$_POST['fee_cz']=$_POST['fee_cz']/100;
			$market_ok=M('LevelUser')->where("name='".$_POST['name']."' and id!=".$id)->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$_POST['time_xg'] = time();
			$rs = M('LevelUser')->where('id='.$id)->save($_POST);
			if ($rs) {
				$this->success('编辑成功！',U('Level/user'));
			}
			$this->error('编辑失败！');
		}
	}
	
	//删除
	public function user_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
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
	
	
	//团队等级
	public function tuandui(){
		$where=array();
		$count = M('LevelTuandui')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('LevelTuandui')->where($where)->order('ww_zt asc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $n=>$var){
			$list[$n]['zs_kj_name']='';
			$mining=M('Mining')->field('name')->where('id='.$var['zs_kj'])->find();
			if($mining){
				$list[$n]['zs_kj_name']=$mining['name'];
			}
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//团队等级添加
	public function tuandui_add(){
		if (empty($_POST)) {
			$kuangji=M('Mining')->field('id,name')->select();
			$this->assign('kuangji',$kuangji);
			$this->display();
		} else {
			if($_POST['name']==''){
				$this->error('请输入等级名称');
			}
// 			if($_POST['img']==''){
// 				$this->error('请上传图标');
// 			}
			$_POST['ptfee_fhong']=$_POST['ptfee_fhong']/100;
			$market_ok=M('LevelTuandui')->where("name='".$_POST['name']."'")->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$_POST['addtime'] = time();
			$rs = M('LevelTuandui')->add($_POST);
			if ($rs) {
				$this->success('添加成功！',U('Level/tuandui'));
			}
			$this->error('添加失败！');
		}
	}
	
	//团队等级编辑
	public function tuandui_edit(){
		if (empty($_POST)) {
			$id=$_GET['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			if($id==1){
				$this->error('默认等级不能修改');
			}
			$levelinfo=M('LevelTuandui')->where('id='.$id)->find();
			if(empty($levelinfo)){
				$this->error('参数错误');
			}
			$this->assign('info',$levelinfo);
			$kuangji=M('Mining')->field('id,name')->select();
			$this->assign('kuangji',$kuangji);
			$this->display();
		} else {
			$id=$_POST['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$trademarket=M('LevelTuandui')->where('id='.$id)->find();
			if(empty($trademarket)){
				$this->error('参数错误');
			}
			if($_POST['name']==''){
				$this->error('请输入等级名称');
			}
// 			if($_POST['img']==''){
// 				$this->error('请上传图标');
// 			}
			$_POST['ptfee_fhong']=$_POST['ptfee_fhong']/100;
			$market_ok=M('LevelTuandui')->where("name='".$_POST['name']."' and id!=".$id)->find();;
			if($market_ok){
				$this->error('等级已存在');
			}
			$_POST['time_xg'] = time();
			$rs = M('LevelTuandui')->where('id='.$id)->save($_POST);
			if ($rs) {
				$this->success('编辑成功！',U('Level/tuandui'));
			}
			$this->error('编辑失败！');
		}
	}
	
	
	//删除
	public function tuandui_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('LevelTuandui')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		//查询是否有本等级的会员
		$user_num=M('User')->field('id')->where('level_tuandui='.$id)->count();
		if($user_num>0){
			$this->success('此等级存在会员不能删除');
		}
		$ok_xg=M('LevelTuandui')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
}

?>
