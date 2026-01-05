import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddIndividualPerson,
  AddPersonConsumerFormSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonConsumerFormSchema,
  useAddPersonConsumer,
  useNotifications,
  useOrphanedPeople,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddPersonConsumer = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: addPersonConsumer } = useAddPersonConsumer();
  const { addNotification } = useNotifications();
  const { data: orphanedPeople } = useOrphanedPeople(application);

  const { control, handleSubmit, register } = useForm<AddPersonConsumerFormSchemaType>({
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

  const handleBack = useCallback(
    () => navigate(paths.applications.application.individual.people.href(application)),
    [navigate, application]
  );

  const handleAddPerson = useCallback(() => {
    if (!application) return;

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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack label={'People'} onClick={handleBack} />} title={'Add Person'} />
      </PageHeader>

      <PageContent>
        <AddIndividualPerson control={control} register={register} orphanedPeople={orphanedPeople} showSelectExisting />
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

export default AddPersonConsumer;
