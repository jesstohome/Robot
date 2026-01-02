<template>
  <div class="layout">
    <div class="header" v-if="isShowHeader">
      <slot name="header">
        <van-nav-bar title="标题" left-text="返回" left-arrow>
          <template #left>
            <slot name="left"></slot>
          </template>
          <template #title> <slot name="title"></slot> </template>
          <template #right> <slot name="right"></slot> </template>
        </van-nav-bar>
      </slot>
    </div>
    <div class="content">
      <router-view></router-view>
    </div>
    <div class="footer" v-if="isShowFooter">
      <van-tabbar v-model="active">
        <van-tabbar-item icon="home-o">标签</van-tabbar-item>
        <van-tabbar-item icon="search">标签</van-tabbar-item>
        <van-tabbar-item icon="friends-o">标签</van-tabbar-item>
        <van-tabbar-item icon="setting-o">标签</van-tabbar-item>
      </van-tabbar>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    isShowHeader: {
      type: Boolean,
      default: true
    },
    isShowFooter: {
      type: Boolean,
      default: true
    }
  },
  data() {
    return {
      active: 0
    }
  }
}
</script>

<style lang="scss" scoped>
.layout {
  height: 100vh;
  width: 100vw;
  display: flex;
  overflow: hidden;
  flex-direction: column;
  .header {
    height: 90px;
    ::v-deep .van-hairline--bottom:after {
      border-bottom-width: 0px !important;
    }

    .van-nav-bar {
      height: 90px;
      background: #202020;
      ::v-deep .van-nav-bar__left {
        color: #fff;
      }
      ::v-deep .van-nav-bar__title {
        color: #fff;
        font-size: 40px;
      }
      ::v-deep .van-nav-bar__right {
        color: #fff;
      }
    }
  }
  .content {
    flex: 1;
    background: #202020;
    overflow-y: scroll;
  }
  .footer {
    height: 100px;
    background: #202020;
    .van-tabbar {
      height: 100px;
      background-color: #202020;
      .van-tabbar-item--active {
        color: red;
        background-color: #202020;
      }
    }
  }
}
</style>
