<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import Permissions from '@/Services/permissions';
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import TabPanel from 'primevue/tabpanel';
import TabView, { TabViewClickEvent } from 'primevue/tabview';
import { computed, ref } from 'vue';

const { user } = useSharedData();

const props = defineProps<{
  selected: string;
}>();

const tabs = ref([
  { label: 'User', route: route('inertia.settings.user'), can: true },
  {
    label: 'Integrations',
    route: route('inertia.settings.integrations.index'),
    can: Permissions.canSelectIntegrations(user),
  },
  { label: 'Group', route: route('inertia.settings.group.index'), can: true },
]);

const viewableTabs = computed(() => tabs.value.filter((tab) => tab.can));

const selectedIndex = ref(viewableTabs.value.findIndex((tab) => tab.label === props.selected));

function onTabChange(event: TabViewClickEvent) {
  if (viewableTabs.value[event.index] !== undefined) {
    router.visit(viewableTabs.value[event.index]?.route ?? route('inertia.home'));
  }
}
</script>

<template>
  <TabView
    @tab-change="onTabChange"
    v-model:active-index="selectedIndex"
    :model="viewableTabs"
    :pt="{ panelContainer: { class: 'hidden' } }"
  >
    <TabPanel v-for="(tab, index) in viewableTabs" :key="index" :header="tab.label"></TabPanel>
  </TabView>
</template>
