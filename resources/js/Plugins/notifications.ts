import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/vue3';
import { nextTick } from 'process';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';

const toast = useToast();

export const notifications = () => {
  nextTick(() => {
    const { notification } = useSharedData();

    if (notification.type) {
      toast(notification.message, {
        type: notification.type,
      });
    }
  });

  router.on('finish', () => {
    const { notification } = useSharedData();

    if (notification.type) {
      toast(notification.message, {
        type: notification.type,
      });
    }
  });
};
