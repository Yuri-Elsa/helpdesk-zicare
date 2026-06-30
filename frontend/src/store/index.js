import Vue from 'vue';
import Vuex from 'vuex';
import chatUser from './modules/chatUser';

Vue.use(Vuex);

export default new Vuex.Store({
  modules: { chatUser },
});
