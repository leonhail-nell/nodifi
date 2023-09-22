<script setup lang="ts">
import { NavItem } from '@/Components';
import { useSharedData } from '@/Composables';
import { navConfig, toolConfig } from '@/Layouts/NavConfig';
import { ref } from 'vue';

defineProps<{
  open: boolean;
}>();

const { user } = useSharedData();

const selectedNavItem = ref<string | null>(null);
</script>

<template>
  <div
    id="sideBar"
    class="fixed z-50 h-full max-w-[256px] overflow-hidden shadow-lg transition-all ease-in-out md:relative"
    :class="[open ? 'w-full' : 'w-0']"
  >
    <div class="absolute h-full w-full overflow-auto bg-gray-200 p-4 shadow-md">
      <nav class="flex flex-col">
        <ul role="list" class="mt-px flex flex-1 flex-col gap-y-7">
          <ul>
            <div class="space-y-2">
              <NavItem
                @clicked="({ id }) => (selectedNavItem = id)"
                :item="item"
                v-for="item in navConfig(user)"
                :key="item.label"
                :selected="selectedNavItem"
              />
            </div>
          </ul>
          <div class="space-y-2">
            <div class="font-semibold leading-6 text-gray-400">Tools</div>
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
  </div>
</template>
