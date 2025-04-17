<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { SimpleKYC } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="SimpleKYC" />
  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="SimpleKYC"
    :router="true"
  />
</template>
