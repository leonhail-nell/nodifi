import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AddPerson as AddPersonBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { useAddIndividualSpv, useExistingPeople } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { AddPersonSchemaType, addPersonSchema } from '../../../schemas';

type EntityStructureAddIndividualSpvProps = {
  backButtonProps: {
    label: string;
    to?: string;
  };
};

export const EntityStructureAddIndividualSpv = ({ backButtonProps }: EntityStructureAddIndividualSpvProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate, isLoading } = useAddIndividualSpv();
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
      mutate(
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
    [application, mutate, navigate, handleError]
  );

  const addNewPerson = useCallback(
    (data: AddPersonSchemaType) => {
      mutate(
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
    [application, mutate, navigate, handleError]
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
        <NavigationBack label={backButtonProps.label} to={backButtonProps?.to ?? `../`} />

        <PageTitle title={'Add Entity'} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock existingPeople={existingPeople} isSpv />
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
          onClick: () => navigate(backButtonProps?.to ?? `../`),
        }}
      />
    </PageContainer>
  );
};
export default EntityStructureAddIndividualSpv;
