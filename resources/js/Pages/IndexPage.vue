<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import { Head } from '@inertiajs/vue3';
import { NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';

const { tenant } = useSharedData();
</script>

<template>
  <Head title="Index" />

  <NodMiniPage class="nod-m-6">
    <template #header>
      <NodMiniPageHeader :title="`Proof of concept for tenant: ${tenant.name}`" />
    </template>
    <template #main>
      <NodText class="text-neutral-light-2" type="display3">{{ tenant.domain }}</NodText>
    </template>
  </NodMiniPage>
</template>
