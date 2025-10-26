import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useCreateLiability } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType, assetsAndLiabilitiesLiabilityFormSchema } from '../../../schemas';
import { AddAssetsAndLiabilitiesComponentMapperFormProps } from '../../../types';
import { PageActions } from '../../common/Page/PageActions.component';
import { LiabilityForm } from './LiabilityForm.component';

type AddLiabilityFormProps = { kind: string } & AddAssetsAndLiabilitiesComponentMapperFormProps;

export const AddLiabilityForm = ({
  kind,
  applicants,
  assignedTo,
  assignedToKind,
  backButtonProps,
  onSuccess,
}: AddLiabilityFormProps) => {
  const navigate = useNavigate();
  const location = useLocation();
  const { application } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { mutate: addLiability, isLoading: addLiabilityIsLoading } = useCreateLiability();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesLiabilityFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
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
    },
    mode: 'onBlur',
  });
  const { handleSubmit, reset, setValue } = methods;

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) =>
          addLiability(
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

                addNotification({ title: 'Successfully added liability', severity: 'success' });
              },
              onError: () => addNotification({ title: 'Failed to create liability', severity: 'error' }),
            }
          ),
        (errors) => console.error('Form errors:', errors)
      )();
    },
    [addLiability, addNotification, application, backButtonProps.to, handleSubmit, navigate, reset, onSuccess]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  useEffect(() => {
    if (!location.state) return;

    setValue('financialInstitution', location.state.financialInstitution);
    setValue('otherInstitution', location.state.otherInstitution);
    setValue('amountOwing', location.state.amount);
  }, [location, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <LiabilityForm kind={kind} applicants={applicants} hideToBePaidOut={isCustomerPortal} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: addLiabilityIsLoading,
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
            buttonProps: { loading: addLiabilityIsLoading },
          },
        })}
      />
    </Stack>
  );
};
