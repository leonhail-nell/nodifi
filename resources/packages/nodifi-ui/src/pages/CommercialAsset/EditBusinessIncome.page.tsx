import { zodResolver } from '@hookform/resolvers/zod';
import { Box } from '@mui/material';
import { NodifiEnumValuesIncomeVerificationMethod, NodifiEnumValuesReportingPeriod } from '@nodifi/types';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AutocompleteField,
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { useBusiness, useCreateOrUpdateBusinessIncome, useEntityStructureBusinessIncome, useNode } from '../../hooks';
import { useNotifications } from '../../providers';
import { EditBusinessIncomeFormSchemaType, editBusinessIncomeFormSchema } from '../../schemas';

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
          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              label={'Income Verification Method'}
              fieldId={'incomeVerificationMethod'}
              renderField={(error, id) => (
                <AutocompleteField
                  control={control}
                  name={'incomeVerificationMethod'}
                  options={Object.values(NodifiEnumValuesIncomeVerificationMethod)}
                  id={id}
                  error={error}
                  fullWidth
                />
              )}
            />

            <FieldWrapper
              label={'Reporting Period'}
              fieldId={'reportingPeriod'}
              renderField={(error, id) => (
                <AutocompleteField
                  control={control}
                  name={'reportingPeriod'}
                  options={Object.values(NodifiEnumValuesReportingPeriod)}
                  id={id}
                  error={error}
                  fullWidth
                />
              )}
            />

            <Box />
            <Box />

            <FieldWrapper
              label={'Revenue'}
              fieldId={'revenue'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  error={error}
                  control={control}
                  name={'revenue'}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

            <FieldWrapper
              label={'Depreciation'}
              fieldId={'depreciation'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  error={error}
                  control={control}
                  name={'depreciation'}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

            <FieldWrapper
              label={'Profit Before Tax (Annual)'}
              fieldId={'profitBeforeTaxAnnual'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  error={error}
                  control={control}
                  name={'profitBeforeTaxAnnual'}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGrid>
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
