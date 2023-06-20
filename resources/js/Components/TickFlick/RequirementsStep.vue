<script setup lang="ts">
import { CheckCircleIcon, XCircleIcon } from '@heroicons/vue/24/solid';

export type Requirement = {
  id: string;
  label: string;
};

const props = defineProps<{ requirements: Requirement[]; acceptedRequirements: Requirement[] }>();

const emits = defineEmits<{
  (e: 'update:acceptedRequirements', value: Requirement[]): void;
}>();

function onClick(event: Requirement) {
  if (props.acceptedRequirements.includes(event)) {
    emits(
      'update:acceptedRequirements',
      props.acceptedRequirements.filter((r) => r.id !== event.id)
    );
  } else {
    emits('update:acceptedRequirements', [...props.acceptedRequirements, event]);
  }
}
</script>

<template>
  <div class="flex h-full items-center">
    <div>
      <div class="my-4 text-lg font-semibold">
        Please answer the following questions to proceed with the Tick n Flick process
      </div>
      <div
        v-for="requirement of requirements"
        :key="requirement.id"
        class="align-items-center mb-4 flex max-w-2xl rounded-md border border-primary-500/20 p-6"
        :class="[acceptedRequirements.includes(requirement) ? 'shadow-md' : 'text-gray-600']"
        @click="onClick(requirement)"
      >
        <div
          class="mr-2 shrink-0 transition-colors duration-300"
          :class="[acceptedRequirements.includes(requirement) ? 'text-green-500' : 'text-gray-300']"
        >
          <component
            class="h-14 w-14"
            :is="acceptedRequirements.includes(requirement) ? CheckCircleIcon : XCircleIcon"
          />
        </div>
        <div class="flex items-center">
          <label class="cursor-pointer" :for="requirement.id">{{ requirement.label }}</label>
        </div>
      </div>
    </div>
  </div>
</template>
