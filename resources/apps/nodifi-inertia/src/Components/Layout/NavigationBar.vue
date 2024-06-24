<script setup lang="ts">
import { GroupLogo } from '@/Components';
import { useSharedData, useTheme } from '@/Composables';
import { userDropdownConfig } from '@/Layouts/NavConfig';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { Bars3Icon } from '@heroicons/vue/24/outline';
import { ChevronDownIcon, UserCircleIcon } from '@heroicons/vue/24/solid';
import { Link } from '@inertiajs/vue3';

defineProps<{
  open: boolean;
}>();

defineEmits<{
  (event: 'on-open'): void;
}>();

const { user } = useSharedData();
const { fallbackLogo, logoUrl } = useTheme();
</script>
<template>
  <div
    class="flex h-16 w-full shrink-0 items-center gap-x-4 border-b-2 border-gray-100 bg-white px-4 shadow-sm sm:gap-x-6 sm:pr-6 lg:pr-8"
    id="topBar"
  >
    <div class="flex w-[240px] gap-x-4">
      <button type="button" class="text-gray-700" @click="$emit('on-open')">
        <span class="sr-only">Open sidebar</span>
        <Bars3Icon class="h-8 w-8" aria-hidden="true" />
      </button>
      <div class="w-36 shrink-0 p-2 transition-all duration-300" :class="open ? 'opacity-0' : 'opacity-100'">
        <GroupLogo class="mt-2" :logo-url="logoUrl" :fallback="fallbackLogo" />
      </div>
    </div>
    <div class="h-6 w-px lg:hidden" aria-hidden="true" />

    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
      <div class="block flex-1"></div>
      <div class="flex items-center gap-x-4 lg:gap-x-6">
        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-200" aria-hidden="true" />

        <Menu as="div" class="relative" id="userMenu">
          <MenuButton class="-m-1.5 flex items-center p-1.5">
            <span class="sr-only">Open user menu</span>
            <UserCircleIcon class="ml-2 h-8 w-8 text-gray-400" aria-hidden="true" />
            <span class="hidden lg:flex lg:items-center">
              <span class="ml-4 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{{ user.name }}</span>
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
              <MenuItem v-for="item in userDropdownConfig(user)" :key="item.id" v-slot="{ active, close }">
                <Link
                  :href="item.href"
                  :class="[
                    active ? 'bg-gray-200' : '',
                    'block w-full px-3 py-1 text-left text-sm leading-6 text-gray-900',
                  ]"
                  :method="item.href === '/logout' ? 'post' : 'get'"
                  as="button"
                  v-show="item.visible ?? true"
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
</template>
