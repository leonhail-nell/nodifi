<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { ServiceabilityCalculator } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Sevicing Calculator" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="ServiceabilityCalculator"
  />
</template>
