<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { SystemManagementTools } from 'nodifi-ui';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="System Management Tools" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="SystemManagementTools" :router="true" />
</template>
