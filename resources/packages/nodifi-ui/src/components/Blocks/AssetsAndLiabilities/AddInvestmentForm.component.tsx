import { PageActions, PropertyInvestmentForm } from '@/components';
import { useCreateInvestmentProperty } from '@/hooks';
import { ComponentMapperFormProps } from '@/pages';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesPropertyInvestmentFormSchemaType,
  assetsAndLiabilitiesPropertyInvestmentFormSchema,
} from '@/schemas';
import { TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddInvestmentFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>;
} & ComponentMapperFormProps;

export const AddInvestmentForm = ({
  liability,
  assignedTo,
  assignedToKind,
  applicants,
  backButtonProps,
}: AddInvestmentFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: createInvestmentProperty, isLoading: createInvestmentPropertyIsLoading } =
    useCreateInvestmentProperty();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesPropertyInvestmentFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
      value: '',
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      liabilities: liability
        ? [
            {
              kind: liability,
              amountOwing: '',
              amountFinanced: '',
              financialInstitution: null,
              otherInstitution: '',
              toBePaidOut: null,
              paymentAmount: '',
              paymentFrequency: null,
            },
          ]
        : [],
      income: null,
    },
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createInvestmentProperty(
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
  }, [addNotification, application, backButtonProps.to, createInvestmentProperty, handleSubmit, navigate]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <PropertyInvestmentForm applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: createInvestmentPropertyIsLoading,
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
