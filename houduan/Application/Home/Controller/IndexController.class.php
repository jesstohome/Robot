<?php
namespace Home\Controller;

class IndexController extends HomeController{
	
	protected function _initialize(){
		parent::_initialize();
		$allow_action = array('home_hangqing','home_news','home_banner','app_mas','home_chongzhi','get_rechage', 'call_back');
		if (!in_array(ACTION_NAME,$allow_action)) {
			$this->error("非法操作！");
		}
	}
	
	

	
	
	// 获取充值成功状态
	public function get_rechage() {}
	
	// 充值回调
	public function call_back() {
	    $param = file_get_contents("php://input");
        $data = json_decode($param, true);
        
        if (!$data) {
            echo 'error';die;
        }

        if ($data['appkey'] != 'G1KP7HWa5b4=') {
            echo '钱包签名异常';die;
        }

        // 是否存在该记录
        $log = M('CoinLog')->where(['hash' => $data['hash']])->find();
        if (!$log) {
            if ($data['type'] == 2) {

            } else {
                
                $user_info = M('User')->where(['api_address' =>$data['to']])->find();
                M('UserCoin')->where('userid='.$user_info['id'])->setInc('usdt', $data['amount']);

                // 增加日志
                $data['memo'] = 'TRC20';
                $data['uid'] = $user_info['id'];
                $data['create_time'] = time();
                $data['coinname'] = 'USDT';
                
                M('CoinLog')->add($data);
            }

            echo 'success';
            exit;
            // return $this->success('');
        }
	}

	
	
	public function curl_get($url)
    {
        // 初始化
        $curl = curl_init();
        // 设置url路径
        curl_setopt($curl, CURLOPT_URL, $url);
        // 将 curl_exec()获取的信息以文件流的形式返回，而不是直接输出。
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // 在启用 CURLOPT_RETURNTRANSFER 时候将获取数据返回
        curl_setopt($curl, CURLOPT_BINARYTRANSFER, true);
        // 添加头信息
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        // CURLINFO_HEADER_OUT选项可以拿到请求头信息
        curl_setopt($curl, CURLINFO_HEADER_OUT, true);
        // 不验证SSL
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
        // 执行
        $data = curl_exec($curl);
        curl_close($curl);
        return json_decode($data, true);

    }

    public function curl_post($url, $data)
    {

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
        if (!empty($data)) {
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        }
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        $output = curl_exec($curl);
        curl_close($curl);
        return $output;
    }
	
	//充值状态
	public function home_chongzhi(){
		$huafei=M('ChongHuafeiSet')->field('status')->where('id=1')->find();
		echo json_encode(array('status'=>1,'sta_huafei'=>$huafei['status']));exit();
	}
	
	//币种行情
	public function home_hangqing(){
		$news=M('Coin')->field('name,img,js_yw,market_zhangdie')->where("status=1 and id>1")->order('id asc')->select();
		if(empty($news)){
			$this->error('暂无');
		}
		$config=M('Config')->where('id=1')->find();
		foreach ($news as $n=>$var){
			$news[$n]['price']=$config[$var['name']]*1;
			if($var['market_zhangdie']>=0){
				$news[$n]['zhangdie']='<span class="home-coin-ri">'.$var['market_zhangdie'].'% <img src="/Public/images/up.png" alt=""></span>';
			}else{
				$news[$n]['zhangdie']='<span style="background:#ff7667;" class="home-coin-ri">'.$var['market_zhangdie'].'% <img src="/Public/images/down.png" alt=""></span>';
			}
		}
		echo json_encode(array('status'=>1,'data'=>$news));exit();
	}
	
	
	public function app_mas(){
  		$config=M('Config')->where('id=1')->find();
  		echo json_encode(array('status'=>1,'msg'=>'获取成功','data'=>$config));exit;
  	}
  
	//首页-图片2
	public function home_banner(){
		$news=M('Adver')->field('id,img')->where("status=1")->order('id desc')->select();
		if(empty($news)){
			$this->error('暂无');
		}
		$xingq='';
		foreach($news as $n=>$var){
			$xingq.='<div class="swiper-slide"><img src="/Upload/ad/'.$var['img'].'" alt=""></div>';
		}
		echo json_encode(array('code'=>1,'msg'=>$xingq));exit();
	}

  
	//首页-滚动新闻
	public function home_news(){
		$news=M('Article')->field('id,title')->where('status=1')->order('id desc')->limit(5)->select();
		if(empty($news)){
			$this->error('暂无');
		}
		$xingq='';
		foreach($news as $n=>$var){
			$xingq.=' <div class="swiper-slide"  style="font-size:0.27rem;"><a class="bui-btn" href="pages/details?id='.$var['id'].'">'.$var['title'].'</a></div>';
		}
		echo json_encode(array('code'=>1,'msg'=>$xingq));exit();
	}
	
	
	//二维数组排序
	public function multi_array_sort($arr,$shortKey,$short=SORT_DESC,$shortType=SORT_REGULAR)
	{
	    foreach ($arr as $key => $data){
	        $name[$key] = $data[$shortKey];
	    }
	        array_multisort($name,$shortType,$short,$arr);
	    return $arr;
	}
  
}
?>