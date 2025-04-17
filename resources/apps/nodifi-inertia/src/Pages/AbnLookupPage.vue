<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { AbnLookup } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="ABN Lookup" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="AbnLookup"
  />
</template>
