<template>
  <div class="page">
    <div class="header">
      <div @click="getBack">
        <img class="img" src="../../assets/img/arrow.png" alt="" />
      </div>
      <div class="logg">{{ $t('社区Ads收益') }}</div>
      <div>
        <!-- <img class="img" src="../../assets/img/添加.png" alt="" /> -->
      </div>
    </div>
    <div class="mt30">
          <div class="contnet">
            <div class="card">
              <p style="color: #888" class="mt50"></p>
              <p class="text">{{ $t('Ads收益区间') }}</p>
              <van-field class="input" v-model="title" :placeholder="$t('申请Ads费用')"/>
              <p class="text">{{$t('Ads促销地址')}}</p>
              <van-field
                class="input"
                v-model="web_url"
                :placeholder="$t('填写Ads促销地址')"
              />
			 <p class="text" style="color: white;">{{$t('申请Ads费用须知')}}</p>
             <p class="text" style="color: white;">{{$t('须知A')}}</p>
             <p class="text" style="color: white;">{{$t('须知B')}}</p>
             <p class="text" style="color: white;">{{$t('须知C')}}</p>
             <p class="text" style="color: white;">{{$t('须知D')}}</p>
			 <p class="text" style="color: white;">{{$t('须知D1')}}</p>
			 <p class="text" style="color: white;">{{$t('须知D2')}}</p>
			 <p class="text" style="color: white;">{{$t('须知D3')}}</p>
			 <p class="text" style="color: white;">{{$t('须知D4')}}</p>
			 <p class="text" style="color: white;">{{$t('须知D5')}}</p>
            </div>
          </div>
    </div>
	<HBBTN  @clickEvent="subchongzhi"> <span >{{ $t('请求审核') }} </span></HBBTN>
	<van-cell v-for="item in list" :key="item.id">
	  <div class="learn" style="color: #0c2780;">
	    
	   
	   <div class="box">
	      <div>
			<span>{{ $t('申请金额') }}:</span>
	        <span style="color: #c9bb69;">  {{ item.title }} USDT</span>
	      </div>
	    </div>
	    <div class="box">
	      <span>URL:</span>
	      <span style="font-size: 15px; color: #c9bb69;">  {{ item.web_url }}</span>
	    </div>
		<div class="box">
		   <div>
					<span>{{ $t('提交时间') }}:</span>
		     <span style="color: #c9bb69;">  {{ item.addtime }}</span>
		   </div>
		 </div>
	    <div class="box">
	      <span>{{ $t('状态') }}:</span>
	      <span class="kna-status" style="color: #f0cc05;" v-if="item.status == 0"><span> {{$t('待审核')}}</span></span>
	     <span class="kna-status" style="color: green;" v-if="item.status == 1"><span>{{$t('成功')}}</span></span>
	     <span class="kna-status" style="color:red;" v-if="item.status == 2"><span>{{$t('失败')}}</span></span>
	     <span class="kna-status" style="color: #f0cc05;" v-if="item.status == 3"><span>{{$t('审核中')}}</span></span>
	    </div>
		<hr>
	  </div>
	</van-cell>
    <ROBOT></ROBOT>
    
  </div>
</template>

<script>
import ROBOT from '@/components/robot'
import HBBTN from '@/components/hb-btn'
import axios from "axios";
import QS from "qs";
import Clipboard from 'clipboard'
import QRCode from "qrcodejs2-fix";
import { NavBar, Progress, Icon, Button, Toast } from 'vant'

import {
  apichongzhi,
  getUrlKey,
  apichongzhiusdt,
  apiuploadimg,
  postimg,
  subActivity,
  getActivity
} from '@/http/api/'


