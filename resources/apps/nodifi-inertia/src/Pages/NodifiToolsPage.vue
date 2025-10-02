<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { NodifiTools } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Tools" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="NodifiTools"
    :router="true"
  />
</template>
