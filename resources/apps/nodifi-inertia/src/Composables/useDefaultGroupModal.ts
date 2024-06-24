import { DefaultGroupModal } from '@/Components';
import { useSharedData } from '@/Composables';
import { router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { useDialog } from 'primevue/usedialog';

export function useDefaultGroupModal() {
  const dialog = useDialog();
  const { user } = useSharedData();

  function open() {
    if (user.groups && user.groups.length === 1 && user.groups[0]) {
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

      return;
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
  }

  return { open };
}
