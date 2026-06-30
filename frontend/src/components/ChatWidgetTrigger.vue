<template>
  <button class="chat-trigger" @click="toggleChat">
    💬 Buka Chat
  </button>
</template>

<script>
export default {
  name: 'ChatWidgetTrigger',
  methods: {
    toggleChat() {
      if (window.$chatwoot) {
        window.$chatwoot.toggle('open');
      }
    },
  },
};
</script>
