<script setup lang="ts">
import { provide, ref } from 'vue';

const isV2Page = ref(false);

function updateIsV2Page(value: boolean): void {
  isV2Page.value = value;
}

provide('isV2Page', {
  updateIsV2Page,
});
</script>
<template>
  <main class="flex h-full">
    <div
      class="mx-0 flex min-h-full grow flex-col bg-white transition-all ease-in-out"
      :class="isV2Page ? 'p-0' : 'p-6'"
    >
      <slot></slot>
    </div>
  </main>
</template>
