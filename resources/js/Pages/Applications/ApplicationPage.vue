<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
  guid: string;
}>();
</script>

<template>
  <Head title="Application" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" :source="`/applications/b2b-landing?app=${guid}`" />
</template>
