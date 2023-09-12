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
  <div class="flex h-full flex-col overflow-hidden">
    <NavigationBar @on-open="sidebarOpen = !sidebarOpen" />

    <div class="flex grow overflow-auto">
      <Sidebar :open="sidebarOpen" />

      <PageContent>
        <slot></slot>
      </PageContent>
    </div>
  </div>
</template>
