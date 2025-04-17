<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { YTDPayCalculator } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Year to Date Pay Calculator" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="YTDPayCalculator"
  />
</template>
