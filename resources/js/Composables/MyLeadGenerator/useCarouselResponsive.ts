import { MaybeComputedElementRef, useElementSize } from '@vueuse/core';
import { ref, watchEffect } from 'vue';
import { useForceRerender } from './useForceRerender';

export function useCarouselResponsive(containerRef: MaybeComputedElementRef, defaultVisible: number) {
  const v = ref(defaultVisible);
  const { width } = useElementSize(containerRef);
  const { renderComponent, forceRerender } = useForceRerender();

  watchEffect(() => {
    if (width.value >= 1000) {
      forceRerender(v, 3);
    } else if (width.value < 1000 && width.value > 700) {
      forceRerender(v, 2);
    } else {
      forceRerender(v, 1);
    }
  });

  return { renderComponent, visible: v };
}
