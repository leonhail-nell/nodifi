<script setup lang="ts">
import { EnumsScenariosScenarioType, type TypeOfEnumsScenariosScenarioType } from '@/Types';
import { ArrowRightIcon, BanknotesIcon, BriefcaseIcon } from '@heroicons/vue/24/outline';

defineEmits<{
  (e: 'completed', type: TypeOfEnumsScenariosScenarioType): void;
}>();
</script>

<template>
  <div class="grid grid-cols-1 justify-items-center gap-6 p-6 sm:grid-cols-2">
    <div
      id="createScenarioConsumerButton"
      class="group flex h-60 w-60 cursor-pointer flex-col rounded-xl bg-primary-500 p-6 font-bold tracking-wider text-white transition-all"
      @click="$emit('completed', EnumsScenariosScenarioType.Consumer)"
    >
      <div class="flex text-lg font-normal tracking-wider">
        <BanknotesIcon class="mr-1 inline h-6 w-6" />
        Consumer Scenario
      </div>
      <div class="mt-1 border-b border-white"></div>
      <div class="mt-auto flex flex-row-reverse font-light">
        <ArrowRightIcon class="ml-2 h-6 w-6 transition-all group-hover:translate-x-1" />
        <div>Select</div>
      </div>
    </div>

    <div
      id="createScenarioCommercialButton"
      class="group flex h-60 w-60 cursor-pointer flex-col rounded-xl bg-primary-500 p-6 font-bold tracking-wider text-white transition-all"
      @click="$emit('completed', EnumsScenariosScenarioType.Commercial)"
    >
      <div class="flex text-lg font-normal tracking-wider">
        <BriefcaseIcon class="mr-1 inline h-6 w-6" />
        Commercial Scenario
      </div>
      <div class="mt-1 border-b border-white"></div>
      <div class="mt-auto flex flex-row-reverse font-light">
        <ArrowRightIcon class="ml-2 h-6 w-6 transition-all group-hover:translate-x-1" />
        <div>Select</div>
      </div>
    </div>
  </div>
</template>
