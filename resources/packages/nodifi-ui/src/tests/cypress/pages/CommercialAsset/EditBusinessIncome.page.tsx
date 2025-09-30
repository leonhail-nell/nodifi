import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EditBusinessIncomeForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../../../components';
import {
  useBusiness,
  useCreateOrUpdateBusinessIncome,
  useEntityStructureBusinessIncome,
  useNode,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditBusinessIncomeFormSchemaType, editBusinessIncomeFormSchema } from '../../../../schemas';

export type EditBusinessIncomeType = {
  incomeVerificationMethod: string | null;
  reportingPeriod: string | null;
  revenue: string;
  depreciation: string;
  profitBeforeTaxAnnual: string;
};

export const EditBusinessIncome = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: business, isLoading } = useBusiness(application, node.data?.entity.id);
  const { data: businessIncome, isSuccess } = useEntityStructureBusinessIncome(application, node.data?.entity.id);
  const { mutate: createOrUpdateBusinessIncome } = useCreateOrUpdateBusinessIncome({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business income' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business income' }),
  });
  const methods = useForm<EditBusinessIncomeFormSchemaType>({
    resolver: zodResolver(editBusinessIncomeFormSchema),
    defaultValues: {
      incomeVerificationMethod: null,
      reportingPeriod: null,
      revenue: '',
      depreciation: '',
      profitBeforeTaxAnnual: '',
    },
    mode: 'onBlur',
    ...(isSuccess && { values: businessIncome }),
  });
  const {
    handleSubmit,
    control,
    formState: { isValid, isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    if (!application || !isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        createOrUpdateBusinessIncome({
          application,
          business: node.data?.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, createOrUpdateBusinessIncome, handleSubmit, isDirty, node.data?.entity.id]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Add Business Income" subtitle={business?.legalEntityName} />
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent isLoading={isLoading}>
        <FormProvider {...methods}>
          <EditBusinessIncomeForm control={control} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../assets-and-liabilities'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../details'),
        }}
      />
    </PageContainer>
  );
};
export default EditBusinessIncome;
