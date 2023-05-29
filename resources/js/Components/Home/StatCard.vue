<script setup lang="ts">
import type { FunctionalComponent } from 'vue';
defineProps<{ name: string; value: string; icon: FunctionalComponent }>();
</script>

<template>
  <div class="col-span-2 flex overflow-hidden rounded-lg border border-gray-200 bg-secondary-500 p-4 shadow-md">
    <div>
      <div class="truncate text-sm font-light text-white">{{ name }}</div>
      <div class="mt-1 text-4xl font-semibold tracking-tight text-white">{{ value }}</div>
    </div>
    <component class="ml-auto h-10 w-10 self-center text-white" :is="icon" v-if="icon"></component>
  </div>
</template>
