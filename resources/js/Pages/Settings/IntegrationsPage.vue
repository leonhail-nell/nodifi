<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { Head } from '@inertiajs/vue3';
import { AccountSettingsFeature } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Integration Settings" />
  <ReactWrapper :token="nodifiCloudAccessToken" :component="AccountSettingsFeature" :router="true" />
</template>
