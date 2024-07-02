<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="New Referral" />
  <p>Show New Referral Form Page</p>
  <!-- <ReactWrapper :token="nodifiCloudAccessToken" :component="AbnLookupFeature" /> -->
</template>
