<template>
  <div id="app">
    <PreChatForm v-if="!isIdentified" @submitted="onFormSubmitted" />
    <ChatWidgetTrigger v-else />
  </div>
</template>

<script>
import PreChatForm from './components/PreChatForm.vue';
import ChatWidgetTrigger from './components/ChatWidgetTrigger.vue';
import { mapState } from 'vuex';

export default {
  name: 'App',
  components: { PreChatForm, ChatWidgetTrigger },
  computed: {
    ...mapState('chatUser', ['isIdentified']),
  },
  methods: {
    onFormSubmitted() {
      // state isIdentified diupdate lewat Vuex action di dalam PreChatForm
    },
  },
};
</script>
