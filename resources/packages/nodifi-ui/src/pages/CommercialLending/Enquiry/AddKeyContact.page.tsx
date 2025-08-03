import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AddPerson,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { useAddKeyContact, useEnquiryPeople } from '../../../hooks';
import { AddPersonSchemaType, addPersonSchema } from '../../../schemas';

export const AddKeyContact = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const addKeyContact = useAddKeyContact();
  const { data: getExistingPeople } = useEnquiryPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      selectExisting: false,
      personId: '',
      role: '',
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
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const addNewKeyContact = useCallback(
    (keyContact: AddPersonSchemaType) => {
      return addKeyContact.mutate({
        application: application,
        data: {
          selectExisting: false,
          role: keyContact.role,
          personalDetails: {
            ...keyContact.personalDetails,
          },
        },
      });
    },
    [addKeyContact, application]
  );

  const addExistingKeyContact = useCallback(
    (keyContact: AddPersonSchemaType) => {
      return addKeyContact.mutate({
        application: application,
        data: {
          selectExisting: true,
          role: keyContact.role,
          personId: keyContact.personId,
        },
      });
    },
    [addKeyContact, application]
  );

  const handleBack = useCallback(() => navigate('../../../enquiry', { relative: 'path' }), [navigate]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (keyContact: AddPersonSchemaType) => {
        if (keyContact.selectExisting) {
          addExistingKeyContact(keyContact);
        } else {
          addNewKeyContact(keyContact);
        }

        handleBack();
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNewKeyContact, addExistingKeyContact, handleSubmit, handleBack]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={'Add Key Contact'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddPerson showRoleField existingPeople={getExistingPeople} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add Contact',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
export default AddKeyContact;
