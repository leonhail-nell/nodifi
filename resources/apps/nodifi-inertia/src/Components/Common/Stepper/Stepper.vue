<script setup lang="ts">
import { StepperSymbol, type StepperAnimation } from '@/Components';
import { computed, provide, ref, watch } from 'vue';

const props = defineProps<{
  step: number;
}>();

const isReversed = ref(false);
const rootRef = ref();
const transitionCount = ref(0);
const transitionHeight = ref<string | undefined>(undefined);

const transition = computed<StepperAnimation>(() => {
  const direction = isReversed.value ? '-reverse' : '';
  return `stepper-x${direction}-transition`;
});

const steps = ref<string[]>([]);

const activeIndex = computed(() => {
  return props.step;
});

watch(activeIndex, (newVal, oldVal) => {
  const stepsLength = steps.value.length;
  const lastIndex = stepsLength - 1;

  if (stepsLength <= 2) {
    isReversed.value = newVal < oldVal;
  } else if (newVal === lastIndex && oldVal === 0) {
    isReversed.value = true;
  } else if (newVal === 0 && oldVal === lastIndex) {
    isReversed.value = false;
  } else {
    isReversed.value = newVal < oldVal;
  }
});

function register(id: string) {
  steps.value.push(id);
}

function unregister(id: string) {
  const index = steps.value.findIndex((item) => item === id);
  steps.value.splice(index, 1);
}

function isActive(id: string) {
  return activeIndex.value === steps.value.indexOf(id);
}

provide(StepperSymbol, {
  transition,
  isReversed,
  transitionCount,
  transitionHeight,
  rootRef,
  register,
  unregister,
  steps,
  isActive,
});
</script>

<template>
  <div ref="rootRef" class="h-full w-full overflow-hidden">
    <div
      class="relative flex h-full w-full flex-col"
      :style="{
        height: transitionHeight,
        transition: '0.3s cubic-bezier(0.25, 0.8, 0.5, 1)',
      }"
    >
      <div class="flex w-full grow items-center justify-center self-start">
        <slot></slot>
      </div>
    </div>
  </div>
</template>
