import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddIndividualPerson,
  addPersonConsumerFormSchema,
  AddPersonConsumerFormSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddPersonConsumer,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const CreatePerson = () => {
  const { applicationId } = useParams();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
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
    if (!applicationId) return;

    handleSubmit(
      (data) =>
        addPersonConsumer(
          {
            application: applicationId,
            data,
          },
          {
            onSuccess: (data) =>
              navigate(paths.applications.application.individual.people.person.href(applicationId, data.id)),
            onError: () => addNotification({ title: 'Failed to add person', severity: 'error' }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, addPersonConsumer, applicationId, handleSubmit, navigate]);

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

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
      />
    </PageContainer>
  );
};

export default CreatePerson;
