<script setup lang="ts">
import { Logo, NavItem } from '@/Components/Afx';
import { afxNavigation } from '@/Layouts/NavConfig';
import { ArrowRightStartOnRectangleIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import Button from 'primevue/button';

withDefaults(
  defineProps<{
    open: boolean;
    showNavigation?: boolean;
  }>(),
  {
    showNavigation: true,
  }
);

defineEmits<{
  (event: 'on-close'): void;
}>();
</script>

<template>
  <div
    id="sideBar"
    class="fixed z-50 h-full max-w-[448px] overflow-hidden transition-all ease-in-out md:relative"
    :class="[open ? 'w-1/4 min-w-[256px]' : 'w-0 min-w-0']"
    style="background: var(--grey, #072221)"
  >
    <div
      class="h-full"
      :class="[open ? 'overflow-auto' : 'overflow-hidden']"
      style="background-image: url('../../../../../../assets/img/afx-background-graphic.png')"
    >
      <div
        class="h-full w-full"
        style="background: linear-gradient(25deg, rgba(0, 0, 0, 0) 15.85%, rgba(0, 0, 0, 0.5) 77.94%)"
      >
        <div v-if="showNavigation" class="flex h-full flex-col justify-between p-10">
          <div>
            <div class="mb-6 flex place-content-between items-center">
              <div v-if="open" class="md:hidden">
                <Button @click="$emit('on-close')" text outlined rounded aria-label="close">
                  <template #icon>
                    <XMarkIcon class="h-9 w-9 text-sidebar-text-500 text-white" />
                  </template>
                </Button>
              </div>
              <div class="w-52 p-4">
                <Logo logo="asset-finance-exchange-light" />
              </div>
            </div>
            <nav class="flex flex-col">
              <ul role="list" class="mt-px flex flex-1 flex-col gap-y-7">
                <div class="space-y-4">
                  <NavItem :item="item" v-for="item in afxNavigation()" :key="item.label" />
                </div>
              </ul>
            </nav>
          </div>
          <div class="flex flex-col gap-y-4 px-0 py-1">
            <Link
              class="p-ripple flex w-full items-center gap-x-3 rounded-md px-3 py-3 text-base text-white hover:bg-afx-tertiary hover:text-black"
              method="post"
              href="/logout"
              as="button"
            >
              <component class="h-6 w-6 shrink-0" :is="ArrowRightStartOnRectangleIcon" />
              <span class="text-sm font-medium">Sign Out</span>
            </Link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
