import { AssetForm, PageActions } from '@/components';
import { useCreateAsset } from '@/hooks';
import { useNotifications } from '@/providers';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AssetFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AddAssetForm = ({ kind, applicants, household = false }: AssetFormProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { mutate: createAsset } = useCreateAsset();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesAssetFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetFormSchema),
    defaultValues: {
      assignedTo: [person],
      kind,
      value: '',
      financialInstitution: null,
      otherInstitution: '',
      description: '',
    },
    mode: 'onBlur',
  });
  const { setValue, handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createAsset(
          { application, data },
          {
            onSuccess: () => navigate('../'),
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
  }, [addNotification, application, createAsset, handleSubmit, navigate]);

  useEffect(() => {
    if (household) {
      setValue(
        'assignedTo',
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
