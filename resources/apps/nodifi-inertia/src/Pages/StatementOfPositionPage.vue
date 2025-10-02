<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { StatementOfPosition } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();
</script>

<template>
  <Head title="Statement Of Position" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="StatementOfPosition"
  />
</template>
