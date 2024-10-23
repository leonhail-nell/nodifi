import {
  EntitySearchDrawer,
  KeyContactTable,
  LendersBanking,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PrimaryEntitySummary,
  QuestionnaireBlock,
} from '@/components';
import { Modal } from '@/constants';
import { useEnquiry, useModal, useUpdateEnquiry } from '@/hooks';
import { useNotifications } from '@/providers';
import { EnquiryFormSchemaType, enquirySchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EnquiryIndex = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const { data: enquiry, isSuccess: isEnquirySuccess, isLoading: isEnquiryLoading } = useEnquiry(application);
  const updateEnquiry = useUpdateEnquiry();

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

  const { handleSubmit } = methods;
  const [open] = useModal(Modal.ExistingEntitiesDrawer);

  const handleNext = useCallback(() => {
    handleSubmit((enquiry: EnquiryFormSchemaType) =>
      updateEnquiry.mutate(
        { application, data: enquiry },
        {
          onSuccess: () => navigate('../discovery'),
          onError: () => addNotification({ title: 'Failed to update enquiry', severity: 'error' }),
        }
      )
    )();
  }, [handleSubmit, updateEnquiry, application, navigate, addNotification]);

  const onNavigate = useCallback(() => {
    handleSubmit((enquiry: EnquiryFormSchemaType) => updateEnquiry.mutate({ application, data: enquiry }))();
  }, [handleSubmit, updateEnquiry, application]);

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
            onNavigate={onNavigate}
          />

          <PrimaryEntitySummary openModal={open} activeBorrower={enquiry?.primaryBorrower} onNavigate={onNavigate} />

          {isEnquirySuccess && <QuestionnaireBlock />}

          <LendersBanking />
        </FormProvider>
      </PageContent>

      <EntitySearchDrawer />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: handleNext,
        }}
      />
    </PageContainer>
  );
};
