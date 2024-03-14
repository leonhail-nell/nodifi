import {
  AddPerson,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
} from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const KeyContactAdd = () => {
  const navigate = useNavigate();

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      selectExisting: false,
      role: '',
      personalDetails: {
        id: '',
        firstName: '',
        middleName: '',
        lastName: '',
        contactNumber: '',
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
  });

  const handleBack = useCallback(() => navigate('../../../enquiry', { relative: 'path' }), [navigate]);

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={'Add Key Contact'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddPerson showRoleField />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add Contact',
          onClick: handleBack,
        }}
      />
    </PageContainer>
  );
};
