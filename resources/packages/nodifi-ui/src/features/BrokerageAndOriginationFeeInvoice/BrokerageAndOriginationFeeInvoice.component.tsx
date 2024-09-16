import { CurrencyField, FieldWrapper } from '@/components';
import { MAX_QUOTABLE_VALUE } from '@/constants';
import { useApplication, useLenders, useSuggestedTarget } from '@/hooks';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';
import { maskitoParseNumber } from '@maskito/kit';
import { Download, OpenInNew } from '@mui/icons-material';
import {
  Autocomplete,
  Box,
  Button,
  CircularProgress,
  Grid,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { ReactElement, useCallback, useEffect } from 'react';
import { Controller, useForm } from 'react-hook-form';
import {
  BrokerageAndOriginationFeeInvoiceForm,
  BrokerageAndOriginationFeeInvoiceProps,
  BrokerageAndOriginationInvoiceDownloadType,
} from './BrokerageAndOriginationFeeInvoice.types';

export const BrokerageAndOriginationFeeInvoice = ({
  applicationGuid,
  onClickPreview,
  onClickDownload,
}: BrokerageAndOriginationFeeInvoiceProps): ReactElement => {
  const {
    register,
    formState: { errors },
    setValue,
    control,
    watch,
    getValues,
    trigger,
  } = useForm<BrokerageAndOriginationFeeInvoiceForm>({
    defaultValues: {
      lender: null,
      invoiceTo: null,
      date: new Date(),
    },
  });

  const { data: lenders, isSuccess: isLenderSuccess } = useLenders();
  const { data: application, isSuccess: isApplicationSuccess } = useApplication(applicationGuid);
  const {
    data: suggestedTarget,
    isSuccess: isSuggestedTargetSuccess,
    isPreviousData: isSuggestedTargetPreviousData,
  } = useSuggestedTarget(getValues().invoiceType, getValues().lender?.slug ?? null, applicationGuid);

  const handleInvoiceTypeChange = useCallback(
    (newInvoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType) => {
      const newPrice =
        newInvoiceType === EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage
          ? application?.loan?.actualBrokerCommission.value
          : application?.loan?.originationFee.value;

      setValue('invoiceType', newInvoiceType);
      setValue('price', newPrice ?? '');
      setValue(
        'description',
        `${newInvoiceType} Fee - ${
          application?.loan?.lenderReference ? application.loan.lenderReference : '{Lender Reference Number}'
        }`
      );
    },
    [application, setValue]
  );

  const [invoiceType, lender, invoiceTo] = watch(['invoiceType', 'lender', 'invoiceTo']);
  useEffect(() => {
    if (invoiceType && lender && !isSuggestedTargetPreviousData && isSuggestedTargetSuccess && !invoiceTo) {
      setValue('invoiceTo', suggestedTarget);
    }
  }, [
    invoiceType,
    lender,
    invoiceTo,
    suggestedTarget,
    isSuggestedTargetPreviousData,
    isSuggestedTargetSuccess,
    setValue,
  ]);

  const handlePreviewAndDownload = useCallback(
    async (type: BrokerageAndOriginationInvoiceDownloadType) => {
      const validated = await trigger();

      if (validated) {
        const data = getValues();

        if (!data.lender || !data.invoiceTo) return;

        const payload = {
          invoiceType: data.invoiceType,
          lender: data.lender.slug as TypeOfEnumsLenderSlug,
          invoiceTo: data.invoiceTo,
          invoiceDate: data.date,
          invoiceReference: data.reference,
          lineItemDescription: data.description,
          lineItemPrice: String(maskitoParseNumber(data.price)),
          accountName: data.accountName,
          accountBsb: data.accountBsb,
          accountNumber: data.accountNumber,
        };

        type === 'Preview' && onClickPreview(payload);
        type === 'Download' && onClickDownload(payload);
      }
    },
    [onClickPreview, onClickDownload, trigger, getValues]
  );

  if (!isLenderSuccess || !isApplicationSuccess) {
    return <CircularProgress />;
  }

  return (
    <Stack direction="column">
      <Grid container columnSpacing={2}>
        <Grid item sm={12}>
          <Typography marginBottom={3} variant="h2">
            Tax Invoice
          </Typography>
          <Typography marginBottom={2} variant="body1">
            Complete the fields below to generate a tax invoice document which can be used for brokerage or origination
            fees.
          </Typography>
          <Typography marginBottom={1} variant="h3">
            Setup
          </Typography>
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper
            fieldId="taxInvoiceInvoiceType"
            label="Invoice Type"
            error={!!errors.invoiceType}
            errorMessage={errors.invoiceType?.message}
            renderField={() => (
              <Controller
                control={control}
                name="invoiceType"
                rules={{
                  required: 'Invoice type is required.',
                }}
                render={({ field }) => (
                  <ToggleButtonGroup
                    {...field}
                    onChange={(_, newValue) => newValue && handleInvoiceTypeChange(newValue)}
                    exclusive
                    fullWidth
                  >
                    <ToggleButton value="Brokerage">Brokerage</ToggleButton>
                    <ToggleButton value="Origination">Origination</ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceLender"
            label="Lender"
            error={!!errors.lender}
            errorMessage={errors.lender?.message}
            renderField={() => (
              <Controller
                control={control}
                name="lender"
                rules={{
                  required: 'Lender is required.',
                }}
                render={({ field }) => (
                  <>
                    <Autocomplete
                      {...field}
                      value={field.value as App.Data.LenderData}
                      onChange={(_, data) => field.onChange(data)}
                      isOptionEqualToValue={(option, value) => option.slug === value.slug}
                      disableClearable
                      openOnFocus={false}
                      id="brokerageAndOriginationFeeInvoiceLender"
                      fullWidth
                      options={lenders}
                      getOptionLabel={(option) => option.name}
                      renderInput={(params) => <TextField {...params} />}
                    />
                  </>
                )}
              />
            )}
          />
        </Grid>

        <Grid item sm={12}>
          <Typography marginBottom={1} variant="h3">
            Invoice Details
          </Typography>
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceInvoiceTo"
            label="Invoice To"
            error={!!errors.invoiceTo}
            errorMessage={errors.invoiceTo?.message}
            helpText={
              isSuggestedTargetSuccess && getValues().invoiceType && getValues().lender
                ? `Suggested from setup: Invoice to ${suggestedTarget}.`
                : ''
            }
            renderField={() => (
              <Controller
                control={control}
                name="invoiceTo"
                rules={{
                  required: 'Invoice must have a target.',
                }}
                render={({ field }) => (
                  <Autocomplete
                    {...field}
                    value={field.value as TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget}
                    disableClearable
                    id="brokerageAndOriginationFeeInvoiceInvoiceTo"
                    onChange={(_, option) => field.onChange(option)}
                    fullWidth
                    options={Object.values(EnumsDocumentsBrokerageAndOriginationInvoiceTarget)}
                    renderInput={(params) => <TextField {...params} />}
                  />
                )}
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceDate"
            label="Invoice Date"
            error={!!errors.date}
            errorMessage={errors.date?.message}
            renderField={() => (
              <Controller
                control={control}
                name="date"
                rules={{
                  required: 'Invoice date is required.',
                }}
                render={({ field }) => (
                  <DesktopDatePicker
                    slotProps={{
                      textField: {
                        required: true,
                        id: 'brokerageAndOriginationFeeInvoiceDate',
                      },
                    }}
                    value={field.value}
                    onChange={(newValue) => newValue && field.onChange(newValue)}
                  />
                )}
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceReference"
            label="Invoice Reference"
            helpText="A unique reference so this invoice can be reconciled in your accounting system."
            error={!!errors.reference}
            errorMessage={errors.reference?.message}
            renderField={() => (
              <TextField
                {...register('reference', {
                  required: 'Reference is required',
                  maxLength: { value: 32, message: 'Max length is 32 characters' },
                })}
                id="brokerageAndOriginationFeeInvoiceReference"
                placeholder="#ABC-123"
              />
            )}
          />
        </Grid>

        <Grid item sm={12}>
          <Typography marginBottom={1} variant="h3">
            Item
          </Typography>
        </Grid>

        <Grid item xs={12} sm={9}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceDescription"
            label="Description"
            error={!!errors.description}
            errorMessage={errors.description?.message}
            renderField={() => (
              <TextField
                {...register('description', {
                  required: 'Description is required',
                  maxLength: { value: 256, message: 'Max length is 256 characters' },
                })}
                id="brokerageAndOriginationFeeInvoiceDescription"
                placeholder="{invoice_type} - {lender_reference}"
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoicePrice"
            label="Price"
            helpText="Inclusive of GST"
            error={!!errors.price}
            errorMessage={errors.price?.message}
            renderField={() => (
              <CurrencyField
                decimalScale={2}
                control={control}
                name={'price'}
                id="brokerageAndOriginationFeeInvoicePrice"
                rules={{
                  required: 'Price is required',
                  min: 0,
                }}
                maxValue={MAX_QUOTABLE_VALUE}
              />
            )}
          />
        </Grid>

        <Grid item sm={12}>
          <Typography marginBottom={1} variant="h3">
            Payee Details
          </Typography>
        </Grid>

        <Grid item xs={12} sm={4}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceAccountName"
            label="Account Name"
            error={!!errors.accountName}
            errorMessage={errors.accountName?.message}
            renderField={() => (
              <TextField
                {...register('accountName', {
                  required: 'Account name is required',
                  maxLength: { value: 32, message: 'Max length is 32 characters' },
                })}
                id="brokerageAndOriginationFeeInvoiceAccountName"
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={4}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceBsb"
            label="Account BSB"
            error={!!errors.accountBsb}
            errorMessage={errors.accountBsb?.message}
            renderField={() => (
              <TextField
                {...register('accountBsb', {
                  required: 'BSB is required.',
                  pattern: { value: /^([0-9]{6}|[0-9-\s]{7})$/, message: 'BSB must be valid.' },
                })}
                id="brokerageAndOriginationFeeInvoiceBsb"
              />
            )}
          />
        </Grid>

        <Grid item xs={12} sm={4}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceAccountNumber"
            label="Account Number"
            error={!!errors.accountNumber}
            errorMessage={errors.accountNumber?.message}
            renderField={() => (
              <TextField
                {...register('accountNumber', {
                  required: 'Account number is required.',
                  pattern: { value: /^[0-9\s]+$/, message: 'Account number must valid.' },
                })}
                id="brokerageAndOriginationFeeInvoiceAccountNumber"
              />
            )}
          />
        </Grid>

        <Grid item sm={12}>
          <Box
            sx={{
              marginTop: 2,
              marginBottom: 1,
              display: 'flex',
              justifyContent: 'end',
              alignItems: 'center',
            }}
          >
            <Stack direction="row" alignItems="center" spacing={1} useFlexGap>
              <Button
                size="small"
                startIcon={<OpenInNew />}
                color="primary"
                variant="outlined"
                onClick={() => handlePreviewAndDownload('Preview')}
              >
                Preview PDF
              </Button>
              <Button
                size="small"
                startIcon={<Download />}
                color="primary"
                variant={'contained'}
                onClick={() => handlePreviewAndDownload('Download')}
              >
                Download PDF
              </Button>
            </Stack>
          </Box>
        </Grid>
      </Grid>
    </Stack>
  );
};
