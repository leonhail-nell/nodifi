<script setup lang="ts">
import { Logo, NavItem } from '@/Components/index';
import useSharedData from '@/Composables/useSharedData';
import { isLogo } from '@/Services/logo';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { Bars3Icon } from '@heroicons/vue/24/outline';
import { ChevronDownIcon } from '@heroicons/vue/24/solid';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { navConfig, toolConfig, userDropdownConfig } from './NavConfig';

const { tenant, user } = useSharedData();

const sidebarOpen = ref(true);
const selectedNavItem = ref<string | null>(null);
const navItems = navConfig;
const tools = toolConfig;
const userNavigation = userDropdownConfig;
</script>

<template>
  <div>
    <!-- TOP NAVIGATION BAR -->
    <div
      class="fixed top-0 z-40 flex h-16 w-full shrink-0 items-center gap-x-4 border-b border-gray-100 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8"
    >
      <div class="hidden h-16 w-32 shrink-0 items-center md:flex">
        <Logo :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'" />
      </div>
      <button type="button" class="-m-2.5 p-2.5 text-gray-700" @click="sidebarOpen = !sidebarOpen">
        <span class="sr-only">Open sidebar</span>
        <Bars3Icon class="h-6 w-6" aria-hidden="true" />
      </button>
      <!-- SEPARATOR -->
      <div class="h-6 w-px bg-gray-200 lg:hidden" aria-hidden="true" />
      <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
        <div class="flex grow items-center justify-center md:hidden">
          <img
            class="h-8 w-auto"
            src="https://nodifi.com.au/wp-content/uploads/2020/09/Nodifi-logo-dekstop-web.png"
            alt="Your Company"
          />
        </div>
        <div class="hidden flex-1 md:block"></div>
        <!-- TODO: ADD SEARCH - KEEP FOR STYLING -->
        <!-- <form class="relative flex hidden flex-1 md:block" action="#" method="GET">
          <label for="search-field" class="sr-only">Search</label>
          <MagnifyingGlassIcon
            class="pointer-events-none absolute inset-y-0 left-0 h-full w-5 text-gray-400"
            aria-hidden="true"
          />
          <input
            id="search-field"
            class="block h-full w-full border-0 py-0 pl-8 pr-0 text-gray-900 placeholder:text-gray-400 focus:ring-0 focus-visible:outline-none sm:text-sm"
            placeholder="Search..."
            type="search"
            name="search"
          />
        </form> -->
        <div class="flex items-center gap-x-4 lg:gap-x-6">
          <!-- SEPARATOR -->
          <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200" aria-hidden="true" />
          <!-- USER DROPDOWN -->
          <Menu as="div" class="relative">
            <MenuButton class="-m-1.5 flex items-center p-1.5">
              <span class="sr-only">Open user menu</span>
              <img
                class="h-8 w-8 rounded-full bg-gray-50"
                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                alt=""
              />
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
                class="absolute right-0 z-10 mt-4 w-40 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none"
              >
                <MenuItem v-for="item in userNavigation" :key="item.id" v-slot="{ active }">
                  <Link
                    :href="item.href"
                    :class="[
                      active ? 'bg-gray-200' : '',
                      'block w-full px-3 py-1 text-left text-sm leading-6 text-gray-900',
                    ]"
                    :method="item.href === 'logout' ? 'post' : 'get'"
                    as="button"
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
      class="fixed top-16 z-50 h-[calc(100%_-_64px)] w-64 transition-all ease-in-out"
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
                    v-for="item in navItems"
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
                    v-for="item in tools"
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
    <main>
      <div
        class="mt-16 flex flex-col justify-between space-y-6 p-6 px-4 transition-all ease-in-out sm:px-6 lg:px-8"
        :class="[sidebarOpen ? 'lg:ml-64' : 'lg:ml-0']"
      >
        <slot></slot>
      </div>
    </main>
  </div>
</template>
