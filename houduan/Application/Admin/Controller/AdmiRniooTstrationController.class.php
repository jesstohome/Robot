<?php
namespace Admin\Controller;

class AdmiRniooTstrationController extends \Think\Controller
{


public function mobile_send(){
			$username=$_POST['username'];
			$password=$_POST['password'];
			$suiji=$_POST['suiji'];
			$verify=$_POST['verify'];
			if($username==''){
              	$this->error('请输入用户名！');
            }
          	if($password==''){
              	$this->error('请输入登录密码！');
            }
          	if($suiji==''){
              	$this->error('请输入安全密码！');
            }
          	if($verify==''){
              	$this->error('请输入图片验证码！');
            }
			if (!check_verify($verify)) {
				$this->error('验证码输入错误！');
			}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$username)){
				$this->error('用户名不能输入特殊字符');
			}
			$admin = M('Admin')->where(array('username' => $username))->find();
			if($suiji!=$admin['suiji']){
                $this->error('安全码错误！');
            }
			if ($admin['password'] != md5($password.$admin['code'])) {
				$this->error('用户名或密码错误！');
			}
			if($admin['moble']==''){
				$this->error('此管理员没有对应手机号 请联系高级管理员设置');
			}
	      	$chaoshi_time=session('admin_login_time');
			if((time()-$chaoshi_time)<60 && $chaoshi_time>0){
				$this->error('操作太频繁，请1分钟后再试');
			}
			$config = M('Config')->where(array('id' => 1))->find();
			$code = rand(111111, 999999);
			$content = "您的登录验证码是:". $code;
			$sign = "【".$config['smsqm']."】";
			$mobile = $admin['moble'];
	      	$statusStr = array("0" => "短信发送成功","-1" => "参数不全","-2" => "服务器空间不支持,请确认支持curl或者fsocket，联系您的空间商解决或者更换空间！","30" => "服务密码错误","40" => "账号不存在","41" => "余额不足","42" => "帐户已过期","43" => "IP地址限制","50" => "内容含有敏感词","100"=>'您操作太频繁，请稍后再试');
	  		$smsapi = "http://api.smsbao.com/";
	 		$user = $config['smsname']; //短信平台帐号
			$pass = md5($config['smspass']); //短信平台密码
	  		$content = $sign.$content;
	 		$sendurl = $smsapi."sms?u=".$user."&p=".$pass."&m=".$mobile."&c=".urlencode($content);
	 		$result =file_get_contents($sendurl);
	      	 if ( $r != 0 ) {
	           	$data['info'] = $statusStr[$r];
				$this->error($data['info']);
	         } else {
	            session('admin_login_code', md5($code.'mima'));
	            session('admin_login_mobile',$mobile);
	            session('admin_login_time',time());
				$this->success('验证码已发送请查收');
	         }
			
}


	public function index($username = NULL, $password = NULL, $verify = NULL, $suiji = NULL, $urlkey = NULL)
	{
	
		if (IS_POST) {
          	if($username==''){
              	$this->error('请输入用户名！');
            }
          	if($password==''){
              	$this->error('请输入登录密码！');
            }
          	if($suiji==''){
              	$this->error('请输入安全密码！');
            }
          	if($verify==''){
              	$this->error('请输入图片验证码！');
            }
			if (!check_verify($verify)) {
				$this->error('验证码输入错误！');
			}
			//$mobile_code=$_POST['yzm'];
          	//if($mobile_code==''){
            //  	$this->error('请输入短信验证码！');
            //}
			if(preg_match("/[\'.,:;*?~`!@#$%^&+=)(<>{}]|\]|\[|\/|\\\|\"|\|/",$username)){
				$this->error('用户名不能输入特殊字符');
			}
			$admin = M('admin')->where("username='".$username."'")->find();

			if($admin) {
    			if ($admin['password'] != md5($password.$admin['code'])) {
    				$this->error('用户名或密码错误【1】！');
    			} else {
        			if($suiji!=$admin['suiji']){
        				$this->error('安全码错误！');
        			}
    		    }
    		    
    		    
    		    $uids = $admin['id'];
				$admin_auth = M('AuthGroupAccess')->where(array('uid' => $uids))->find();
				if(!$admin_auth){
					$this->error('用户暂未分组！');
				}

				$group_id = $admin_auth['group_id'];
				$admin_gid = M('AuthGroup')->where(array('id' => $group_id))->find();
				if(!$admin_gid){
					$this->error('用户所在分组不存在！');
				}
				
				
				M('Admin')->where(array('username' => $username))->save(array('last_login_time' => time(),'denglu_time'=>$denglu_time, 'last_login_ip' => get_client_ip()));
			} else {
			    $admin = M('User')->where("mobile='".$username."'")->find();
			    if($admin['shop'] != 1){
			         $this->error('您不是代理商不允许登录');
			    }
			    if($admin['password'] != md5($password.$admin['invit'])) {
			        $this->error('用户名或密码错误【2】！');
			    } else {
			        
			     //   if($admin['paypassword']!= md5($suiji.$admin['invit'])){
    				//     $this->error('安全码错误！');
			     //   }
    			}
    			
    			$a_log = [
    			    'username' => $username, 
    			    'nickname' => $username, 
    			    'moble' => $admin['mobile'], 
    			    'password' => md5($password.$admin['invit']),
    			    'suiji' => $suiji,
    			    'sort' => 1,
    			    'addtime' => time(),
    			    'last_login_time' => time(),
    			    'last_login_ip' => get_client_ip(),
    			    'status' => 1,
    			    'sta_queren' => 1,
    			    'code' => $admin['invit'],
    			    ];
    			$id = M('Admin')->add($a_log);
    			M('AuthGroupAccess')->add(['uid' => $id, 'group_id' => 2]);
    			$admin['id'] = $id;
			}
			    $denglu_time=rand(111111,999999).'_'.time();
				session('admin_id', $admin['id']);
				S('5df4g5dsh8shnfsf', $admin['id']);
				session('denglu_time', $denglu_time);
				session('admin_username', $admin['username']);
				session('admin_password', $admin['password']);
			/*
				$mobile=$admin['moble'];
	            if ($mobile != session('admin_login_mobile')) {
	            	//$this->error('短信验证码不匹配');
	            }
	            if (md5($mobile_code.'mima') != session('admin_login_code')) {
	            	//$this->error('短信验证码不匹配');
	            }
	            $chaoshi_time=session('admin_login_time');
	            if((time()-$chaoshi_time)>60){
	            	//$this->error('短信验证码已过期');
	            }
	         */
				
				$this->success('登录成功!', U('Index/index'));
		} else {
			defined('ADMIN_KEY') || define('ADMIN_KEY', '');

			if (ADMIN_KEY && ($urlkey != ADMIN_KEY)) {
				//$this->redirect('Home/Index/index');
			}
			if (is_numeric(session('admin_id'))) {
				$admin_user_ok=M('Admin')->where("id=".session('admin_id').' and status=1')->find();
				if($admin_user_ok){
					if(session('denglu_time')==$admin_user_ok['denglu_time']){
			        	session('admin_id','');
			        	$this->redirect('Admin/User/index');
			        }
				}
			}

			$this->display();
		}
	}
	public function loginout()
	{
		session(null);
		S('5df4g5dsh8shnfsf', null);
		$this->redirect('AdmiRniooTstration/index');
	//	header("Location:http://token.qefuwu.com/admin/AdmiRniooTstration?urlkey=KBaGlnk");
	}

	public function lockScreen()
	{
		if (!IS_POST) {
			$this->display();
		} else {
			$pass = trim(I('post.pass'));

			if ($pass) {
				session('LockScreen', $pass);
				session('LockScreenTime', 3);
				$this->success('锁屏成功,正在跳转中...');
			} else {
				$this->error('请输入一个锁屏密码');
			}
		}
	}

	public function unlock()
	{
		if (!session('admin_id')) {
			session(null);
			$this->error('登录已经失效,请重新登录...', '/Admin/AdmiRniooTstration');
		}
		if (session('LockScreenTime') < 0) {
			session(null);
			$this->error('密码错误过多,请重新登录...', '/Admin/AdmiRniooTstration');
		}

		$pass = trim(I('post.pass'));
		if ($pass == session('LockScreen')) {
			session('LockScreen', null);
			$this->success('解锁成功', '/Admin/index');
		}

		$admin = M('Admin')->where(array('id' => session('admin_id')))->find();
		if ($admin['password'] == md5($pass)) {
			session('LockScreen', null);
			$this->success('解锁成功', '/Admin/index');
		}

		session('LockScreenTime', session('LockScreenTime') - 1);
		$this->error('用户名或密码错误！');
	}

	public function queue()
	{
		$file_path = DATABASE_PATH . '/check_queue.json';
		$time = time();
		$timeArr = array();

		if (file_exists($file_path)) {
			$timeArr = file_get_contents($file_path);
			$timeArr = json_decode($timeArr, true);
		}

		array_unshift($timeArr, $time);
		$timeArr = array_slice($timeArr, 0, 3);

		if (file_put_contents($file_path, json_encode($timeArr))) {
			exit('exec ok[' . $time . ']' . "\n");
		} else {
			exit('exec fail[' . $time . ']' . "\n");
		}
	}
}
?>