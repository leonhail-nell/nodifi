import { AssetForm, PageActions } from '@/components';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

type EditAssetFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  kind: string;
};

export const EditAssetForm = ({ kind, applicants }: EditAssetFormProps) => {
  const navigate = useNavigate();

  const methods = useForm<AssetsAndLiabilitiesAssetFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        assetValue: '',
        financialInstitution: null,
        otherInstitution: '',
        description: '',
      },
    },
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetForm kind={kind} applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />
    </Stack>
  );
};
