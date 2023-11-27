<script setup lang="ts">
import { NavigationBar, PageContent, Sidebar } from '@/Components';
import { useDefaultGroupModal, useHideNavigation, useSharedData, useTheme } from '@/Composables';
import { onBeforeMount, onMounted } from 'vue';

const { user } = useSharedData();
const { setColours } = useTheme();
const { open } = useDefaultGroupModal();

onBeforeMount(() => {
  setColours();
});

onMounted(() => {
  if (!user.defaultGroup) {
    open();
  }
});

const { sidebarOpen } = useHideNavigation();
</script>

<template>
  <div class="flex h-full overflow-hidden">
    <Sidebar :open="sidebarOpen" @on-close="sidebarOpen = false" />
    <div class="relative flex h-full grow flex-col overflow-auto">
      <NavigationBar :open="sidebarOpen" @on-open="sidebarOpen = !sidebarOpen" />
      <PageContent>
        <slot></slot>
      </PageContent>
    </div>
  </div>
</template>
