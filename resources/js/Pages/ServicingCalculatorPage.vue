<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Servicing Calculator" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" source="servicing-calculator" />
</template>
