import HttpRequest from './request'

import { BASE_URL, TIME_OUT } from './config'
import Local from '@/utils/local'

import axios from "axios";
import QS from "qs";
import { Toast } from "vant";
import store from "../store/index";
import router from "../router";

const request = new HttpRequest({
  baseURL: BASE_URL,
  timeout: TIME_OUT,
  showLoading: true,
  interceptors: {
    requestInterceptor: (config) => {
      const token = Local.get('token')
      if (token) {
        config.headers.token = token
      }
      return config
    },
    requestInterceptorCatch: (err) => {
      return err
    },
    responseInterceptor: (res) => {
      return res
    },
    responseInterceptorCatch: (err) => {
      return err
    }
  }
})


export default request
