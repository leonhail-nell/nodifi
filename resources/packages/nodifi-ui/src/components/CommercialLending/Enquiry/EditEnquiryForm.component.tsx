import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useEnquiry, useModal, useUpdateEnquiry, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EnquiryFormSchemaType, enquirySchema } from '../../../schemas';
import { EntitySearchDrawer } from '../../Blocks/CommercialLending/Enquiry/EntitySearchDrawer.component';
import { KeyContactTable } from '../../Blocks/CommercialLending/Enquiry/KeyContactTable.component';
import { LendersBanking } from '../../Blocks/CommercialLending/Enquiry/LendersBanking.component';
import { PrimaryEntitySummary } from '../../Blocks/CommercialLending/Enquiry/PrimaryEntitySummary.component';
import { QuestionnaireBlock } from '../../Blocks/CommercialLending/Enquiry/QuestionnaireBlock.component';
import { UnsavedChangesDialog } from '../../FinancialScorecard/UnsavedChangesDialog.component';

export const EditEnquiryForm = () => {
  const { application } = useValidatedParams(['application']);
  const { addNotification } = useNotifications();
  const { data: enquiry, isSuccess: isEnquirySuccess, isPending: isEnquiryLoading } = useEnquiry(application);
  const { mutate: updateEnquiry } = useUpdateEnquiry();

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
        managementExperience: '',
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
      (enquiry: EnquiryFormSchemaType) =>
        updateEnquiry(
          { application, data: enquiry },
          {
            onError: () => addNotification({ title: 'Failed to update enquiry', severity: 'error' }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateEnquiry, application, addNotification]);

  return (
    <Stack spacing={2}>
      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleOnNavigate} />

      <FormProvider {...methods}>
        <KeyContactTable
          keyContacts={enquiry?.keyContacts ?? []}
          isKeyContactsSuccess={isEnquirySuccess}
          isKeyContactsLoading={isEnquiryLoading}
        />

        <PrimaryEntitySummary application={application} openModal={open} activeBorrower={enquiry?.primaryBorrower} />

        {isEnquirySuccess && <QuestionnaireBlock />}

        <LendersBanking />
      </FormProvider>
      <EntitySearchDrawer />
    </Stack>
  );
};
