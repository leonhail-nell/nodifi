import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddPersonFormDefaults,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PersonalDetailsForm,
  primaryIndividualFormSchema,
  PrimaryIndividualFormSchemaType,
  useCreatePrimaryIndividual,
  useFeatureAccess,
  useNotifications,
  usePrimaryIndividual,
  useUpdatePrimaryIndividual,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { redirect, useNavigate, useParams } from 'react-router';

const CreateAndUpdatePrimaryIndividual = () => {
  const { application } = useValidatedParams(['application']);
  const { id } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { isAccessible } = useFeatureAccess();
  const { data: primaryIndividual } = usePrimaryIndividual(application, id);

  const { mutate: createPrimaryIndividual } = useCreatePrimaryIndividual();
  const { mutate: updatePrimaryIndividual } = useUpdatePrimaryIndividual();

  const methods = useForm<PrimaryIndividualFormSchemaType>({
    resolver: zodResolver(primaryIndividualFormSchema),
    defaultValues: AddPersonFormDefaults,
    mode: 'onBlur',
    ...(primaryIndividual && {
      values: {
        personalDetails: primaryIndividual,
      },
    }),
  });

  const { handleSubmit } = methods;

  const isExistingIndividual = useMemo(() => !!id, [id]);

  const handleCreate = useCallback(
    (data: PrimaryIndividualFormSchemaType) => {
      createPrimaryIndividual(
        {
          application,
          ...data,
        },
        {
          onSuccess: () => {
            navigate(paths.applications.application.commercial.enquiry.href(application));
            addNotification({ title: 'Primary individual created successfully', severity: 'success' });
          },
        }
      );
    },
    [createPrimaryIndividual, application, navigate, addNotification]
  );

  const handleUpdate = useCallback(
    (data: PrimaryIndividualFormSchemaType) => {
      updatePrimaryIndividual(
        {
          application,
          individualId: id!,
          ...data,
        },
        {
          onSuccess: () => {
            navigate(paths.applications.application.commercial.enquiry.href(application));
            addNotification({ title: 'Primary individual updated successfully', severity: 'success' });
          },
        }
      );
    },
    [updatePrimaryIndividual, application, id, navigate, addNotification]
  );

  const handleSave = useCallback(() => {
    handleSubmit((data) => (isExistingIndividual ? handleUpdate(data) : handleCreate(data)))();
  }, [handleSubmit, isExistingIndividual, handleUpdate, handleCreate]);

  if (!isAccessible('commercialSoleTrader')) {
    redirect(paths.applications.application.commercial.enquiry.href(application));
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Enquiry'} to={paths.applications.application.commercial.enquiry.href(application)} />

        <PageTitle title={isExistingIndividual ? 'Edit Primary Individual' : 'Add Primary Individual'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Typography variant={'h4'}>Personal Details</Typography>

            <PersonalDetailsForm showSoleTrader />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.commercial.enquiry.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default CreateAndUpdatePrimaryIndividual;
