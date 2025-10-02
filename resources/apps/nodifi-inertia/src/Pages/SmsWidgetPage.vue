<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import type { ApplicationLayoutSettingsProvide } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { SmsWidget } from '@nodifi/features';
  import { inject, onMounted, onUnmounted } from 'vue';

  const injector = inject<ApplicationLayoutSettingsProvide>('updateApplicationLayoutSettings');

  onMounted(() => {
    injector?.updateApplicationLayoutSettings({
      hideSidebar: true,
      removePadding: true,
    });
  });

  onUnmounted(() => {
    injector?.updateApplicationLayoutSettings({
      hideSidebar: false,
      removePadding: false,
    });
  });

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="SMS Widget" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="SmsWidget"
    :router="true"
  />
</template>
