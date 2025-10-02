<script setup lang="ts">
defineProps<{
  title?: string;
  value?: string | number;
}>();
</script>

<template>
  <div class="flex flex-col">
    <p v-if="title" class="text-md italic text-gray-500">{{ title }}</p>
    <p v-if="value" class="text-lg font-bold">{{ value }}</p>
  </div>
</template>
