<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { BrokerHub } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Broker Hub" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="BrokerHub"
    :router="true"
  />
</template>
