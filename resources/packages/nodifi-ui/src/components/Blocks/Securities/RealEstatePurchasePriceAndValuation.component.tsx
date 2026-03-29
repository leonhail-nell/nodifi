import {
  Autocomplete,
  Divider,
  FormHelperText,
  FormLabel,
  InputAdornment,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { EnumsPurchasesValuationMethod } from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import currency from 'currency.js';
import { useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { SecuritiesEditFormSchemaType } from '../../../schemas';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

const valuationMethodOptions = [
  { label: "Owner's Estimated Market Value", value: EnumsPurchasesValuationMethod.OwnersEstimatedMarketValue },
  { label: 'Licensed Valuation', value: EnumsPurchasesValuationMethod.LicensedValuation },
  { label: 'Desktop Valuation', value: EnumsPurchasesValuationMethod.DesktopValuation },
  { label: 'Contract of Sale', value: EnumsPurchasesValuationMethod.ContractOfSale },
];

const LABEL_WIDTH = 180;
const FIELD_WIDTH = 270;

export const RealEstatePurchasePriceAndValuation = () => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<SecuritiesEditFormSchemaType>();

  const [purchasePrice, gst, stampDuty, cashDeposit, valuationAmount] = useWatch({
    control,
    name: [
      'purchasePrice.purchasePrice',
      'purchasePrice.gst',
      'purchasePrice.stampDuty',
      'purchasePrice.cashDeposit',
      'valuation.valuationAmount',
    ],
  });

  const amountRequired = useMemo(
    () => currency(purchasePrice).add(gst).add(stampDuty).subtract(cashDeposit),
    [purchasePrice, gst, stampDuty, cashDeposit]
  );

  const amountRequiredError = useMemo(
    () => (amountRequired.value < 0 ? 'Amount required cannot be negative' : ''),
    [amountRequired]
  );

  const lvr = useMemo(() => {
    const valuation = currency(valuationAmount).value;

    if (valuation <= 0) return null;

    return ((amountRequired.value / valuation) * 100).toFixed(2);
  }, [amountRequired, valuationAmount]);

  return (
    <Stack spacing={4}>
      <Stack spacing={1}>
        <Typography variant={'h3'}>Purchase Price</Typography>

        <Stack spacing={1} divider={<Divider />}>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: LABEL_WIDTH }}>Purchase Price (ex GST)</FormLabel>

            <CurrencyField
              id={'purchasePrice'}
              name={'purchasePrice.purchasePrice'}
              control={control}
              sx={{ flexBasis: FIELD_WIDTH }}
              decimalScale={2}
            />
          </Stack>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: LABEL_WIDTH }}>GST</FormLabel>

            <CurrencyField
              id={'gst'}
              name={'purchasePrice.gst'}
              control={control}
              sx={{ flexBasis: FIELD_WIDTH }}
              decimalScale={2}
            />
          </Stack>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: LABEL_WIDTH }}>Stamp Duty</FormLabel>

            <CurrencyField
              id={'stampDuty'}
              name={'purchasePrice.stampDuty'}
              control={control}
              sx={{ flexBasis: FIELD_WIDTH }}
              decimalScale={2}
            />
          </Stack>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: LABEL_WIDTH }}>Cash Deposit</FormLabel>

            <CurrencyField
              id={'cashDeposit'}
              name={'purchasePrice.cashDeposit'}
              control={control}
              sx={{ flexBasis: FIELD_WIDTH }}
              decimalScale={2}
            />
          </Stack>
          <Stack flexDirection={'row'} justifyContent={'space-between'} alignItems={'center'} mt={1}>
            <Typography variant={'body2'} sx={{ flexShrink: 0, flexBasis: LABEL_WIDTH }}>
              Amount Required
            </Typography>

            <Stack>
              <Typography id={'amountRequired'} variant={'body2'} textAlign={'right'}>
                {formatCurrency(amountRequired)}
              </Typography>

              {amountRequiredError && (
                <FormHelperText error sx={{ textAlign: 'right' }}>
                  {amountRequiredError}
                </FormHelperText>
              )}
            </Stack>
          </Stack>
        </Stack>
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h3'}>Valuation</Typography>

        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, lg: 3 }}>
          <FieldWrapper
            fieldId={'valuerName'}
            label={'Valuer Name'}
            renderField={() => <TextField id={'valuerName'} {...register('valuation.valuerName')} fullWidth />}
          />
          <FieldWrapper
            fieldId={'valuationMethod'}
            label={'Valuation Method'}
            error={!!errors.valuation?.valuationMethod}
            errorMessage={errors.valuation?.valuationMethod?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'valuation.valuationMethod'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'valuationMethod'}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={valuationMethodOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={valuationMethodOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
          <FieldWrapper
            fieldId={'valuationAmount'}
            label={'Valuation Amount'}
            renderField={() => (
              <CurrencyField
                id={'valuationAmount'}
                name={'valuation.valuationAmount'}
                control={control}
                decimalScale={2}
              />
            )}
          />
          <FieldWrapper
            fieldId={'lvr'}
            label={'LVR'}
            renderField={() => (
              <TextField
                id={'lvr'}
                value={lvr ?? ''}
                disabled
                fullWidth
                slotProps={{
                  htmlInput: { style: { textAlign: 'right' } },
                  input: { endAdornment: <InputAdornment position="end">%</InputAdornment> },
                }}
              />
            )}
          />
          <FieldWrapper
            fieldId={'valuationDate'}
            label={'Valuation Date'}
            error={!!errors.valuation?.valuationDate}
            errorMessage={errors.valuation?.valuationDate?.message}
            renderField={(error) => (
              <DatePickerField
                id={'valuationDate'}
                control={control}
                name={'valuation.valuationDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
                disableFuture
              />
            )}
          />
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
