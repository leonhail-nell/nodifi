<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { NodifiTools } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Nodifi Tools" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="NodifiTools" />
</template>
