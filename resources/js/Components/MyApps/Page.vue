<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Tabs } from '.';

defineProps<{
  title: string;
  tab: string;
}>();
</script>

<template>
  <Head :title="title" />

  <div class="flex h-full flex-col">
    <div class="flex-initial">
      <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
        <div class="col-span-12">
          <div class="text-xl font-bold uppercase tracking-widest text-primary-400">MyApps</div>
          <div class="text-4xl font-bold text-gray-800">{{ title }}</div>
        </div>
        <div class="col-span-12">
          <Tabs :selected="tab" />
        </div>
      </div>
    </div>
    <div class="flex-auto overflow-auto">
      <slot />
    </div>
  </div>
</template>