export default {
  name: 'welcome',
  components: {
    ROBOT,
    HBBTN
  },
  data() {
    return {
      
      token: '',
      link: '',
      title: '',
      web_url: '',
      money: '',
      dataimg: '',
      
	  img:"",
	  list:[]
    }
  },
  created() {
    const token = localStorage.getItem('key')
    console.log('token', token)
    if (token == null) {
      this.$router.replace('/login')
    }
	this.token = token;
	this.init();
  },
  methods: {
	  subchongzhi(){
	  		if(this.web_url == '' || this.title == ''){
	  			Toast.fail(this.$t('不能为空'));
	  			return;
	  		}
	  		
	  		Toast.loading({
	  		  duration: 0,
	  		  message: "",
	  		  forbidClick: true,
	  		});
	  		subActivity({
	  			userid:this.token,
	  			title:this.title,
	  			web_url:this.web_url,
	  		}).then((res)=>{
	  			Toast.clear();
	  			if(res.status == 1){
	  				setTimeout(() => {
	  				  Toast.success(this.$t(res.info));
	  				  this.$router.push("/huodong");
	  				}, 1000);
	  			}else{
					Toast.fail(res.info);
					return;
	  				
	  			}
	  			
	  		})
	  	},
	  /**
	   * post方法，对应post请求
	   * @param {String} url [请求的url地址]
	   * @param {Object} params [请求时携带的参数]
	   */
	postdata(url, params) {
		
	    return new Promise((resolve, reject) => {
	      axios
	        .post(url, QS.stringify(params))
	        .then((res) => {
	          resolve(res.data);
	        })
	        .catch((err) => {
	          reject(err.data);
	        });
	    });
	  },
	upLoad(){
	  	this.$refs.avatarInput.dispatchEvent(new MouseEvent("click"));
	},
	changeImage(){
			   var files = this.$refs.avatarInput.files;
				var that = this;
				function readAndPreview(file) {        
				        //Make sure `file.name` matches our extensions criteria
				        if (/\.(jpe?g|png|gif)$/i.test(file.name)) {
				          var reader = new FileReader();
				          reader.onload = function(e) {
				            // 防止重复上传
				            // if (that.imgDatas.indexOf(e.target.result) === -1) {
				            //   that.imgDatas.push(e.target.result);
				            // }
				          };
				          reader.readAsDataURL(file);
				        }
				      }
				readAndPreview(files[0])
				if (files.length === 0) {
				  return;
				}
				
				this.setUploadFile(files[0])
		  },
    setUploadFile(file) {
       Toast.loading({
			duration: 0,
			message: "",
			forbidClick: true,
      	});
      	  		  
		
		var formData = new FormData()
		formData.append(file.name,file) ;// 添加到请求体
		
		postimg('Home/Home/headimg_img', formData)
			
					.then(data=> {
						Toast.clear();
						//let data = JSON.parse(res.bodyText);
						if(data.status == 1){
							this.img = data.info;
							this.dataimg = data.info2;
						}else{
							Toast.fail(this.$t(data.info));
						}
						console.log(data);
			})
    },

    onCopy(text) {
      let clipboard = new Clipboard('.clipboardBtnUrl')
      clipboard.on('success', function (e) {
        Toast(text)
        e.clearSelection()
      })
    },
    confirmEvent() {
      console.log('ceshi')
    },
    getBack() {
      this.$router.back()
    },
    linkEvent() {
      console.log('链接')
    },
    afterRead(file) {
      // 此时可以自行将文件上传至服务器
      console.log(file)
    },
    init() {
      getActivity({
        userid: this.token,
        
      }).then((res) => {
		this.list = res.info;
      })
    }
  }
}
</script>

<style lang="scss" scoped>
.page {
  padding: 0 30px 40px 40px;
  background: #07183d;
  .header {
    padding: 0 10px;
    height: 56px;
    line-height: 56px;
    display: flex;
    justify-content: space-between;

    .img {
      width: 40px;
	  margin-top:15px;
    }
    .logg {
      font-size: 40px;
      font-family: PingFang SC-中粗体, PingFang SC;
      font-weight: normal;
      color: #ffffff;
    }
  }
  .contnet {
    // margin-top: 90px;
    // width: 100%;
    border-radius: 10px;
    background: #084075;
    .card {
      margin-bottom: 20px;
      padding: 10px 26px 40px;
      position: relative;
      .qrCode {
        text-align: center;
        img {
          width: 200px;
          height: 200px;
        }
      }
      .determine {
        border-radius: 15px;
        padding: 10px 0;
        text-align: center;
        font-size: 12px;
        margin-bottom: 50px;
        background: linear-gradient(1deg, #f0cc05, #faf4e1);
      }
	  
      .text {
        color: #FFFFFF;
      }
      .uplod {
        margin: 20px 0;
      }
      .introduce {
        color: #888;
      }
    }
    .description {
      color: #f0cc05;
      line-height: 30px;
      letter-spacing: 1px;
    }
  }
  ::v-deep .van-uploader__upload {
    background-color: #2a2c2e;
    border: 1px solid #888;
    border-radius: 10px;
  }
}
</style>
