<?php
namespace Admin\Controller;

use Think\Db;

class aUserController extends AdminController{
  
	protected function _initialize(){
		parent::_initialize();
		
	}
	
	//开启商家
  	public function run(){
    	
    	
      	Db::query('call run(200,"138000","",1);');

        $this->success('编辑成功！');


    }
    
    
}
?>