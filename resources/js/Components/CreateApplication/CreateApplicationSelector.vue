<script setup lang="ts" generic="T extends string | number">
import { camelCase } from 'lodash';
import Button from 'primevue/button';

export type Option = {
  value: string | boolean;
  display: string;
  disable?: boolean;
  hide?: boolean;
};

defineProps<{
  modelValue?: Option;
  options: Option[];
}>();

defineEmits<{
  (e: 'clicked', option: Option): void;
}>();
</script>

<template>
  <div class="flex flex-wrap gap-x-2 gap-y-2">
    <Button
      v-for="option in options"
      :id="camelCase(option.display)"
      :key="option.display"
      class="cursor-pointer rounded-md !border-0 px-4 py-3 !font-bold leading-5"
      :class="[modelValue?.value === option.value ? '!bg-primary-500 !text-white' : '!bg-primary-100 !text-black']"
      size="small"
      :label="option.display"
      @click="$emit('clicked', option)"
      :disabled="option.disable"
      v-show="!option.hide"
      rounded
    />
  </div>
</template>
