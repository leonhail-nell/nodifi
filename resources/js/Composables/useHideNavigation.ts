import { ScreenSize } from '@/Constants';
import { router } from '@inertiajs/vue3';
import { useWindowSize } from '@vueuse/core';
import { watchEffect } from 'vue';
import { useIsV2 } from './useIsV2';
import { useSidebarOpen } from './useSidebarOpen';

const hideNavigationOnPages = ['Applications/ApplicationPage', 'Applications/ConvertApplicationPage'];

export function useHideNavigation() {
  const { sidebarOpen } = useSidebarOpen();
  const { width } = useWindowSize();
  const { isV2 } = useIsV2();

  router.on('navigate', async (event) => {
    if (hideNavigationOnPages.includes(event.detail.page.component)) {
      sidebarOpen.value = false;
    }
  });

  watchEffect(() => {
    if (width.value < ScreenSize.LG) {
      sidebarOpen.value = false;
    }

    if (isV2.value) {
      sidebarOpen.value = false;
    }
  });

  return { sidebarOpen };
}
