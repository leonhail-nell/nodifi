import { router } from '@inertiajs/core';
import { nextTick, onUnmounted } from 'vue';

window.inertiaEventCounter = {
  routerFinish: 0,
};

export default {
  install: async () => {
    nextTick(() => {
      const removeListener = router.on('finish', () => {
        window.inertiaEventCounter.routerFinish++;
      });

      onUnmounted(() => {
        removeListener();
      });
    });
  },
};
