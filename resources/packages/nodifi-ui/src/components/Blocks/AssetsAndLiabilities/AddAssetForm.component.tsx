import { AssetForm, PageActions } from '@/components';
import { useCreateAsset } from '@/hooks';
import { ComponentMapperFormProps } from '@/pages';
import { useNotifications } from '@/providers';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddAssetFormProps = { kind: string } & ComponentMapperFormProps;

export const AddAssetForm = ({ kind, applicants, assignedToKind, backButtonProps, assignedTo }: AddAssetFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: createAsset, isLoading: createAssetIsLoading } = useCreateAsset();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesAssetFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
      kind,
      value: '',
      financialInstitution: null,
      otherInstitution: '',
      description: '',
    },
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createAsset(
          { application, data },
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
  }, [addNotification, application, backButtonProps.to, createAsset, handleSubmit, navigate]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetForm kind={kind} applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: createAssetIsLoading,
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
