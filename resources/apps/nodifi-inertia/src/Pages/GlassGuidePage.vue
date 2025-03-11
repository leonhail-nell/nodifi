<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { GlassGuideFeature } from '@nodifi/ui';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Glass's Guide" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="GlassGuideFeature"
  />
</template>
