<?php
namespace Admin\Controller;

class TrademarketController extends AdminController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array('index','index_add','index_edit','index_del','index_no','index_ok');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	
	//市场列表
	public function index(){
		$where=array();
		$count = M('Trademarket')->field('id')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Trademarket')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach($list as $n=>$var){
			$list[$n]['name']=str_replace('_','/',strtoupper($var['name']));
			$list[$n]['num_list']=str_replace('|',' 、 ',$var['num_list']);
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	//市场添加
	public function index_add(){
		if (empty($_POST)) {
			$coin=M('Coin')->field('name,js_yw')->where('id>1')->select();
			$coin2=M('Coin')->field('name,js_yw')->select();
			$this->assign('coin',$coin);
			$this->assign('coin2',$coin2);
			$this->display();
		} else {
			if($_POST['coin_mr']==''){
				$this->error('请选择买币币种');
			}
			if($_POST['coin_mc']==''){
				$this->error('请选择卖币币种');
			}
			if($_POST['price_max']<$_POST['price_min']){
				$this->error('最大价格应该大于最小价格');
			}
			if($_POST['num_list']==''){
				$this->error('请输入交易数量');
			}
			$_POST['fenqu']=$_POST['coin_mc'];
			$name=$_POST['coin_mr'].'_'.$_POST['coin_mc'];
			unset($_POST['coin_mr']);
			unset($_POST['coin_mc']);
			$market_ok=M('Trademarket')->field('id')->where("name='".$name."'")->find();
			if($market_ok){
				$this->error('交易币对已存在');
			}
			$_POST['status'] =1;
			$_POST['name'] = $name;
			$_POST['addtime'] = time();
			$rs = M('Trademarket')->add($_POST);
			if ($rs) {
				$this->success('添加成功！',U('Trademarket/index'));
			}
			$this->error('添加失败！');
		}
	}
	
	//市场编辑
	public function index_edit(){
		if (empty($_POST)) {
			$id=$_GET['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$trademarket=M('Trademarket')->where('id='.$id)->find();
			if(empty($trademarket)){
				$this->error('参数错误');
			}
			$trademarket['name']=str_replace('_','/',strtoupper($trademarket['name']));
			$this->assign('info',$trademarket);
			$coin=M('Coin')->field('name,js_yw')->where('id>1')->select();
			$this->assign('coin',$coin);
			$this->display();
		} else {
			$id=$_POST['id'];
			if(!is_numeric($id)){
				$this->error('参数错误');
			}
			$trademarket=M('Trademarket')->where('id='.$id)->find();
			if(empty($trademarket)){
				$this->error('参数错误');
			}
			if($_POST['price_max']<$_POST['price_min']){
				$this->error('最大价格应该大于最小价格');
			}
			if($_POST['num_list']==''){
				$this->error('请输入交易数量');
			}
			$_POST['time_xg'] = time();
			$rs = M('Trademarket')->where('id='.$id)->save($_POST);
			if ($rs) {
				$this->success('编辑成功！',U('Trademarket/index'));
			}
			$this->error('编辑失败！');
		}
	}
	
	//开启
	public function index_ok(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('Trademarket')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		$ok_xg=M('Trademarket')->where('id='.$id)->save(array('status'=>1,'time_xg'=>time()));
		if($ok_xg){
			$this->success('开启成功');
		}
		$this->error('开启失败');
	}
	
	//暂停
	public function index_no(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('Trademarket')->field('id')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		$ok_xg=M('Trademarket')->where('id='.$id)->save(array('status'=>0,'time_xg'=>time()));
		if($ok_xg){
			$this->success('暂停成功');
		}
		$this->error('暂停失败');
	}
	
	//删除
	public function index_del(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$trademarket_ok=M('Trademarket')->field('id,name')->where('id='.$id)->find();
		if(empty($trademarket_ok)){
			$this->error('参数错误');
		}
		//查询是否有存在的交易
		$trade_ok=M('TrademarketEntruy')->field('id')->where("market='".$trademarket_ok['name']."'")->count();
		$trade_log_ok=M('TrademarketEntruyLog')->field('id')->where("market='".$trademarket_ok['name']."'")->count();
		if($trade_ok>0 || $trade_log_ok>0){
			$this->error('存在订单不能删除');
		}
		$ok_xg=M('Trademarket')->where('id='.$id)->delete();
		if($ok_xg){
			$this->success('删除成功');
		}
		$this->error('删除失败');
	}
	
}

?>
