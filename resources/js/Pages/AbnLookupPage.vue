<script setup lang="ts">
import { Title } from '@/Components/Common/Page';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { Head } from '@inertiajs/vue3';
import { AbnLookup } from 'nodifi-react';

defineProps<{
  nodifiCloudAccessToken: string;
}>();
</script>

<template>
  <Head title="ABN Lookup" />

  <Title page="Tools" sub-page="ABN Lookup" />

  <ReactWrapper :token="nodifiCloudAccessToken" :component="AbnLookup" />
</template>
