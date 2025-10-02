<script setup lang="ts">
import { Notification } from '@/Components';
import { useTheme } from '@/Composables';
import { onBeforeMount } from 'vue';

const { setColours } = useTheme();

onBeforeMount(() => {
  setColours();
});
</script>

<template>
  <Notification />
  <main class="h-screen w-full">
    <slot />
  </main>
</template>
