<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { ApplicationFlow } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Credit Papers" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="ApplicationFlow"
    :router="true"
  />
</template>
