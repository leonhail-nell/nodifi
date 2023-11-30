<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
  quoteSettingId: string;
}>();
</script>

<template>
  <Head title="Start Application" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" :source="`/startapp/${quoteSettingId}`" />
</template>
