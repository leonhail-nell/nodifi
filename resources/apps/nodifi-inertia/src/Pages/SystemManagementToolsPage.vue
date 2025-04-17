<script setup lang="ts">
  import { EmbedLayout, ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { SystemManagementTools } from '@nodifi/features';

  defineOptions({ layout: EmbedLayout });

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="System Management Tools" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="SystemManagementTools"
    :router="true"
  />
</template>
