<script setup lang="ts">
defineProps<{
  removePadding?: boolean;
}>();
</script>
<template>
  <div
    class="mx-0 flex grow flex-col overflow-auto bg-white transition-all ease-in-out"
    :class="removePadding ? 'p-0' : 'p-6'"
  >
    <slot></slot>
  </div>
</template>
