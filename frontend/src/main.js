import Vue from 'vue';
import App from './App.vue';
import store from './store';
import { loadChatwoot } from './utils/chatwoot';

Vue.config.productionTip = false;

// Load Chatwoot SDK sekali di entry point (global, CSR) — bukan di dalam komponen
loadChatwoot({
  baseUrl: process.env.VUE_APP_CHATWOOT_BASE_URL,
  websiteToken: process.env.VUE_APP_CHATWOOT_WEBSITE_TOKEN,
});

new Vue({
  store,
  render: (h) => h(App),
}).$mount('#app');
