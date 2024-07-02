<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="Marketplace" />
  <p>Show The Marketplace Page</p>
  <!-- <ReactWrapper :token="nodifiCloudAccessToken" :component="AbnLookupFeature" /> -->
</template>
