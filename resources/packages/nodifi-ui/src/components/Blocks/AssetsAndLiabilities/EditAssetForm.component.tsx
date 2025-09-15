import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useAsset, useDeleteAsset, useUpdateAsset } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '../../../schemas';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { PageActions } from '../../common/Page/PageActions.component';
import { AssetForm } from './AssetForm.component';

type EditAssetFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  kind: string;
  backButtonProps: {
    to: string;
  };
};

export const EditAssetForm = ({ kind, applicants, backButtonProps }: EditAssetFormProps) => {
  const navigate = useNavigate();
  const { application, asset } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { data, isSuccess } = useAsset(application, asset, { useErrorBoundary: true });
  const { mutate: updateAsset, isPending: updateAssetIsPending } = useUpdateAsset();
  const { addNotification } = useNotifications();
  const [open, setOpen] = useState(false);
  const { mutate: deleteAsset, isPending: deleteAssetIsPending } = useDeleteAsset();

  const methods = useForm<AssetsAndLiabilitiesAssetFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetFormSchema),
    defaultValues: {
      assignedTo: [],
      kind,
      value: '',
      financialInstitution: null,
      otherInstitution: '',
      description: '',
    },
    mode: 'onBlur',
    ...(isSuccess && { values: data }),
  });
  const { handleSubmit } = methods;

  const handleDelete = useCallback(() => {
    if (!application || !asset) return;

    deleteAsset(
      { application, asset },
      {
        onSuccess: () => navigate(backButtonProps.to),
        onError: () => addNotification({ title: 'Failed to delete asset' }),
      }
    );
  }, [addNotification, application, asset, backButtonProps.to, deleteAsset, navigate]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !asset) return;

      handleSubmit(
        (data) => {
          updateAsset(
            { application, asset, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully updated asset', severity: 'success' });

                if (resetForm) {
                  navigate('../../../create');
                } else {
                  navigate(backButtonProps.to);
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to add asset',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors:', errors)
      )();
    },
    [addNotification, application, asset, backButtonProps.to, handleSubmit, navigate, updateAsset]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetForm kind={kind} applicants={applicants} />
      </FormProvider>

      <DeleteDialog
        open={open}
        title={'Delete Asset?'}
        description="Are you sure you want to delete this asset from the application?"
        onDelete={handleDelete}
        isLoading={deleteAssetIsPending}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateAssetIsPending,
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
            buttonProps: { loading: updateAssetIsPending },
          },
        })}
      />
    </Stack>
  );
};
