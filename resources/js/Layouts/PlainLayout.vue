<script setup lang="ts">
import { Notification } from '@/Components/Common';
</script>

<template>
  <Notification />
  <main class="h-screen w-full">
    <slot />
  </main>
</template>
