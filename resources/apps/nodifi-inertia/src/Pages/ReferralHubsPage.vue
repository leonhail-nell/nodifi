<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { ReferralHubs } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Referral Hubs" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="ReferralHubs"
    :router="true"
  />
</template>
