<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { WeightedAverageLeaseExpiry } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Weighted Average Lease Expiry" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="WeightedAverageLeaseExpiry"
  />
</template>
