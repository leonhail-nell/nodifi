<script setup lang="ts">
import { FlexAppIFrame } from '@/Components';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Broker Hub" />

  <FlexAppIFrame :token="nodifiCloudAccessToken" source="broker-hub" />
</template>
