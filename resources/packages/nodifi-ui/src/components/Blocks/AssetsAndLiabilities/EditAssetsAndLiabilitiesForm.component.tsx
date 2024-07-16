import { AssetAndLiabilityForm, PageActions } from '@/components';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export type EditAssetAndLiabilitiesFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const EditAssetAndLiabilitiesForm = ({ kind, applicants }: EditAssetAndLiabilitiesFormProps) => {
  const navigate = useNavigate();

  const methods = useForm<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetAndLiabilityFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        kind,
        assetValue: '',
        description: '',
        yearOfManufacture: null,
        make: '',
        model: '',
      },
      liabilityDetails: {
        kind: '',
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
    },
    mode: 'onBlur',
  });
  const { handleSubmit, watch } = methods;

  const liability = watch('liabilityDetails');

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetAndLiabilityForm kind={kind} applicants={applicants} liability={liability?.kind} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../../..'),
        }}
      />
    </Stack>
  );
};
