<script setup lang="ts">
import DefaultLayout from '@/Layouts/DefaultLayout.vue';
import { router } from '@inertiajs/core';
import { NodButton, NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';

defineProps<{
  status: string;
  title: string;
  message: string;
  trace: string;
}>();

defineOptions({ layout: DefaultLayout });
</script>

<template>
  <Head title="Error" />

  <NodMiniPage>
    <template #header>
      <NodMiniPageHeader :title="title" />
    </template>
    <template #main>
      <NodText class="text-neutral-2" type="body4" padding>{{ message }}</NodText>
      <NodText class="text-neutral-2" type="body4">Alternatively, you may also return to the home page: </NodText>
    </template>
    <template #footer>
      <NodButton @click="() => router.visit(route('inertia.home'))" size="large" text="Home" />
      <NodText v-if="trace.length" class="mt-6 text-neutral-light-2" type="body6">Trace ID: {{ trace }}</NodText>
    </template>
  </NodMiniPage>
</template>
