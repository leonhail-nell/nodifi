<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
  guid: string;
  lender?: string;
}>();
</script>

<template>
  <Head title="Application" />
  <div class="-m-6 flex grow flex-col">
    <FlexAppIFrame
      class="h-full"
      :token="nodifiCloudAccessToken"
      :source="`/applications/b2b-landing?app=${guid}&lender=${lender ?? ''}`"
    />
  </div>
</template>
