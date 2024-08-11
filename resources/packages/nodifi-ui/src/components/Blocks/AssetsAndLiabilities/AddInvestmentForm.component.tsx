import { PageActions, PropertyInvestmentForm } from '@/components';
import { useCreateInvestmentProperty } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesPropertyInvestmentFormSchemaType,
  assetsAndLiabilitiesPropertyInvestmentFormSchema,
} from '@/schemas';
import { TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddInvestmentFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AddInvestmentForm = ({ liability, applicants, household = false }: AddInvestmentFormProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { mutate: createInvestmentProperty } = useCreateInvestmentProperty();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesPropertyInvestmentFormSchema),
    defaultValues: {
      assignedTo: [person],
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
  const { setValue, handleSubmit } = methods;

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
  }, [addNotification, application, createInvestmentProperty, handleSubmit, navigate]);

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
        <PropertyInvestmentForm applicants={applicants} />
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
