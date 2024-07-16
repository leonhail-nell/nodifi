import { AssetForm, PageActions } from '@/components';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

type AssetFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AddAssetForm = ({ kind, applicants, household = false }: AssetFormProps) => {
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
  const { setValue, handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  useEffect(() => {
    if (household) {
      setValue(
        'assignTo',
        applicants.map((applicant) => applicant.entity.id)
      );
    }
  }, [applicants, household, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetForm kind={kind} household={household} applicants={applicants} />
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
