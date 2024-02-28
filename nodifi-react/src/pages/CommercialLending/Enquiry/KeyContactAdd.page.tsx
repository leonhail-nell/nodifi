import {
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PersonAdd,
  PersonAddSchemaType,
  personAddSchema,
} from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const KeyContactAdd = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  const methods = useForm<PersonAddSchemaType>({
    resolver: zodResolver(personAddSchema),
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

  const handleBack = useCallback(() => navigate(`/application/${application}/enquiry`), [application, navigate]);

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={'Add Key Contact'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <PersonAdd showRoleField />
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
