<script setup lang="ts">
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import { ChevronDownIcon } from '@heroicons/vue/20/solid';
import { Link } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { usePrimeVue } from 'primevue/config';
import { default as vRipple } from 'primevue/ripple';
import { computed } from 'vue';

const props = defineProps<{
  // Any type until we can use generics
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  item: any;
  selected: string | null;
}>();

const emits = defineEmits<{
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  (e: 'clicked', item: any): void;
}>();

const hasActiveChild = computed(() => {
  function hasActiveItem(items: unknown): boolean | undefined {
    if (!Array.isArray(items)) return undefined;
    return items.some((item: unknown) => {
      if (typeof item === 'object' && item && 'children' in item) {
        if ('active' in item) {
          return item.active || hasActiveItem(item.children);
        }
      }
      return undefined;
    });
  }

  return hasActiveItem(props.item.children);
});

const $primevue = usePrimeVue();
defineExpose({
  $primevue,
});
</script>

<template>
  <li v-if="!item.children.length" @click="emits('clicked', item)">
    <Link
      :class="[
        'p-ripple group flex w-full items-center gap-x-3 rounded-l-md px-2 py-2 text-sm transition-all',
        'hover:bg-gray-200 hover:text-primary-500',
        selected === item.id ? 'bg-gray-200 text-gray-800' : 'font-normal text-gray-600',
      ]"
      :href="item.href === '#' ? '#' : route(item.href)"
      v-ripple
    >
      <component
        :class="[
          ' h-5 w-5 shrink-0 group-hover:text-primary-500',
          selected === item.id ? 'text-gray-600' : 'text-gray-400',
        ]"
        :is="item.icon"
        v-if="item.icon"
      ></component>
      <span>{{ item.label }}</span>
    </Link>
  </li>

  <Disclosure v-else v-slot="{ open }" :default-open="hasActiveChild">
    <DisclosureButton
      :class="[
        'p-ripple group flex w-full items-center gap-x-3 rounded-md py-2 pl-2 pr-4 text-left text-sm transition-all',
        'hover:bg-gray-200 hover:text-primary-500',
        open ? ' text-gray-800' : 'font-normal text-gray-600',
      ]"
      v-ripple
      as="div"
    >
      <component
        :class="['h-5 w-5 shrink-0 group-hover:text-primary-500', open ? 'text-gray-600' : 'text-gray-400']"
        :is="item.icon"
        v-if="item.icon"
      ></component>
      <span class="flex-1">{{ item.label }}</span>
      <ChevronDownIcon
        :class="['h-6 w-6 shrink-0 transition-all', open ? '-rotate-180 text-gray-600' : 'text-gray-400']"
      />
    </DisclosureButton>

    <Transition
      enter-from-class="max-h-0"
      enter-to-class="max-h-[300px]"
      enter-active-class="transition-all duration-500 ease-out"
      leave-active-class="transition-all duration-500 ease-out"
      leave-from-class="max-h-[300px]"
      leave-to-class="max-h-0"
    >
      <DisclosurePanel class="ml-4 space-y-1 overflow-hidden transition-all">
        <NavItem
          :selected="selected"
          @clicked="(clickedNode) => emits('clicked', clickedNode)"
          v-for="child in item.children"
          :item="child"
          :key="child.href"
        />
      </DisclosurePanel>
    </Transition>
  </Disclosure>
</template>
