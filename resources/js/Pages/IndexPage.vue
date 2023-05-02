<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import { Head, router } from '@inertiajs/vue3';
import { NodButton, NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';

const { tenant } = useSharedData();

const logout = () => {
  router.post(route('logout'));
};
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
    <template #footer>
      <form @submit.prevent="logout">
        <NodButton text="Log out" />
      </form>
    </template>
  </NodMiniPage>
</template>
