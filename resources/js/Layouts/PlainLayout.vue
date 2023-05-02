<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import initBranding from '@/initBranding';

const { tenant } = useSharedData();

initBranding(tenant.theme);
</script>

<template>
  <main class="bg-primary-6 nod-flex nod-h-screen nod-w-screen nod-items-center nod-justify-center">
    <slot />
  </main>
</template>
