<script setup lang="ts">
import { GroupLogo, NavItem, Notification } from '@/Components';
import { useDefaultGroupModal, useHideNavigation, useSharedData, useTheme } from '@/Composables';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { Bars3Icon } from '@heroicons/vue/24/outline';
import { ChevronDownIcon, UserCircleIcon } from '@heroicons/vue/24/solid';
import { Link } from '@inertiajs/vue3';
import ConfirmDialog from 'primevue/confirmdialog';
import DynamicDialog from 'primevue/dynamicdialog';
import { onBeforeMount, onMounted, ref } from 'vue';
import { navConfig, toolConfig, userDropdownConfig } from './NavConfig';

const selectedNavItem = ref<string | null>(null);

const { tenant, user } = useSharedData();
const { fallbackLogo, logoUrl, setColours } = useTheme();
const { sidebarOpen } = useHideNavigation();
const { open } = useDefaultGroupModal();

onBeforeMount(() => {
  setColours();
});

onMounted(() => {
  if (!user.defaultGroup) {
    open();
  }
});
</script>

<template>
  <div class="h-screen w-screen">
    <Notification />
    <ConfirmDialog :draggable="false">
      <template #accepticon><div></div></template>
      <template #rejecticon><div></div></template>
    </ConfirmDialog>
    <DynamicDialog />

    <!-- TOP NAVIGATION BAR -->
    <div
      class="fixed top-0 z-40 flex h-16 w-full shrink-0 items-center gap-x-4 border-b border-gray-100 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8"
      id="topBar"
    >
      <div class="hidden w-32 shrink-0 p-2 md:flex">
        <GroupLogo :logo-url="logoUrl" :fallback="fallbackLogo" />
      </div>
      <button type="button" class="-m-2.5 p-2.5 text-gray-700" @click="sidebarOpen = !sidebarOpen">
        <span class="sr-only">Open sidebar</span>
        <Bars3Icon class="h-6 w-6" aria-hidden="true" />
      </button>
      <!-- SEPARATOR -->
      <div class="h-6 w-px lg:hidden" aria-hidden="true" />
      <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
        <GroupLogo class="mx-auto w-32 self-center md:hidden" :logo-url="logoUrl" :fallback="fallbackLogo" />
        <div class="hidden flex-1 md:block"></div>
        <div class="flex items-center gap-x-4 lg:gap-x-6">
          <!-- SEPARATOR -->
          <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200" aria-hidden="true" />
          <!-- USER DROPDOWN -->
          <Menu as="div" class="relative" id="userMenu">
            <MenuButton class="-m-1.5 flex items-center p-1.5">
              <span class="sr-only">Open user menu</span>
              <UserCircleIcon class="ml-2 h-8 w-8 text-gray-400" aria-hidden="true" />
              <span class="hidden lg:flex lg:items-center">
                <span class="ml-4 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{{
                  user.name
                }}</span>
                <ChevronDownIcon class="ml-2 h-5 w-5 text-gray-400" aria-hidden="true" />
              </span>
            </MenuButton>
            <transition
              enter-active-class="transition ease-out duration-150"
              enter-from-class="transform opacity-0 scale-95"
              enter-to-class="transform opacity-100 scale-100"
              leave-active-class="transition ease-in duration-150"
              leave-from-class="transform opacity-100 scale-100"
              leave-to-class="transform opacity-0 scale-95"
            >
              <MenuItems
                class="absolute right-0 z-10 mt-4 w-44 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none"
              >
                <!-- v-bind required on <Link> as kebab-case attributes not available to inertia in attrs object -->
                <MenuItem v-for="item in userDropdownConfig()" :key="item.id" v-slot="{ active, close }">
                  <Link
                    :href="item.href"
                    :class="[
                      active ? 'bg-gray-200' : '',
                      'block w-full px-3 py-1 text-left text-sm leading-6 text-gray-900',
                    ]"
                    :method="item.href === '/logout' ? 'post' : 'get'"
                    as="button"
                    v-bind="{ onBefore: close }"
                    >{{ item.label }}</Link
                  >
                </MenuItem>
              </MenuItems>
            </transition>
          </Menu>
        </div>
      </div>
    </div>
    <!-- DESKTOP SIDEBAR -->
    <div
      id="sideBar"
      class="fixed top-16 z-50 h-[calc(100%_-_57px)] w-64 transition-all ease-in-out"
      :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full']"
    >
      <div class="h-full overflow-auto bg-white shadow-md">
        <div class="mt-2 flex grow flex-col gap-y-5 overflow-y-auto overflow-x-hidden pb-1">
          <nav class="flex flex-1 flex-col">
            <ul role="list" class="mt-2 flex flex-1 flex-col gap-y-7">
              <ul class="-mx-2">
                <div class="space-y-1 pl-6">
                  <NavItem
                    @clicked="({ id }) => (selectedNavItem = id)"
                    :item="item"
                    v-for="item in navConfig(tenant.nodifiCloudUrl)"
                    :key="item.label"
                    :selected="selectedNavItem"
                  />
                </div>
              </ul>
              <div class="-mx-2">
                <div class="space-y-1 pl-6">
                  <div class="pl-4 text-xs font-semibold leading-6 text-gray-400">Tools</div>
                  <NavItem
                    @clicked="({ id }) => (selectedNavItem = id)"
                    :item="item"
                    v-for="item in toolConfig()"
                    :key="item.label"
                    :selected="selectedNavItem"
                  />
                </div>
              </div>
            </ul>
          </nav>
        </div>
      </div>
    </div>
    <!-- PAGE CONTENT -->
    <main class="h-full pt-16">
      <div
        class="mx-0 flex min-h-full grow flex-col p-6 transition-all ease-in-out"
        :class="[sidebarOpen ? 'lg:ml-64' : 'lg:ml-0']"
      >
        <slot></slot>
      </div>
    </main>
  </div>
</template>
