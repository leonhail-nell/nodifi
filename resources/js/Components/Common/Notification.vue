<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/core';
import { debounce } from 'lodash';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { nextTick, onUnmounted } from 'vue';

const severityMap = {
  success: 'success',
  info: 'info',
  warning: 'warn',
  error: 'error',
} as const;

const toast = useToast();

const debouncedDisplayToast = debounce(function displayToast() {
  const { notification } = useSharedData();
  if (notification && notification.type) {
    nextTick(() => {
      toast.add({
        severity: severityMap[notification.type],
        summary: notification.title,
        detail: notification.message,
        life: 3000,
      });
    });
  }
}, 250);

const removeFinishListener = router.on('finish', () => {
  debouncedDisplayToast();
});

onUnmounted(() => {
  removeFinishListener();
});
</script>

<template>
  <Toast
    position="top-center"
    :pt="{
      root: {
        class: 'z-50',
      },
    }"
  />
</template>
