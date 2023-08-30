import { OwnerAssignmentModal } from '@/Components';
import Permissions from '@/Services/permissions';
import type { DynamicDialogCloseOptions } from 'primevue/dynamicdialogoptions';
import { useDialog } from 'primevue/usedialog';
import { computed, ref } from 'vue';

export function useOwnerAssignmentModal(
  currentUser: App.Data.UserData,
  users: App.Data.UserListData[],
  onClose?: (options: DynamicDialogCloseOptions) => void
) {
  const dialog = useDialog();

  const onSubmitHandler = ref<(options: { group: App.Data.Groups.GroupData; user: App.Data.UserData }) => void>(() => {
    // noop
  });

  const hasMultipleGroups = computed(() => {
    if (currentUser.groups && currentUser.groups.length > 1) {
      return true;
    }
    return false;
  });

  function onSubmit(callback: (options: { group: App.Data.Groups.GroupData; user: App.Data.UserData }) => void) {
    onSubmitHandler.value = callback;
  }

  function open() {
    if (
      !Permissions.canSelectAppOwnerOthers(currentUser) &&
      Permissions.canSelectAppOwnerOwn(currentUser) &&
      !hasMultipleGroups.value
    ) {
      onSubmitHandler.value({
        group: currentUser.groups[0] as App.Data.Groups.GroupData,
        user: currentUser,
      });

      onClose &&
        onClose({
          data: {
            // A user always has a group
            group: currentUser.groups[0] as App.Data.Groups.GroupData,
            success: true,
            user: currentUser,
          },
          type: 'config-close',
        });
      return;
    }

    return dialog.open(OwnerAssignmentModal, {
      data: {
        users,
        user: currentUser,
      },
      props: {
        header: 'Select Owner and Group',
        style: {
          width: '50vw',
        },
        breakpoints: {
          '960px': '75vw',
          '640px': '90vw',
        },
        modal: true,
        draggable: false,
        closable: false,
      },
      onClose: (options) => {
        options && onClose && onClose(options);

        if (
          options?.type === 'dialog-close' ||
          !options?.data?.success ||
          !options?.data.user ||
          !options?.data.group
        ) {
          return;
        }

        onSubmitHandler.value({
          group: options?.data.group,
          user: options?.data.user,
        });
      },
    });
  }

  return { open, onSubmit };
}
