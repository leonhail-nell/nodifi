import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useDeleteLiability, useLiability, useUpdateLiability } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType, assetsAndLiabilitiesLiabilityFormSchema } from '../../../schemas';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { PageActions } from '../../common/Page/PageActions.component';
import { LiabilityForm } from './LiabilityForm.component';

type EditLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
  backButtonProps: {
    to: string;
  };
};

export const EditLiabilityForm = ({ kind, applicants, backButtonProps }: EditLiabilityFormProps) => {
  const { application, asset: liability } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { data, isSuccess } = useLiability(application, liability, { useErrorBoundary: true });
  const { mutate: updateLiability, isLoading: updateLiabilityIsLoading } = useUpdateLiability();
  const { mutate: deleteLiability, isLoading: deleteLiabilityIsLoading } = useDeleteLiability();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesLiabilityFormSchema),
    defaultValues: {
      assignedTo: [],
      description: '',
      amountOwing: '',
      creditLimit: '',
      amountFinanced: '',
      financialInstitution: null,
      otherInstitution: '',
      toBePaidOut: null,
      paymentAmount: '',
      paymentFrequency: null,
    },
    mode: 'onBlur',
    ...(isSuccess && { values: data }),
  });
  const { handleSubmit } = methods;

  const handleDelete = useCallback(() => {
    if (!application || !liability) return;

    deleteLiability(
      { application, liability: liability },
      {
        onSuccess: () => navigate(backButtonProps.to),
        onError: () => addNotification({ title: 'Failed to delete liability' }),
      }
    );
  }, [addNotification, application, backButtonProps.to, deleteLiability, liability, navigate]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !liability) return;

      handleSubmit(
        (data) =>
          updateLiability(
            { application, liability: liability, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully updated liability', severity: 'success' });

                if (resetForm) {
                  navigate('../../../create');
                } else {
                  navigate(backButtonProps.to);
                }
              },
              onError: () => addNotification({ title: 'Failed to update liability', severity: 'error' }),
            }
          ),
        (errors) => console.error('Form errors:', errors)
      )();
    },
    [addNotification, application, backButtonProps.to, handleSubmit, liability, navigate, updateLiability]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <LiabilityForm kind={kind} applicants={applicants} />
      </FormProvider>

      <DeleteDialog
        open={open}
        title={'Delete Liability?'}
        description="Are you sure you want to delete this liability from the application?"
        onDelete={handleDelete}
        isLoading={deleteLiabilityIsLoading}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateLiabilityIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          onClick: () => setOpen(true),
        }}
        {...(showSaveAndNew && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateLiabilityIsLoading },
          },
        })}
      />
    </Stack>
  );
};
