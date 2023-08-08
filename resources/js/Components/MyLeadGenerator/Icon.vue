<script setup lang="ts">
import type { IconType } from '@/Types/MyLeadGenerator/';

const icons = import.meta.glob('../../../img/icon/myLeadGenerator/*.svg', { eager: true });

const props = withDefaults(
  defineProps<{
    icon: IconType;
    size?: number;
  }>(),
  {
    size: 24,
  }
);

function resolveComponent() {
  const imported = icons[`../../../img/icon/myLeadGenerator/${props.icon.valueOf()}.svg`] as {
    default: string;
  };

  return imported.default;
}
</script>

<template>
  <div class="nd-coloured-icon flex justify-center">
    <Suspense>
      <component :key="icon" :is="resolveComponent()" :width="props.size" :height="props.size" viewBox="0 0 50 50" />
    </Suspense>
  </div>
</template>
