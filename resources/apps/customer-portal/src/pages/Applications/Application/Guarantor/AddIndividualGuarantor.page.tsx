import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  AddPerson as AddPersonBlock,
  AddPersonFormDefaults,
  addPersonSchema,
  AddPersonSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddIndividualGuarantor,
  useExistingPeople,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const AddIndividualGuarantor = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.guarantor.create.href(application)),
    navigateLabel: 'Guarantor Type',
  });

  const { mutate: addIndividualGuarantor, isPending } = useAddIndividualGuarantor();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople({ application });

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
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Individual Guarantor'}
        />
      </PageHeader>

      <PageContent>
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
            loading: isPending,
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

export default AddIndividualGuarantor;
