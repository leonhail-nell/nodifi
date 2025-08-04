import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';
import {
  AddPerson as AddPersonBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useAddPerson, useExistingPeople } from '../../hooks';
import { useNotifications } from '../../providers';
import { AddPersonSchemaType, addPersonSchema } from '../../schemas';

type RoleTreeAddPersonProps = {
  backButtonProps: {
    label: string;
    to: string;
  };
};

export const RoleTreeAddPerson = ({ backButtonProps }: RoleTreeAddPersonProps) => {
  const { application, node } = useParams();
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
    navigate(backButtonProps.to);
  }, [backButtonProps.to, navigate]);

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
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const pageTitle =
    location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
    location.state?.partKind.id === NodifiEnumKindsPart.Trustee
      ? `Add ${location.state?.partKind.name} (Individual)`
      : `Add ${location.state?.partKind.name}`;

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <Link to={backButtonProps.to}>
          <NavigationBack label={backButtonProps.label} />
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
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
export default RoleTreeAddPerson;
