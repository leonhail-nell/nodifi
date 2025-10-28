import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddPerson as AddPersonBlock,
  AddPersonFormDefaults,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
  useAddIndividualGuarantor,
  useExistingPeople,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';

const GuarantorRoleTreeAddPerson = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate: addIndividualGuarantor, isLoading } = useAddIndividualGuarantor();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: AddPersonFormDefaults,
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
          onSuccess: (data) =>
            navigate(paths.applications.application.individual.guarantor.roleTree.structure.href(application, data.id)),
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
          onSuccess: (data) =>
            navigate(paths.applications.application.individual.guarantor.roleTree.structure.href(application, data.id)),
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <Link to={paths.applications.application.individual.guarantor.create.href(application)}>
          <NavigationBack label={'Add Entity'} />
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
          onClick: () => navigate(paths.applications.application.individual.guarantor.create.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default GuarantorRoleTreeAddPerson;
