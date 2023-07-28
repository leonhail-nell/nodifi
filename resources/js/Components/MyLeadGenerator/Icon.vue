<script setup lang="ts">
import { IconType } from '@/Types/MyLeadGenerator/';
import { defineAsyncComponent, shallowRef, watch } from 'vue';

const props = withDefaults(
  defineProps<{
    icon: IconType;
    size?: number;
  }>(),
  {
    size: 24,
  }
);

// Only works as a relative import.
const icon = shallowRef(defineAsyncComponent(() => import(`../../../img/icon/myLeadGenerator/${props.icon}.svg`)));

watch(
  () => props.icon,
  async () => {
    icon.value = defineAsyncComponent(() => import(`../../../img/icon/myLeadGenerator/${props.icon}.svg`));
  }
);
</script>

<template>
  <div class="nd-coloured-icon flex justify-center">
    <Suspense>
      <component :key="icon" :is="icon" :width="props.size" :height="props.size" viewBox="0 0 50 50" />
    </Suspense>
  </div>
</template>
