<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { PropertyDevelopmentFundingWorksheet } from '@nodifi/ui';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Property Development Funding Worksheet" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="PropertyDevelopmentFundingWorksheet"
  />
</template>
