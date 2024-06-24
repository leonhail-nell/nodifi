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
  <div class="-m-6 flex grow flex-col">
    <FlexAppIFrame class="h-full" :token="nodifiCloudAccessToken" :source="`/startapp/${quoteSettingId}`" />
  </div>
</template>
