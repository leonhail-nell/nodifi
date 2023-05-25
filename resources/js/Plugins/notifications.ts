import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/vue3';
import { NodAlert } from '@positivegroup/nodifi-component-library';
import { nextTick } from 'process';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';

const toast = useToast();

export const notifications = () => {
  function displayToast(type: App.Enums.NotificationType, title: string, message: string) {
    toast({
      component: NodAlert,
      props: {
        status: type,
        title: title,
        subtitle: message,
      },
    });
  }

  nextTick(() => {
    const { notification } = useSharedData();

    if (notification) {
      displayToast(notification.type, notification.title, notification.message);
    }
  });

  router.on('finish', () => {
    const { notification } = useSharedData();

    if (notification && notification.type) {
      displayToast(notification.type, notification.title, notification.message);
    }
  });
};
