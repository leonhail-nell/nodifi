import { MortgageOwnerOccupiedForm, PageActions } from '@/components';
import { useCreateOwnerOccupiedProperty } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType,
  assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema,
} from '@/schemas';
import { TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddOwnerOccupiedFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-21'>;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AddOwnerOccupiedForm = ({ liability, applicants, household = false }: AddOwnerOccupiedFormProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { mutate: createOwnerOccupiedProperty } = useCreateOwnerOccupiedProperty();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema),
    defaultValues: {
      assignedTo: [person],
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
  const { setValue, handleSubmit } = methods;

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
  }, [addNotification, application, createOwnerOccupiedProperty, handleSubmit, navigate]);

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
        <MortgageOwnerOccupiedForm applicants={applicants} />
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
