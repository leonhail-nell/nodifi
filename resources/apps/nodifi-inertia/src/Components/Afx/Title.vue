<script setup lang="ts">
import { type FunctionalComponent } from 'vue';

defineProps<{
  page: string;
  icon: FunctionalComponent;
}>();
</script>

<template>
  <div class="mb-8 flex items-center justify-center">
    <div class="flex grow flex-row items-center justify-start gap-4">
      <component :class="['h-8 w-8 shrink-0 text-primary-500']" :is="icon" />
      <div class="text-2xl font-bold tracking-widest">{{ page }}</div>
    </div>
  </div>
</template>
