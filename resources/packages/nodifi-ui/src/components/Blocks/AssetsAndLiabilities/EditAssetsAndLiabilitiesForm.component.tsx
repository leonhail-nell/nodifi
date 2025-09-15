import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  useApplicationType,
  useAssetWithLiability,
  useDeleteAsset,
  useGetUnmappedLiabilities,
  useUpdateAssetWithLiability,
} from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '../../../schemas';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { PageActions } from '../../common/Page/PageActions.component';
import { AssetAndLiabilityForm } from './AssetAndLiabilityForm.component';

export type EditAssetAndLiabilitiesFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  backButtonProps: {
    to: string;
  };
};

export const EditAssetsAndLiabilitiesForm = ({
  kind,
  applicants,
  backButtonProps,
}: EditAssetAndLiabilitiesFormProps) => {
  const navigate = useNavigate();
  const { application, asset } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { data, isSuccess } = useAssetWithLiability(application, asset, { useErrorBoundary: true });
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, kind);
  const { mutate: updateAsset, isLoading: updateAssetIsLoading } = useUpdateAssetWithLiability();
  const { addNotification } = useNotifications();
  const [open, setOpen] = useState(false);
  const { mutate: deleteAsset, isLoading: deleteAssetIsLoading } = useDeleteAsset();

  const methods = useForm<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetAndLiabilityFormSchema),
    defaultValues: isSuccess
      ? data
      : {
          assignedTo: [],
          kind,
          value: '',
          description: '',
          year: null,
          make: '',
          model: '',
          liability: null,
        },
    mode: 'onBlur',
  });
  const { handleSubmit, watch, setValue } = methods;

  const liability = watch('liability');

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

  const handleRemoveLiability = useCallback(() => {
    setValue('liability', null);
  }, [setValue]);

  const handleAddLiability = useCallback(
    (kind?: string) => {
      if (!kind) return;

      setValue('liability', {
        kind,
        description: '',
        amountOwing: '',
        creditLimit: '',
        amountFinanced: '',
        financialInstitution: null,
        otherInstitution: '',
        toBePaidOut: null,
        paymentAmount: '',
        paymentFrequency: null,
      });
    },
    [setValue]
  );

  const handleMergeLiability = useCallback(
    (liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData) => {
      setValue('liability', {
        id: liability.id,
        kind: liability.kind,
        description: liability.description,
        amountOwing: liability.amountOwing?.value ?? '',
        creditLimit: liability.creditLimit?.value ?? '',
        amountFinanced: liability.amountFinanced?.value ?? '',
        financialInstitution: liability.financialInstitution,
        otherInstitution: liability.otherInstitution,
        toBePaidOut: liability.toBePaidOut,
        paymentAmount: liability?.paymentAmount?.value ?? '',
        paymentFrequency: liability.paymentFrequency,
      });
    },
    [setValue]
  );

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
        <AssetAndLiabilityForm
          kind={kind}
          applicants={applicants}
          liability={liability?.kind}
          isCustomerPortal={isCustomerPortal}
          unmappedLiabilities={unmappedLiabilities}
          onClickAddLiability={handleAddLiability}
          onClickMergeLiability={handleMergeLiability}
          onClickRemoveLiability={handleRemoveLiability}
        />
      </FormProvider>

      <DeleteDialog
        open={open}
        title={'Delete Asset?'}
        description="Are you sure you want to delete this asset from the application?"
        onDelete={handleDelete}
        isLoading={deleteAssetIsLoading}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateAssetIsLoading,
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
            buttonProps: { loading: updateAssetIsLoading },
          },
        })}
      />
    </Stack>
  );
};
