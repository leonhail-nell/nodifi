<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { AssetFinanceExchange } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Marketplace" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="AssetFinanceExchange"
    :router="true"
  />
</template>
