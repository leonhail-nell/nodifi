<script setup lang="ts">
import { useHttp } from '@/Composables/useHttp';
import useSharedData from '@/Composables/useSharedData';
import { Head, router } from '@inertiajs/vue3';
import { NodButton, NodMiniPage, NodMiniPageHeader, NodText } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';
import { onMounted } from 'vue';

const { tenant } = useSharedData();

const http = useHttp();

const logout = () => {
  router.post(route('logout'));
};

onMounted(async () => {
  const res = await http.post(route('api.v2.hello'));

  console.log(res.data);
});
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
