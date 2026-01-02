<?php if (!defined('THINK_PATH')) exit();?><!doctype html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<title>后台 | 管理中心</title>
	<!-- Loading Bootstrap -->
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/base.css" media="all">
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/common.css" media="all">
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/module.css">
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/style.css" media="all">
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/default_color.css" media="all">
	<script type="text/javascript" src="/Public/Admin/js/jquery.min.js"></script>
	<script type="text/javascript" src="/Public/layer/layer.js"></script>
	<link rel="stylesheet" type="text/css" href="/Public/Admin/css/flat-ui.css">
	<script src="/Public/Admin/js/flat-ui.min.js"></script>
	<script src="/Public/Admin/js/application.js"></script>
	<style>
		.glyphicon-home:before{content: initial;}
		.navbar-inverse .navbar-nav > .active > a, .navbar-inverse .navbar-nav > .active > a:hover, .navbar-inverse .navbar-nav > .active > a:focus {color: #fff;background-color: #1BB495;}
		.navbar-nav > .active > a {font-size: 16px;padding: 6px 25px;line-height: 35px;margin-top: 10px;margin-left: 11px;border-radius: 3px;}
		.navbar-brand{padding-left: 15px;}
		.navbar-inverse {float: left;width: 100%;}
		.to-qingc{background: #1bb495;color: #fff;padding: 4px 10px;border-radius: 3px;font-size: 13px;	margin-top: -3px;cursor: pointer;}
		.to-pisd{background: #f74242;color: #fff;padding: 4px 10px;border-radius: 3px;font-size: 13px;	margin-top: -3px;cursor: pointer;}
		.i-54 {background: #F48E2A;width: 31px;height: 31px;color: #fff;border-radius: 50%;display: inline-block;float: left;margin-right: 10px;margin-top: -2px;font-style: normal;text-align: center;line-height: 26px;font-size: 18px;}
		.navbar-rights {float: right;margin-top: 18px;}
		.navbar-collapse {padding-left: 4px;}
		.open .dropdown-toggle, .open:hover .dropdown-toggle{border-color:0!important;background-color:0!important; box-shadow:none; }
	</style>
</head>
<body>
<div class="navbar navbar-inverse" role="navigation">
	<div class="navbar-collapse collapse">
		<ul class="nav navbar-nav">
			<!-- 主导航 -->
			<?php if(is_array($__MENU__["main"])): $i = 0; $__LIST__ = $__MENU__["main"];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$menu): $mod = ($i % 2 );++$i;?><li <?php if(($menu["class"]) == "current"): ?>class="active"<?php endif; ?> > 
					<a href="<?php echo (U($menu["url"])); ?>">
						<?php if(empty($menu["ico_name"])): ?><span class="glyphicon glyphicon-star" aria-hidden="true"></span>
						<?php else: ?>
							<span class="glyphicon glyphicon-<?php echo ($menu["ico_name"]); ?>" aria-hidden="true"></span><?php endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='首页'){ ?><img style="width:20px;" src="/Public/Admin/images/sysy.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='首页'){ ?><img style="width:20px;" src="/Public/Admin/images/sysy2.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='财务'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/cw.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='财务'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/cw1.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='交易'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/trade.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='交易'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/trade1.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='矿机'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/kji.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='矿机'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/kji1.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='LVLC'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/lvlc_1.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='LVLC'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/lvlc_2.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) == "current"): if($menu['title']=='虚拟币'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/xnb1.png"/> <?php } endif; ?>
						<?php if(($menu["class"]) != "current"): if($menu['title']=='虚拟币'){ ?><img style="width:20px;margin-top: -4px;" src="/Public/Admin/menu/xnb.png"/> <?php } endif; ?>
						<?php echo ($menu["title"]); ?> 
					</a>
				</li><?php endforeach; endif; else: echo "" ;endif; ?>
		</ul>
		<ul class="nav navbar-nav navbar-rights" style="margin-right:10px;">
			<li class="dropdown">
				<p href="#" class="dropdown-toggle" data-toggle="dropdown">
				  <i class="i-54"><?php echo substr(session('admin_username'),0,1) ?></i>	 <?php echo session('admin_username');?>
				</p>
			</li>
			<li class="center">
				<p class="to-qingc" onclick="qingchu()" >
				    清除缓存
				</p>
			</li>
			<li>
				<p class="to-pisd" class="dropdown-toggle" onclick="tuichu()" >
			    	安全退出
				</p>
			</li>
		</ul>
	</div>
</div>
<!-- 边栏 -->
<div class="sidebar">
	<div style="color: #fff; font-size: 20px;margin-bottom: 19px;text-align: center;">
			<?php echo ($ht_web_title); ?>
	</div>
	<!-- 子导航 -->
	
		<div id="subnav" class="subnav" style="min-height: 100%;overflow-x: hidden;overflow-y: auto;">
			<?php if(!empty($_extra_menu)): ?> <?php echo extra_menu($_extra_menu,$__MENU__); endif; ?>
			<?php if(is_array($__MENU__["child"])): $i = 0; $__LIST__ = $__MENU__["child"];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sub_menu): $mod = ($i % 2 );++$i;?><!-- 子导航 -->
				<?php if(!empty($sub_menu)): if(!empty($key)): ?><h3><i class="icon icon-unfold <?php if($key=='币安K线图'){ echo 'k-xian';}else if($key=='执行文件'){ echo 'zhi-xing';}else if($key=='用户'){ echo 'yonghu';}else if($key=='管理员管理'){ echo 'guanliyuan';}else if($key=='图谱'){ echo 'tupu';} ?>"></i><?php echo ($key); ?></h3><?php endif; ?>
					<ul class="side-sub-menu">
						<?php if(is_array($sub_menu)): $i = 0; $__LIST__ = $sub_menu;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$menu): $mod = ($i % 2 );++$i;?><li>
								<a class="item" href="<?php echo (U($menu["url"])); ?>">
								<!--	<?php if(empty($menu["ico_name"])): ?>1
										<span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>
										<?php else: ?>
										<span class="glyphicon glyphicon-<?php echo ($menu["ico_name"]); ?>" aria-hidden="true"></span><?php endif; ?>-->
									<?php if($menu['title']=='后台首页'){ if($sy_class=='index'){ ?>
										<?php }else{ ?>
										<?php
 }} ?>
									<?php if($menu['title']=='币种统计'){ if($sy_class=='bizhong'){ ?>
										<?php }else{ ?>
										<?php
 }} ?>
									<?php if($menu['title']=='市场统计'){ if($sy_class=='shichang'){ ?>
										<img style="width:15px;" src="/Public/Admin/images/shic.png"/>
										<?php }else{ ?>
										<img style="width:15px;" src="/Public/Admin/images/shic.png"/>
										<?php
 }} ?>
									<?php echo ($menu["title"]); ?>
								</a>
							</li><?php endforeach; endif; else: echo "" ;endif; ?>
					</ul><?php endif; ?>
				<!-- /子导航 --><?php endforeach; endif; else: echo "" ;endif; ?>
		</div>
	
	<!-- /子导航 -->
