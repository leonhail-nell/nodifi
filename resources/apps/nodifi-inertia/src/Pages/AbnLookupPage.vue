<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { AbnLookupFeature } from '@nodifi/ui';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="ABN Lookup" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="AbnLookupFeature"
  />
</template>
