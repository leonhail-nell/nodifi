import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  AddPerson,
  addPersonSchema,
  AddPersonSchemaType,
  EntityStructureAddIndividualSpvFormDefaults,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddIndividualSpv,
  useExistingPeople,
  useNavigation,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddIndividualSpv = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.business.entities.create.href(application || '')),
    navigateLabel: 'Application',
  });
  const { mutate, isPending } = useAddIndividualSpv();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople({ application, excludeRootPeople: true });

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: EntityStructureAddIndividualSpvFormDefaults,
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const addExistingPerson = useCallback(
    (data: AddPersonSchemaType) => {
      if (!application) {
        console.error('Application ID is missing in the URL parameters.');
        return;
      }

      mutate(
        {
          application,
          data: {
            personId: data.personId,
            selectExisting: true,
            personalDetails: { isSoleTrader: data.personalDetails.isSoleTrader ?? false },
          },
        },
        {
          onSuccess: (data) =>
            navigate(paths.applications.application.business.entities.structure.href(application, data.id)),
          onError: () =>
            addNotification({
              description: 'Failed to add individual entity',
              severity: 'error',
            }),
        }
      );
    },
    [mutate, application, navigate, addNotification]
  );

  const addNewPerson = useCallback(
    (data: AddPersonSchemaType) => {
      if (!application) {
        console.error('Application ID is missing in the URL parameters.');
        return;
      }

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
            navigate(paths.applications.application.business.entities.structure.href(application, data.id)),
          onError: () =>
            addNotification({
              description: 'Failed to add individual entity',
              severity: 'error',
            }),
        }
      );
    },
    [application, mutate, navigate, addNotification]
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

  if (!application) {
    console.error('Application ID is missing in the URL parameters.');

    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Entity'}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPerson existingPeople={existingPeople} isSpv />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.business.entities.create.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default AddIndividualSpv;
