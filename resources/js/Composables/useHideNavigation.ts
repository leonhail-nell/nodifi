import { useWindowSize } from '@vueuse/core';
import type { Ref } from 'vue';
import { watchEffect } from 'vue';

const SCREEN_SIZE = {
  SM: 640,
  MD: 768,
  LG: 1024,
  XL: 1280,
  TWO_XL: 1536,
};

export function useHideNavigation(isOpen: Ref<boolean>) {
  const { width } = useWindowSize();
  watchEffect(() => {
    if (width.value < SCREEN_SIZE.LG) {
      isOpen.value = false;
    }
  });
}
