<script setup lang="ts">
import { IconType } from '@/Types/MyLeadGenerator/';

const icons = import.meta.glob('../../../img/icon/MyLeadGenerator/*.svg', { eager: true });

const props = withDefaults(
  defineProps<{
    icon: IconType;
    size?: number;
  }>(),
  {
    size: 24,
  }
);
</script>

<template>
  <div class="nd-coloured-icon flex justify-center">
    <Suspense>
      <component
        :key="icon"
        :is="icons[`../../../img/icon/MyLeadGenerator/${props.icon.valueOf()}.svg`]"
        :width="props.size"
        :height="props.size"
        viewBox="0 0 50 50"
      />
    </Suspense>
  </div>
</template>
