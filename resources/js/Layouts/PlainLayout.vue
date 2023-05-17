<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import initBranding from '@/initBranding';

const { tenant } = useSharedData();

initBranding(tenant.theme);
</script>

<template>
  <main class="h-screen w-full">
    <slot />
  </main>
</template>
