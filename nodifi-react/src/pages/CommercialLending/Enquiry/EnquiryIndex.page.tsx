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
import { useEnquiry, useModal, useUpdateEnquiry } from '@/hooks';
import { EnquiryFormSchemaType, enquirySchema } from '@/pages';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EnquiryIndex = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  const { data: enquiry, isSuccess: isEnquirySuccess, isLoading: isEnquiryLoading } = useEnquiry(application);
  const updateEnquiry = useUpdateEnquiry(application);

  const methods = useForm<EnquiryFormSchemaType, EnquiryFormSchemaType>({
    resolver: zodResolver(enquirySchema),
    defaultValues: {
      lendersBanking: {
        primaryBank: null,
        otherLenders: [],
        yearsWithPrimaryBank: '',
        financialConduct: null,
        atoConduct: null,
      },
      questionBlock: {
        initialRequirements: '',
        customerBackground: '',
        businessStrategy: '',
        numberOfEmployees: '',
      },
    },
    ...(enquiry
      ? {
          values: enquiry,
        }
      : null),
    mode: 'onChange',
  });

  const [open] = useModal(Modal.ExistingEntitiesDrawer);

  const handleNext = useCallback(() => {
    methods.handleSubmit((enquiry: EnquiryFormSchemaType) => {
      updateEnquiry.mutate(enquiry, { onSuccess: () => navigate(`../discovery`, { relative: 'path' }) });
    })();
  }, [navigate, methods, updateEnquiry]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Enquiry'} />
      </PageHeader>

      <PageContent spacing={2}>
        <FormProvider {...methods}>
          <KeyContactTable
            keyContacts={enquiry?.keyContacts ?? []}
            isKeyContactsSuccess={isEnquirySuccess}
            isKeyContactsLoading={isEnquiryLoading}
          />

          <PrimaryBorrowerSummary openModal={open} activeBorrower={enquiry?.primaryBorrower} />

          {isEnquirySuccess && <QuestionnaireBlock />}

          <LendersBanking />
        </FormProvider>
      </PageContent>

      <EntitySearchDrawer />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => handleNext(),
        }}
      />
    </PageContainer>
  );
};
