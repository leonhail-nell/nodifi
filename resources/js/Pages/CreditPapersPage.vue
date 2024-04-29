<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { CommercialLendingIndexFeature } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Credit Papers" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="CommercialLendingIndexFeature" :router="true" />
</template>
