import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
} from '../../../components';
import { Modal } from '../../../constants';
import { useDeleteReference, useModal, useReference, useUpdateReference } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ReferenceEditorSchemaType, referenceEditorFormSchema } from '../../../schemas';

export const ReferencesBrokerEdit = () => {
  const { application, reference: referenceId } = useParams();
  const { data: reference, isSuccess: isReferenceSuccess } = useReference(application, referenceId);
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();
  const { mutate: updateReference, isLoading: updateReferenceIsLoading } = useUpdateReference();

  const methods = useForm<ReferenceEditorSchemaType>({
    resolver: zodResolver(referenceEditorFormSchema),
    defaultValues: {
      kindId: undefined,
      relationship: null,
      businessName: '',
      name: '',
      phone: '',
      email: '',
      address: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: '',
      },
    },
    ...(isReferenceSuccess && { values: reference }),
    mode: 'onBlur',
  });

  const handleDelete = useCallback(() => {
    if (!application || !referenceId) return;

    deleteReference(
      { application, reference: referenceId },
      {
        onSuccess: () => {
          close();
          navigate('../');
        },
        onError: () =>
          addNotification({
            title: 'Failed to delete reference',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, application, close, deleteReference, navigate, referenceId]);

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
                  navigate('../create');
                } else {
                  navigate('../');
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
    [application, referenceId, methods, updateReference, navigate, addNotification]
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
          <NavigationBack label="References" to={'../'} />
          <PageTitle title={pageTitle} />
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
            onClick: () => navigate('../'),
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
