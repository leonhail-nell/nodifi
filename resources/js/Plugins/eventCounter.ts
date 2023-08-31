import { router } from '@inertiajs/core';
import { nextTick } from 'vue';

window.inertiaEventCounter = {
  routerFinish: 0,
};

export default {
  install: async () => {
    nextTick(() => {
      router.on('finish', () => {
        window.inertiaEventCounter.routerFinish++;
      });
    });
  },
};
