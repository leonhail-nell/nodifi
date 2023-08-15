<script setup lang="ts">
defineProps<{
  title: string;
  value: string | number;
}>();
</script>

<template>
  <div class="flex flex-col">
    <p class="text-sm italic text-gray-500">{{ title }}</p>
    <p class="font-bold">{{ value }}</p>
  </div>
</template>
