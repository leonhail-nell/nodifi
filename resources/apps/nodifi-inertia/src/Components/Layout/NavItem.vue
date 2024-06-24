<script setup lang="ts">
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import { ChevronDownIcon } from '@heroicons/vue/20/solid';
import { isBoolean } from 'lodash';
import { usePrimeVue } from 'primevue/config';
import { default as vRipple } from 'primevue/ripple';

defineProps<{
  // Any type until we can use generics
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  item: any;
  selected: string | null;
}>();

const emits = defineEmits<{
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  (e: 'clicked', item: any): void;
}>();

const $primevue = usePrimeVue();
defineExpose({
  $primevue,
});
</script>

<template>
  <li v-if="!item.children.length" @click="emits('clicked', item)">
    <component
      :is="item.linkElement"
      :class="[
        'p-ripple group flex w-full items-center gap-x-3 rounded-md p-3 text-base text-sidebar-text-500 transition-all',
        'hover:bg-sidebar-100',
        selected === item.id ? 'bg-sidebar-200' : '',
      ]"
      :href="item.href"
      v-ripple
    >
      <component
        :class="['h-6 w-6 shrink-0 text-sidebar-text-500 opacity-50']"
        :is="item.icon"
        v-if="item.icon"
      ></component>
      <span class="text-sm font-medium">{{ item.label }}</span>
    </component>
  </li>

  <Disclosure v-else v-slot="{ open }" :default-open="true">
    <DisclosureButton
      :class="[
        'p-ripple group flex w-full items-center gap-x-3 rounded-md px-3 py-2 text-left text-base text-sidebar-text-500 transition-all',
        'hover:hover:bg-sidebar-100',
      ]"
      v-ripple
      as="div"
    >
      <component
        :class="['h-6 w-6 shrink-0 text-sidebar-text-500 opacity-50']"
        :is="item.icon"
        v-if="item.icon"
      ></component>
      <span class="flex-1 text-sm font-medium">{{ item.label }}</span>
      <ChevronDownIcon
        :class="['h-8 w-8 shrink-0 text-sidebar-text-500 opacity-30 transition-all', open ? '-rotate-180' : '']"
      />
    </DisclosureButton>

    <Transition
      enter-from-class="max-h-0"
      enter-to-class="max-h-80"
      enter-active-class="transition-all duration-500 ease-out"
      leave-active-class="transition-all duration-500 ease-out"
      leave-from-class="max-h-80"
      leave-to-class="max-h-0"
    >
      <DisclosurePanel class="ml-4 space-y-1 overflow-hidden transition-all">
        <NavItem
          :selected="selected"
          @clicked="(clickedNode) => emits('clicked', clickedNode)"
          v-for="child in item.children"
          :item="child"
          :key="child.href"
          :link-element="item.linkElement"
          v-show="isBoolean(child.visible) ? child.visible : true"
        />
      </DisclosurePanel>
    </Transition>
  </Disclosure>
</template>
