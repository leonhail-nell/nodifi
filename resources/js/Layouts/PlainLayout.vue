<script setup lang="ts">
import Notification from '@/Components/Notification.vue';
</script>

<template>
  <Notification />
  <main class="h-screen w-full">
    <slot />
  </main>
</template>
