<template>
  <form class="pre-chat-form" @submit.prevent="handleSubmit">
    <h2>Mulai Percakapan</h2>

    <label>Nama</label>
    <input v-model="form.name" type="text" required />

    <label>Role</label>
    <select v-model="form.role_id" required>
      <option disabled value="">Pilih Role</option>
      <option v-for="role in roles" :key="role.id" :value="role.id">
        {{ role.name }}
      </option>
    </select>

    <label>Rumah Sakit</label>
    <select v-model="form.rumah_sakit_id" required>
      <option disabled value="">Pilih Rumah Sakit</option>
      <option v-for="rs in rumahSakitList" :key="rs.id" :value="rs.id">
        {{ rs.name }}
      </option>
    </select>

    <button type="submit" :disabled="submitting">
      {{ submitting ? 'Memproses...' : 'Mulai Chat' }}
    </button>

    <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
  </form>
</template>

<script>
import { mapActions, mapState } from 'vuex';

export default {
  name: 'PreChatForm',
  data() {
    return {
      form: { name: '', role_id: '', rumah_sakit_id: '' },
      submitting: false,
      errorMessage: '',
    };
  },
  computed: {
    ...mapState('chatUser', ['roles', 'rumahSakitList']),
  },
  created() {
    this.fetchRoles();
    this.fetchRumahSakit();
  },
  methods: {
    ...mapActions('chatUser', [
      'fetchRoles',
      'fetchRumahSakit',
      'submitPreChatForm',
    ]),
    async handleSubmit() {
      this.submitting = true;
      this.errorMessage = '';
      try {
        await this.submitPreChatForm(this.form);
        this.$emit('submitted');
      } catch (err) {
        this.errorMessage = 'Gagal mengirim data, coba lagi.';
      } finally {
        this.submitting = false;
      }
    },
  },
};
</script>
