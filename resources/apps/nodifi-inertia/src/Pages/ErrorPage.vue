<script setup lang="ts">
import { PlainLayout } from '@/Layouts';
import { router } from '@inertiajs/core';
import Button from 'primevue/button';

defineProps<{
  status: string;
  title: string;
  message: string;
  trace: string;
  showReload: boolean;
}>();

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Error" />

  <div class="flex h-full items-center justify-center">
    <div class="max-w-sm rounded-md bg-white p-4 shadow-md">
      <div class="mb-6 text-lg font-bold">{{ title }}</div>
      <div class="mb-6">{{ message }}</div>
      <template v-if="showReload">
        <div class="mb-6">Alternatively, please try reloading the page:</div>
        <Button @click="() => router.reload()" size="small" label="Reload Page" raised rounded />
        <div v-if="trace.length" class="mt-6 text-black">Trace ID: {{ trace }}</div>
      </template>
    </div>
  </div>
</template>
