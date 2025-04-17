<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { NewReferral } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="New Tick n Flick Referral" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="NewReferral"
    :router="true"
  />
</template>
