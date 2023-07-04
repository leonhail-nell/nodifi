<script setup lang="ts">
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import TabPanel from 'primevue/tabpanel';
import TabView, { TabViewClickEvent } from 'primevue/tabview';
import { ref } from 'vue';

const props = defineProps<{
  selected: string;
}>();

const tabs = ref([
  { label: 'User', route: route('inertia.settings.user') },
  { label: 'Integrations', route: route('inertia.settings.integrations.index') },
]);

const selectedIndex = ref(tabs.value.findIndex((tab) => tab.label === props.selected));

function onTabChange(event: TabViewClickEvent) {
  if (tabs.value[event.index] !== undefined) {
    router.visit(tabs.value[event.index]?.route ?? route('inertia.home'));
  }
}
</script>

<template>
  <TabView
    @tab-change="onTabChange"
    v-model:active-index="selectedIndex"
    :model="tabs"
    :pt="{ panelContainer: { class: 'hidden' } }"
  >
    <TabPanel v-for="(tab, index) in tabs" :key="index" :header="tab.label"></TabPanel>
  </TabView>
</template>
