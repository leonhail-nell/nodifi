import { OwnerAssignmentModal } from '@/Components/';
import Permissions from '@/Services/permissions';
import type { DynamicDialogCloseOptions } from 'primevue/dynamicdialogoptions';
import { useDialog } from 'primevue/usedialog';
import { computed } from 'vue';

export function useOwnerAssignmentModal(
  currentUser: App.Data.UserData,
  users: App.Data.UserListData[],
  onClose: (options: DynamicDialogCloseOptions) => void
) {
  const dialog = useDialog();

  const hasMultipleGroups = computed(() => {
    if (currentUser.groups && currentUser.groups.length > 1) {
      return true;
    }
    return false;
  });

  function open() {
    if (
      !Permissions.canSelectAppOwnerOthers(currentUser) &&
      Permissions.canSelectAppOwnerOwn(currentUser) &&
      !hasMultipleGroups.value
    ) {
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
        header: 'Select Application Details',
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
      onClose,
    });
  }

  return { open };
}
