<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="New Quote" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" source="quote" />
</template>
