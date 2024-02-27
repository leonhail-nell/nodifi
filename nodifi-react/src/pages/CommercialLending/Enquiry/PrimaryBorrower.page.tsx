import {
  CommercialEntityForm,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  commercialEntityFormSchema,
} from '@/components';
import { useCreatePrimaryBorrower, usePrimaryBorrower } from '@/hooks';
import { NodifiBrokerBibleEnumsIndustry, NodifiEnumKindsBusiness } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const PrimaryBorrower = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const createBorrower = useCreatePrimaryBorrower();

  const { data: primaryBorrower, isSuccess: isPrimaryBorrowerSuccess } = usePrimaryBorrower(application, id);
  const handleBack = useCallback(() => navigate(`/enquiry/${application}`), [application, navigate]);
  const isExisting = !!id;

  const methods = useForm<CommercialEntitySchemaType, CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      id: primaryBorrower?.id ?? '',
      entityType: undefined,
      abn: primaryBorrower?.abnNumber ?? '',
      acn: primaryBorrower?.acnNumber ?? '',
      legalEntityName: primaryBorrower?.registeredBusinessName ?? '',
      businessName: primaryBorrower?.registeredBusinessName ?? '',
      industry: null,
      address: {
        placeId: undefined,
        streetNumber: undefined,
        streetName: undefined,
        streetType: undefined,
        suburb: undefined,
        state: undefined,
        postcode: undefined,
        fullAddress: primaryBorrower?.address,
      },
      website: primaryBorrower?.id ?? '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
    },
    ...(isPrimaryBorrowerSuccess && primaryBorrower
      ? {
          values: {
            id: primaryBorrower?.id ?? '',
            entityType: NodifiEnumKindsBusiness.Company,
            abn: primaryBorrower?.abnNumber ?? '',
            acn: primaryBorrower?.acnNumber ?? '',
            legalEntityName: primaryBorrower?.registeredBusinessName ?? '',
            businessName: primaryBorrower?.registeredBusinessName ?? '',
            industry: NodifiBrokerBibleEnumsIndustry.Accounting,
            address: {
              placeId: undefined,
              streetNumber: undefined,
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              fullAddress: primaryBorrower?.address,
            },
            website: primaryBorrower?.id ?? '',
            abnRegistrationDate: null,
            gstRegistrationDate: null,
            businessNotes: '',
          },
        }
      : null),
    mode: 'onChange',
  });

  const { trigger } = methods;

  const handleSave = async () => {
    trigger();
    handleBack();
  };

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={`${isExisting ? 'Edit' : 'Add'} Primary Borrower`} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <CommercialEntityForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          buttonProps: {
            loading: createBorrower.isLoading,
          },
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: handleBack,
        }}
      />
    </PageContainer>
  );
};
