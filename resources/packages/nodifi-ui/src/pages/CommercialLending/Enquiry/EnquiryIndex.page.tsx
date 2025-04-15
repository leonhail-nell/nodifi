import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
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
  UnsavedChangesDialog,
} from '../../../components';
import { Modal } from '../../../constants';
import { useEnquiry, useModal, useUpdateEnquiry } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EnquiryFormSchemaType, enquirySchema } from '../../../schemas';

export const EnquiryIndex = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: enquiry, isSuccess: isEnquirySuccess, isLoading: isEnquiryLoading } = useEnquiry(application);
  const updateEnquiry = useUpdateEnquiry({
    onError: () => addNotification({ title: 'Failed to update enquiry', severity: 'error' }),
  });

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

  const {
    handleSubmit,
    formState: { isValid },
  } = methods;

  const [open] = useModal(Modal.ExistingEntitiesDrawer);

  const handleOnNavigate = useCallback(() => {
    handleSubmit(
      (enquiry: EnquiryFormSchemaType) => updateEnquiry.mutate({ application, data: enquiry }),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateEnquiry, application]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Enquiry'} />
      </PageHeader>

      <PageContent spacing={2}>
        <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleOnNavigate} />

        <FormProvider {...methods}>
          <KeyContactTable
            keyContacts={enquiry?.keyContacts ?? []}
            isKeyContactsSuccess={isEnquirySuccess}
            isKeyContactsLoading={isEnquiryLoading}
          />

          <PrimaryEntitySummary openModal={open} activeBorrower={enquiry?.primaryBorrower} />

          {isEnquirySuccess && <QuestionnaireBlock />}

          <LendersBanking />
        </FormProvider>
      </PageContent>

      <EntitySearchDrawer />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../discovery'),
        }}
      />
    </PageContainer>
  );
};
