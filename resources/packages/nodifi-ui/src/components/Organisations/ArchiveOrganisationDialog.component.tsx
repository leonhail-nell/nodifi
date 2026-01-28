import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo } from 'react';
import { Modal } from '../../constants';
import { useArchiveOrganisation, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface ArchiveOrganisationDialogProps {
  organisation?: App.Crm.Organisations.Data.Responses.OrganisationRowData;
}

export const ArchiveOrganisationDialog = ({ organisation }: ArchiveOrganisationDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveOrganisationDialog);

  const { addNotification } = useNotifications();
  const { mutate: archiveOrganisation } = useArchiveOrganisation();

  const archivedText = useMemo(
    () => t('archiveText', { ns: 'newCrm', context: String(organisation?.isArchived) }),
    [organisation?.isArchived]
  );

  const handleClickArchive = useCallback(() => {
    if (!organisation) {
      return;
    }

    archiveOrganisation(
      {
        organisationId: organisation.id,
        isArchived: organisation.isArchived,
      },
      {
        onSuccess: () => {
          addNotification({
            title: `${organisation.name} ${archivedText} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${archivedText} ${organisation.name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [organisation, archiveOrganisation, close, addNotification, archivedText]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={'Archive Organisation?'}
      primaryAction={{
        text: archivedText,
        onClick: handleClickArchive,
        buttonProps: {
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
    >
      <Stack spacing={2}>
        <Typography>
          Are you sure you want to {archivedText} {organisation?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
