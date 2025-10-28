import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddPerson as AddPersonBlock,
  AddPersonSchemaType,
  EntityStructureAddIndividualSpvFormDefaults,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
  useAddIndividualSpv,
  useExistingPeople,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const EntityStructureAddIndividualSpv = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate, isLoading } = useAddIndividualSpv();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: EntityStructureAddIndividualSpvFormDefaults,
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
          onSuccess: (data) =>
            navigate(
              paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
            ),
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
          onSuccess: (data) =>
            navigate(
              paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
            ),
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <NavigationBack
          label={'Add Entity'}
          to={paths.applications.application.business.entityStructure.create.href(application)}
        />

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
          onClick: () => navigate(paths.applications.application.business.entityStructure.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default EntityStructureAddIndividualSpv;
