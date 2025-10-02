<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import type { ApplicationLayoutSettingsProvide } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { Equifax } from '@nodifi/features';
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
  <Head title="Equifax" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="Equifax"
    :router="true"
  />
</template>
