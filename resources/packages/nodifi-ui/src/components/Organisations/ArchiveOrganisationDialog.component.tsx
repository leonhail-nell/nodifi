import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo } from 'react';
import { Modal } from '../../constants';
import { useArchiveOrganisation, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface ArchiveOrganisationDialogProps {
  organisation?:
    | App.Crm.Organisations.Data.Responses.OrganisationRowData
    | App.Crm.Organisations.Data.Responses.OrganisationData;
}

export const ArchiveOrganisationDialog = ({ organisation }: ArchiveOrganisationDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveOrganisationDialog);

  const { addNotification } = useNotifications();
  const { mutate: archiveOrganisation } = useArchiveOrganisation();

  const archivedText = useMemo(
    () => t('archiveText', { ns: 'newCrm', context: String(organisation?.isArchived) }),
    [organisation?.isArchived]
  );

  const organisationName = useMemo(
    () => (organisation ? ('name' in organisation ? organisation.name : organisation.displayName) : ''),
    [organisation]
  );

  const handleClickArchive = useCallback(() => {
    if (!organisation) {
      console.error('No organisation provided');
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
            title: `${organisationName} ${archivedText.toLowerCase()}d successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${archivedText} ${organisationName}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [organisation, archiveOrganisation, close, addNotification, archivedText, organisationName]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={`${archivedText} Organisation?`}
      primaryAction={{
        text: archivedText,
        onClick: handleClickArchive,
        buttonProps: {
          variant: 'text',
          color: 'warning',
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
          Are you sure you want to {organisation?.isArchived ? 'un-archive' : 'archive'} {organisationName}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
