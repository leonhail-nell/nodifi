import { MortgageOwnerOccupiedForm, PageActions } from '@/components';
import { useCreateOwnerOccupiedProperty } from '@/hooks';
import { ComponentMapperFormProps } from '@/pages';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType,
  assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema,
} from '@/schemas';
import { TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddOwnerOccupiedFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-21'>;
} & ComponentMapperFormProps;

export const AddOwnerOccupiedForm = ({
  liability,
  assignedTo,
  assignedToKind,
  applicants,
  backButtonProps,
}: AddOwnerOccupiedFormProps) => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: createOwnerOccupiedProperty, isLoading: createOwnerOccupiedPropertyIsLoading } =
    useCreateOwnerOccupiedProperty();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
      value: '',
      ownedOutright: false,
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
    },
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createOwnerOccupiedProperty(
          {
            application,
            data: {
              ...data,
              liabilities: data.ownedOutright ? [] : data.liabilities,
            },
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
  }, [addNotification, application, backButtonProps.to, createOwnerOccupiedProperty, handleSubmit, navigate]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <MortgageOwnerOccupiedForm applicants={applicants} />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: createOwnerOccupiedPropertyIsLoading,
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
