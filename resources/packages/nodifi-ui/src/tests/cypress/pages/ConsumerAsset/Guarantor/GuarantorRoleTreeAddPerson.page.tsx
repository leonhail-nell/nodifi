import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  AddPerson as AddPersonBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../../components';
import { useAddIndividualGuarantor, useExistingPeople } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { AddPersonSchemaType, addPersonSchema } from '../../../../../schemas';

type GuarantorRoleTreeAddPersonProps = {
  backButtonProps: {
    label: string;
    to: string;
  };
};

export const GuarantorRoleTreeAddPerson = ({ backButtonProps }: GuarantorRoleTreeAddPersonProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate: addIndividualGuarantor, isLoading } = useAddIndividualGuarantor();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      selectExisting: false,
      role: '',
      personId: '',
      purpose: '',
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        phone: '',
        email: '',
        address: {
          placeId: undefined,
          streetNumber: undefined,
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
    },
  });
  const { handleSubmit } = methods;

  const handleError = useCallback(() => {
    addNotification({
      description: 'Failed to add individual entity',
      severity: 'error',
    });
  }, [addNotification]);

  const addExistingPerson = useCallback(
    (data: AddPersonSchemaType) => {
      addIndividualGuarantor(
        {
          application,
          data: {
            personId: data.personId,
            selectExisting: true,
          },
        },
        {
          onSuccess: (data) => navigate(`../../role-tree/${data.id}`),
          onError: handleError,
        }
      );
    },
    [application, addIndividualGuarantor, navigate, handleError]
  );

  const addNewPerson = useCallback(
    (data: AddPersonSchemaType) => {
      addIndividualGuarantor(
        {
          application,
          data: {
            ...data,
            selectExisting: false,
          },
        },
        {
          onSuccess: (data) => navigate(`../../role-tree/${data.id}`),
          onError: handleError,
        }
      );
    },
    [application, addIndividualGuarantor, navigate, handleError]
  );

  const handleAdd = async () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingPerson(data);
        } else {
          addNewPerson(data);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <Link to={backButtonProps.to}>
          <NavigationBack label={backButtonProps.label} />
        </Link>

        <PageTitle title={'Add Individual Guarantor'} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock existingPeople={existingPeople} />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
