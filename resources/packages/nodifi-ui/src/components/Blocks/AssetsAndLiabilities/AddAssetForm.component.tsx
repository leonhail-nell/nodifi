import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useCreateAsset } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetFormSchemaType, assetsAndLiabilitiesAssetFormSchema } from '../../../schemas';
import { AddAssetsAndLiabilitiesComponentMapperFormProps } from '../../../types';
import { PageActions } from '../../common/Page/PageActions.component';
import { AssetForm } from './AssetForm.component';

type AddAssetFormProps = { kind: string } & AddAssetsAndLiabilitiesComponentMapperFormProps;

export const AddAssetForm = ({
  kind,
  applicants,
  assignedToKind,
  backButtonProps,
  assignedTo,
  onSuccess,
}: AddAssetFormProps) => {
  const navigate = useNavigate();
  const location = useLocation();
  const { application } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { mutate: createAsset, isPending: createAssetIsPending } = useCreateAsset();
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
  const { handleSubmit, reset, setValue } = methods;

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          createAsset(
            { application, data },
            {
              onSuccess: () => {
                if (resetForm) {
                  reset();
                  onSuccess?.();
                } else {
                  navigate(backButtonProps.to);
                }
                addNotification({ title: 'Successfully added asset', severity: 'success' });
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
    [addNotification, application, backButtonProps.to, createAsset, handleSubmit, navigate, reset, onSuccess]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  useEffect(() => {
    if (!location.state) return;

    setValue('financialInstitution', location.state.financialInstitution);
    setValue('otherInstitution', location.state.otherInstitution);
    setValue('value', location.state.amount);
  }, [location, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetForm kind={kind} applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: createAssetIsPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
        {...(showSaveAndNew && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: createAssetIsPending },
          },
        })}
      />
    </Stack>
  );
};
