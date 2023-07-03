<script setup lang="ts">
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import Button from 'primevue/button';

defineProps<{
  status: string;
  title: string;
  message: string;
  trace: string;
}>();

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Error" />

  <div class="flex h-full items-center justify-center">
    <div class="max-w-sm rounded-md bg-white p-4 shadow-md">
      <div class="mb-6 text-lg font-bold">{{ title }}</div>
      <div class="mb-6">{{ message }}</div>
      <div class="mb-6">Alternatively, you may return to the home page:</div>
      <Button @click="() => router.visit(route('inertia.home'))" size="small" label="Home" raised rounded />
      <div v-if="trace.length" class="mt-6 text-black">Trace ID: {{ trace }}</div>
    </div>
  </div>
</template>
