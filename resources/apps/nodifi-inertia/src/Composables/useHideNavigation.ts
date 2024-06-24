import { ScreenSize } from '@/Constants';
import { router } from '@inertiajs/vue3';
import { useWindowSize } from '@vueuse/core';
import { watchEffect } from 'vue';
import { useSidebarOpen } from './useSidebarOpen';

const hideNavigationOnPages = ['Applications/ApplicationPage', 'Applications/ConvertApplicationPage'];

export function useHideNavigation() {
  const { sidebarOpen } = useSidebarOpen();
  const { width } = useWindowSize();

  router.on('navigate', async (event) => {
    if (hideNavigationOnPages.includes(event.detail.page.component)) {
      sidebarOpen.value = false;
    }
  });

  watchEffect(() => {
    if (width.value < ScreenSize.LG) {
      sidebarOpen.value = false;
    }
  });

  return { sidebarOpen };
}
