<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { Application } from '@nodifi/features';
  import '@nodifi/features/dist/features.css';

  defineProps<{
    token: string;
  }>();
</script>

<template>
  <Head title="Enablement" />

  <ReactWrapper
    :token="token"
    :component="Application"
    :router="true"
  />
</template>
