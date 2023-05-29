<script lang="ts" setup>
import { HomeIcon } from '@heroicons/vue/24/solid';
import Button from 'primevue/button';
import type { FunctionalComponent } from 'vue';

withDefaults(
  defineProps<{
    title?: string;
    description?: string;
    primaryText?: string;
    icon?: FunctionalComponent;
    secondaryText?: string;
    secondaryIcon?: FunctionalComponent;
  }>(),
  {
    title: 'Run a quote',
    primaryText: 'Go Now',
    description: 'Consumer secured and Commercial secured',
    secondaryText: undefined,
    secondaryIcon: undefined,
    verticalButtons: false,
    icon: HomeIcon,
  }
);

defineEmits<{
  (e: 'primary-button-clicked'): void;
  (e: 'secondary-button-clicked'): void;
}>();
</script>

<template>
  <div
    class="group relative mt-7 min-h-64 min-w-72 cursor-pointer rounded-xl bg-white px-6 pb-6 pt-8 text-white shadow-md transition-all"
  >
    <div class="flex h-full select-none flex-col">
      <div class="p-4">
        <h3 class="text-2xl font-bold tracking-wide text-gray-800">{{ title }}</h3>
        <p class="text-md mt-2 font-light text-gray-600">{{ description }}</p>
      </div>
      <div class="relative mt-auto flex flex-wrap justify-end gap-x-2 gap-y-2">
        <Button
          v-if="secondaryText"
          @click="$emit('secondary-button-clicked')"
          rounded
          :label="secondaryText"
          severity="secondary"
          size="small"
          text
          outlined
          :pt="{
            root: {
              class: '!bg-white hover:!bg-gray-200',
            },
          }"
          ><template #icon>
            <component class="mr-2 h-5 w-5" :is="secondaryIcon" v-if="secondaryIcon"></component></template
        ></Button>
        <Button
          :label="primaryText"
          severity="primary"
          rounded
          raised
          size="small"
          @click="$emit('primary-button-clicked')"
        />
      </div>
    </div>

    <div
      class="absolute -top-7 left-6 flex items-center justify-center rounded-xl bg-secondary-500 p-3 transition-all duration-300 ease-in-out group-hover:-top-8"
    >
      <component class="h-8 w-8 text-white" :is="icon" v-if="icon"></component>
    </div>
  </div>
</template>
