import { OwnerAssignmentModal } from '@/Components';
import Permissions from '@/Services/permissions';
import { type DynamicDialogOptions } from 'primevue/dynamicdialogoptions';
import { useDialog } from 'primevue/usedialog';
import { ref } from 'vue';
import { useSharedData } from './useSharedData';

type SubmitData = {
  user: App.Data.UserListData;
  group: App.Data.Groups.GroupListData;
};

function canOnlyCreateApplicationsForSelf(user: App.Data.UserData): boolean {
  const hasMultipleGroups = user.groups && user.groups.length !== 1;

  return !Permissions.canSelectAppOwnerOthers(user) && Permissions.canSelectAppOwnerOwn(user) && !hasMultipleGroups;
}

function modalWasClosed(options?: DynamicDialogOptions): boolean {
  return options?.type === 'dialog-close' || !options?.data?.success || !options?.data.user || !options?.data.group;
}

export function useOwnerAssignmentModal() {
  const dialog = useDialog();
  const { user } = useSharedData();

  const onSubmitHandler = ref<(options: SubmitData) => void>(() => {
    // noop
  });

  function onSubmit(callback: (options: SubmitData) => void) {
    onSubmitHandler.value = callback;
  }

  function open() {
    if (canOnlyCreateApplicationsForSelf(user)) {
      onSubmitHandler.value({
        user,
        group: user.groups[0] as App.Data.Groups.GroupData,
      });

      return;
    }

    return dialog.open(OwnerAssignmentModal, {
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
        if (modalWasClosed(options)) {
          return;
        }

        onSubmitHandler.value({
          user: options?.data.user,
          group: options?.data.group,
        });
      },
    });
  }

  return { open, onSubmit };
}
