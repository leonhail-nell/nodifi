import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddPerson,
  AddPersonFormDefaults,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
  useAddKeyContact,
  useEnquiryPeople,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddKeyContact = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const addKeyContact = useAddKeyContact();
  const { data: getExistingPeople } = useEnquiryPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: AddPersonFormDefaults,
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

  const handleBack = useCallback(
    () => navigate(paths.applications.application.commercial.enquiry.href(application)),
    [navigate, application]
  );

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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Enquiry'} onClick={handleBack} />}
          title={'Add Key Contact'}
        />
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
