<script setup lang="ts">
import { NavigationBar, PageContent, Sidebar } from '@/Components';
import { useDefaultGroupModal, useHideNavigation, useSharedData, useTheme } from '@/Composables';
import type { ApplicationLayoutSettings } from '@/Types';
import { onBeforeMount, onMounted, provide, ref, watchEffect } from 'vue';

const { user } = useSharedData();
const { setColours } = useTheme();
const { open } = useDefaultGroupModal();
const { sidebarOpen } = useHideNavigation();

const applicationLayoutSettings = ref<ApplicationLayoutSettings>({
  hideSidebar: false,
  removePadding: false,
});

function updateApplicationLayoutSettings(value: ApplicationLayoutSettings): void {
  applicationLayoutSettings.value = value;
}

provide('updateApplicationLayoutSettings', {
  updateApplicationLayoutSettings,
});

onBeforeMount(() => {
  setColours();
});

onMounted(() => {
  if (!user.defaultGroup) {
    open();
  }
});

watchEffect(() => {
  if (applicationLayoutSettings.value.hideSidebar) {
    sidebarOpen.value = false;
  }
});
</script>

<template>
  <div class="flex h-full overflow-hidden">
    <Sidebar :open="sidebarOpen" @on-close="sidebarOpen = false" />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <NavigationBar :open="sidebarOpen" @on-open="sidebarOpen = !sidebarOpen" />
      <PageContent :remove-padding="applicationLayoutSettings.removePadding">
        <slot></slot>
      </PageContent>
    </div>
  </div>
</template>
