import { AssetAndLiabilityForm, PageActions } from '@/components';
import { useCreateAssetWithLiability } from '@/hooks';
import { ComponentMapperFormProps } from '@/pages';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type AddAssetAndLiabilityFormProps = {
  kind: string;
  liability?: string;
} & ComponentMapperFormProps;

export const AddAssetAndLiabilitiesForm = ({
  kind,
  applicants,
  assignedTo,
  assignedToKind,
  liability,
  backButtonProps,
}: AddAssetAndLiabilityFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: createAssetWithLiability, isLoading: createAssetWithLiabilityIsLoading } =
    useCreateAssetWithLiability();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetAndLiabilityFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
      kind,
      value: '',
      description: '',
      year: null,
      make: '',
      model: '',
      liability: liability
        ? {
            kind: liability,
            description: '',
            amountOwing: '',
            creditLimit: '',
            amountFinanced: '',
            financialInstitution: null,
            otherInstitution: '',
            toBePaidOut: null,
            paymentAmount: '',
            paymentFrequency: null,
          }
        : null,
    },
    mode: 'onBlur',
  });
  const { setValue, handleSubmit, watch } = methods;

  const liabilityWatcher = watch('liability');

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createAssetWithLiability(
          {
            application,
            data,
          },
          {
            onSuccess: () => navigate(backButtonProps.to),
            onError: () =>
              addNotification({
                title: 'Failed to add asset',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, application, backButtonProps.to, createAssetWithLiability, handleSubmit, navigate]);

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

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetAndLiabilityForm
          kind={kind}
          applicants={applicants}
          liability={liabilityWatcher?.kind}
          onClickAddLiability={handleAddLiability}
          onClickRemoveLiability={handleRemoveLiability}
        />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: createAssetWithLiabilityIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </Stack>
  );
};
