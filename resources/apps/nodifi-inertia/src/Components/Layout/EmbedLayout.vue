<script setup lang="ts">
import type { ApplicationLayoutSettings } from '@/Types';
import { provide, ref } from 'vue';

const applicationLayoutSettings = ref<ApplicationLayoutSettings>({
  hideSidebar: false,
  removePadding: false,
});

function updateApplicationLayoutSettings(value: ApplicationLayoutSettings): void {
  applicationLayoutSettings.value = value;
}

provide('updateApplicationLayoutSettings', {
  updateApplicationLayoutSettings,
});
</script>
<template>
  <main class="flex h-full">
    <div
      class="mx-0 flex w-full min-h-full grow flex-col bg-white transition-all ease-in-out"
      :class="applicationLayoutSettings.removePadding ? 'p-0' : 'p-6'"
    >
      <slot></slot>
    </div>
  </main>
</template>
