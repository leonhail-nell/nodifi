<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { Quotes } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Quotes" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="Quotes"
    :router="true"
  />
</template>
