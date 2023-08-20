<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="SimpleKYC" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" source="simplekyc" />
</template>
