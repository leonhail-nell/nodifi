<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { Head } from '@inertiajs/vue3';
import { Equifax } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Equifax" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="Equifax" />
</template>
