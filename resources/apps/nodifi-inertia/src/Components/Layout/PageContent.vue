<script setup lang="ts">
defineProps<{
  isV2Page?: boolean;
}>();
</script>
<template>
  <div
    class="mx-0 flex grow flex-col overflow-auto bg-white transition-all ease-in-out"
    :class="isV2Page ? 'p-0' : 'p-6'"
  >
    <slot></slot>
  </div>
</template>
