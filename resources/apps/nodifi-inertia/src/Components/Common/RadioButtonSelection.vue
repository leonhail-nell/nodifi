<script setup lang="ts">
import { camelCase } from 'lodash';
import RadioButton from 'primevue/radiobutton';

const props = defineProps<{
  modelValue?: string | boolean;
  value: string | boolean;
  display?: string;
  disable?: boolean;
  hide?: boolean;
}>();

const updateSelected = (value: string | boolean) => {
  if (!props.disable) {
    emits('update:modelValue', value);
  }
};

const emits = defineEmits<{
  (e: 'update:modelValue', option: string | boolean): void;
}>();
</script>

<template>
  <div
    v-if="!hide"
    @click="updateSelected(value)"
    class="flex w-full justify-start rounded border-2 p-2 leading-5"
    :id="`${camelCase(display)}`"
    :class="{ 'border-primary-300': modelValue === value, 'cursor-pointer': !disable }"
  >
    <RadioButton
      :model-value="modelValue"
      @update:model-value="emits('update:modelValue', value)"
      :value="value"
      class="pt-1"
      :pt="{
        input: {
          class: '!bg-gray-200 !border-gray-200 !w-5 !h-5',
        },
        icon: {
          class: modelValue === value ? '!bg-primary-500 !h-3 !w-3' : '!h-3 !w-3',
        },
      }"
      :disabled="disable"
    />
    <label
      :for="display"
      class="break-all px-2 pt-1 text-sm"
      :class="!disable ? 'cursor-pointer font-semibold' : 'text-gray-300'"
      >{{ display }}</label
    >
  </div>
</template>
