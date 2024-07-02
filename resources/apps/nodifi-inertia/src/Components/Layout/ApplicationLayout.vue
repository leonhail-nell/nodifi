<script setup lang="ts">
import { NavigationBar, PageContent, Sidebar } from '@/Components';
import { useDefaultGroupModal, useHideNavigation, useSharedData, useTheme } from '@/Composables';
import { onBeforeMount, onMounted, provide, ref, watchEffect } from 'vue';

const { user } = useSharedData();
const { setColours } = useTheme();
const { open } = useDefaultGroupModal();
const { sidebarOpen } = useHideNavigation();

const isV2Page = ref(false);

function updateIsV2Page(value: boolean): void {
  isV2Page.value = value;
}

provide('isV2Page', {
  updateIsV2Page,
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
  if (isV2Page.value) {
    sidebarOpen.value = false;
  }
});
</script>

<template>
  <div class="flex h-full overflow-hidden">
    <Sidebar :open="sidebarOpen" @on-close="sidebarOpen = false" />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <NavigationBar :open="sidebarOpen" @on-open="sidebarOpen = !sidebarOpen" />
      <PageContent :is-v2-page="isV2Page">
        <slot></slot>
      </PageContent>
    </div>
  </div>
</template>
