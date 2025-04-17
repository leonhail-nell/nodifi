<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { BASCalculator } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="BAS Profit Calculator" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="BASCalculator"
  />
</template>
