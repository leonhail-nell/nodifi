<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { BrokerHub } from '@react-ui';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Broker Hub" />

  <ReactWrapper :component="BrokerHub" :token="nodifiCloudAccessToken" />
</template>
