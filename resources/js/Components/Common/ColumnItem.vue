<script setup lang="ts">
defineProps<{
  value: string | number;
}>();
</script>

<template>
  <p class="text-md text-gray-500">{{ value }}</p>
</template>
