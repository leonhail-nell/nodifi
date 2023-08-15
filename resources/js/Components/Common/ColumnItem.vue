<script setup lang="ts">
defineProps<{
  value: string | number;
}>();
</script>

<template>
  <p class="text-sm text-gray-500">{{ value }}</p>
</template>
