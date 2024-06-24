<script setup lang="ts">
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import TabPanel from 'primevue/tabpanel';
import TabView, { type TabViewClickEvent } from 'primevue/tabview';
import { computed, type FunctionalComponent } from 'vue';

interface Tabs {
  label: string;
  icon?: FunctionalComponent;
  route?: string;
  callback?: () => void;
}

const props = defineProps<{
  tabs: Tabs[];
  selected: string;
}>();

const selectedIndex = computed(() => props.tabs.findIndex((tab) => tab.label === props.selected));

function onTabChange(event: TabViewClickEvent) {
  const tab = props.tabs[event.index];
  const tabRoute = tab?.route;
  const tabCallback = tab?.callback;

  if (tab && tabRoute) {
    router.visit(tabRoute ?? route('inertia.home'));
  }

  if (tab && tabCallback) {
    tabCallback();
  }
}
</script>

<template>
  <TabView @tab-change="onTabChange" v-model:active-index="selectedIndex" :model="tabs">
    <TabPanel v-for="tab in tabs" :key="tab.label">
      <template #header>
        <div class="flex items-center space-x-2">
          <component v-if="tab.icon" :is="tab.icon" class="h-6 w-6" />
          <span class="whitespace-nowrap">{{ tab.label }}</span>
        </div>
      </template>
    </TabPanel>
  </TabView>
</template>
