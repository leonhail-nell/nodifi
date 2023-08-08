<script setup lang="ts">
import { Notification } from '@/Components';
</script>

<template>
  <Notification />
  <main class="h-screen w-full">
    <slot />
  </main>
</template>
