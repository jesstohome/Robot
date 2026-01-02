<template>
  <div class="page">
    <div class="header">
      <div @click="getBack">
        <img class="img" src="../../assets/img/arrow.png" alt="" />
      </div>
      <div class="logg">{{ $t('login.忘记密码') }}</div>
      <div></div>
    </div>
    <div class="content">
      <img class="log" src="../../assets/img/密码找回失败.png" alt="" />
      <div class="forget">{{ $t('login.密码找回失败') }}</div>
      <div class="koxinga">{{ $t('login.输入的信息有误') }}</div>
    </div>

    <div style="margin: 16px; padding: 32px 60px 0">
      <van-button class="btn" round block type="info" @click="getBack">{{
        $t('login.返回')
      }}</van-button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'welcome',

  data() {
    return {}
  },

  methods: {
    getBack() {
      this.$router.back()
    }
  }
}
</script>

<style lang="scss" scoped>
.page {
  .header {
    padding: 0 10px;
    height: 56px;
    line-height: 56px;
    display: flex;
    justify-content: space-between;
    .close {
      width: 28px;
      height: 28px;
    }
    .img {
      width: 40px;
    }
    .logg {
      font-size: 40px;
      font-family: PingFang SC-中粗体, PingFang SC;
      font-weight: normal;
      color: #ffffff;
    }
  }
  .content {
    text-align: center;
    margin-top: 206px;
    .log {
      width: 170px;
      //   height: 170px;
    }
    .forget {
      font-size: 36px;
      font-family: PingFang SC-常规体, PingFang SC;
      font-weight: normal;
      color: #fff;
      margin-top: 70px;
      margin-bottom: 30px;
    }
    .koxinga {
      font-size: 28px;
      color: #888888;
    }
  }
  .btn {
    box-shadow: 0px 10px 20px #0d9135;
    font-size: 30px;
    height: 103px;
    background-color: #0d9135;
    border: none;
    color: #000;
  }
}
</style>
