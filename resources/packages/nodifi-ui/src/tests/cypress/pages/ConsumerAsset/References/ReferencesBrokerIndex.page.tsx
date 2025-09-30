import Add from '@mui/icons-material/Add';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferencesTable,
} from '../../../../../components';
import { Modal } from '../../../../../constants';
import { useApplicationType, useDeleteReference, useModal, useReferences } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { ApplicationFormNavigationButtonProps } from '../../../../../types';

type ReferencesBrokerIndexProps = {
  backButtonProps: ApplicationFormNavigationButtonProps;
  nextButtonProps?: ApplicationFormNavigationButtonProps;
};

export const ReferencesBrokerIndex = ({ backButtonProps, nextButtonProps }: ReferencesBrokerIndexProps) => {
  const { application } = useParams();
  const { isIndividualForBusiness } = useApplicationType();
  const { data: references, isLoading: isReferencesLoading } = useReferences(application);
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const [clickedReference, setClickedReference] =
    useState<App.ApplicationForms.References.Data.Responses.ReferenceData>();

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Reference',
        icon: Add,
        onClick: () => navigate(`./create`),
      },
    ];
  }, [navigate]);

  const handleEdit = useCallback(
    (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      navigate(`./${row.id}`);
    },
    [navigate]
  );

  const handleDelete = useCallback(
    (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      setClickedReference(row);
      open();
    },
    [open]
  );

  const handleDeleteMutation = useCallback(
    (row?: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      if (!application || !row?.id) return;

      deleteReference(
        { application, reference: row.id },
        {
          onSuccess: () => close(),
          onError: () => addNotification({ title: 'Failed to delete reference', severity: 'error' }),
        }
      );
    },
    [addNotification, application, close, deleteReference]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="References" actions={pageActions} />
      </PageHeader>

      <PageContent isLoading={isReferencesLoading}>
        <ReferencesTable references={references} onEdit={handleEdit} onDelete={handleDelete} />
      </PageContent>

      <DeleteDialog
        title="Delete Reference?"
        open={!!isOpen}
        description={`Are you sure you want to delete the reference ${clickedReference?.name} from the application?`}
        onDelete={() => handleDeleteMutation(clickedReference)}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageActions
        {...(isIndividualForBusiness &&
          nextButtonProps && {
            primaryAction: {
              text: nextButtonProps.label ?? 'Next',
              onClick: () => navigate(nextButtonProps.to),
            },
          })}
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
