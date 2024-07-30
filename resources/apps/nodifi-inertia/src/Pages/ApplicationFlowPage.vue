<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import type { ApplicationLayoutSettingsProvide } from '@/Types';
import { Head } from '@inertiajs/vue3';
import { ApplicationFlow } from 'nodifi-ui';
import 'nodifi-ui/build/style.css';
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
  <Head title="Credit Paper" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="ApplicationFlow" :router="true" />
</template>
