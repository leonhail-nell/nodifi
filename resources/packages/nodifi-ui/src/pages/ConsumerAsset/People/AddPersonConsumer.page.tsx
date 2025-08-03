import { zodResolver } from '@hookform/resolvers/zod';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AddIndividualPerson,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { useAddPersonConsumer, useOrphanedPeople } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { AddPersonConsumerFormSchemaType, addPersonConsumerFormSchema } from '../../../schemas';

export const AddPersonConsumer = () => {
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

  const handleBack = useCallback(() => navigate('../'), [navigate]);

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
            onSuccess: (data) => navigate(`../${data.id}`),
            onError: () => addNotification({ title: 'Failed to add person', severity: 'error' }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, addPersonConsumer, application, handleSubmit, navigate]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'People'} onClick={handleBack} />
        <PageTitle title={'Add Person'} />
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
