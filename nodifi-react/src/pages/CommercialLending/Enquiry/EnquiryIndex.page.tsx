import {
  EntitySearchDrawer,
  KeyContactTable,
  LendersBanking,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PrimaryBorrowerSummary,
  QuestionnaireBlock,
} from '@/components';
import { Modal } from '@/constants';
import { useKeyContact, useModal, usePrimaryBorrower } from '@/hooks';
import { EnquiryFormSchemaType, enquirySchema } from '@/pages';
import { NodifiBrokerBibleEnumsIndustry, NodifiEnumKindsBusiness } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const EnquiryIndex = () => {
  const { application } = useParams();
  const {
    data: keyContacts,
    isLoading: isKeyContactsLoading,
    isSuccess: isKeyContactsSuccess,
    isError: isKeyContactsError,
  } = useKeyContact(application);
  const { data: primaryBorrower, isSuccess: isPrimaryBorrowerSuccess } = usePrimaryBorrower(application);

  const methods = useForm<EnquiryFormSchemaType, EnquiryFormSchemaType>({
    resolver: zodResolver(enquirySchema),
    defaultValues: {
      activeBorrower: {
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
      lendersBanking: {
        primaryBank: null,
        otherLenders: [],
        tenureWithPrimaryBank: '',
        financialConduct: undefined,
        atoConduct: undefined,
      },
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        contactNumber: '',
        email: '',
        role: '',
        address: {
          placeId: '',
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: '',
        },
      },
      questionBlock: {
        initialRequirements: '',
        customerBackground: '',
        businessStrategy: '',
        numberOfEmployees: '',
      },
    },
    ...(isPrimaryBorrowerSuccess && primaryBorrower
      ? {
          values: {
            activeBorrower: {
              id: primaryBorrower?.id ?? '',
              entityType: NodifiEnumKindsBusiness.Company,
              abn: primaryBorrower?.abnNumber ?? '',
              acn: primaryBorrower?.acnNumber ?? '',
              legalEntityName: primaryBorrower?.registeredBusinessName ?? '',
              businessName: primaryBorrower?.registeredBusinessName ?? '',
              industry: NodifiBrokerBibleEnumsIndustry.Accounting,
              address: {
                placeId: undefined,
                streetNumber: '',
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
            lendersBanking: {
              primaryBank: null,
              otherLenders: [],
              tenureWithPrimaryBank: '',
              financialConduct: undefined,
              atoConduct: undefined,
            },
            personalDetails: {
              firstName: '',
              middleName: '',
              lastName: '',
              contactNumber: '',
              email: '',
              role: '',
              address: {
                placeId: '',
                streetNumber: '',
                streetName: '',
                streetType: '',
                suburb: '',
                state: '',
                postcode: '',
                fullAddress: '',
              },
            },
            questionBlock: {
              initialRequirements: '',
              customerBackground: '',
              businessStrategy: '',
              numberOfEmployees: '',
            },
          },
        }
      : null),
    mode: 'onChange',
  });

  const { setValue, watch } = methods;

  const activeBorrower = watch('activeBorrower');
  const [open, close] = useModal(Modal.ExistingEntitiesDrawer);

  const selectExistingEntity = useCallback(
    (business: App.Data.Applications.BusinessData) => {
      setValue('activeBorrower.abn', business.abnNumber);
      setValue('activeBorrower.acn', business.acnNumber);
      setValue('activeBorrower.businessName', business.registeredBusinessName);
      setValue('activeBorrower.legalEntityName', business.registeredBusinessName);
      setValue('activeBorrower.website', business.id);
      setValue('activeBorrower.entityType', '5-1');
      setValue('activeBorrower.industry', 'Accounting');
      setValue('activeBorrower.address.fullAddress', business.address);
      close();
    },
    [setValue, close]
  );

  return (
    <FormProvider {...methods}>
      <PageContainer>
        <PageHeader>
          <PageTitle title={'Enquiry'} />
        </PageHeader>

        <PageContent spacing={2}>
          <KeyContactTable
            keyContacts={keyContacts ?? []}
            isKeyContactsLoading={isKeyContactsLoading}
            isKeyContactsError={isKeyContactsError}
            isKeyContactsSuccess={isKeyContactsSuccess}
          />

          <PrimaryBorrowerSummary openModal={open} activeBorrower={activeBorrower} />

          <QuestionnaireBlock />

          <LendersBanking />
        </PageContent>

        <EntitySearchDrawer selectExistingEntity={selectExistingEntity} />

        <PageActions
          primaryAction={{
            text: 'Next',
            onClick: () => undefined,
          }}
        />
      </PageContainer>
    </FormProvider>
  );
};
