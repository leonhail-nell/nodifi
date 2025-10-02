<script setup lang="ts">
  import { RadioButtonSelection } from '@/Components/Common';
  import { type TypeOfEnumsScenariosScenarioType } from '@nodifi/types';

  const scenariosTypeList: TypeOfEnumsScenariosScenarioType[] = ['Consumer', 'Commercial'];

  defineProps<{
    modelValue?: TypeOfEnumsScenariosScenarioType;
  }>();

  defineEmits<{
    (e: 'update:modelValue', type: TypeOfEnumsScenariosScenarioType): void;
  }>();
</script>

<template>
  <div class="grid grid-cols-1 gap-x-5 gap-y-3 md:grid-cols-2">
    <RadioButtonSelection
      v-for="option in scenariosTypeList"
      :key="option"
      class="min-h-12 min-w-80"
      :model-value="modelValue"
      :value="option"
      :display="option"
      @update:model-value="$emit('update:modelValue', option)"
    />
  </div>
</template>
