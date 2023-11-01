<script setup lang="ts">
import { StepperSymbol } from '@/Components';
import { injectStrict } from '@/Services/util';
import { v4 as uuidv4 } from 'uuid';
import { nextTick, onMounted, onUnmounted, ref } from 'vue';

const id = uuidv4();

const stepper = injectStrict(StepperSymbol);

const isTransitioning = ref(false);

// Used for cancelled transitions
function onAfterTransition() {
  if (!isTransitioning.value || !stepper) {
    return;
  }

  isTransitioning.value = false;

  if (stepper.transitionCount.value > 0) {
    stepper.transitionCount.value -= 1;

    if (stepper.transitionCount.value === 0) {
      stepper.transitionHeight.value = undefined;
    }
  }
}

function onBeforeTransition() {
  if (isTransitioning.value || !stepper) {
    return;
  }

  isTransitioning.value = true;

  if (stepper.transitionCount.value === 0) {
    stepper.transitionHeight.value = `${stepper.rootRef.value?.clientHeight}px`;
  }

  stepper.transitionCount.value += 1;
}

function onEnterTransition(el: Element) {
  if (!isTransitioning.value) {
    return;
  }

  nextTick(() => {
    if (!isTransitioning.value || !stepper) {
      return;
    }
    stepper.transitionHeight.value = `${el.clientHeight}px`;
  });
}

onMounted(() => {
  stepper.register(id);
});

onUnmounted(() => {
  stepper.unregister(id);
});
</script>

<template>
  <Transition
    v-show="stepper.isActive(id)"
    :name="stepper.transition.value"
    @before-enter="onBeforeTransition"
    @after-enter="onAfterTransition"
    @enter-cancelled="onAfterTransition"
    @before-leave="onBeforeTransition"
    @after-leave="onAfterTransition"
    @leave-cancelled="onAfterTransition"
    @enter="onEnterTransition"
  >
    <div v-show="stepper.isActive(id)" class="flex h-full w-full grow items-center justify-center self-start">
      <slot></slot>
    </div>
  </Transition>
</template>

<style>
.stepper-x-transition-enter-active,
.stepper-x-transition-leave-active,
.stepper-x-reverse-transition-enter-active,
.stepper-x-reverse-transition-leave-active {
  transition: 0.3s cubic-bezier(0.25, 0.8, 0.5, 1);
}
.stepper-x-transition-leave-from,
.stepper-x-transition-leave-to,
.stepper-x-reverse-transition-leave-from,
.stepper-x-reverse-transition-leave-to {
  position: absolute !important;
  top: 0;
  width: 100%;
}
.stepper-x-transition-enter-from {
  transform: translateX(100%);
}
.stepper-x-transition-leave-to {
  transform: translateX(-100%);
}
.stepper-x-reverse-transition-enter-from {
  transform: translateX(-100%);
}
.stepper-x-reverse-transition-leave-to {
  transform: translateX(100%);
}
</style>
