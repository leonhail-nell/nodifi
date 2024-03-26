<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { ApplicationFlow } from 'nodifi-react';
import 'nodifi-react/build/style.css';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Statement Of Position" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="ApplicationFlow" :router="true" />
</template>
