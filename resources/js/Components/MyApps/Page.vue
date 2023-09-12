<script setup lang="ts">
import { Tabs } from '@/Components';
import { Title } from '@/Components/Common/Page';
import { MyAppsPages } from '@/Constants';
import { Head } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { ref } from 'vue';

defineProps<{
  title: string;
  tab: string;
}>();

const tabs = ref([
  { label: MyAppsPages.Scenarios, route: route('inertia.scenarios.index') },
  { label: MyAppsPages.Quotes, route: route('inertia.quotes.index') },
  { label: MyAppsPages.Drafts, route: route('inertia.applications.drafts') },
  { label: MyAppsPages.Submissions, route: route('inertia.applications.submissions') },
  { label: MyAppsPages.Settled, route: route('inertia.applications.settled') },
  { label: MyAppsPages.Lost, route: route('inertia.applications.lost') },
  { label: MyAppsPages.Archived, route: route('inertia.applications.archived') },
]);
</script>

<template>
  <Head :title="title" />

  <div class="flex flex-col">
    <Title page="MyApps" :sub-page="title" />
    <Tabs :tabs="tabs" :selected="tab" />
  </div>
  <div class="flex-auto overflow-auto">
    <slot />
  </div>
</template>
