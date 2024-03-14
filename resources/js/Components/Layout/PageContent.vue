<script setup lang="ts">
import { useIsV2 } from '@/Composables/useIsV2';

const { isV2 } = useIsV2();
</script>
<template>
  <div class="mx-0 flex grow flex-col overflow-auto bg-white transition-all ease-in-out" :class="isV2 ? 'p-0' : 'p-6'">
    <slot></slot>
  </div>
</template>
