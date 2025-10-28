import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddIndividualPerson,
  addPersonConsumerFormSchema,
  AddPersonConsumerFormSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddPersonConsumer,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreatePerson = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams('application');
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application || '')),
    navigateLabel: 'Application',
  });
  const { addNotification } = useNotifications();
  const { mutate: addPersonConsumer } = useAddPersonConsumer();

  const methods = useForm<AddPersonConsumerFormSchemaType>({
    resolver: zodResolver(addPersonConsumerFormSchema),
    defaultValues: {
      partKind: NodifiEnumKindsPart.Applicant,
      selectExisting: false,
      existingContact: '',
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        phone: '',
        email: '',
      },
    },
    mode: 'onBlur',
  });

  const { control, register, handleSubmit } = methods;

  const handleAddPerson = useCallback(() => {
    handleSubmit(
      (data) =>
        addPersonConsumer(
          {
            application,
            data,
          },
          {
            onSuccess: (data) =>
              navigate(paths.applications.application.individual.people.person.href(application, data.id)),
            onError: () => addNotification({ title: 'Failed to add person', severity: 'error' }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, addPersonConsumer, application, handleSubmit, navigate]);

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={'Add Person'} />
      </PageHeader>
      <PageContent>
        <Stack spacing={3}>
          <Typography>
            Any applicants are solely responsible for repaying the loan; a non-borrowing spouse, though not tied to the
            loan itself, contributes to household finances and financial position of the application.
          </Typography>

          <AddIndividualPerson control={control} register={register} />
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add Person',
          onClick: handleAddPerson,
        }}
        secondaryAction={{
          text: 'Skip',
          onClick: () =>
            navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default CreatePerson;
