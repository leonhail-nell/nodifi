import {
  AddPerson as AddPersonBlock,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
} from '@/components';
import { useExistingPeople } from '@/hooks';
import { useAddPerson } from '@/hooks/CommercialLending/Discovery/useAddPerson';
import { useNotifications } from '@/providers';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';

export const AddPerson = () => {
  const { application, structure, node } = useParams();
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const navigate = useNavigate();
  const addPerson = useAddPerson();
  const notifications = useNotifications();
  const existingPeople = useExistingPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      selectExisting: false,
      role: '',
      personId: '',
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

  const handleSuccess = useCallback(() => {
    navigate(`../${structure}`);
  }, [navigate, structure]);

  const handleError = useCallback(() => {
    notifications.addNotification({
      description: 'Failed to add person node',
      severity: 'error',
    });
  }, [notifications]);

  const addExistingPerson = (data: AddPersonSchemaType) => {
    addPerson.mutate(
      {
        application,
        node,
        data: {
          personId: data.personId,
          partKindId: location.state?.partKind.id,
          selectExisting: true,
        },
      },
      {
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const addNewPerson = (data: AddPersonSchemaType) => {
    addPerson.mutate(
      {
        application,
        node,
        data: {
          ...data,
          selectExisting: false,
          partKindId: location.state?.partKind.id,
        },
      },
      {
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const handleAdd = async () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingPerson(data);
        } else {
          addNewPerson(data);
        }
      },
      // TODO: Remove errors after integration.
      (errors) => console.log('Add People Errors:', errors)
    )();
  };

  const pageTitle =
    location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
    location.state?.partKind.id === NodifiEnumKindsPart.BeneficialOwner
      ? `Add ${location.state?.partKind.name} (Individual)`
      : `Add ${location.state?.partKind.name}`;

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <Link to={`../${structure}`}>
          <NavigationBack label={'Discovery'} />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock existingPeople={existingPeople.data} />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: addPerson.isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../${structure}`),
        }}
      />
    </PageContainer>
  );
};
