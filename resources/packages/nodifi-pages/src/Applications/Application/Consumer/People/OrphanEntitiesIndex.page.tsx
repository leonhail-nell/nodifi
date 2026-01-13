import { Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  DeleteDialog,
  Modal,
  NavigationBack,
  OrphanEntitiesTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useDeleteOrphanEntity,
  useModal,
  useNotifications,
  useOrphanEntities,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';

const OrphanEntitiesIndex = () => {
  const { application } = useValidatedParams('application');
  const { isBusiness, isCommercial } = useApplicationType();
  const { data: orphans, isLoading, isError } = useOrphanEntities(application);
  const { mutate: deleteOrphan } = useDeleteOrphanEntity();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const [selectedOrphan, setSelectedOrphan] = useState<App.ApplicationForms.RoleTree.Data.Responses.OrphanEntityData>();

  const backPath = useMemo(() => {
    if (isCommercial) {
      return paths.applications.application.commercial.discovery.href(application);
    }
    if (isBusiness) {
      return paths.applications.application.business.entityStructure.href(application);
    }
    return paths.applications.application.individual.people.href(application);
  }, [isBusiness, isCommercial, application]);

  const handleDelete = useCallback(
    (row: App.ApplicationForms.RoleTree.Data.Responses.OrphanEntityData) => {
      setSelectedOrphan(row);
      open();
    },
    [open]
  );

  const handleDeleteConfirm = useCallback(() => {
    if (!selectedOrphan?.id) return;

    deleteOrphan(
      { application, id: selectedOrphan.id },
      {
        onSuccess: () => {
          close();
          addNotification({ title: 'Orphan entity deleted successfully', severity: 'success' });
        },
        onError: () => {
          addNotification({ title: 'Failed to delete orphan entity', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, close, deleteOrphan, selectedOrphan?.id]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack to={backPath} />} title="Orphan Entities" />
      </PageHeader>

      <PageContent>
        <Stack spacing={3}>
          <Stack spacing={2}>
            <Typography>
              Orphan entities are people or businesses which were available on the application but have been removed and
              as such are un-used. You can re-add any of the entities by using the "Select Existing" option when adding
              a person or a business.
            </Typography>

            <Typography>Orphan entities can be fully removed from an application by deleting them here.</Typography>
          </Stack>

          <OrphanEntitiesTable orphans={orphans} onDelete={handleDelete} isLoading={isLoading} isError={isError} />
        </Stack>
      </PageContent>

      <DeleteDialog
        title="Delete Entity?"
        open={!!isOpen}
        onDelete={handleDeleteConfirm}
        onClose={() => close()}
        onCancel={() => close()}
      >
        <Stack spacing={4}>
          <Typography>
            Are you sure you want to delete this entity from the application? This action cannot be undone.
          </Typography>

          <Typography>All data associated with the entity will be removed. This action can not be reversed.</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};

export default OrphanEntitiesIndex;
