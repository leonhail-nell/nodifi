<script setup lang="ts">
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import TabPanel from 'primevue/tabpanel';
import type { TabViewClickEvent } from 'primevue/tabview';
import TabView from 'primevue/tabview';
import { ref } from 'vue';

interface Tabs {
  label: string;
  route: string;
}

const props = defineProps<{
  tabs: Tabs[];
  selected: string;
}>();

const selectedIndex = ref(props.tabs.findIndex((tab) => tab.label === props.selected));

function onTabChange(event: TabViewClickEvent) {
  if (props.tabs[event.index] !== undefined) {
    router.visit(props.tabs[event.index]?.route ?? route('inertia.home'));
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
