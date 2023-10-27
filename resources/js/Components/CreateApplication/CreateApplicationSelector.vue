<script setup lang="ts">
import { RadioButtonSelection } from '@/Components';
import { computed } from 'vue';

export type Option = {
  value: string | boolean;
  display: string;
  disable?: boolean;
  hide?: boolean;
};

const props = defineProps<{
  modelValue?: Option;
  options: Option[];
}>();

const selected = computed(() => props.modelValue?.value);

const handleChange = (value: string | boolean) => {
  emits(
    'onChanged',
    props.options.find((option) => option.value === value)
  );
};

const emits = defineEmits<{
  (e: 'onChanged', option: Option | undefined): void;
}>();
</script>

<template>
  <div class="grid grid-cols-1 gap-x-5 gap-y-3 md:grid-cols-2">
    <RadioButtonSelection
      v-for="option in options"
      :key="option.display"
      class="min-h-12 min-w-80"
      :model-value="selected"
      :value="option.value"
      :display="option.display"
      :disable="option.disable"
      :hide="option.hide"
      @update:model-value="handleChange"
    />
  </div>
</template>
