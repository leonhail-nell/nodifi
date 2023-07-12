import DefaultGroupModal from '@/Components/DefaultGroupModal.vue';
import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { useDialog } from 'primevue/usedialog';

export function useDefaultGroupModal() {
  const dialog = useDialog();
  const { user } = useSharedData();

  if (user.groups.length === 1 && user.groups[0]) {
    router.put(
      route('inertia.settings.user.default-group.update'),
      {
        default_group_id: user.groups[0].id,
        with_notification: false,
      },
      {
        onSuccess: () => location.reload(),
      }
    );
  }

  dialog.open(DefaultGroupModal, {
    data: {},
    props: {
      header: 'Select Default Group',
      style: {
        width: '30vw',
      },
      breakpoints: {
        '960px': '40vw',
        '640px': '60vw',
      },
      modal: true,
      draggable: false,
      closable: false,
    },
    onClose: () => location.reload(),
  });

  return;
}
