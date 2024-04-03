<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { ApplicationFlow } from 'nodifi-react';
import 'nodifi-react/build/style.css';
import { inject, onMounted, onUnmounted } from 'vue';

const injector = inject<{ updateIsV2Page: (value: boolean) => void }>('isV2Page');

onMounted(() => {
  injector?.updateIsV2Page(true);
});

onUnmounted(() => {
  injector?.updateIsV2Page(false);
});

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Statement Of Position" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="ApplicationFlow" :router="true" />
</template>
