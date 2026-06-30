import api from '../../services/api';
import { identifyChatwootUser } from '../../utils/chatwoot';

export default {
  namespaced: true,
  state: {
    isIdentified: false,
    roles: [],
    rumahSakitList: [],
  },
  mutations: {
    SET_ROLES(state, roles) {
      state.roles = roles;
    },
    SET_RUMAH_SAKIT(state, list) {
      state.rumahSakitList = list;
    },
    SET_IDENTIFIED(state, value) {
      state.isIdentified = value;
    },
  },
  actions: {
    async fetchRoles({ commit }) {
      const { data } = await api.get('/roles');
      commit('SET_ROLES', data);
    },
    async fetchRumahSakit({ commit }) {
      const { data } = await api.get('/rumah-sakit');
      commit('SET_RUMAH_SAKIT', data);
    },
    async submitPreChatForm({ commit }, form) {
      // Backend menyimpan user & mengembalikan identifier + identifier_hash (HMAC)
      const { data } = await api.post('/user', form);

      identifyChatwootUser({
        identifier: data.identifier,
        identifierHash: data.identifier_hash,
        name: form.name,
        customAttributes: {
          role: data.role_name,
          rumah_sakit: data.rumah_sakit_name,
        },
      });

      commit('SET_IDENTIFIED', true);
    },
  },
};
