import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useCreateAssetWithLiability, useGetUnmappedLiabilities } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '../../../schemas';
import { AddAssetsAndLiabilitiesComponentMapperFormProps } from '../../../types';
import { PageActions } from '../../common/Page/PageActions.component';
import { AssetAndLiabilityForm } from './AssetAndLiabilityForm.component';

type AddAssetAndLiabilityFormProps = {
  kind: string;
  liability?: string;
} & AddAssetsAndLiabilitiesComponentMapperFormProps;

export const AddAssetsAndLiabilitiesForm = ({
  kind,
  applicants,
  assignedTo,
  assignedToKind,
  liability,
  backButtonProps,
  onSuccess,
}: AddAssetAndLiabilityFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
  const location = useLocation();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { mutate: createAssetWithLiability, isLoading: createAssetWithLiabilityIsLoading } =
    useCreateAssetWithLiability();
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, kind);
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
  const { setValue, handleSubmit, watch, reset } = methods;

  const liabilityWatcher = watch('liability');

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          createAssetWithLiability(
            {
              application,
              data,
            },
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
    [
      addNotification,
      application,
      backButtonProps.to,
      createAssetWithLiability,
      handleSubmit,
      navigate,
      reset,
      onSuccess,
    ]
  );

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

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  useEffect(() => {
    if (!location.state) return;

    setValue('liability.financialInstitution', location.state.financialInstitution);
    setValue('liability.otherInstitution', location.state.otherInstitution);
    setValue('liability.amountOwing', location.state.amount);
    setValue('value', location.state.amount);
  }, [location, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetAndLiabilityForm
          kind={kind}
          applicants={applicants}
          liability={liabilityWatcher?.kind}
          unmappedLiabilities={unmappedLiabilities}
          isCustomerPortal={isCustomerPortal}
          onClickAddLiability={handleAddLiability}
          onClickMergeLiability={handleMergeLiability}
          onClickRemoveLiability={handleRemoveLiability}
        />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: createAssetWithLiabilityIsLoading,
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
            buttonProps: { loading: createAssetWithLiabilityIsLoading },
          },
        })}
      />
    </Stack>
  );
};