</div>
<!-- /边栏 -->
<script>
	
		function qingchu(){
			window.location.href = "<?php echo U('Tools/delcache');?>";
		}
		function tuichu(){
			window.location.href = "<?php echo U('AdmiRniooTstration/loginout');?>";
		}
</script>
<?php if(($versionUp) == "1"): ?><script type="text/javascript" charset="utf-8">
		/**顶部警告栏*/
		var top_alert = $('#top-alerta');
		top_alert.find('.close').on('click', function () {
			top_alert.removeClass('block').slideUp(200);
			// content.animate({paddingTop:'-=55'},200);
		});
	</script><?php endif; ?>
<style>
	.hoh td.item-label,.hoh td.item-note{
		height:80px;line-height:80px;
	}
	.gezibg {
		padding:5px;width:168px;background:url('/Public/Admin/ecshe_img/imgbg.png');
	}
</style>

<div id="main-content">
	<div id="top-alert" class="fixed alert alert-error" style="display: none;">
		<button class="close fixed" style="margin-top: 4px;">&times;</button>
		<div class="alert-content">警告内容</div>
	</div>
		<div id="main" class="main" style="padding-top:30px;">
		<div class="main-title-h">
			<span class="h1-title">参数配置</span>
		</div>
		<div class="tab-wrap">
			<div class="tab-content">
				<form id="form" action="<?php echo U('Config/canshu');?>" method="post" class="form-horizontal" enctype="multipart/form-data">
					<div id="tab" class="tab-pane in tab">
						<div class="form-item cf">
							<table>
								<!--<tr class="controls">-->
								<!--	<td class="item-label">前台注册 :</td>-->
								<!--	<td>-->
								<!--		<select name="sta_zhuce" style="display:inline-block;" class="form-control input-10x">-->
								<!--			<option value="0" <?php if(($info["sta_zhuce"]) == "0"): ?>selected<?php endif; ?>>关闭</option>-->
								<!--			<option value="1" <?php if(($info["sta_zhuce"]) == "1"): ?>selected<?php endif; ?>>开启</option>-->
								<!--		</select>-->
								<!--	</td>-->
								<!--	<td class="item-note"></td>-->
								<!--</tr>-->
								<!--<tr class="controls">-->
								<!--	<td class="item-label">弹出公告关闭有效 :</td>-->
								<!--	<td>-->
								<!--		<select name="sta_tankuang" style="display:inline-block;" class="form-control input-10x">-->
								<!--			<option value="0" <?php if(($info["sta_tankuang"]) == "0"): ?>selected<?php endif; ?>>关闭</option>-->
								<!--			<option value="1" <?php if(($info["sta_tankuang"]) == "1"): ?>selected<?php endif; ?>>开启</option>-->
								<!--		</select>-->
								<!--	</td>-->
								<!--	<td class="item-note"></td>-->
								<!--</tr>-->
							
								<tr class="controls">
									<td class="item-label">一级佣金比例% :</td>
									<td><input type="text" class="form-control input-10x" name="yiji_fee" value="<?php echo ($info['yiji_fee']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">二级佣金比例% :</td>
									<td><input type="text" class="form-control input-10x" name="erji_fee" value="<?php echo ($info['erji_fee']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">三级佣金比例% :</td>
									<td><input type="text" class="form-control input-10x" name="sanji_fee" value="<?php echo ($info['sanji_fee']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">一等奖概率(iPhone16) :</td>
									<td><input type="text" class="form-control input-10x" name="yideng" value="<?php echo ($info['yideng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">二等奖概率(扫地机器人) :</td>
									<td><input type="text" class="form-control input-10x" name="erdeng" value="<?php echo ($info['erdeng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">三等奖概率(1000usd) :</td>
									<td><input type="text" class="form-control input-10x" name="sandeng" value="<?php echo ($info['sandeng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">四等奖概率(100usd) :</td>
									<td><input type="text" class="form-control input-10x" name="sideng" value="<?php echo ($info['sideng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">五等奖概率(10usd) :</td>
									<td><input type="text" class="form-control input-10x" name="wudeng" value="<?php echo ($info['wudeng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">六等奖概率(5usd) :</td>
									<td><input type="text" class="form-control input-10x" name="liudeng" value="<?php echo ($info['liudeng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">七等奖概率(1usd) :</td>
									<td><input type="text" class="form-control input-10x" name="qideng" value="<?php echo ($info['qideng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
								<tr class="controls" style="border-bottom:#ccc solid 1px;">
									<td class="item-label">八等奖概率(空奖) :</td>
									<td><input type="text" class="form-control input-10x" name="badeng" value="<?php echo ($info['badeng']); ?>" /></td>
									<td class="item-note"></td>
								</tr>
							  <!--  	<tr class="controls">-->
									<!--<td class="item-label">活动图 :</td>-->
									<!--<td>-->
									<!--	<div id="addpicContainer">-->
									<!--	<?php if(!empty($info["huodong_img"])): ?>-->
									<!--		<img id="up_img" onclick="getElementById('inputfile').click()" style="cursor:pointer;max-width:100px;" title="点击添加图片" alt="点击添加图片" src="/Upload/logo/<?php echo ($info["huodong_img"]); ?>">-->
									<!--	<?php else: ?>-->
									<!--		<img id="up_img" onclick="getElementById('inputfile').click()" style="cursor:pointer;max-width:100px;" title="点击添加图片" alt="点击添加图片" src="/Public/Admin/images/addimg.png">-->
									<!--<?php endif; ?>-->
									<!--	<input type="hidden" id="img" name="huodong_img" value="<?php echo ($info["huodong_img"]); ?>">-->
									<!--	<input type="file" id="inputfile" style="height:0;width:0;z-index:-1;position:absolute;left:10px;top:5px;" value=""/>-->
									<!--	</div>-->
									<!--</td>-->
									<!--<td class="item-note"></td>-->
				     <!--           </tr>-->
							  <!--  	<tr class="controls">-->
									<!--<td class="item-label">团队规则 :</td>-->
									<!--<td>-->
									<!--	<div id="">-->
									<!--	<?php if(!empty($info["team_img"])): ?>-->
									<!--		<img id="up_img2" onclick="getElementById('inputfile2').click()" style="cursor:pointer;max-width:100px;" title="点击添加图片" alt="点击添加图片" src="/Upload/logo/<?php echo ($info["team_img"]); ?>">-->
									<!--	<?php else: ?>-->
									<!--		<img id="up_img2" onclick="getElementById('inputfile2').click()" style="cursor:pointer;max-width:100px;" title="点击添加图片" alt="点击添加图片" src="/Public/Admin/images/addimg.png">-->
									<!--<?php endif; ?>-->
									<!--	<input type="hidden" id="img2" name="team_img" value="<?php echo ($info["team_img"]); ?>">-->
									<!--	<input type="file" id="inputfile2" style="height:0;width:0;z-index:-1;position:absolute;left:10px;top:5px;" value=""/>-->
									<!--	</div>-->
									<!--</td>-->
									<!--<td class="item-note"></td>-->
				     <!--           </tr>-->
								<!--<tr class="controls">-->
								<!--	<td class="item-label">团队升级赠送矿机 :</td>-->
								<!--	<td>-->
								<!--		<select name="sta_zsong" style="display:inline-block;" class="form-control input-10x">-->
								<!--			<option value="0" <?php if(($info["sta_zsong"]) == "0"): ?>selected<?php endif; ?>>不赠送</option>-->
								<!--			<option value="1" <?php if(($info["sta_zsong"]) == "1"): ?>selected<?php endif; ?>>每级赠送</option>-->
								<!--			<option value="2" <?php if(($info["sta_zsong"]) == "2"): ?>selected<?php endif; ?>>只赠送一次</option>-->
								<!--		</select>-->
								<!--	</td>-->
								<!--	<td class="item-note"></td>-->
								<!--</tr>-->
								<!--<tr class="controls">-->
								<!--	<td class="item-label">达人手续费分红 :</td>-->
								<!--	<td>-->
								<!--		<select name="sta_ptfee" style="display:inline-block;" class="form-control input-10x">-->
								<!--			<option value="0" <?php if(($info["sta_ptfee"]) == "0"): ?>selected<?php endif; ?>>关闭</option>-->
								<!--			<option value="1" <?php if(($info["sta_ptfee"]) == "1"): ?>selected<?php endif; ?>>开启</option>-->
								<!--		</select><span class="item-note" style="float: none;"></span>-->
								<!--	</td>-->
								<!--	<td class="item-note"></td>-->
								<!--</tr>-->
								<!--<tr class="controls">-->
								<!--	<td class="item-label">直推会员实名赠送 :</td>-->
								<!--	<td><input type="text" class="form-control input-10x" name="jyz_zt" value="<?php echo ($info['jyz_zt']*1); ?>" /></td>-->
								<!--	<td class="item-note">经验值</td>-->
								<!--</tr>-->
								<!--<tr class="controls">-->
								<!--	<td class="item-label">实名赠送矿机 :</td>-->
								<!--	<td>-->
								<!--		<select name="sm_zsong">-->
								<!--			<option value="0">不赠送</option>-->
								<!--			<?php if(is_array($mining)): $i = 0; $__LIST__ = $mining;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$mining): $mod = ($i % 2 );++$i;?>-->
								<!--				<option <?php if($mining['id']==$info['sm_zsong']){ echo 'selected'; } ?> value="<?php echo ($mining['id']); ?>"><?php echo ($mining['name']); ?></option>-->
								<!--<?php endforeach; endif; else: echo "" ;endif; ?>-->
								<!--		</select>-->
								<!--	</td>-->
								<!--	<td class="item-note"></td>-->
								<!--</tr>-->
								<tr class="controls">
									<td class="item-label"></td>
									<td>
										<div class="form-item cf">
											<button class="btn submit-btn ajax-post" target-form="form-horizontal" id="submit" type="submit">提交</button>
										</div>
									</td>
								</tr>
							</table>
						</div>
					</div>
				</form>
				<script type="text/javascript">
					//提交表单
					$('#submit').click(function () {
						$('#form').submit();
					});
				</script>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="/Public/Admin/js/common.js"></script>
