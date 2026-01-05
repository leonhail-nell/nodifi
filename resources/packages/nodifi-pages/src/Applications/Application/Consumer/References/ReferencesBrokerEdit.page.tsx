import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  DeleteDialog,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
  ReferenceEditorSchemaType,
  ReferencesBrokerEditFormDefaults,
  referenceEditorFormSchema,
  useApplicationType,
  useDeleteReference,
  useModal,
  useNotifications,
  useReference,
  useUpdateReference,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const ReferencesBrokerEdit = () => {
  const { application, reference: referenceId } = useParams();
  const { isBusiness } = useApplicationType();
  const { data: reference, isSuccess: isReferenceSuccess } = useReference(application, referenceId);
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();
  const { mutate: updateReference, isPending: updateReferenceIsLoading } = useUpdateReference();

  const methods = useForm<ReferenceEditorSchemaType>({
    resolver: zodResolver(referenceEditorFormSchema),
    defaultValues: ReferencesBrokerEditFormDefaults,
    ...(isReferenceSuccess && { values: reference }),
    mode: 'onBlur',
  });

  const { back, create } = useMemo(() => {
    if (isBusiness) {
      return {
        back: paths.applications.application.business.references.href(application),
        create: paths.applications.application.business.references.create.href(application),
      };
    }

    return {
      back: paths.applications.application.individual.references.href(application),
      create: paths.applications.application.individual.references.create.href(application),
    };
  }, [isBusiness, application]);

  const handleDelete = useCallback(() => {
    if (!application || !referenceId) return;

    deleteReference(
      { application, reference: referenceId },
      {
        onSuccess: () => {
          close();
          navigate(back);
        },
        onError: () =>
          addNotification({
            title: 'Failed to delete reference',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, application, close, deleteReference, navigate, referenceId, back]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !referenceId) return;

      methods.handleSubmit(
        (data) => {
          updateReference(
            { application, reference: referenceId, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully reference updated', severity: 'success' });

                if (resetForm) {
                  navigate(create);
                } else {
                  navigate(back);
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to update reference',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [application, referenceId, methods, updateReference, navigate, addNotification, create, back]
  );

  const pageTitle = useMemo(
    () => (reference?.kindId ? `Edit ${t(reference.kindId, { ns: 'kinds' })} Reference` : 'Edit Reference'),
    [reference?.kindId]
  );

  if (!isReferenceSuccess || !reference) {
    return <></>;
  }

  return (
    <>
      <DeleteDialog
        title="Delete Reference?"
        open={!!isOpen}
        description={`Are you sure you want to delete the reference ${reference.name} from the application?`}
        onDelete={handleDelete}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageContainer size="sm" disableGutters={false}>
        <PageHeader>
          <PageTitle startAdornment={<NavigationBack label="References" to={back} />} title={pageTitle} />
        </PageHeader>

        <PageContent>
          <FormProvider {...methods}>
            <ReferenceEditor referenceBaseType={reference.kindId} />
          </FormProvider>
        </PageContent>

        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: () => handleSave({ resetForm: false }),
            buttonProps: {
              loading: updateReferenceIsLoading,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate(back),
          }}
          tertiaryAction={{
            text: 'Delete',
            onClick: open,
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }}
          quaternaryAction={{
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateReferenceIsLoading },
          }}
        />
      </PageContainer>
    </>
  );
};

export default ReferencesBrokerEdit;
