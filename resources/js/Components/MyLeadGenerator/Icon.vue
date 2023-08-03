<script setup lang="ts">
import { IconType } from '@/Types/MyLeadGenerator/';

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

function resolveSvg() {
  const imported = icons[`../../../img/icon/myLeadGenerator/${props.icon.valueOf()}.svg`] as {
    default: string;
  };

  return imported.default;
}
</script>

<template>
  <div class="nd-coloured-icon flex justify-center">
    <Suspense>
      <div v-html="resolveSvg()"></div>
    </Suspense>
  </div>
</template>
