<script setup lang="ts">
import { GroupLogo, NavItem, PoweredByNodifiLogo } from '@/Components';
import { useSharedData, useTheme } from '@/Composables';
import { navConfig, toolConfig } from '@/Layouts/NavConfig';
import { PowerIcon } from '@heroicons/vue/20/solid';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { isBoolean } from 'lodash';
import Button from 'primevue/button';
import { ref } from 'vue';

defineProps<{
  open: boolean;
}>();

defineEmits<{
  (event: 'on-close'): void;
}>();

const { user } = useSharedData();
const { fallbackLogo, logoUrl } = useTheme();
const selectedNavItem = ref<string | null>(null);
</script>

<template>
  <div
    id="sideBar"
    class="overflow-hiden fixed z-50 h-full max-w-[256px] border-r-2 transition-all ease-in-out md:relative"
    :class="[open ? 'w-full' : 'w-0']"
  >
    <div class="absolute h-full w-full bg-sidebar-500" :class="[open ? 'overflow-auto' : 'overflow-hidden']">
      <div class="flex h-full flex-col justify-between p-3">
        <div>
          <div class="flex items-center justify-between">
            <div class="w-36 p-2">
              <GroupLogo :logo-url="logoUrl" :fallback="fallbackLogo" />
            </div>
            <div v-if="open" class="md:hidden">
              <Button @click="$emit('on-close')" text outlined rounded aria-label="close">
                <template #icon>
                  <XMarkIcon class="h-9 w-9 text-sidebar-text-500" />
                </template>
              </Button>
            </div>
          </div>
          <nav class="flex flex-col">
            <ul role="list" class="mt-px flex flex-1 flex-col gap-y-7">
              <ul>
                <div class="space-y-1">
                  <NavItem
                    @clicked="({ id }) => (selectedNavItem = id)"
                    :item="item"
                    v-for="item in navConfig(user)"
                    :key="item.label"
                    :selected="selectedNavItem"
                    v-show="isBoolean(item.visible) ? item.visible : true"
                  />
                </div>
              </ul>
              <div class="space-y-1">
                <div class="text-xs font-semibold text-sidebar-text-500">Tools</div>
                <NavItem
                  @clicked="({ id }) => (selectedNavItem = id)"
                  :item="item"
                  v-for="item in toolConfig()"
                  :key="item.label"
                  :selected="selectedNavItem"
                />
              </div>
            </ul>
          </nav>
        </div>
        <div class="flex flex-col gap-y-4 px-0 py-1">
          <Link
            class="p-ripple flex w-full gap-x-3 rounded-md px-3 py-3 text-base text-sidebar-text-500 hover:hover:bg-sidebar-100"
            method="post"
            href="/logout"
            as="button"
          >
            <component :class="['h-6 w-6 shrink-0  opacity-30']" :is="PowerIcon"></component>
            <span class="text-sm font-medium">Logout</span>
          </Link>
          <div class="inline-block max-h-full w-32 select-none px-3 pb-4">
            <PoweredByNodifiLogo class="opacity-30" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
