import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, MAX_QUOTABLE_VALUE } from '../../constants';
import { useApplication, useLenders, useSuggestedTarget } from '../../hooks';
import { BrokerageAndOriginationInvoiceFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export const BrokerageAndOriginationFeeInvoiceForm = ({ application }: { application: string }) => {
  const { data: applicationData } = useApplication(application);
  const { data: lenders } = useLenders();

  const {
    control,
    setValue,
    watch,
    register,
    formState: { errors },
  } = useFormContext<{ brokerageAndOriginationFeeInvoiceForm: BrokerageAndOriginationInvoiceFormSchemaType }>();

  const selectedLender = watch('brokerageAndOriginationFeeInvoiceForm.lenderSlug');
  const invoiceType = watch('brokerageAndOriginationFeeInvoiceForm.invoiceType');
  const invoiceTo = watch('brokerageAndOriginationFeeInvoiceForm.invoiceTo');

  const {
    data: suggestedTarget,
    isSuccess: isSuggestedTargetSuccess,
    isPlaceholderData: isSuggestedTargetPlaceholderData,
  } = useSuggestedTarget(invoiceType, selectedLender, application);

  const invoiceToHelperText = useMemo(
    () =>
      isSuggestedTargetSuccess && invoiceType && selectedLender
        ? `Suggested from setup: Invoice to ${suggestedTarget}.`
        : '',
    [isSuggestedTargetSuccess, invoiceType, selectedLender, suggestedTarget]
  );

  const shouldSetInvoiceTo = useMemo(
    () => invoiceType && selectedLender && !isSuggestedTargetPlaceholderData && !invoiceTo,
    [invoiceTo, invoiceType, isSuggestedTargetPlaceholderData, selectedLender]
  );

  const handleInvoiceTypeChange = useCallback(
    (newInvoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType) => {
      const newPrice =
        newInvoiceType === EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage
          ? applicationData?.loan?.actualBrokerCommission.value
          : newInvoiceType === EnumsDocumentsBrokerageAndOriginationInvoiceType.Rebate
            ? applicationData?.loan?.actualLenderRebate.value
            : applicationData?.loan?.originationFee.value;

      setValue(
        'brokerageAndOriginationFeeInvoiceForm.lineItemDescription',
        `${newInvoiceType} Fee - ${applicationData?.loan?.lenderReference ?? '{Lender Reference Number}'}`,
        { shouldValidate: true }
      );
      setValue('brokerageAndOriginationFeeInvoiceForm.priceIncGst', newPrice ?? '', { shouldValidate: true });
    },
    [
      applicationData?.loan?.actualBrokerCommission,
      applicationData?.loan?.originationFee,
      applicationData?.loan?.lenderReference,
      applicationData?.loan?.actualLenderRebate,
      setValue,
    ]
  );

  useEffect(() => {
    if (shouldSetInvoiceTo && isSuggestedTargetSuccess) {
      setValue('brokerageAndOriginationFeeInvoiceForm.invoiceTo', suggestedTarget, { shouldValidate: true });
    }

    if (!selectedLender && applicationData?.loan?.lender?.slug) {
      setValue('brokerageAndOriginationFeeInvoiceForm.lenderSlug', applicationData?.loan?.lender?.slug);
    }
  }, [
    shouldSetInvoiceTo,
    suggestedTarget,
    isSuggestedTargetSuccess,
    setValue,
    selectedLender,
    applicationData?.loan?.lender?.slug,
  ]);

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h4'}>
          Setup
          <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId="taxInvoiceInvoiceType"
              label={'Invoice Type'}
              error={!!errors?.brokerageAndOriginationFeeInvoiceForm?.invoiceType}
              errorMessage={errors?.brokerageAndOriginationFeeInvoiceForm?.invoiceType?.message}
              renderField={() => (
                <ToggleButtonField
                  id={'invoiceType'}
                  name={'brokerageAndOriginationFeeInvoiceForm.invoiceType'}
                  control={control}
                  onChange={(_, value) => handleInvoiceTypeChange(value)}
                  shouldUnregister
                  exclusive
                  clearable
                >
                  <ToggleButton value={EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage}>
                    Brokerage
                  </ToggleButton>
                  <ToggleButton value={EnumsDocumentsBrokerageAndOriginationInvoiceType.Origination}>
                    Origination
                  </ToggleButton>
                  <ToggleButton value={EnumsDocumentsBrokerageAndOriginationInvoiceType.Rebate}>Rebate</ToggleButton>
                </ToggleButtonField>
              )}
            />
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceLender"
              label="Lender"
              error={!!errors?.brokerageAndOriginationFeeInvoiceForm?.lenderSlug}
              errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.lenderSlug?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'brokerageAndOriginationFeeInvoiceForm.lenderSlug'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id="lenderSlug"
                      options={lenders ?? []}
                      getOptionLabel={(option) => option.name}
                      value={lenders?.find((lender) => lender.slug === value) ?? null}
                      onChange={(_, data) => onChange(data?.slug)}
                      openOnFocus={false}
                      isOptionEqualToValue={(option, value) => option.slug === value.slug}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGrid>
        </Typography>
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h4'}>
          Invoice Details
          <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceForm.invoiceTo"
              label="Invoice To"
              error={!!errors.brokerageAndOriginationFeeInvoiceForm?.invoiceTo}
              errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.invoiceTo?.message}
              helpText={invoiceToHelperText}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'brokerageAndOriginationFeeInvoiceForm.invoiceTo'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id="invoiceTo"
                      value={
                        Object.values(EnumsDocumentsBrokerageAndOriginationInvoiceTarget).find((o) => o === value) ??
                        null
                      }
                      onChange={(_, option) => onChange(option ?? null)}
                      options={Object.values(EnumsDocumentsBrokerageAndOriginationInvoiceTarget)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
              <FieldWrapper
                fieldId={'brokerageAndOriginationFeeInvoiceDate'}
                label={'Invoice Date'}
                error={!!errors.brokerageAndOriginationFeeInvoiceForm?.invoiceDate}
                errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.invoiceDate?.message}
                renderField={(error, id) => (
                  <DatePickerField
                    id={id}
                    control={control}
                    name={'brokerageAndOriginationFeeInvoiceForm.invoiceDate'}
                    format={DateFormat.DAY_MONTH_YEAR}
                    error={error}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
              <FieldWrapper
                fieldId="brokerageAndOriginationFeeInvoiceReference"
                label="Invoice Reference"
                helpText="A unique reference so this invoice can be reconciled in your accounting system."
                error={!!errors.brokerageAndOriginationFeeInvoiceForm?.invoiceReference}
                errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.invoiceReference?.message}
                renderField={(error, id) => (
                  <TextField
                    {...register('brokerageAndOriginationFeeInvoiceForm.invoiceReference')}
                    id={id}
                    error={error}
                    placeholder="#ABC-123"
                  />
                )}
              />
            </LayoutGridItem>
          </LayoutGrid>
        </Typography>
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h4'}>
          Item
          <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 8 }}>
              <FieldWrapper
                fieldId="brokerageAndOriginationFeeInvoiceDescription"
                label="Description"
                error={!!errors.brokerageAndOriginationFeeInvoiceForm?.lineItemDescription}
                errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.lineItemDescription?.message}
                renderField={(error, id) => (
                  <TextField
                    {...register('brokerageAndOriginationFeeInvoiceForm.lineItemDescription')}
                    id={id}
                    error={error}
                    placeholder="{invoice_type} - {lender_reference}"
                  />
                )}
              />
            </LayoutGridItem>

            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoicePrice"
              label="Price"
              helpText="Inclusive of GST"
              error={!!errors.brokerageAndOriginationFeeInvoiceForm?.priceIncGst}
              errorMessage={errors.brokerageAndOriginationFeeInvoiceForm?.priceIncGst?.message}
              renderField={(error, id) => (
                <CurrencyField
                  decimalScale={2}
                  control={control}
                  name={'brokerageAndOriginationFeeInvoiceForm.priceIncGst'}
                  id={id}
                  error={error}
                  maxValue={MAX_QUOTABLE_VALUE}
                />
              )}
            />
          </LayoutGrid>
        </Typography>
      </Stack>
    </Stack>
  );
};
