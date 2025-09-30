import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { t } from '@nodifi/i18n';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PolicyEditForm,
} from '../../../../../components';
import { Modal, PolicyFormDefaults } from '../../../../../constants';
import { useDeleteSecurity, useGetPolicy, useModal, useUpdatePolicy } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { PolicyEditFormSchemaType, policyEditFormSchema } from '../../../../../schemas';

export const EditPolicy = () => {
  const { application, policy } = useParams();
  const {
    data: policyData,
    isFetching: isPolicyFetching,
    isSuccess: isPolicySuccess,
  } = useGetPolicy(application, policy);
  const { mutate: updatePolicy, isLoading: isUpdatingPolicy } = useUpdatePolicy();
  const { mutate: deletePolicy, isLoading: isDeletingPolicy } = useDeleteSecurity();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();

  const methods = useForm<PolicyEditFormSchemaType>({
    resolver: zodResolver(policyEditFormSchema),
    defaultValues: PolicyFormDefaults,
    ...(isPolicySuccess && {
      values: { ...policyData, type: policyData.type?.id ?? '', premium: policyData.premium?.value ?? '' },
    }),
    mode: 'onBlur',
  });

  const { handleSubmit } = methods;

  const handleDelete = useCallback(() => {
    if (!application || !policy) return;

    deletePolicy(
      { application, security: policy },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully policy deleted', severity: 'success' });
          navigate('../../');
        },
        onError: () => addNotification({ title: 'Failed to delete security', severity: 'error' }),
      }
    );
  }, [application, deletePolicy, addNotification, navigate, policy]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!policy) return;

      handleSubmit(
        (data) => {
          updatePolicy(
            { application, policy, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully policy updated', severity: 'success' });

                if (resetForm) {
                  navigate('../../policy/create');
                } else {
                  navigate('../../');
                }
              },
              onError: () => addNotification({ title: 'Failed to save security', severity: 'error' }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, handleSubmit, navigate, updatePolicy, policy, application]
  );

  if (isPolicyFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <NavigationBack label="Purchases" to={'../../'} />

        <PageTitle title="Policy Details" subtitle={t(`kinds:${policyData?.type?.name}`)}></PageTitle>
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <PolicyEditForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: isUpdatingPolicy,
          },
        }}
        secondaryAction={{ text: 'Cancel', onClick: () => navigate('../../') }}
        tertiaryAction={{
          text: 'Delete',
          onClick: open,
          buttonProps: {
            variant: 'text',
            color: 'error',
            disabled: !!isDeletingPolicy,
          },
          icon: Delete,
        }}
        quaternaryAction={{
          text: 'Save & New',
          onClick: () => handleSave({ resetForm: true }),
          buttonProps: {
            loading: isUpdatingPolicy,
          },
        }}
      />

      <DeleteDialog
        title="Delete Policy"
        open={!!isOpen}
        description="Are you sure you want to delete this policy from the application?"
        isLoading={isDeletingPolicy}
        onDelete={handleDelete}
        onClose={() => close()}
        onCancel={() => close()}
      />
    </PageContainer>
  );
};
export default EditPolicy;
