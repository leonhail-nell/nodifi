import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/vue3';
import { NodAlert } from '@positivegroup/nodifi-component-library';
import { nextTick } from 'process';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';

const toast = useToast();

export const notifications = () => {
  nextTick(() => {
    const { notification } = useSharedData();

    if (notification) {
      toast({
        component: NodAlert,
        props: {
          status: notification.type,
          title: notification.title,
          subtitle: notification.message,
        },
      });
    }
  });

  router.on('finish', () => {
    const { notification } = useSharedData();

    if (notification.type) {
      toast({
        component: NodAlert,
        props: {
          status: notification.type,
          title: notification.title,
          subtitle: notification.message,
        },
      });
    }
  });
};
