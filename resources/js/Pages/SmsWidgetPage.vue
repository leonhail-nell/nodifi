<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { Head } from '@inertiajs/vue3';
import { SmsWidget } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="SMS Widget" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="SmsWidget" :router="true" />
</template>
