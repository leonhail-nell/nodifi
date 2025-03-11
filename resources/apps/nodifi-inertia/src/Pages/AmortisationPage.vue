<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import type { ApplicationLayoutSettingsProvide } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { AmortisationFeature } from '@nodifi/ui';
  import { inject, onMounted, onUnmounted } from 'vue';

  const injector = inject<ApplicationLayoutSettingsProvide>('updateApplicationLayoutSettings');

  onMounted(() => {
    injector?.updateApplicationLayoutSettings({
      hideSidebar: false,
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
  <Head title="Amortisation" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="AmortisationFeature"
  />
</template>
