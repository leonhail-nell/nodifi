<script setup lang="ts">
import { ReactWrapper } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { Enablement } from 'nodifi-ui';
import 'nodifi-ui/build/style.css';

defineProps<{
  token: string;
}>();
</script>

<template>
  <Head title="Enablement" />

  <ReactWrapper :token="token" :component="Enablement" :router="true" />
</template>
