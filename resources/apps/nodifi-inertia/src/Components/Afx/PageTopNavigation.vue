<script setup lang="ts">
import { Logo } from '@/Components/Afx';
import { Bars3Icon } from '@heroicons/vue/24/outline';

defineProps<{
  open: boolean;
}>();

defineEmits<{
  (event: 'on-open'): void;
}>();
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
        <Logo class="mt-2" logo="asset-finance-exchange-dark" />
      </div>
    </div>
    <div class="h-6 w-px lg:hidden" aria-hidden="true" />
  </div>
</template>
