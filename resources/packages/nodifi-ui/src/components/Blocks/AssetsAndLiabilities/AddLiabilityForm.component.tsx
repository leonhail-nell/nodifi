import { LiabilityForm, PageActions } from '@/components';
import { useCreateLiability } from '@/hooks';
import { ComponentMapperFormProps } from '@/pages';
import { useNotifications } from '@/providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType, assetsAndLiabilitiesLiabilityFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddLiabilityFormProps = { kind: string } & ComponentMapperFormProps;

export const AddLiabilityForm = ({
  kind,
  applicants,
  assignedTo,
  assignedToKind,
  backButtonProps,
}: AddLiabilityFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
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
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) =>
        addLiability(
          {
            application,
            data,
          },
          {
            onSuccess: () => navigate(backButtonProps.to),
            onError: () => addNotification({ title: 'Failed to create liability', severity: 'error' }),
          }
        ),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addLiability, addNotification, application, backButtonProps.to, handleSubmit, navigate]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <LiabilityForm kind={kind} applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: addLiabilityIsLoading,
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
