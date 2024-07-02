<script setup lang="ts">
import { type NavItemType } from '@/Layouts';
import { usePrimeVue } from 'primevue/config';

defineProps<{
  item: NavItemType;
  selected: string | null;
}>();

const emits = defineEmits<{
  (e: 'clicked', item: NavItemType): void;
}>();

const $primevue = usePrimeVue();

defineExpose({
  $primevue,
});
</script>

<template>
  <li @click="emits('clicked', item)">
    <component
      :is="item.linkElement"
      :class="[
        'group flex w-full items-center gap-x-3 rounded-md p-3 text-base transition-all',
        'hover:bg-afx-tertiary hover:text-black',
        selected === item.id ? 'bg-afx-primary text-black' : 'text-white',
      ]"
      :href="item.href"
    >
      <component :class="['h-6 w-6 shrink-0']" :is="item.icon" v-if="item.icon" />
      <span class="text-sm font-medium">{{ item.label }}</span>
    </component>
  </li>
</template>
