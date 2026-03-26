import {
  Autocomplete,
  Stack,
  styled,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { useEffect, useMemo } from 'react';
import { Controller, useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import { DateFormat } from '../../constants';
import { useApplication, useLenders, useSuggestedTarget } from '../../hooks';
import { BrokerageAndOriginationInvoiceFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CheckButton } from '../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../Forms/CheckButtonField/CheckButtonField.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

const StyledFooterCell = styled(TableCell)(({ theme }) => ({
  '&.MuiTableCell-footer': {
    borderTop: `solid 1px ${theme.palette.grey[200]}`,
    borderBottom: 'none',
    backgroundColor: 'white',
    cursor: 'auto',
  },
}));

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

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'brokerageAndOriginationFeeInvoiceForm.lineItems',
  });

  const selectedLender = watch('brokerageAndOriginationFeeInvoiceForm.lenderSlug');
  const invoiceType = watch('brokerageAndOriginationFeeInvoiceForm.invoiceType');
  const invoiceTo = watch('brokerageAndOriginationFeeInvoiceForm.invoiceTo');

  const lineItems = useWatch({ name: 'brokerageAndOriginationFeeInvoiceForm.lineItems', control });

  const {
    data: suggestedTarget,
    isSuccess: isSuggestedTargetSuccess,
    isPlaceholderData: isSuggestedTargetPlaceholderData,
  } = useSuggestedTarget(invoiceType, selectedLender, application);

  const totalPrice = useMemo(() => {
    return (lineItems || []).map((item) => Number(item.priceIncGst) || 0).reduce((a, b) => a + b, 0);
  }, [lineItems]);

  const invoiceToHelperText = useMemo(
    () =>
      isSuggestedTargetSuccess && invoiceType && selectedLender && suggestedTarget
        ? `Suggested from setup: Invoice to ${suggestedTarget}.`
        : '',
    [isSuggestedTargetSuccess, invoiceType, selectedLender, suggestedTarget]
  );

  const shouldSetInvoiceTo = useMemo(
    () => invoiceType && selectedLender && !isSuggestedTargetPlaceholderData && !invoiceTo,
    [invoiceTo, invoiceType, isSuggestedTargetPlaceholderData, selectedLender]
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

  useEffect(() => {
    const subscription = watch((value, { name, type: changeType }) => {
      if (changeType === 'change' && name === 'brokerageAndOriginationFeeInvoiceForm.invoiceType') {
        const selectedInvoiceTypes = value?.brokerageAndOriginationFeeInvoiceForm?.invoiceType ?? [];

        selectedInvoiceTypes.forEach((type) => {
          if (!fields.some((field) => field.type === type)) {
            const newPrice =
              type === EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage
                ? applicationData?.loan?.actualBrokerCommission?.value
                : type === EnumsDocumentsBrokerageAndOriginationInvoiceType.Rebate
                  ? applicationData?.loan?.actualLenderRebate?.value
                  : applicationData?.loan?.originationFee?.value;
            append({
              type: type ?? '',
              description: `${type} Fee - `,
              priceIncGst: newPrice ?? '',
            });
          }
        });

        fields.forEach((field, idx) => {
          if (!selectedInvoiceTypes.includes(field.type)) {
            remove(idx);
          }
        });
      }
    });

    return () => subscription.unsubscribe();
  }, [
    watch,
    append,
    remove,
    fields,
    applicationData?.loan?.actualBrokerCommission,
    applicationData?.loan?.actualLenderRebate,
    applicationData?.loan?.originationFee,
  ]);

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h4'}>
          Setup
          <LayoutGrid columnSpacing={2} breakPoints={{ lg: 9, md: 6 }}>
            <FieldWrapper
              fieldId="taxInvoiceInvoiceType"
              label={'Invoice Type'}
              error={!!errors?.brokerageAndOriginationFeeInvoiceForm?.invoiceType}
              errorMessage={errors?.brokerageAndOriginationFeeInvoiceForm?.invoiceType?.message}
              renderField={() => (
                <CheckButtonField control={control} name={'brokerageAndOriginationFeeInvoiceForm.invoiceType'}>
                  {Object.values(EnumsDocumentsBrokerageAndOriginationInvoiceType).map((invoiceTypes) => (
                    <CheckButton fullWidth key={invoiceTypes} title={invoiceTypes} value={invoiceTypes} />
                  ))}
                </CheckButtonField>
              )}
            />
          </LayoutGrid>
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

      <Stack spacing={2}>
        <Typography variant={'h4'}>Items</Typography>
        {errors.brokerageAndOriginationFeeInvoiceForm?.lineItems && (
          <Typography color="error" variant="body2">
            {errors.brokerageAndOriginationFeeInvoiceForm.lineItems.message}
          </Typography>
        )}
        <TableContainer>
          <Table>
            <TableHead>
              <TableRow>
                <TableCell align="left" width={650}>
                  Description
                </TableCell>
                <TableCell align="right" width={200}>
                  Price (inc. GST)
                </TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {fields.length ? (
                fields.map((field, index) => (
                  <TableRow key={field.id}>
                    <TableCell align="left" sx={{ paddingX: 2 }}>
                      <FieldWrapper
                        fieldId={`brokerageAndOriginationFeeInvoiceForm.lineItems.${index}.description`}
                        error={!!errors.brokerageAndOriginationFeeInvoiceForm?.lineItems?.[index]?.description}
                        disableHelperText
                        errorMessage={
                          errors.brokerageAndOriginationFeeInvoiceForm?.lineItems?.[index]?.description?.message
                        }
                        renderField={(error, id) => (
                          <TextField
                            {...register(`brokerageAndOriginationFeeInvoiceForm.lineItems.${index}.description`)}
                            id={id}
                            error={error}
                            placeholder="{invoice_type} - {lender_reference}"
                          />
                        )}
                      />
                    </TableCell>
                    <TableCell align="right">
                      <FieldWrapper
                        fieldId={`brokerageAndOriginationFeeInvoiceForm.lineItems.${index}.priceIncGst`}
                        error={!!errors.brokerageAndOriginationFeeInvoiceForm?.lineItems?.[index]?.priceIncGst}
                        disableHelperText
                        errorMessage={
                          errors.brokerageAndOriginationFeeInvoiceForm?.lineItems?.[index]?.priceIncGst?.message
                        }
                        renderField={(error, id) => (
                          <CurrencyField
                            id={id}
                            control={control}
                            name={`brokerageAndOriginationFeeInvoiceForm.lineItems.${index}.priceIncGst`}
                            error={error}
                            decimalScale={2}
                            placeholder={'0.00'}
                          />
                        )}
                      />
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell align={'left'} colSpan={2}>
                    No items added.
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
            <TableFooter>
              <TableRow>
                <StyledFooterCell align="right">Total</StyledFooterCell>
                <StyledFooterCell align="right">{formatCurrency(totalPrice)}</StyledFooterCell>
              </TableRow>
            </TableFooter>
          </Table>
        </TableContainer>
      </Stack>
    </Stack>
  );
};
