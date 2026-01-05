import Add from '@mui/icons-material/Add';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  DeleteDialog,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  ReferencesTable,
  useApplicationType,
  useDeleteReference,
  useModal,
  useNotifications,
  useReferences,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router';

const ReferencesBrokerIndex = () => {
  const { application } = useParams();
  const { isIndividualForBusiness, isBusiness } = useApplicationType();
  const { data: references, isLoading: isReferencesLoading } = useReferences(application);
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const [clickedReference, setClickedReference] =
    useState<App.ApplicationForms.References.Data.Responses.ReferenceData>();

  const navigate = useNavigate();

  const { back, next, create } = useMemo(() => {
    if (isBusiness) {
      return {
        back: paths.applications.application.business.entityStructure.href(application),
        create: paths.applications.application.business.references.create.href(application),
      };
    }

    return {
      back: paths.applications.application.individual.expenses.href(application),
      next: paths.applications.application.individual.guarantor.href(application),
      create: paths.applications.application.individual.references.create.href(application),
    };
  }, [isBusiness, application]);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Reference',
        startIcon: Add,
        onClick: () => navigate(create),
      },
    ];
  }, [navigate, create]);

  const handleEdit = useCallback(
    (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      if (isBusiness) {
        return navigate(paths.applications.application.business.references.reference.href(application, row.id));
      }

      return navigate(paths.applications.application.individual.references.reference.href(application, row.id));
    },
    [navigate, application, isBusiness]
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="References" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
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
          next && {
            primaryAction: {
              text: 'Next',
              onClick: () => navigate(next),
            },
          })}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(back),
        }}
      />
    </PageContainer>
  );
};

export default ReferencesBrokerIndex;
