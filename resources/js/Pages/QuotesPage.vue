<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { Quotes } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Quotes" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="Quotes" />
</template>
