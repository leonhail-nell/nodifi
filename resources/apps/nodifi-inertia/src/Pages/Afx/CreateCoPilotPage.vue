<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { AssetFinanceExchange } from '@nodifi/ui';
  import '@nodifi/ui/dist/ui.css';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="New Co-Pilot Application" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="AssetFinanceExchange"
    :router="true"
  />
</template>
