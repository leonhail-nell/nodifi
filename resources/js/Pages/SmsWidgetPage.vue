<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { Head } from '@inertiajs/vue3';
import { SmsWidget } from 'nodifi-react';
import { inject, onMounted, onUnmounted } from 'vue';

const injector = inject<{ updateIsV2Page: (value: boolean) => void }>('isV2Page');

onMounted(() => {
  injector?.updateIsV2Page(true);
});

onUnmounted(() => {
  injector?.updateIsV2Page(false);
});

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="SMS Widget" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="SmsWidget" :router="true" />
</template>