<script type="text/javascript">
	+function(){
		//$("select").select2({dropdownCssClass: 'dropdown-inverse'});//下拉条样式
		//layer.config({
		//	extend: 'extend/layer.ext.js'
		//});

		var $window = $(window), $subnav = $("#subnav"), url;
		$window.resize(function(){
			//$("#main").css("min-height", $window.height() - 90);
		}).resize();

		/* 左边菜单高亮 */
		url = window.location.pathname + window.location.search;

		url = url.replace(/(\/(p)\/\d+)|(&p=\d+)|(\/(id)\/\d+)|(&id=\d+)|(\/(group)\/\d+)|(&group=\d+)/, "");
		$subnav.find("a[href='" + url + "']").parent().addClass("current");

		/* 左边菜单显示收起 */
		$("#subnav").on("click", "h3", function(){
			var $this = $(this);
			$this.find(".icon").toggleClass("icon-fold");
			$this.next().slideToggle("fast").siblings(".side-sub-menu:visible").
			prev("h3").find("i").addClass("icon-fold").end().end().hide();
		});

		$("#subnav h3 a").click(function(e){e.stopPropagation()});

		/* 头部管理员菜单 */
		$(".user-bar").mouseenter(function(){
			var userMenu = $(this).children(".user-menu ");
			userMenu.removeClass("hidden");
			clearTimeout(userMenu.data("timeout"));
		}).mouseleave(function(){
			var userMenu = $(this).children(".user-menu");
			userMenu.data("timeout") && clearTimeout(userMenu.data("timeout"));
			userMenu.data("timeout", setTimeout(function(){userMenu.addClass("hidden")}, 100));
		});

		/* 表单获取焦点变色 */
		$("form").on("focus", "input", function(){
			$(this).addClass('focus');
		}).on("blur","input",function(){
			$(this).removeClass('focus');
		});
		$("form").on("focus", "textarea", function(){
			$(this).closest('label').addClass('focus');
		}).on("blur","textarea",function(){
			$(this).closest('label').removeClass('focus');
		});

		// 导航栏超出窗口高度后的模拟滚动条
		var sHeight = $(".sidebar").height();
		var subHeight  = $(".subnav").height();
		var diff = subHeight - sHeight; //250
		var sub = $(".subnav");
		if(diff > 0){
//			$(window).mousewheel(function(event, delta){
//				if(delta>0){
//					if(parseInt(sub.css('marginTop'))>-10){
//						sub.css('marginTop','0px');
//					}else{
//						sub.css('marginTop','+='+10);
//					}
//				}else{
//					if(parseInt(sub.css('marginTop'))<'-'+(diff-10)){
//						sub.css('marginTop','-'+(diff-10));
//					}else{
//						sub.css('marginTop','-='+10);
//					}
//				}
//			});
		}
	}();

	//导航高亮
	function highlight_subnav(url){
		$('.side-sub-menu').find('a[href="'+url+'"]').closest('li').addClass('current');
	}

	function lockscreen(){
		layer.prompt({
			title: '输入一个锁屏密码',
			formType: 1,
			btn: ['锁屏','取消'] //按钮
		}, function(pass){
			if(!pass){
				layer.msg('需要输入一个密码!');
			}else{
				$.post("<?php echo U('Login/lockScreen');?>",{pass:pass},function(data){
					layer.msg(data.info);
					layer.close();
					if(data.status){
						window.location.href = "<?php echo U('Login/lockScreen');?>";
					}
				},'json');
			}
		});
	}
