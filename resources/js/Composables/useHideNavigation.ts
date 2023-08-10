import { ScreenSize } from '@/Constants';
import { useWindowSize } from '@vueuse/core';
import { watchEffect } from 'vue';
import { useSidebarOpen } from './useSidebarOpen';

export function useHideNavigation() {
  const { sidebarOpen } = useSidebarOpen();
  const { width } = useWindowSize();
  watchEffect(() => {
    if (width.value < ScreenSize.LG) {
      sidebarOpen.value = false;
    }
  });
  return { sidebarOpen };
}
