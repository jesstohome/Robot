<?php
namespace Admin\Controller;

class ArticleController extends AdminController
{
	protected function _initialize(){
		parent::_initialize();
		$allow_action=array("index",'kefu','weixinImage','tixing_no','tixing_ok','zfbImage','coinImage2',"adverImage_news",'edit',"status","adver",'adverEdit',"adverStatus","adverImage","level_gz",'shichang','shichangedit','shichangstatus','shichangdel');
		if(!in_array(ACTION_NAME,$allow_action)){
			$this->error("页面不存在！");
		}
	}
	
	//关闭提醒
	public function tixing_no(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$article=M('Article')->where('id='.$id)->find();
		if(empty($article)){
			$this->error('参数错误');
		}
		$article_xg=M('Article')->where('id='.$id)->save(array('sta_mas'=>0,'time_xg'=>time()));
		if($article_xg){
			$this->success('关闭成功');
		}
		$this->error('关闭失败');
	}
	
	//开启提醒
	public function tixing_ok(){
		$id=$_POST['id'];
		if(!is_numeric($id)){
			$this->error('参数错误');
		}
		$article=M('Article')->where('id='.$id)->find();
		if(empty($article)){
			$this->error('参数错误');
		}
		$article_xg=M('Article')->where('id='.$id)->save(array('sta_mas'=>1,'time_xg'=>time()));
		if($article_xg){
			$this->success('开启成功');
		}
		$this->error('开启失败');
	}
	//客服设置
	public function kefu(){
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
	
	public function coinImage2()
	{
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
	public function weixinImage(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/wx/';
		$upload->autoSub = false;
		
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	
	public function zfbImage(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/zfb/';
		$upload->autoSub = false;
		
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	//新闻列表
	public function index($name = NULL, $field = NULL, $status = NULL){
		$where = array();
		if ($field && $name) {
			if ($field == 'username') {
				$where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			} else if ($field == 'title') {
				$where['title'] = array('like', '%' . $name . '%');
			} else {
				$where[$field] = $name;
			}
		}
		if ($status) {
			$where['status'] = $status - 1;
		}
      	$where['type']=1;
		$count = M('Article')->where($where)->where('id!=52')->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Article')->where($where)->where('id!=52')->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['adminid'] = M('Admin')->where(array('id' => $v['adminid']))->getField('username');
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
  
	public function adverImage_news(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/news/';
		$upload->autoSub = false;
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	
	public function edit($id = NULL, $type = NULL){
		if (empty($_POST)) {
			if ($id) {
				$this->data = M('Article')->where(array('id' => trim($id)))->find();
			} else {
				$this->data = null;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
          	$_POST['type']=1;
			if ($type == 'images') {
				$baseUrl = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
				$upload = new \Think\Upload();
				$upload->maxSize = 3145728;
				$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
				$upload->rootPath = './Upload/article/';
				$upload->autoSub = false;
				$info = $upload->uploadOne($_FILES['imgFile']);
				if ($info) {
					$data = array('url' => str_replace('./', '/', $upload->rootPath) . $info['savename'], 'error' => 0);
					exit(json_encode($data));
				} else {
					$error['error'] = 1;
					$error['message'] = '';
					exit(json_encode($error));
				}
			} else {
				$upload = new \Think\Upload();
				$upload->maxSize = 3145728;
				$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
				$upload->rootPath = './Upload/article/';
				$upload->autoSub = false;
				$info = $upload->upload();
				if ($info) {
					foreach ($info as $k => $v) {
						$_POST[$v['key']] = $v['savename'];
					}
				}
				if ($_POST['id']) {
					$rs = M('Article')->save($_POST);
				} else {
					$_POST['addtime'] = time();
					$_POST['endtime'] = time();
					$_POST['adminid'] = session('admin_id');
					$rs = M('Article')->add($_POST);
				}
				if ($rs) {
					$this->success('编辑成功！',U('Article/index'));
				}
				$this->error('编辑失败！');
			}
		}
	}
	
	
	public function status($id = NULL, $type = NULL, $mobile = 'Article'){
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
		}
		$this->error('操作失败！');
	}

	// 广告管理
	public function adver($name = NULL, $field = NULL, $status = NULL){
		$where = array();
		if ($field && $name) {
			if ($field == 'username') {
				$where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			} else if ($field == 'title') {
				$where['title'] = array('like', '%' . $name . '%');
			} else {
				$where[$field] = $name;
			}
		}
		if ($status) {
			$where['status'] = $status - 1;
		}
		//$where['type'] =1;
		$count = M('Adver')->where($where)->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('Adver')->where($where)->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	
	// 广告管理 新增&编辑
	public function adverEdit($id = NULL){
		if (empty($_POST)) {
			if ($id) {
				$this->data = M('Adver')->where(array('id' => trim($id)))->find();
			} else {
				$this->data = null;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
			$_POST['url']=stripslashes($_POST['url']);
			$upload = new \Think\Upload();
			$upload->maxSize = 3145728;
			$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
			$upload->rootPath = './Upload/ad/';
			$upload->autoSub = false;
			$info = $upload->upload();
			if ($info) {
				foreach ($info as $k => $v) {
					$_POST[$v['key']] = $v['savename'];
				}
			}
			if ($_POST['onlinetime']) {
				if (addtime(strtotime($_POST['onlinetime'])) == '---') {
					$this->error('添加时间格式错误');
				} else {
					$_POST['onlinetime'] = strtotime($_POST['onlinetime']);
				}
			} else {
				$_POST['onlinetime'] = time();
			}
			if ($_POST['addtime']) {
				if (addtime(strtotime($_POST['addtime'])) == '---') {
					$this->error('添加时间格式错误');
				} else {
					$_POST['addtime'] = strtotime($_POST['addtime']);
				}
			} else {
				$_POST['addtime'] = time();
			}
			//$_POST['type']=1;
			if ($_POST['endtime']) {
				if (addtime(strtotime($_POST['endtime'])) == '---') {
					$this->error('编辑时间格式错误');
				}else {
					$_POST['endtime'] = strtotime($_POST['endtime']);
				}
			} else {
				$_POST['endtime'] = time();
			}
			$_POST['type']=1;
			if ($_POST['id']) {
				$rs = M('Adver')->save($_POST);
			} else {
				//$_POST['adminid'] = session('admin_id');
				$rs = M('Adver')->add($_POST);
			}
			if ($rs) {
				$this->success('编辑成功！',U('Article/adver'));
			}
			$this->error('编辑失败！');
		}
	}

	public function adverStatus($id = NULL, $type = NULL, $mobile = 'Adver'){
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
		}
		$this->error('操作失败！');
	}

	public function adverImage(){
		$upload = new \Think\Upload();
		$upload->maxSize = 3145728;
		$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
		$upload->rootPath = './Upload/ad/';
		$upload->autoSub = false;
		$info = $upload->upload();
		foreach ($info as $k => $v) {
			$path = $v['savepath'] . $v['savename'];
			echo $path;
			exit();
		}
	}
	
	//市场资讯
	public function shichang($name = NULL, $field = NULL, $status = NULL){
		$where = array();
		if ($field && $name) {
			if ($field == 'username') {
				$where['userid'] = M('User')->where(array('username' => $name))->getField('id');
			} else if ($field == 'title') {
				$where['title'] = array('like', '%' . $name . '%');
			} else {
				$where[$field] = $name;
			}
		}
		if ($status) {
			$where['status'] = $status - 1;
		}
      	
		$count = M('ShichangArticle')->where($where)->where('id!=52')->count();
		$Page = new \Think\Page($count, 15);
		$show = $Page->show();
		$list = M('ShichangArticle')->where($where)->where('id!=52')->order('id desc')->limit($Page->firstRow . ',' . $Page->listRows)->select();
		foreach ($list as $k => $v) {
			$list[$k]['adminid'] = M('Admin')->where(array('id' => $v['adminid']))->getField('username');
		}
		$this->assign('list', $list);
		$this->assign('page', $show);
		$this->display();
	}
	
	public function shichangedit($id = NULL, $type = NULL){
		if (empty($_POST)) {
			if ($id) {
				$this->data = M('ShichangArticle')->where(array('id' => trim($id)))->find();
			} else {
				$this->data = null;
			}
			$this->display();
		} else {
			if (APP_DEMO) {
				$this->error('测试站暂时不能修改！');
			}
          	$_POST['type']=1;
			if ($type == 'images') {
				$baseUrl = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
				$upload = new \Think\Upload();
				$upload->maxSize = 3145728;
				$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
				$upload->rootPath = './Upload/article/';
				$upload->autoSub = false;
				$info = $upload->uploadOne($_FILES['imgFile']);
				if ($info) {
					$data = array('url' => str_replace('./', '/', $upload->rootPath) . $info['savename'], 'error' => 0);
					exit(json_encode($data));
				} else {
					$error['error'] = 1;
					$error['message'] = '';
					exit(json_encode($error));
				}
			} else {
				$upload = new \Think\Upload();
				$upload->maxSize = 3145728;
				$upload->exts = array('jpg', 'gif', 'png', 'jpeg');
				$upload->rootPath = './Upload/article/';
				$upload->autoSub = false;
				$info = $upload->upload();
				if ($info) {
					foreach ($info as $k => $v) {
						$_POST[$v['key']] = $v['savename'];
					}
				}
				if ($_POST['id']) {
					$rs = M('ShichangArticle')->save($_POST);
				} else {
					$_POST['addtime'] = time();
					$_POST['endtime'] = time();
					$_POST['adminid'] = session('admin_id');
					$rs = M('ShichangArticle')->add($_POST);
				}
				if ($rs) {
					$this->success('编辑成功！',U('Article/shichang'));
				}
				$this->error('编辑失败！');
			}
		}
	}
	public function shichangdel(){
	    $id = $_POST['id'];
	    $r = M('ShichangArticle')->where('id='.$id)->delete();
	    $this->success("删除成功");
	}

}

?>