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

  <div class="flex h-full flex-col">
    <div class="flex-initial">
      <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
        <Title page="MyApps" :sub-page="title" />
        <div class="col-span-12">
          <Tabs :tabs="tabs" :selected="tab" />
        </div>
      </div>
    </div>
    <div class="flex-auto overflow-auto">
      <slot />
    </div>
  </div>
</template>
