<script setup lang="ts">
withDefaults(
  defineProps<{
    page: string;
    subPage?: string;
  }>(),
  {
    subPage: undefined,
  }
);
</script>

<template>
  <div class="mb-8 flex items-center justify-center">
    <div class="grow">
      <div class="text-xl font-bold uppercase tracking-widest text-primary-400">{{ page }}</div>
      <div v-if="subPage" class="text-4xl font-bold text-gray-800">{{ subPage }}</div>
    </div>
    <div class="col-span-6 flex items-center justify-end">
      <slot name="actions"></slot>
    </div>
  </div>
</template>