</script>
<div style="display:none;">

</div>
</body>
</html>
<script type="text/javascript">
	/** 主LOGO上传 **/
 $(document).ready(function () {
        //响应文件添加成功事件
        $("#inputfile").change(function () {
            //创建FormData对象
            var data = new FormData();
            //为FormData对象添加数据
            $.each($('#inputfile')[0].files, function (i, file) {
                data.append('upload_file' + i, file);
            });

            //发送数据
            $.ajax({
                url: '/Admin/Config/coinImage2',
                type: 'POST',
                data: data,
                cache: false,
                contentType: false, //不可缺参数
                processData: false, //不可缺参数
                success: function (data) {
                    if (data) {
                        $('#up_img').attr("src", '/Upload/logo/' + data);
                        $('#img').val(data);
                        $('#up_img').show();
                    }
                },
                error: function () {
                    alert('上传出错');
                    $(".loading").hide(); //加载失败移除加载图片
                }
            });

        });
    });


	/** 副LOGO上传 **/
	$(document).ready(function () {
		 $("#inputfile2").change(function () {
            //创建FormData对象
            var data = new FormData();
            //为FormData对象添加数据
            $.each($('#inputfile2')[0].files, function (i, file) {
                data.append('upload_file' + i, file);
            });

            //发送数据
            $.ajax({
                url: '/Admin/Config/coinImage2',
                type: 'POST',
                data: data,
                cache: false,
                contentType: false, //不可缺参数
                processData: false, //不可缺参数
                success: function (data) {
                    if (data) {
                        $('#up_img2').attr("src", '/Upload/logo/' + data);
                        $('#img2').val(data);
                        $('#up_img2').show();
                    }
                },
                error: function () {
                    alert('上传出错');
                    $(".loading").hide(); //加载失败移除加载图片
                }
            });

        });
	});

	/** 页脚LOGO上传 **/
	$(document).ready(function () {
		//响应文件添加成功事件
		$("#inputfile_footer").change(function () {

			if (<?php echo APP_DEMO;?>) {
				return alert('测试站暂时不能修改！');
			}

			//创建FormData对象
			var data = new FormData();
			//为FormData对象添加数据
			$.each($('#inputfile_footer')[0].files, function (i, file) {
				data.append('upload_file' + i, file);
			});

			//发送数据
			$.ajax({
				url: '/Admin/Config/image',
				type: 'POST',
				data: data,
				cache: false,
				contentType: false,		//不可缺参数
				processData: false,		//不可缺参数
				success: function (data) {
					if (data) {
						$('#up_img_footer').attr("src", '/Upload/public/' + $.trim(data));
						$('#img_footer').val($.trim(data));
						$('#up_img_footer').show();
					}
				},
				error: function () {
					alert('上传出错');
					$(".loading").hide();	//加载失败移除加载图片
				}
			});

		});
	});

	/** 帮助中心LOGO上传 **/
	$(document).ready(function () {
		//响应文件添加成功事件
		$("#inputfile_help").change(function () {

			if (<?php echo APP_DEMO;?>) {
				return alert('测试站暂时不能修改！');
			}

			//创建FormData对象
			var data = new FormData();
			//为FormData对象添加数据
			$.each($('#inputfile_help')[0].files, function (i, file) {
				data.append('upload_file' + i, file);
			});

			//发送数据
			$.ajax({
				url: '/Admin/Config/image',
				type: 'POST',
				data: data,
				cache: false,
				contentType: false,		//不可缺参数
				processData: false,		//不可缺参数
				success: function (data) {
					if (data) {
						$('#up_img_help').attr("src", '/Upload/public/' + $.trim(data));
						$('#img_help').val($.trim(data));
						$('#up_img_help').show();
					}
				},
				error: function () {
					alert('上传出错');
					$(".loading").hide();	//加载失败移除加载图片
				}
			});

		});
	});
</script>