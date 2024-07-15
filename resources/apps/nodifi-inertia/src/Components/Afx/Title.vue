<script setup lang="ts">
import { type FunctionalComponent } from 'vue';

defineProps<{
  page: string;
  icon: FunctionalComponent;
}>();
</script>

<template>
  <div class="mb-8 mt-3 flex items-center justify-center">
    <div class="flex grow flex-row items-center justify-start gap-4">
      <component :class="['h-10 w-10 shrink-0 text-primary-500']" :is="icon" />
      <div class="text-[2.07rem] font-medium tracking-tight">{{ page }}</div>
    </div>
  </div>
</template>
