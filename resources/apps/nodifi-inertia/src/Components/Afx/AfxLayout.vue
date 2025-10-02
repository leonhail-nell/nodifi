<script setup lang="ts">
import { PageContent, PageFooter, PageTopNavigation, Sidebar } from '@/Components/Afx';
import { useHideNavigation, useTheme } from '@/Composables';
import { onBeforeMount } from 'vue';

const { setColours } = useTheme();
const { sidebarOpen } = useHideNavigation();

addEventListener('hide-inertia-navigation', () => {
  sidebarOpen.value = false;
});

onBeforeMount(() => {
  setColours();
});
</script>

<template>
  <div class="flex h-full overflow-hidden">
    <Sidebar :open="sidebarOpen" @on-close="sidebarOpen = false" />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <PageTopNavigation :open="sidebarOpen" @on-open="sidebarOpen = !sidebarOpen" />
      <PageContent>
        <slot></slot>
      </PageContent>
      <PageFooter />
    </div>
  </div>
</template>
